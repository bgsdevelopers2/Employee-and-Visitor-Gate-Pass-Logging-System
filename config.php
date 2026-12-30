<?php
require_once __DIR__ . '/includes/env.php';
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/D1Client.php';

$appEnv = strtolower((string) app_env('APP_ENV', 'production'));
if ($appEnv === 'development') {
    ini_set('display_errors', '1');
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
} else {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
}

$timezone = (string) app_env('APP_TIMEZONE', 'Asia/Kolkata');
if (@date_default_timezone_set($timezone) === false) {
    date_default_timezone_set('UTC');
}

send_security_headers();
configure_secure_session();

require_once __DIR__ . '/initialize.php';
require_once __DIR__ . '/classes/DBConnection.php';
require_once __DIR__ . '/classes/SystemSettings.php';

$db = new DBConnection();
$conn = $db->conn;

if (!function_exists('redirect')) {
    function redirect($url = '')
    {
        if (empty($url)) {
            return;
        }
        $target = preg_match('#^https?://#i', $url) ? $url : base_url . ltrim($url, '/');
        if (!headers_sent()) {
            header('Location: ' . $target);
        } else {
            echo '<script>location.href=' . json_encode($target) . ';</script>';
        }
        exit;
    }
}

if (!function_exists('validate_image')) {
    function validate_image($file)
    {
        $fallback = base_url . 'dist/img/no-image-available.png';
        if (empty($file) || !is_string($file)) {
            return $fallback;
        }
        $parts = explode('?', $file, 2);
        $relPath = ltrim($parts[0], '/');
        $query = isset($parts[1]) && $parts[1] !== '' ? '?' . $parts[1] : '';
        if ($relPath === '' || strpos($relPath, '..') !== false) {
            return $fallback;
        }
        if (is_file(base_app . $relPath)) {
            return base_url . $relPath . $query;
        }
        return $fallback;
    }
}

if (!function_exists('isMobileDevice')) {
    function isMobileDevice()
    {
        $ua = isset($_SERVER['HTTP_USER_AGENT']) ? (string) $_SERVER['HTTP_USER_AGENT'] : '';
        if ($ua === '') {
            return false;
        }
        $patterns = [
            '/iphone/i',
            '/ipod/i',
            '/ipad/i',
            '/android/i',
            '/blackberry/i',
            '/webos/i',
        ];
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $ua)) {
                return true;
            }
        }
        return false;
    }
}
