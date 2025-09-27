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
$username = trim($_POST['username'] ?? '');
$age = (int)($_POST['age'] ?? 0);
$gender = $_POST['gender'] ?? '';
$password = $_POST['password'] ?? ''; // Optional for updates

// Validate inputs
if (empty($counselor_id) || empty($username) || $age < 18 || empty($gender)) {
    echo json_encode(['ok' => false, 'msg' => 'All fields are required and age must be 18+']);
    exit;
}

if (!in_array($gender, ['male', 'female'])) {
    echo json_encode(['ok' => false, 'msg' => 'Invalid gender selection']);
    exit;
}

if (strlen($username) < 3 || strlen($username) > 20) {
    echo json_encode(['ok' => false, 'msg' => 'Username must be 3-20 characters']);
    exit;
}

if (!empty($password) && strlen($password) < 6) {
    echo json_encode(['ok' => false, 'msg' => 'Password must be at least 6 characters']);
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
    
    // Check if username already exists (excluding current counselor)
    $checkUsernameStmt = $pdo->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
    $checkUsernameStmt->execute([$username, $counselor_id]);
    if ($checkUsernameStmt->fetch()) {
        echo json_encode(['ok' => false, 'msg' => 'Username already exists']);
        exit;
    }
    
    // Update counselor
    if (!empty($password)) {
        // Update with new password
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("
            UPDATE users 
            SET username = ?, age = ?, gender = ?, password_hash = ?
            WHERE id = ? AND role = 'counselor'
        ");
        $stmt->execute([$username, $age, $gender, $password_hash, $counselor_id]);
    } else {
        // Update without password
        $stmt = $pdo->prepare("
            UPDATE users 
            SET username = ?, age = ?, gender = ?
            WHERE id = ? AND role = 'counselor'
        ");
        $stmt->execute([$username, $age, $gender, $counselor_id]);
    }
    
    if ($stmt->rowCount() === 0) {
        echo json_encode(['ok' => false, 'msg' => 'No changes made']);
        exit;
    }
    
    echo json_encode(['ok' => true, 'msg' => 'Counselor updated successfully']);
    
} catch (PDOException $e) {
    error_log("Error updating counselor: " . $e->getMessage());
    echo json_encode(['ok' => false, 'msg' => 'Failed to update counselor']);
}
