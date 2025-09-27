<?php
require_once '../config.php';
require_once '../utils/auth.php';

header('Content-Type: application/json');

// Ensure user is logged in
auth_require();
// Admin removed — deny access to this endpoint
http_response_code(403);
echo json_encode(['ok' => false, 'msg' => 'Endpoint disabled']);
exit;

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$age = (int)($_POST['age'] ?? 0);
$gender = $_POST['gender'] ?? '';

// Validate inputs
if (empty($username) || empty($password) || $age < 18 || empty($gender)) {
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

if (strlen($password) < 6) {
    echo json_encode(['ok' => false, 'msg' => 'Password must be at least 6 characters']);
    exit;
}

try {
    $pdo = $GLOBALS['pdo'];
    
    // Check if username already exists
    $checkStmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $checkStmt->execute([$username]);
    if ($checkStmt->fetch()) {
        echo json_encode(['ok' => false, 'msg' => 'Username already exists']);
        exit;
    }
    
    // Hash password and insert new counselor
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("
        INSERT INTO users (username, password_hash, age, gender, role)
        VALUES (?, ?, ?, ?, 'counselor')
    ");
    $stmt->execute([$username, $password_hash, $age, $gender]);
    
    $counselor_id = $pdo->lastInsertId();
    
    echo json_encode([
        'ok' => true, 
        'msg' => 'Counselor added successfully',
        'counselor_id' => $counselor_id
    ]);
    
} catch (PDOException $e) {
    error_log("Error adding counselor: " . $e->getMessage());
    echo json_encode(['ok' => false, 'msg' => 'Failed to add counselor']);
}
