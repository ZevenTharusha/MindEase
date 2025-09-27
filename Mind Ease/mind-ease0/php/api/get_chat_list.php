<?php
require_once '../config.php';
require_once '../utils/auth.php';
require_once '../utils/encryption.php';

header('Content-Type: application/json');

// Ensure user is logged in
auth_require();
$user_role = auth_role();
$user_id = auth_user();

// Only students and counselors can access this endpoint
if (!in_array($user_role, ['student', 'counselor'])) {
    echo json_encode(['ok' => false, 'msg' => 'Access denied']);
    exit;
}

$user_id = auth_user();

try {
    $pdo = $GLOBALS['pdo'];
    // Ensure AI user exists so it can appear in the counselor list
    $aiUserId = getOrCreateAIUser($pdo);
    
    // Get ALL available counselors (including AI and human counselors)
    $chats = [];
    
    // Get chat participants based on user role
    if ($user_role === 'student') {
        // For students, show all counselors
        $stmt = $pdo->prepare("
            SELECT 
                u.id,
                u.username,
                u.role,
                u.is_online,
                u.last_active,
                u.age,
                u.gender,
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
                 LIMIT 1) as last_message_encrypted,
                (SELECT m3.created_at 
                 FROM messages m3 
                 WHERE (m3.sender_id = u.id AND m3.receiver_id = ?) 
                    OR (m3.sender_id = ? AND m3.receiver_id = u.id)
                 ORDER BY m3.created_at DESC 
                 LIMIT 1) as last_message_time
            FROM users u 
            WHERE u.role IN ('counselor','ai')
            ORDER BY u.is_online DESC, u.last_active DESC
        ");
        $stmt->execute([$user_id, $user_id, $user_id, $user_id, $user_id, $user_id, $user_id]);
    } else {
        // For counselors, show all students they've chatted with
        $stmt = $pdo->prepare("
            SELECT 
                u.id,
                u.username,
                u.is_online,
                u.last_active,
                u.age,
                u.gender,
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
                 LIMIT 1) as last_message_encrypted,
                (SELECT m3.created_at 
                 FROM messages m3 
                 WHERE (m3.sender_id = u.id AND m3.receiver_id = ?) 
                    OR (m3.sender_id = ? AND m3.receiver_id = u.id)
                 ORDER BY m3.created_at DESC 
                 LIMIT 1) as last_message_time
            FROM users u 
            WHERE u.id IN (
                SELECT DISTINCT 
                    CASE 
                        WHEN sender_id = ? THEN receiver_id 
                        ELSE sender_id 
                    END as chat_partner
                FROM messages 
                WHERE ? IN (sender_id, receiver_id)
                AND (sender_id = ? OR receiver_id = ?)
            )
            AND u.role = 'student'
            ORDER BY u.is_online DESC, u.last_active DESC
        ");
        $stmt->execute([$user_id, $user_id, $user_id, $user_id, $user_id, $user_id, $user_id, $user_id, $user_id, $user_id, $user_id]);
    }
    
    $participants = $stmt->fetchAll();
    
    // Add participants to the list (rename AI and force online display)
    foreach ($participants as $participant) {
        // Skip any legacy/duplicate AI users that are not the canonical username
        if (($participant['role'] ?? null) === 'ai' && $participant['username'] !== 'ai_counselor') {
            continue;
        }

        $displayName = ($participant['username'] === 'ai_counselor') ? 'Mind Ease AI' : $participant['username'];
        $isOnline = ($participant['username'] === 'ai_counselor') ? 1 : $participant['is_online'];
        
        // Decrypt last message if encrypted
        $lastMessage = $participant['last_message'] ?? 'No messages yet';
        if (!empty($lastMessage) && $lastMessage !== 'No messages yet' && 
            isset($participant['last_message_encrypted']) && $participant['last_message_encrypted']) {
            try {
                $lastMessage = MessageEncryption::decryptMessage($lastMessage);
            } catch (Exception $e) {
                error_log('Failed to decrypt last message in chat list: ' . $e->getMessage());
                $lastMessage = '[Message could not be decrypted]';
            }
        }
        
        $chats[] = [
            'id' => $participant['id'],
            'username' => $displayName,
            'role' => $participant['role'] ?? null,
            'is_online' => $isOnline,
            'last_active' => $participant['last_active'],
            'age' => $participant['age'],
            'gender' => $participant['gender'],
            'unread_count' => $participant['unread_count'] ?? 0,
            'last_message' => $lastMessage,
            'last_message_time' => $participant['last_message_time'] ?? null
        ];
    }
    
    echo json_encode(['ok' => true, 'chats' => $chats]);
    
} catch (PDOException $e) {
    error_log("Error getting chat list: " . $e->getMessage());
    echo json_encode(['ok' => false, 'msg' => 'Failed to load chat list']);
}

// Resolve or create AI user
function getOrCreateAIUser(PDO $pdo) {
    // 1) Try canonical username
    $check = $pdo->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
    $check->execute(['ai_counselor']);
    $row = $check->fetch();
    if ($row && isset($row['id'])) {
        return (int)$row['id'];
    }

    // 2) Try legacy username 'AI Counselor' and normalize username to canonical + set role 'ai'
    $check = $pdo->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
    $check->execute(['AI Counselor']);
    $row = $check->fetch();
    if ($row && isset($row['id'])) {
        $upd = $pdo->prepare("UPDATE users SET username = ?, role = 'ai' WHERE id = ?");
        $upd->execute(['ai_counselor', (int)$row['id']]);
        return (int)$row['id'];
    }

    // 3) Create fresh AI user with role 'ai'
    $pwd = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
    // Insert with required NOT NULL fields: age, gender
    $ins = $pdo->prepare("INSERT INTO users (username, password_hash, age, gender, role, is_online, last_active, created_at) VALUES (?, ?, ?, ?, 'ai', 1, NOW(), NOW())");
    $ins->execute(['ai_counselor', $pwd, 35, 'female']);
    return (int)$pdo->lastInsertId();
}
