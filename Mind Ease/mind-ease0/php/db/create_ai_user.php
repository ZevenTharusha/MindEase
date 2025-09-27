<?php
require_once '../config.php';

// --- Create or normalize a dedicated user for the AI ---

// This script ensures there is a dedicated user account for the AI.
// The AI user's ID will be stored in a configuration file to be used across the application.

$ai_username = 'ai_counselor';
$ai_role = 'counselor'; // DB schema allows only 'student' or 'counselor'
$ai_password_hash = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT); // Secure random password

try {
    $pdo = $GLOBALS['pdo'];

    // 1) Check canonical username first
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([$ai_username]);
    $ai_user = $stmt->fetch();

    if ($ai_user) {
        $ai_user_id = (int)$ai_user['id'];
        // Ensure role is 'counselor'
        $pdo->prepare("UPDATE users SET role = 'counselor' WHERE id = ? AND role <> 'counselor'")->execute([$ai_user_id]);
        echo "AI user already exists with ID: {$ai_user_id}.<br>";
    } else {
        // 2) Try any existing counselor role user with AI-like usernames and normalize username
        $stmt = $pdo->prepare("SELECT id, username FROM users WHERE role = 'counselor' AND (LOWER(username) IN ('ai_counselor','ai counselor','mind ease ai')) LIMIT 1");
        $stmt->execute();
        $row = $stmt->fetch();
        if ($row && isset($row['id'])) {
            $ai_user_id = (int)$row['id'];
            if ($row['username'] !== $ai_username) {
                $pdo->prepare("UPDATE users SET username = ? WHERE id = ?")->execute([$ai_username, $ai_user_id]);
            }
            echo "Normalized existing AI user to canonical username with ID: {$ai_user_id}.<br>";
        } else {
            // 3) Try legacy named user and normalize
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
            $stmt->execute(['AI Counselor']);
            $row = $stmt->fetch();
            if ($row && isset($row['id'])) {
                $ai_user_id = (int)$row['id'];
                $pdo->prepare("UPDATE users SET username = ?, role = 'counselor' WHERE id = ?")->execute([$ai_username, $ai_user_id]);
                echo "Renamed legacy 'AI Counselor' to canonical and set role with ID: {$ai_user_id}.<br>";
            } else {
                // 4) Create the AI user
                $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, age, gender, role, is_online, last_active, created_at) VALUES (?, ?, ?, ?, ?, 1, NOW(), NOW())");
                $stmt->execute([$ai_username, $ai_password_hash, 35, 'female', $ai_role]);
                $ai_user_id = (int)$pdo->lastInsertId();
                echo "Successfully created AI user with ID: {$ai_user_id}.<br>";
            }
        }
    }

    // --- Update environment configuration ---
    $env_file_path = __DIR__ . '/../env.php';
    if (file_exists($env_file_path)) {
        $env_content = file_get_contents($env_file_path);

        // Check if AI_USER_ID is already set
        if (strpos($env_content, "'AI_USER_ID'") === false) {
            // Add the AI_USER_ID to the env file
            $new_setting = "\n    // AI Settings\n    'AI_USER_ID' => {$ai_user_id},\n";
            $env_content = str_replace("'DB_CHARSET' => 'utf8mb4',", "'DB_CHARSET' => 'utf8mb4'," . $new_setting, $env_content);
            file_put_contents($env_file_path, $env_content);
            echo "Successfully added AI_USER_ID to env.php.<br>";
        } else {
            echo "AI_USER_ID is already configured in env.php.<br>";
        }
    } else {
        echo "Could not find env.php to update.<br>";
    }

    echo "<br><strong>Setup complete. You can now use the AI Counselor.</strong>";

} catch (PDOException $e) {
    die("Database error while creating AI user: " . $e->getMessage());
}
