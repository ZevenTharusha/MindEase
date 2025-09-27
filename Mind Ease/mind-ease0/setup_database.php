<?php
/**
 * Database Setup Script for Mind Ease
 * Run this script once to set up your database
 */

require_once __DIR__.'/php/config.php';

echo "<h1>Mind Ease Database Setup</h1>";

try {
    $pdo = $GLOBALS['pdo'];
    
    // Read and execute the database schema
    $schemaFile = __DIR__ . '/php/db/create_users_table.sql';
    if (file_exists($schemaFile)) {
        $sql = file_get_contents($schemaFile);
        $pdo->exec($sql);
        echo "<p style='color: green;'>✅ Database tables created successfully!</p>";
    } else {
        echo "<p style='color: red;'>❌ Schema file not found: $schemaFile</p>";
    }
    
    // Test database connection
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch();
    echo "<p>📊 Users table contains {$result['count']} records</p>";
    
    // Check if tables exist
    $tables = ['users', 'messages'];
    foreach ($tables as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "<p style='color: green;'>✅ Table '$table' exists</p>";
        } else {
            echo "<p style='color: red;'>❌ Table '$table' missing</p>";
        }
    }
    
    echo "<h2>Setup Complete!</h2>";
    echo "<p>You can now:</p>";
    echo "<ul>";
    echo "<li><a href='signup.php'>Create a new account</a></li>";
    echo "<li><a href='login.php'>Log in</a></li>";
    echo "</ul>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Database Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Please check your database configuration in php/env.example.php</p>";
}
?>
