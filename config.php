<?php
// Start session for user authentication
session_start();

// Database credentials
$host = 'localhost';       // Usually localhost
$db   = 'wrestling_db';    // Your database name
$user = 'root';            // Your MySQL username
$pass = '';                // Your MySQL password
$charset = 'utf8mb4';

// Data Source Name
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// PDO options for error handling and security
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // Create PDO instance
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Handle connection error
    die('Database Connection Failed: ' . $e->getMessage());
}
?>