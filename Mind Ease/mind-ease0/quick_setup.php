<?php
require_once __DIR__.'/php/config.php';

echo "<h1>Quick Database Setup</h1>";

try {
    $pdo = $GLOBALS['pdo'];
    
    // Check if tables exist
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: green;'>✅ Database already set up!</p>";
        echo "<p>You can login with:</p>";
        echo "<ul>";
        echo "<li><strong>Counselor:</strong> counselor1 / admin123</li>";
        echo "<li><strong>Student:</strong> Create a new account</li>";
        echo "</ul>";
        echo "<p><a href='login.php'>Go to Login</a></p>";
        exit;
    }
    
    // Create tables
    $sql = file_get_contents(__DIR__ . '/php/db/create_users_table.sql');
    $pdo->exec($sql);
    
    echo "<p style='color: green;'>✅ Database setup complete!</p>";
    echo "<p>Default accounts created:</p>";
    echo "<ul>";
    echo "<li><strong>Counselor:</strong> counselor1 / admin123</li>";
    echo "</ul>";
    echo "<p><a href='login.php'>Go to Login</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
?>
