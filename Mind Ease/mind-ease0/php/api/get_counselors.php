<?php
require_once '../config.php';
require_once '../utils/auth.php';

header('Content-Type: application/json');

// Ensure user is logged in
auth_require();
// No admin requirement anymore

try {
    $pdo = $GLOBALS['pdo'];
    
    // Get all counselors
    $stmt = $pdo->prepare("
        SELECT 
            id,
            username,
            age,
            gender,
            is_online,
            last_active,
            created_at
        FROM users 
        WHERE role = 'counselor'
        ORDER BY username ASC
    ");
    $stmt->execute();
    $counselors = $stmt->fetchAll();
    
    echo json_encode(['ok' => true, 'counselors' => $counselors]);
    
} catch (PDOException $e) {
    error_log("Error getting counselors: " . $e->getMessage());
    echo json_encode(['ok' => false, 'msg' => 'Failed to load counselors']);
}
