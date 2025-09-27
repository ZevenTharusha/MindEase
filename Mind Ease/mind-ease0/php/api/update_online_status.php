<?php
require_once '../config.php';
require_once '../utils/auth.php';

header('Content-Type: application/json');

// Ensure user is logged in
auth_require();
$user_id = auth_user();

try {
    $pdo = $GLOBALS['pdo'];
    
    // Update online status and last active time
    $stmt = $pdo->prepare("UPDATE users SET is_online = 1, last_active = NOW() WHERE id = ?");
    $stmt->execute([$user_id]);
    
    // Also mark users as offline if they haven't been active for more than 10 minutes
    $stmt = $pdo->prepare("UPDATE users SET is_online = 0 WHERE last_active < DATE_SUB(NOW(), INTERVAL 10 MINUTE)");
    $stmt->execute();
    
    echo json_encode(['ok' => true, 'message' => 'Online status updated']);
    
} catch (PDOException $e) {
    error_log("Error updating online status: " . $e->getMessage());
    echo json_encode(['ok' => false, 'message' => 'Failed to update online status']);
}
