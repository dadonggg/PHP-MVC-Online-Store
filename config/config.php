<?php
session_start();

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'online_store');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('DB Connection failed: ' . $conn->connect_error);
}

define('PAYMONGO_SECRET', 'sksample');

define('PAYMONGO_WEBHOOK_SECRET', '');

define('BASE_URL', 'http://localhost/online_store_mvc/public');
