<?php
/**
 * Database Migration: Add encryption support to messages table
 * This script adds the is_encrypted column to support the new encryption system
 */

require_once '../config.php';

try {
    $pdo = $GLOBALS['pdo'];
    
    echo "<h2>Adding Encryption Support to Messages Table</h2>";
    
    // Check if is_encrypted column already exists
    $checkStmt = $pdo->prepare("SHOW COLUMNS FROM messages LIKE 'is_encrypted'");
    $checkStmt->execute();
    $columnExists = $checkStmt->fetch();
    
    if (!$columnExists) {
        echo "<p>Adding is_encrypted column...</p>";
        $pdo->exec("ALTER TABLE messages ADD COLUMN is_encrypted TINYINT(1) NOT NULL DEFAULT 0");
        echo "<p style='color: green;'>✅ is_encrypted column added successfully</p>";
    } else {
        echo "<p style='color: blue;'>ℹ️ is_encrypted column already exists</p>";
    }
    
    // Check if message_type column exists (some schemas might not have it)
    $checkTypeStmt = $pdo->prepare("SHOW COLUMNS FROM messages LIKE 'message_type'");
    $checkTypeStmt->execute();
    $typeColumnExists = $checkTypeStmt->fetch();
    
    if (!$typeColumnExists) {
        echo "<p>Adding message_type column...</p>";
        $pdo->exec("ALTER TABLE messages ADD COLUMN message_type ENUM('text', 'audio', 'system') NOT NULL DEFAULT 'text'");
        echo "<p style='color: green;'>✅ message_type column added successfully</p>";
    } else {
        echo "<p style='color: blue;'>ℹ️ message_type column already exists</p>";
    }
    
    echo "<p style='color: green;'><strong>✅ Database migration completed successfully!</strong></p>";
    echo "<p>You can now use the encrypted messaging system.</p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Migration Error: " . $e->getMessage() . "</p>";
    echo "<p>Please ensure the database connection is working and you have ALTER privileges.</p>";
}
?>
