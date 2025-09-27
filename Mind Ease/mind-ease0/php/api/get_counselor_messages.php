<?php
require_once '../config.php';
require_once '../utils/auth.php';
require_once '../utils/encryption.php';

header('Content-Type: application/json');

// Ensure user is logged in and is a counselor
auth_require();
if (auth_role() !== 'counselor') {
    echo json_encode(['ok' => false, 'msg' => 'Access denied']);
    exit;
}

$counselor_id = auth_user();
$student_id = $_GET['chat_id'] ?? '';

if (empty($student_id)) {
    echo json_encode(['ok' => false, 'msg' => 'Student ID required']);
    exit;
}

try {
    $pdo = $GLOBALS['pdo'];
    
    // Get student info
    $studentStmt = $pdo->prepare("SELECT username, age, gender FROM users WHERE id = ? AND role = 'student'");
    $studentStmt->execute([$student_id]);
    $student = $studentStmt->fetch();
    
    if (!$student) {
        echo json_encode(['ok' => false, 'msg' => 'Student not found']);
        exit;
    }
    
    // Get messages between counselor and student
    $stmt = $pdo->prepare("
        SELECT 
            m.id,
            m.sender_id,
            m.receiver_id,
            m.message_text,
            m.created_at,
            m.is_read,
            m.is_encrypted
        FROM messages m
        WHERE (m.sender_id = ? AND m.receiver_id = ?) 
           OR (m.sender_id = ? AND m.receiver_id = ?)
        ORDER BY m.created_at ASC
    ");
    
    $stmt->execute([$counselor_id, $student_id, $student_id, $counselor_id]);
    $messages = $stmt->fetchAll();
    
    // Decrypt messages if encrypted
    foreach ($messages as &$message) {
        if (isset($message['is_encrypted']) && $message['is_encrypted']) {
            try {
                $message['message_text'] = MessageEncryption::decryptMessage($message['message_text']);
            } catch (Exception $e) {
                error_log('Message decryption failed for message ID ' . $message['id'] . ': ' . $e->getMessage());
                $message['message_text'] = '[Message could not be decrypted]';
            }
        }
    }
    
    // Mark messages as read
    $updateStmt = $pdo->prepare("
        UPDATE messages 
        SET is_read = 1 
        WHERE sender_id = ? AND receiver_id = ? AND is_read = 0
    ");
    $updateStmt->execute([$student_id, $counselor_id]);
    
    echo json_encode([
        'ok' => true, 
        'messages' => $messages,
        'student_name' => $student['username'],
        'student_age' => $student['age'],
        'student_gender' => $student['gender']
    ]);
    
} catch (PDOException $e) {
    error_log("Error getting counselor messages: " . $e->getMessage());
    echo json_encode(['ok' => false, 'msg' => 'Failed to load messages']);
}
