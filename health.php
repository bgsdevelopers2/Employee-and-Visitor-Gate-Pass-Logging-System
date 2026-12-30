<?php
/**
 * Health check endpoint for Render / load balancers.
 * Verifies live Cloudflare D1 connectivity and returns JSON.
 */

require_once __DIR__ . '/includes/env.php';
require_once __DIR__ . '/includes/D1Client.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

try {
    $d1 = new D1Client();
    if ($d1->ping()) {
        http_response_code(200);
        echo json_encode([
            'status' => 'ok',
            'database' => 'connected',
        ]);
        exit;
    }

    http_response_code(503);
    echo json_encode([
        'status' => 'error',
        'database' => 'disconnected',
    ]);
    exit;
} catch (Throwable $e) {
    error_log('Health check error: ' . $e->getMessage());
    http_response_code(503);
    echo json_encode([
        'status' => 'error',
        'database' => 'unavailable',
    ]);
    exit;
}
