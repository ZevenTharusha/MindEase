<?php
require_once '../config.php';
require_once '../utils/auth.php';

header('Content-Type: application/json');

// Ensure user is logged in
auth_require();
// No admin requirement anymore

$counselor_id = $_GET['id'] ?? '';

if (empty($counselor_id)) {
    echo json_encode(['ok' => false, 'msg' => 'Counselor ID required']);
    exit;
}

try {
    $pdo = $GLOBALS['pdo'];
    
    // Get counselor details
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
        WHERE id = ? AND role = 'counselor'
    ");
    $stmt->execute([$counselor_id]);
    $counselor = $stmt->fetch();
    
    if (!$counselor) {
        echo json_encode(['ok' => false, 'msg' => 'Counselor not found']);
        exit;
    }
    
    echo json_encode(['ok' => true, 'counselor' => $counselor]);
    
} catch (PDOException $e) {
    error_log("Error getting counselor details: " . $e->getMessage());
    echo json_encode(['ok' => false, 'msg' => 'Failed to load counselor details']);
}
