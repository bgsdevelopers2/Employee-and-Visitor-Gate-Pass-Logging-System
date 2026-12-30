<?php
if (!defined('base_url')) {
    require_once dirname(__DIR__, 2) . '/config.php';
}

$scriptName = basename((string) ($_SERVER['SCRIPT_NAME'] ?? ''));
$isLoginPage = ($scriptName === 'login.php');

if (!is_logged_in() && !$isLoginPage) {
    redirect('admin/login.php');
}

if (is_logged_in() && $isLoginPage) {
    redirect('admin/index.php');
}

if (is_logged_in() && !in_array(current_user_type(), [1, 2], true)) {
    http_response_code(403);
    echo 'Access Denied.';
    exit;
}
