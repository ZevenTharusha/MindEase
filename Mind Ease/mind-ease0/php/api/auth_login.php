<?php
require_once '../config.php';

header('Content-Type: application/json');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Validate input
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Username and password are required']);
    exit;
}

try {
    // Get PDO connection from globals
    $pdo = $GLOBALS['pdo'];
    
    $stmt = $pdo->prepare("SELECT id, username, password_hash, role, age, gender FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        // Set session variables
        $_SESSION['uid'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['age'] = $user['age'];
        $_SESSION['gender'] = $user['gender'];
        
        // Update last active and set online
        $updateStmt = $pdo->prepare("UPDATE users SET last_active = NOW(), is_online = 1 WHERE id = ?");
        $updateStmt->execute([$user['id']]);
        
        // Redirect based on role
        $redirect = 'chat.php';
        if ($user['role'] === 'counselor') {
            $redirect = 'counselor.php';
        }
        
        echo json_encode(['success' => true, 'role' => $user['role'], 'redirect' => $redirect]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid username or password']);
    }
} catch (PDOException $e) {
    error_log("Login error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Login failed. Please try again.']);
}
