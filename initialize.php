<?php
/**
 * Dynamic application bootstrap constants (proxy-aware for Render / Apache / php -S).
 */

if (!defined('base_app')) {
    define('base_app', str_replace('\\', '/', __DIR__) . '/');
}

if (!defined('base_url')) {
    $configuredUrl = function_exists('app_env') ? (string) app_env('APP_URL', '') : '';
    if ($configuredUrl !== '') {
        define('base_url', rtrim($configuredUrl, '/') . '/');
    } else {
        $isHttps = function_exists('is_https_request') ? is_https_request() : false;
        $scheme = $isHttps ? 'https' : 'http';
        $host = isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST'] !== ''
            ? (string) $_SERVER['HTTP_HOST']
            : 'localhost';
        // Basic host header safety validation
        if (!preg_match('/^[A-Za-z0-9.\-:\[\]]+$/', $host)) {
            $host = 'localhost';
        }
        define('base_url', $scheme . '://' . $host . '/');
    }
}
