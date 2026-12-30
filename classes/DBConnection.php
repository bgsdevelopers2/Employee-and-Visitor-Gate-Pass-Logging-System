<?php
if (!class_exists('D1Client')) {
    require_once dirname(__DIR__) . '/includes/env.php';
    require_once dirname(__DIR__) . '/includes/D1Client.php';
}

class DBConnection
{
    /** @var D1Client */
    public $conn;

    public function __construct()
    {
        static $sharedClient = null;
        if ($sharedClient === null) {
            $sharedClient = new D1Client();
        }
        $this->conn = $sharedClient;
    }

    public function __destruct()
    {
        // HTTP REST client does not maintain a persistent socket to close.
    }
}
