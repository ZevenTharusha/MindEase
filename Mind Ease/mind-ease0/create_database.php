<?php
/**
 * Simple Database Creator
 * This will create the database and tables for you
 */

echo "<h1>Creating Database and Tables</h1>";

// Database connection settings (hardcoded for now)
$host = 'localhost';
$user = 'root';
$pass = '';
$port = 3306;

try {
    // First, connect without specifying a database
    echo "<p>Connecting to MySQL server...</p>";
    $pdo = new PDO("mysql:host={$host};port={$port};charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    echo "<p style='color: green;'>✅ Connected to MySQL server successfully</p>";
    
    // Create database if it doesn't exist
    echo "<p>Creating database 'school_support_chat'...</p>";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `school_support_chat` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<p style='color: green;'>✅ Database created/verified successfully</p>";
    
    // Connect to the specific database
    $pdo = new PDO("mysql:host={$host};port={$port};dbname=school_support_chat;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    echo "<p style='color: green;'>✅ Connected to database 'school_support_chat'</p>";
    
    // Create users table
    echo "<p>Creating users table...</p>";
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `users` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `username` varchar(50) NOT NULL,
            `password_hash` varchar(255) NOT NULL,
            `role` enum('student','counselor','ai') NOT NULL DEFAULT 'student',
            `age` int(11) DEFAULT NULL,
            `gender` enum('male','female') DEFAULT NULL,
            `is_online` tinyint(1) NOT NULL DEFAULT '0',
            `last_active` timestamp NULL DEFAULT NULL,
            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `username` (`username`),
            KEY `idx_online` (`is_online`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "<p style='color: green;'>✅ Users table created successfully</p>";
    
    // Create messages table
    echo "<p>Creating messages table...</p>";
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `messages` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `sender_id` int(11) NOT NULL,
            `receiver_id` int(11) NOT NULL,
            `message_text` text NOT NULL,
            `is_read` tinyint(1) NOT NULL DEFAULT '0',
            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `expires_at` timestamp NULL DEFAULT NULL,
            `is_kept` tinyint(1) NOT NULL DEFAULT '0',
            `kept_by` int(11) DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `idx_sender` (`sender_id`),
            KEY `idx_receiver` (`receiver_id`),
            KEY `idx_expires` (`expires_at`),
            KEY `idx_unread` (`is_read`),
            CONSTRAINT `fk_messages_sender` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_messages_receiver` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "<p style='color: green;'>✅ Messages table created successfully</p>";
    
    // Create reports table
    echo "<p>Creating reports table...</p>";
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `reports` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `student_id` int(11) NOT NULL,
            `title` varchar(255) NOT NULL,
            `description` text NOT NULL,
            `status` enum('pending','fixed','dismissed') NOT NULL DEFAULT 'pending',
            `assigned_counselor_id` int(11) DEFAULT NULL,
            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `idx_student` (`student_id`),
            KEY `idx_status` (`status`),
            CONSTRAINT `fk_reports_student` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_reports_counselor` FOREIGN KEY (`assigned_counselor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "<p style='color: green;'>✅ Reports table created successfully</p>";
    
    // Create ai_responses table
    echo "<p>Creating AI responses table...</p>";
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `ai_responses` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `conversation_id` varchar(255) NOT NULL,
            `last_message_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `ai_reply_sent` tinyint(1) NOT NULL DEFAULT '0',
            PRIMARY KEY (`id`),
            UNIQUE KEY `conversation_id` (`conversation_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    echo "<p style='color: green;'>✅ AI responses table created successfully</p>";
    
    // Insert default users
    echo "<p>Creating default users...</p>";
    
    // Check if admin user exists
    // Admin removed
    
    // No default counselors created - users will be added manually
    echo "<p style='color: blue;'>ℹ️ No default counselors created. Add counselors manually through the admin interface.</p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
    echo "<p>Please make sure:</p>";
    echo "<ul>";
    echo "<li>XAMPP is running</li>";
    echo "<li>MySQL service is started</li>";
    echo "<li>You have permission to create databases</li>";
    echo "</ul>";
}
?>
