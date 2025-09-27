<?php
require_once '../config.php';
require_once '../utils/auth.php';

header('Content-Type: application/json');

// Ensure user is logged in
auth_require();

try {
    $user_id = $_GET['user_id'] ?? null;
    
    if (!$user_id) {
        echo json_encode(['ok' => false, 'msg' => 'User ID required']);
        exit;
    }
    
    $pdo = $GLOBALS['pdo'];
    
    // Check if user is online
    $stmt = $pdo->prepare("
        SELECT is_online, last_active 
        FROM users 
        WHERE id = ?
    ");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    if (!$user) {
        echo json_encode(['ok' => false, 'msg' => 'User not found']);
        exit;
    }
    
    // Consider user online if they were active in the last 2 minutes
    $isOnline = $user['is_online'] == 1;
    if (!$isOnline && $user['last_active']) {
        $lastActive = new DateTime($user['last_active']);
        $now = new DateTime();
        $diff = $now->diff($lastActive);
        $minutesOffline = ($diff->days * 24 * 60) + ($diff->h * 60) + $diff->i;
        
        // If less than 2 minutes, consider still online
        if ($minutesOffline < 2) {
            $isOnline = true;
        }
    }
    
    echo json_encode([
        'ok' => true,
        'is_online' => $isOnline,
        'last_active' => $user['last_active']
    ]);
    
} catch (PDOException $e) {
    error_log("Error checking user online status: " . $e->getMessage());
    echo json_encode(['ok' => false, 'msg' => 'Database error']);
}
