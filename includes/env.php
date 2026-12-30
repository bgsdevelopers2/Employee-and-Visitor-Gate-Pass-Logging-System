<?php
/**
 * Environment variable loader for Cloudflare D1 & application configuration.
 * Loads .env without overwriting existing environment variables (e.g. Render env vars).
 * Supports both CF_* and CLOUDFLARE_* variable naming conventions.
 */

if (!function_exists('load_env_file')) {
    /**
     * Parse and load key=value pairs from a .env file into $_ENV / putenv()
     * only if the variable is not already set in the process environment.
     */
    function load_env_file(string $path): void
    {
        static $loaded = [];
        $real = realpath($path);
        $keyPath = $real !== false ? $real : $path;
        if (isset($loaded[$keyPath])) {
            return;
        }
        $loaded[$keyPath] = true;

        if (!is_file($path) || !is_readable($path)) {
            return;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || substr($trimmed, 0, 1) === '#') {
                continue;
            }
            if (substr($trimmed, 0, 7) === 'export ') {
                $trimmed = trim(substr($trimmed, 7));
            }
            $eqPos = strpos($trimmed, '=');
            if ($eqPos === false) {
                continue;
            }

            $name = trim(substr($trimmed, 0, $eqPos));
            $value = trim(substr($trimmed, $eqPos + 1));

            if ($name === '' || !preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $name)) {
                continue;
            }

            // Strip matching surrounding quotes
            $len = strlen($value);
            if ($len >= 2) {
                $first = $value[0];
                $last = $value[$len - 1];
                if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                    $value = substr($value, 1, -1);
                    if ($first === '"') {
                        $value = strtr($value, [
                            '\\n' => "\n",
                            '\\r' => "\r",
                            '\\t' => "\t",
                            '\\"' => '"',
                            '\\\\' => '\\',
                        ]);
                    }
                } else {
                    // Strip inline comments on unquoted values
                    $commentPos = strpos($value, ' #');
                    if ($commentPos !== false) {
                        $value = rtrim(substr($value, 0, $commentPos));
                    }
                }
            }

            // Never overwrite existing environment variables (e.g. Render dashboard vars)
            $existing = getenv($name);
            if ($existing !== false || array_key_exists($name, $_ENV) || array_key_exists($name, $_SERVER)) {
                continue;
            }

            putenv($name . '=' . $value);
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
}

if (!function_exists('app_env')) {
    /**
     * Read an environment variable, checking multiple fallback names if passed an array.
     *
     * @param string|array $keys
     * @param mixed $default
     * @return mixed
     */
    function app_env($keys, $default = null)
    {
        $keyList = is_array($keys) ? $keys : [$keys];
        foreach ($keyList as $key) {
            $val = getenv($key);
            if ($val !== false && $val !== '') {
                return $val;
            }
            if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
                return $_ENV[$key];
            }
            if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
                return $_SERVER[$key];
            }
        }
        return $default;
    }
}

if (!function_exists('get_cloudflare_d1_config')) {
    /**
     * Return Cloudflare D1 credentials supporting both CLOUDFLARE_* and CF_* names.
     *
     * @return array{account_id: string, api_token: string, database_id: string}
     */
    function get_cloudflare_d1_config(): array
    {
        return [
            'account_id' => trim((string) app_env(['CLOUDFLARE_ACCOUNT_ID', 'CF_ACCOUNT_ID'], '')),
            'api_token' => trim((string) app_env(['CLOUDFLARE_API_TOKEN', 'CF_API_TOKEN', 'API_TOKEN'], '')),
            'database_id' => trim((string) app_env(['CLOUDFLARE_D1_DATABASE_ID', 'CF_D1_DATABASE_ID', 'D1_DATABASE_ID'], '')),
        ];
    }
}

// Automatically load project root .env if present
load_env_file(dirname(__DIR__) . '/.env');
