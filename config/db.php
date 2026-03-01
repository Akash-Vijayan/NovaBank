<?php
// Database configuration
$host = 'localhost';
$dbname = 'online_banking_db';
$username = 'root';
$password = ''; // Default XAMPP password is empty

// Enable error reporting
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Load Application Config
$appConfig = require_once __DIR__ . '/app.php';

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Set charset to utf8mb4
$conn->set_charset("utf8mb4");
?>
