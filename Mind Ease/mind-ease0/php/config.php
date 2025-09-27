<?php
// Check if env.php exists
if (!file_exists(__DIR__.'/env.php')) {
    die("Configuration file 'env.php' not found. Please copy 'env.example.php' to 'env.php' and configure your database settings.");
}

$env = require __DIR__.'/env.php'; // Load environment configuration

// Initialize security measures
require_once __DIR__ . '/utils/security.php';
SecurityManager::initialize();

// Validate required environment variables

// Database configuration
$host = $env['DB_HOST'] ?? 'localhost';
$dbname = $env['DB_NAME'] ?? 'mind_ease';
$username = $env['DB_USER'] ?? 'root';
$password = $env['DB_PASS'] ?? '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Store in global for easy access
    $GLOBALS['pdo'] = $pdo;
    $GLOBALS['env'] = $env;
    
} catch(PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());
    // Provide user-friendly error message
    if (strpos($e->getMessage(), 'Access denied') !== false) {
        die("Database access denied. Please check your username and password in env.php");
    } elseif (strpos($e->getMessage(), 'Unknown database') !== false) {
        die("Database '{$env['DB_NAME']}' does not exist. Please run <a href='../create_database.php'>create_database.php</a> first.");
    } elseif (strpos($e->getMessage(), 'Connection refused') !== false) {
        die("Cannot connect to database server. Please check if MySQL is running and the host/port settings.");
    } else {
        die("Database connection failed. Please run <a href='../create_database.php'>create_database.php</a> to set up your database.");
    }
}

$GLOBALS['env'] = $env;
$GLOBALS['pdo'] = $pdo;
