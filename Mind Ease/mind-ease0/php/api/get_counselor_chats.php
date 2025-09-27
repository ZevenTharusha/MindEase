<?php
require_once '../config.php';
require_once '../utils/auth.php';
require_once '../utils/status.php';
require_once '../utils/encryption.php';

header('Content-Type: application/json');

// Ensure user is logged in and is a counselor
auth_require();
if (auth_role() !== 'counselor') {
    echo json_encode(['ok' => false, 'msg' => 'Access denied']);
    exit;
}

$counselor_id = auth_user();

try {
    $pdo = $GLOBALS['pdo'];
    
    // Get students who have messaged this counselor
    $stmt = $pdo->prepare("
        SELECT DISTINCT 
            u.id,
            u.username,
            u.age,
            u.gender,
            u.is_online,
            u.last_active,
            (SELECT COUNT(*) FROM messages m2 
             WHERE m2.sender_id = u.id 
             AND m2.receiver_id = ? 
             AND m2.is_read = 0) as unread_count,
            (SELECT m3.message_text 
             FROM messages m3 
             WHERE (m3.sender_id = u.id AND m3.receiver_id = ?) 
                OR (m3.sender_id = ? AND m3.receiver_id = u.id)
             ORDER BY m3.created_at DESC 
             LIMIT 1) as last_message,
            (SELECT m3.is_encrypted 
             FROM messages m3 
             WHERE (m3.sender_id = u.id AND m3.receiver_id = ?) 
                OR (m3.sender_id = ? AND m3.receiver_id = u.id)
             ORDER BY m3.created_at DESC 
             LIMIT 1) as last_message_encrypted
        FROM users u
        INNER JOIN messages m ON (m.sender_id = u.id AND m.receiver_id = ?) 
                             OR (m.sender_id = ? AND m.receiver_id = u.id)
        WHERE u.role = 'student'
        ORDER BY m.created_at DESC
    ");
    
    $stmt->execute([$counselor_id, $counselor_id, $counselor_id, $counselor_id, $counselor_id, $counselor_id, $counselor_id]);
    $chats = $stmt->fetchAll();
    
    // Update online status and decrypt messages
    foreach ($chats as &$chat) {
        $chat['is_online'] = student_is_online((int)$chat['id']) ? 1 : 0;
        
        // Decrypt last message if encrypted
        $lastMessage = $chat['last_message'] ?? 'No messages yet';
        if (!empty($lastMessage) && $lastMessage !== 'No messages yet' && 
            isset($chat['last_message_encrypted']) && $chat['last_message_encrypted']) {
            try {
                $lastMessage = MessageEncryption::decryptMessage($lastMessage);
            } catch (Exception $e) {
                error_log('Failed to decrypt last message in counselor chat list: ' . $e->getMessage());
                $lastMessage = '[Message could not be decrypted]';
            }
        }
        $chat['last_message'] = $lastMessage;
    }
    
    echo json_encode(['ok' => true, 'chats' => $chats]);
    
} catch (PDOException $e) {
    error_log("Error getting counselor chats: " . $e->getMessage());
    echo json_encode(['ok' => false, 'msg' => 'Failed to load chat list']);
}
