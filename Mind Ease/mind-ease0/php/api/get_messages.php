<?php
require_once '../config.php';
require_once '../utils/auth.php';
require_once '../utils/encryption.php';

header('Content-Type: application/json');

// Ensure user is logged in
auth_require();
$user_id = auth_user();

$chat_id = $_GET['chat_id'] ?? '';

if (empty($chat_id)) {
    echo json_encode(['ok' => false, 'msg' => 'Chat ID required']);
    exit;
}

try {
    $pdo = $GLOBALS['pdo'];
    
    // Resolve AI user ID if legacy 'ai' is passed
    if ($chat_id === 'ai') {
        $aiUserStmt = $pdo->prepare("SELECT id, username FROM users WHERE username = 'ai_counselor' LIMIT 1");
        $aiUserStmt->execute();
        $aiUser = $aiUserStmt->fetch();
        if (!$aiUser) {
            echo json_encode(['ok' => false, 'msg' => 'AI user not found']);
            exit;
        }
        $chat_id = (string)$aiUser['id'];
    }

    {
        // Handle counselor chat
        $counselor_id = (int)$chat_id;
        
        // Verify the counselor exists and get their info (allow human counselor or AI role)
        $counselorStmt = $pdo->prepare("SELECT username, role FROM users WHERE id = ? AND role IN ('counselor','ai')");
        $counselorStmt->execute([$counselor_id]);
        $counselor = $counselorStmt->fetch();
        
        if (!$counselor) {
            echo json_encode(['ok' => false, 'msg' => 'Counselor not found']);
            exit;
        }
        
        // Get messages; if AI counselor, also merge legacy messages where AI used id 0
        if ($counselor['username'] === 'ai_counselor') {
            $stmt = $pdo->prepare("
                SELECT id, sender_id, receiver_id, message_text, created_at, is_encrypted
                FROM messages
                WHERE (sender_id = ? AND receiver_id = ?)
                   OR (sender_id = ? AND receiver_id = ?)
                UNION ALL
                SELECT id, sender_id, receiver_id, message_text, created_at, is_encrypted
                FROM messages
                WHERE (sender_id = ? AND receiver_id = 0)
                   OR (sender_id = 0 AND receiver_id = ?)
                ORDER BY created_at ASC
            ");
            $stmt->execute([$user_id, $counselor_id, $counselor_id, $user_id, $user_id, $user_id]);
            $messages = $stmt->fetchAll();
        } else {
            $stmt = $pdo->prepare("
                SELECT 
                    id,
                    sender_id,
                    receiver_id,
                    message_text,
                    created_at,
                    is_encrypted
                FROM messages 
                WHERE (sender_id = ? AND receiver_id = ?) 
                   OR (sender_id = ? AND receiver_id = ?)
                ORDER BY created_at ASC
            ");
            $stmt->execute([$user_id, $counselor_id, $counselor_id, $user_id]);
            $messages = $stmt->fetchAll();
        }
        
        // Decrypt messages if they are encrypted
        foreach ($messages as &$message) {
            if (isset($message['is_encrypted']) && $message['is_encrypted']) {
                try {
                    $message['message_text'] = MessageEncryption::decryptMessage($message['message_text']);
                } catch (Exception $e) {
                    // If decryption fails, log error and show placeholder
                    error_log('Message decryption failed for message ID ' . $message['id'] . ': ' . $e->getMessage());
                    $message['message_text'] = '[Message could not be decrypted]';
                }
            }
        }
        
        // Mark messages as read (also cover legacy AI messages)
        if ($counselor['username'] === 'ai_counselor') {
            // New AI user id
            $update1 = $pdo->prepare("UPDATE messages SET is_read = 1 WHERE sender_id = ? AND receiver_id = ? AND is_read = 0");
            $update1->execute([$counselor_id, $user_id]);
            // Legacy AI rows
            $update2 = $pdo->prepare("UPDATE messages SET is_read = 1 WHERE sender_id = 0 AND receiver_id = ? AND is_read = 0");
            $update2->execute([$user_id]);
        } else {
            $updateStmt = $pdo->prepare("
                UPDATE messages 
                SET is_read = 1 
                WHERE sender_id = ? AND receiver_id = ? AND is_read = 0
            ");
            $updateStmt->execute([$counselor_id, $user_id]);
        }
        
        // Map AI display name
        $displayName = ($counselor['username'] === 'ai_counselor') ? 'Mind Ease AI' : $counselor['username'];
        
        echo json_encode([
            'ok' => true, 
            'messages' => $messages,
            'counselor_name' => $displayName
        ]);
    }
    
} catch (PDOException $e) {
    error_log("Error getting messages: " . $e->getMessage());
    echo json_encode(['ok' => false, 'msg' => 'Failed to load messages']);
}
