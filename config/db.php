<?php
// Database configuration
$host = 'localhost';
$db   = 'sido_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    if ($e->getCode() == 1049) {
        die("<strong>Database 'sido_db' not found!</strong><br>Please run <a href='/setup_db.php'>setup_db.php</a> to initialize the database.");
    }
    die("Database connection failed: " . $e->getMessage());
}

// Global Constants
define('APP_NAME', 'SIDO Management System');
define('CURRENCY', 'TZS');
// Correct the UPLOAD_DIR path
define('UPLOAD_DIR', dirname(__DIR__) . '/uploads/');

// Determine Base URL (for portability)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'];
// Get project root relative to the web server's document root
$scriptPath = $_SERVER['SCRIPT_NAME'];
$projectRoot = str_replace('config/db.php', '', 'sido/'); // This is a bit hardcoded, let's try something else.

// Better way: find where we are relative to the project root
$baseUrl = '/sido/'; // Standard for this project based on user's path

define('BASE_URL', $baseUrl);
?>
