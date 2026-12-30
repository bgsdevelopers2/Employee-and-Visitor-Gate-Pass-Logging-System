<?php
/**
 * Cloudflare D1 REST API client for PHP (compatible with PHP 7.4 - 8.x).
 * Uses parameterized `?` bindings, atomic batch(), cURL with TLS stream fallback,
 * and health-check ping().
 */

class D1Client
{
    /** @var string */
    private $accountId;
    /** @var string */
    private $apiToken;
    /** @var string */
    private $databaseId;
    /** @var string */
    private $endpoint;
    /** @var int */
    private $timeout;
    /** @var string|null */
    public $lastError = null;
    /** @var int|string|null */
    public $lastInsertId = null;
    /** @var int */
    public $lastChanges = 0;

    public function __construct(?string $accountId = null, ?string $apiToken = null, ?string $databaseId = null, int $timeout = 20)
    {
        if (!function_exists('get_cloudflare_d1_config')) {
            require_once __DIR__ . '/env.php';
        }
        $cfg = get_cloudflare_d1_config();

        $this->accountId = $accountId !== null ? trim($accountId) : $cfg['account_id'];
        $this->apiToken = $apiToken !== null ? trim($apiToken) : $cfg['api_token'];
        $this->databaseId = $databaseId !== null ? trim($databaseId) : $cfg['database_id'];
        $this->timeout = $timeout > 0 ? $timeout : 20;

        if ($this->accountId === '' || $this->apiToken === '' || $this->databaseId === '') {
            throw new RuntimeException(
                'Cloudflare D1 credentials are missing. Configure CF_ACCOUNT_ID, CF_API_TOKEN (or API_TOKEN), and CF_D1_DATABASE_ID.'
            );
        }

        $this->endpoint = sprintf(
            'https://api.cloudflare.com/client/v4/accounts/%s/d1/database/%s/query',
            rawurlencode($this->accountId),
            rawurlencode($this->databaseId)
        );
    }

    /**
     * Normalize parameter values for Cloudflare D1 JSON payload.
     *
     * @param array $params
     * @return array
     */
    private function normalizeParams(array $params): array
    {
        $out = [];
        foreach (array_values($params) as $value) {
            if (is_bool($value)) {
                $out[] = $value ? 1 : 0;
            } elseif ($value === null || is_int($value) || is_float($value) || is_string($value)) {
                $out[] = $value;
            } else {
                $out[] = (string) $value;
            }
        }
        return $out;
    }

    /**
     * Execute a single parameterized SQL query against Cloudflare D1.
     *
     * @param string $sql
     * @param array $params
     * @return array{results: array, meta: array, success: bool}
     */
    public function query(string $sql, array $params = []): array
    {
        $this->lastError = null;
        $payload = ['sql' => $sql];
        if (!empty($params)) {
            $payload['params'] = $this->normalizeParams($params);
        }

        $response = $this->sendRequest($payload);
        $first = isset($response['result'][0]) && is_array($response['result'][0])
            ? $response['result'][0]
            : ['results' => [], 'meta' => [], 'success' => true];

        $meta = isset($first['meta']) && is_array($first['meta']) ? $first['meta'] : [];
        if (array_key_exists('last_row_id', $meta)) {
            $this->lastInsertId = $meta['last_row_id'];
        }
        $this->lastChanges = isset($meta['changes']) ? (int) $meta['changes'] : 0;

        return [
            'results' => isset($first['results']) && is_array($first['results']) ? $first['results'] : [],
            'meta' => $meta,
            'success' => !empty($first['success']),
        ];
    }

    /**
     * Execute multiple SQL statements atomically via D1 REST API batch format.
     * Each item may be a SQL string or ['sql' => '...', 'params' => [...]].
     *
     * @param array $statements
     * @return array<int, array{results: array, meta: array, success: bool}>
     */
    public function batch(array $statements): array
    {
        $this->lastError = null;
        if (empty($statements)) {
            return [];
        }

        $batchPayload = [];
        foreach ($statements as $stmt) {
            if (is_string($stmt)) {
                $sql = trim($stmt);
                if ($sql === '') {
                    continue;
                }
                $batchPayload[] = ['sql' => $sql];
            } elseif (is_array($stmt) && isset($stmt['sql'])) {
                $entry = ['sql' => (string) $stmt['sql']];
                if (!empty($stmt['params']) && is_array($stmt['params'])) {
                    $entry['params'] = $this->normalizeParams($stmt['params']);
                }
                $batchPayload[] = $entry;
            }
        }

        if (empty($batchPayload)) {
            return [];
        }

        $response = $this->sendRequest(['batch' => $batchPayload]);
        $results = [];
        foreach (($response['result'] ?? []) as $item) {
            $meta = isset($item['meta']) && is_array($item['meta']) ? $item['meta'] : [];
            if (array_key_exists('last_row_id', $meta) && (int) $meta['last_row_id'] > 0) {
                $this->lastInsertId = $meta['last_row_id'];
            }
            $this->lastChanges = isset($meta['changes']) ? (int) $meta['changes'] : 0;
            $results[] = [
                'results' => isset($item['results']) && is_array($item['results']) ? $item['results'] : [],
                'meta' => $meta,
                'success' => !empty($item['success']),
            ];
        }
        return $results;
    }

    /**
     * Execute a multi-statement SQL script (e.g. schema.sql) without explicit BEGIN/COMMIT.
     *
     * @param string $sqlScript
     * @return array
     */
    public function execScript(string $sqlScript): array
    {
        $this->lastError = null;
        $response = $this->sendRequest(['sql' => $sqlScript]);
        return isset($response['result']) && is_array($response['result']) ? $response['result'] : [];
    }

    /**
     * Return all rows as associative arrays.
     *
     * @param string $sql
     * @param array $params
     * @return array<int, array<string, mixed>>
     */
    public function queryAll(string $sql, array $params = []): array
    {
        $res = $this->query($sql, $params);
        return $res['results'];
    }

    /**
     * Return the first row as an associative array or null.
     *
     * @param string $sql
     * @param array $params
     * @return array<string, mixed>|null
     */
    public function queryOne(string $sql, array $params = []): ?array
    {
        $rows = $this->queryAll($sql, $params);
        return isset($rows[0]) ? $rows[0] : null;
    }

    /**
     * Return the first column of the first row, or $default.
     *
     * @param string $sql
     * @param array $params
     * @param mixed $default
     * @return mixed
     */
    public function scalar(string $sql, array $params = [], $default = null)
    {
        $row = $this->queryOne($sql, $params);
        if ($row === null || empty($row)) {
            return $default;
        }
        return reset($row);
    }

    /**
     * Execute an INSERT/UPDATE/DELETE statement and return affected rows count.
     *
     * @param string $sql
     * @param array $params
     * @return int
     */
    public function execute(string $sql, array $params = []): int
    {
        $res = $this->query($sql, $params);
        return isset($res['meta']['changes']) ? (int) $res['meta']['changes'] : 0;
    }

    /**
     * Insert a row and return its last_row_id.
     *
     * @param string $sql
     * @param array $params
     * @return int|string|null
     */
    public function insert(string $sql, array $params = [])
    {
        $res = $this->query($sql, $params);
        return isset($res['meta']['last_row_id']) ? $res['meta']['last_row_id'] : $this->lastInsertId;
    }

    /**
     * Verify connectivity to Cloudflare D1.
     */
    public function ping(): bool
    {
        try {
            $row = $this->queryOne('SELECT 1 AS ok');
            return is_array($row) && isset($row['ok']) && (int) $row['ok'] === 1;
        } catch (Throwable $e) {
            $this->lastError = $e->getMessage();
            return false;
        }
    }

    /**
     * Send JSON POST request to Cloudflare D1 API using cURL with TLS stream fallback.
     *
     * @param array $payload
     * @return array
     */
    private function sendRequest(array $payload): array
    {
        $body = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($body === false) {
            throw new RuntimeException('Failed to encode D1 JSON payload: ' . json_last_error_msg());
        }

        $headers = [
            'Authorization: Bearer ' . $this->apiToken,
            'Content-Type: application/json',
            'Accept: application/json',
        ];

        $raw = null;
        $statusCode = 0;

        if (extension_loaded('curl') && function_exists('curl_init')) {
            [$raw, $statusCode] = $this->requestViaCurl($body, $headers);
        } else {
            [$raw, $statusCode] = $this->requestViaStream($body, $headers);
        }

        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            $this->lastError = 'Invalid JSON response from Cloudflare D1 (HTTP ' . $statusCode . ').';
            throw new RuntimeException($this->lastError);
        }

        if ($statusCode >= 400 || empty($decoded['success'])) {
            $errMsg = $this->extractErrorMessage($decoded, $statusCode);
            $this->lastError = $errMsg;
            throw new RuntimeException($errMsg);
        }

        return $decoded;
    }

    /**
     * @param string $body
     * @param string[] $headers
     * @return array{0: string, 1: int}
     */
    private function requestViaCurl(string $body, array $headers): array
    {
        $ch = curl_init($this->endpoint);
        if ($ch === false) {
            throw new RuntimeException('Failed to initialize cURL session.');
        }

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => min(10, $this->timeout),
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_FOLLOWLOCATION => false,
        ]);

        $raw = curl_exec($ch);
        $curlErr = curl_error($ch);
        $curlErrNo = curl_errno($ch);
        $statusCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($raw === false || $curlErrNo !== 0) {
            // Try TLS stream fallback once if cURL fails (e.g. CA path quirk)
            try {
                return $this->requestViaStream($body, $headers);
            } catch (Throwable $fallbackErr) {
                $this->lastError = 'Cloudflare D1 request failed: ' . $curlErr;
                throw new RuntimeException($this->lastError);
            }
        }

        return [(string) $raw, $statusCode];
    }

    /**
     * @param string $body
     * @param string[] $headers
     * @return array{0: string, 1: int}
     */
    private function requestViaStream(string $body, array $headers): array
    {
        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => implode("\r\n", $headers) . "\r\n",
                'content' => $body,
                'timeout' => $this->timeout,
                'ignore_errors' => true,
            ],
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
                'SNI_enabled' => true,
            ],
        ]);

        $raw = @file_get_contents($this->endpoint, false, $context);
        if ($raw === false) {
            $err = error_get_last();
            $detail = isset($err['message']) ? $err['message'] : 'network error';
            $this->lastError = 'Cloudflare D1 TLS stream request failed: ' . $detail;
            throw new RuntimeException($this->lastError);
        }

        $statusCode = 0;
        if (isset($http_response_header) && is_array($http_response_header)) {
            foreach ($http_response_header as $hdr) {
                if (preg_match('#^HTTP/\S+\s+(\d{3})#i', $hdr, $m)) {
                    $statusCode = (int) $m[1];
                }
            }
        }

        return [(string) $raw, $statusCode];
    }

    /**
     * Build a safe error message from D1 API response without leaking credentials.
     *
     * @param array $decoded
     * @param int $statusCode
     * @return string
     */
    private function extractErrorMessage(array $decoded, int $statusCode): string
    {
        $parts = [];
        if (!empty($decoded['errors']) && is_array($decoded['errors'])) {
            foreach ($decoded['errors'] as $err) {
                if (is_array($err) && isset($err['message'])) {
                    $code = isset($err['code']) ? '[' . $err['code'] . '] ' : '';
                    $parts[] = $code . $err['message'];
                }
            }
        }
        if (empty($parts) && !empty($decoded['result'][0]['error'])) {
            $parts[] = (string) $decoded['result'][0]['error'];
        }
        if (empty($parts)) {
            $parts[] = 'HTTP ' . $statusCode;
        }
        $message = 'Cloudflare D1 API error: ' . implode('; ', $parts);
        // Defensively scrub API token if ever echoed back
        if ($this->apiToken !== '') {
            $message = str_replace($this->apiToken, '[REDACTED]', $message);
        }
        return $message;
    }
}
