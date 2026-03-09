<?php
// CRAFTPADI - MASTER CONFIGURATION
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database Credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'craftpadi_db');

// Connect to Database
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check Connection
if ($conn->connect_error) {
    die("CraftPadi System Error: " . $conn->connect_error);
}

// Set standard timezone (e.g., Ghana/Kumasi time)
date_default_timezone_set('Africa/Accra');

// Secure standard charset
$conn->set_charset("utf8mb4");
?>
