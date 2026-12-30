<?php
/**
 * Security helpers: proxy-aware HTTPS detection, hardened sessions,
 * CSRF tokens, XSS escaping, role-based authorization, and safe uploads.
 */

if (!function_exists('is_https_request')) {
    function is_https_request(): bool
    {
        if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
            return true;
        }
        if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO'])) {
            $protos = explode(',', (string) $_SERVER['HTTP_X_FORWARDED_PROTO']);
            if (strtolower(trim($protos[0])) === 'https') {
                return true;
            }
        }
        if (!empty($_SERVER['HTTP_X_FORWARDED_SSL']) && strtolower((string) $_SERVER['HTTP_X_FORWARDED_SSL']) === 'on') {
            return true;
        }
        if (!empty($_SERVER['HTTP_CF_VISITOR']) && strpos((string) $_SERVER['HTTP_CF_VISITOR'], '"https"') !== false) {
            return true;
        }
        if (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443) {
            return true;
        }
        return false;
    }
}

if (!function_exists('configure_secure_session')) {
    function configure_secure_session(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        if (!headers_sent()) {
            ini_set('session.use_strict_mode', '1');
            ini_set('session.use_only_cookies', '1');
            ini_set('session.cookie_httponly', '1');

            $secure = is_https_request();
            $cookieParams = [
                'lifetime' => 0,
                'path' => '/',
                'domain' => '',
                'secure' => $secure,
                'httponly' => true,
                'samesite' => 'Lax',
            ];
            session_name('EVGPLS_SESSION');
            session_set_cookie_params($cookieParams);
        }

        session_start();
    }
}

if (!function_exists('send_security_headers')) {
    function send_security_headers(): void
    {
        if (headers_sent()) {
            return;
        }
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    }
}

if (!function_exists('e')) {
    /**
     * Escape output for HTML context.
     *
     * @param mixed $value
     * @return string
     */
    function e($value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            configure_secure_session();
        }
        if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_csrf_token" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('verify_csrf_token')) {
    function verify_csrf_token(): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return false;
        }
        $expected = $_SESSION['csrf_token'] ?? '';
        if (!is_string($expected) || $expected === '') {
            return false;
        }
        $provided = '';
        if (!empty($_SERVER['HTTP_X_CSRF_TOKEN'])) {
            $provided = (string) $_SERVER['HTTP_X_CSRF_TOKEN'];
        } elseif (!empty($_POST['_csrf_token'])) {
            $provided = (string) $_POST['_csrf_token'];
        }
        if ($provided === '') {
            return false;
        }
        return hash_equals($expected, $provided);
    }
}

if (!function_exists('require_csrf_json')) {
    function require_csrf_json(): void
    {
        if (!verify_csrf_token()) {
            http_response_code(403);
            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'failed',
                'title' => 'Security Check Failed',
                'msg' => 'Invalid or expired security token. Please refresh the page and try again.',
            ]);
            exit;
        }
    }
}

if (!function_exists('is_logged_in')) {
    function is_logged_in(): bool
    {
        return !empty($_SESSION['userdata']['id']);
    }
}

if (!function_exists('current_user_id')) {
    function current_user_id(): int
    {
        return isset($_SESSION['userdata']['id']) ? (int) $_SESSION['userdata']['id'] : 0;
    }
}

if (!function_exists('current_user_type')) {
    /**
     * 1 = Administrator, 2 = Staff, 0 = Guest
     */
    function current_user_type(): int
    {
        return isset($_SESSION['userdata']['type']) ? (int) $_SESSION['userdata']['type'] : 0;
    }
}

if (!function_exists('is_admin')) {
    function is_admin(): bool
    {
        return is_logged_in() && current_user_type() === 1;
    }
}

if (!function_exists('require_auth_json')) {
    /**
     * Enforce session & role authorization for JSON/AJAX endpoints.
     *
     * @param int[] $allowedTypes
     */
    function require_auth_json(array $allowedTypes = [1, 2]): void
    {
        if (!is_logged_in()) {
            http_response_code(401);
            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'failed',
                'msg' => 'Unauthorized. Please sign in to continue.',
            ]);
            exit;
        }
        if (!in_array(current_user_type(), $allowedTypes, true)) {
            http_response_code(403);
            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'failed',
                'msg' => 'Forbidden. You do not have permission to perform this action.',
            ]);
            exit;
        }
    }
}

if (!function_exists('is_valid_date')) {
    function is_valid_date(string $date): bool
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return false;
        }
        $dt = DateTime::createFromFormat('Y-m-d', $date);
        return $dt !== false && $dt->format('Y-m-d') === $date;
    }
}

if (!function_exists('validate_and_save_image')) {
    /**
     * Safely validate and re-encode an uploaded PNG/JPEG image to PNG.
     *
     * @param array $file Element from $_FILES
     * @param string $destPath Absolute target path (.png)
     * @param int $newWidth
     * @param int $newHeight
     * @param bool $preserveAlpha
     * @return array{ok: bool, error: string}
     */
    function validate_and_save_image(array $file, string $destPath, int $newWidth = 200, int $newHeight = 200, bool $preserveAlpha = true): array
    {
        if (!isset($file['error']) || is_array($file['error'])) {
            return ['ok' => false, 'error' => 'Invalid file upload payload.'];
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'Image upload failed (code ' . (int) $file['error'] . ').'];
        }
        if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return ['ok' => false, 'error' => 'Uploaded file could not be verified.'];
        }
        $maxBytes = 5 * 1024 * 1024; // 5 MB
        if (isset($file['size']) && (int) $file['size'] > $maxBytes) {
            return ['ok' => false, 'error' => 'Image exceeds the 5 MB size limit.'];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowed = ['image/png', 'image/jpeg'];
        if (!in_array($mime, $allowed, true)) {
            return ['ok' => false, 'error' => 'Only PNG and JPEG images are allowed.'];
        }

        $info = @getimagesize($file['tmp_name']);
        if ($info === false || empty($info[0]) || empty($info[1])) {
            return ['ok' => false, 'error' => 'Uploaded file is not a valid image.'];
        }
        [$width, $height] = $info;
        if ($width > 8000 || $height > 8000) {
            return ['ok' => false, 'error' => 'Image dimensions are too large.'];
        }

        if (!extension_loaded('gd')) {
            return ['ok' => false, 'error' => 'GD image extension is not available on this server.'];
        }

        $srcImg = ($mime === 'image/png') ? @imagecreatefrompng($file['tmp_name']) : @imagecreatefromjpeg($file['tmp_name']);
        if (!$srcImg) {
            return ['ok' => false, 'error' => 'Unable to process the uploaded image.'];
        }

        $dstImg = imagecreatetruecolor($newWidth, $newHeight);
        if (!$dstImg) {
            imagedestroy($srcImg);
            return ['ok' => false, 'error' => 'Unable to allocate output image.'];
        }

        if ($preserveAlpha) {
            imagealphablending($dstImg, false);
            imagesavealpha($dstImg, true);
            $transparent = imagecolorallocatealpha($dstImg, 0, 0, 0, 127);
            imagefilledrectangle($dstImg, 0, 0, $newWidth, $newHeight, $transparent);
        }

        imagecopyresampled($dstImg, $srcImg, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        $dir = dirname($destPath);
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        $tmpDest = $destPath . '.tmp.' . bin2hex(random_bytes(4));
        $saved = imagepng($dstImg, $tmpDest);
        imagedestroy($srcImg);
        imagedestroy($dstImg);

        if (!$saved) {
            @unlink($tmpDest);
            return ['ok' => false, 'error' => 'Failed to save processed image.'];
        }

        if (is_file($destPath)) {
            @unlink($destPath);
        }
        if (!@rename($tmpDest, $destPath)) {
            @unlink($tmpDest);
            return ['ok' => false, 'error' => 'Failed to move image into uploads directory.'];
        }

        return ['ok' => true, 'error' => ''];
    }
}
