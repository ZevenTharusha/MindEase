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
$age = (int)($_POST['age'] ?? 0);
$gender = $_POST['gender'] ?? '';
$role = $_POST['role'] ?? '';
$access_code = $_POST['access_code'] ?? '';
$email = trim($_POST['email'] ?? '');

// Validate required fields
if (empty($username) || empty($password) || $age <= 0 || empty($gender) || empty($role)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

// Validate username format
if (!preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username)) {
    echo json_encode(['success' => false, 'message' => 'Username must be 3-20 characters, letters, numbers, and underscores only']);
    exit;
}

// Validate password strength
if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters']);
    exit;
}

// Validate age
if ($age < 13 || $age > 120) {
    echo json_encode(['success' => false, 'message' => 'Age must be between 13 and 120']);
    exit;
}

// Validate gender
if (!in_array($gender, ['male', 'female'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid gender selection']);
    exit;
}

// Validate role
if (!in_array($role, ['student', 'counselor'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid role selection']);
    exit;
}

// Email rules: required for counselor, optional for student
if ($role === 'counselor') {
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'A valid email is required for counselors']);
        exit;
    }
} elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address']);
    exit;
}

// Check counselor access code if registering as counselor
if ($role === 'counselor') {
    $env = $GLOBALS['env'];
    if ($access_code !== $env['COUNSELOR_ACCESS_CODE']) {
        echo json_encode(['success' => false, 'message' => 'Invalid counselor access code']);
        exit;
    }
}

try {
    // Get PDO connection from globals
    $pdo = $GLOBALS['pdo'];
    
    // Check if username already exists
    $checkStmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $checkStmt->execute([$username]);
    if ($checkStmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Username already exists']);
        exit;
    }

    // If email provided, ensure uniqueness (when column exists)
    if ($email !== '') {
        try {
            $checkEmail = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $checkEmail->execute([$email]);
            if ($checkEmail->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Email already in use']);
                exit;
            }
        } catch (Throwable $e) {
            // If email column doesn't exist, ignore uniqueness check gracefully
        }
    }
    
    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert new user (try with email first, then fallback without email if column not present)
    $inserted = false;
    try {
        if ($email !== '') {
            $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, age, gender, role, email) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$username, $password_hash, $age, $gender, $role, $email]);
            $inserted = true;
        }
    } catch (Throwable $e) {
        // Likely column not found; will fallback below
    }
    if (!$inserted) {
        $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, age, gender, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$username, $password_hash, $age, $gender, $role]);
    }

    // Don't auto-login after signup - user should login manually
    $uid = (int)$pdo->lastInsertId();

    // Redirect to login page after successful signup
    $base = rtrim(dirname(dirname(dirname($_SERVER['SCRIPT_NAME']))), '/');
    $redirect = $base . '/login.php';
    echo json_encode(['success' => true, 'message' => 'Account created successfully! Please log in with your credentials.', 'redirect' => $redirect]);
} catch (PDOException $e) {
    error_log("Signup error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Signup failed. Please try again.']);
}
