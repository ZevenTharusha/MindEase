<?php
require_once '../config.php';
require_once '../utils/auth.php';

header('Content-Type: application/json');

// Ensure user is logged in
auth_require();
$user_id = auth_user();

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

try {
    // Mark all messages as read in the database
    $pdo = $GLOBALS['pdo'];
    $stmt = $pdo->prepare("UPDATE messages SET is_read = 1 WHERE receiver_id = ? AND is_read = 0");
    $stmt->execute([$user_id]);
    
    // Clear viewed notifications from session
    $_SESSION['viewed_notifications'] = [];
    
    echo json_encode(['ok' => true]);
    
} catch (PDOException $e) {
    error_log("Error marking notifications as read: " . $e->getMessage());
    echo json_encode(['ok' => false, 'msg' => 'Failed to mark notifications as read']);
}
