<?php
require_once '../config.php';
require_once '../utils/auth.php';

header('Content-Type: application/json');

// Ensure user is logged in
auth_require();
// Admin removed — endpoint disabled
http_response_code(403);
echo json_encode(['ok' => false, 'msg' => 'Endpoint disabled']);
exit;

$counselor_id = $_POST['id'] ?? '';

if (empty($counselor_id)) {
    echo json_encode(['ok' => false, 'msg' => 'Counselor ID required']);
    exit;
}

try {
    $pdo = $GLOBALS['pdo'];
    
    // Check if counselor exists
    $checkStmt = $pdo->prepare("SELECT id FROM users WHERE id = ? AND role = 'counselor'");
    $checkStmt->execute([$counselor_id]);
    if (!$checkStmt->fetch()) {
        echo json_encode(['ok' => false, 'msg' => 'Counselor not found']);
        exit;
    }
    
    // Delete counselor (this will also delete related messages due to CASCADE)
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'counselor'");
    $stmt->execute([$counselor_id]);
    
    if ($stmt->rowCount() === 0) {
        echo json_encode(['ok' => false, 'msg' => 'Failed to delete counselor']);
        exit;
    }
    
    echo json_encode(['ok' => true, 'msg' => 'Counselor deleted successfully']);
    
} catch (PDOException $e) {
    error_log("Error deleting counselor: " . $e->getMessage());
    echo json_encode(['ok' => false, 'msg' => 'Failed to delete counselor']);
}
