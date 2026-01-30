<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host     = getenv('DB_HOST') ?: "localhost";
$user     = getenv('DB_USER') ?: "root";
$pass     = getenv('DB_PASS') ?: "";
$dbname   = getenv('DB_NAME') ?: "simba_marketing_db";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

// Base path for uploads (URL and filesystem)
define('UPLOADS_DIR', __DIR__ . '/../uploads/');
define('UPLOADS_URL', 'uploads/');
