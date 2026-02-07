<?php
// config.php
session_start();

$DB_HOST = '127.0.0.1';
$DB_NAME = 'bookstore';
$DB_USER = 'root';
$DB_PASS = '';

// PDO connection
try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (Exception $e) {
    die('Database connection failed: ' . $e->getMessage());
}

define('UPLOAD_DIR', __DIR__ . '/uploads');
define('MAX_FILE_SIZE', 30 * 1024 * 1024
); // 73 MB
if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0777, true);
?>