<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (defined('APP_NAME')) {
    return; 
}

// Application Constants
define('APP_NAME', 'Online Examination System');
define('APP_VERSION', '1.0.0');
define('BASE_URL', 'http://localhost/online_exam_system/');

// Database Configurations
define('DB_HOST', 'localhost');
define('DB_NAME', 'online_exam_system');
define('DB_USER', 'root');
define('DB_PASS', '');

// Regional Settings
date_default_timezone_set('Africa/Nairobi');

// Establish Connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Database Connection Failed : " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Error Reporting Config
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Upload Directories
define('PROFILE_UPLOAD', __DIR__ . '/../uploads/profiles/');
define('PROFILE_URL', BASE_URL . '/uploads/profiles/');