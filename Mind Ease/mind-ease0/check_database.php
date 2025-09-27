<?php
/**
 * Database Connection Checker
 * Use this to test your database connection before running the main application
 */

echo "<h1>Database Connection Checker</h1>";
echo "<p>Checking database connection...</p>";

// Check if env.php exists
if (!file_exists(__DIR__.'/php/env.php')) {
    echo "<p style='color: red;'>❌ Configuration file 'env.php' not found!</p>";
    echo "<p>Please copy 'php/env.example.php' to 'php/env.php' and configure your database settings.</p>";
    exit;
}

// Load environment configuration
try {
    $env = require __DIR__.'/php/env.php';
    echo "<p style='color: green;'>✅ Configuration file loaded successfully</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error loading configuration: " . $e->getMessage() . "</p>";
    exit;
}

// Check required variables
$required_vars = ['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS', 'DB_PORT'];
$missing_vars = [];
foreach ($required_vars as $var) {
    if (!isset($env[$var])) {
        $missing_vars[] = $var;
    }
}

if (!empty($missing_vars)) {
    echo "<p style='color: red;'>❌ Missing required configuration variables: " . implode(', ', $missing_vars) . "</p>";
    exit;
}

echo "<p style='color: green;'>✅ All required configuration variables are present</p>";

// Test database connection
try {
    $dsn = "mysql:host={$env['DB_HOST']};port={$env['DB_PORT']};charset=utf8mb4";
    echo "<p>Testing connection to MySQL server at {$env['DB_HOST']}:{$env['DB_PORT']}...</p>";
    
    $pdo = new PDO($dsn, $env['DB_USER'], $env['DB_PASS'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 10
    ]);
    
    echo "<p style='color: green;'>✅ Connected to MySQL server successfully</p>";
    
    // Check if database exists
    $stmt = $pdo->query("SHOW DATABASES LIKE '{$env['DB_NAME']}'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: green;'>✅ Database '{$env['DB_NAME']}' exists</p>";
        
        // Try to connect to the specific database
        $pdo = new PDO("mysql:host={$env['DB_HOST']};port={$env['DB_PORT']};dbname={$env['DB_NAME']};charset=utf8mb4", 
                       $env['DB_USER'], $env['DB_PASS'], [
                           PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                           PDO::ATTR_TIMEOUT => 10
                       ]);
        
        echo "<p style='color: green;'>✅ Successfully connected to database '{$env['DB_NAME']}'</p>";
        
        // Check if tables exist
        $stmt = $pdo->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        if (empty($tables)) {
            echo "<p style='color: orange;'>⚠️ Database exists but has no tables</p>";
            echo "<p>You need to run the database setup. Try:</p>";
            echo "<ul>";
            echo "<li><a href='setup_database.php'>setup_database.php</a></li>";
            echo "<li><a href='quick_setup.php'>quick_setup.php</a></li>";
            echo "</ul>";
        } else {
            echo "<p style='color: green;'>✅ Database has " . count($tables) . " tables</p>";
            echo "<p>Tables found: " . implode(', ', $tables) . "</p>";
            echo "<p style='color: green;'>🎉 Your database is ready! You can now <a href='login.php'>login</a></p>";
        }
        
    } else {
        echo "<p style='color: red;'>❌ Database '{$env['DB_NAME']}' does not exist</p>";
        echo "<p>You need to create the database first. Try:</p>";
        echo "<ul>";
        echo "<li>Create database manually in phpMyAdmin</li>";
        echo "<li>Run <a href='setup_database.php'>setup_database.php</a></li>";
        echo "<li>Run <a href='quick_setup.php'>quick_setup.php</a></li>";
        echo "</ul>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Database connection failed: " . $e->getMessage() . "</p>";
    
    if (strpos($e->getMessage(), 'Access denied') !== false) {
        echo "<p>This usually means:</p>";
        echo "<ul>";
        echo "<li>Wrong username or password in env.php</li>";
        echo "<li>User doesn't have permission to access MySQL</li>";
        echo "</ul>";
    } elseif (strpos($e->getMessage(), 'Connection refused') !== false) {
        echo "<p>This usually means:</p>";
        echo "<ul>";
        echo "<li>MySQL service is not running</li>";
        echo "<li>Wrong host or port in env.php</li>";
        echo "<li>Firewall blocking the connection</li>";
        echo "</ul>";
    }
    
    echo "<p>Please check your env.php configuration and try again.</p>";
}

echo "<hr>";
echo "<h2>Current Configuration:</h2>";
echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr><th>Setting</th><th>Value</th></tr>";
foreach ($env as $key => $value) {
    if (strpos($key, 'PASS') !== false) {
        $value = str_repeat('*', strlen($value));
    }
    echo "<tr><td>{$key}</td><td>{$value}</td></tr>";
}
echo "</table>";
?>
