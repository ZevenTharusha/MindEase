<?php
require_once __DIR__.'/php/config.php';
require_once __DIR__.'/php/utils/auth.php';

header('Content-Type: application/json');

// Ensure user is logged in and is a student
auth_require();
$user_id = auth_user();
$role = auth_role();

echo json_encode([
    'user_id' => $user_id,
    'role' => $role,
    'debug' => 'Starting debug...'
]);

try {
    $pdo = $GLOBALS['pdo'];
    
    // Check if we have any counselors
    $stmt = $pdo->prepare("SELECT id, username, role, is_online FROM users WHERE role = 'counselor'");
    $stmt->execute();
    $counselors = $stmt->fetchAll();
    
    echo "\nCounselors found: " . json_encode($counselors);
    
    // Check AI messages
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as count
        FROM messages 
        WHERE (sender_id = 'ai' AND receiver_id = ?) OR (sender_id = ? AND receiver_id = 'ai')
    ");
    $stmt->execute([$user_id, $user_id]);
    $aiMessages = $stmt->fetch();
    
    echo "\nAI messages count: " . json_encode($aiMessages);
    
    // Test the actual chat list query
    $chats = [];
    
    // Get AI chat info
    $stmt = $pdo->prepare("
        SELECT 
            (SELECT COUNT(*) FROM messages m2 
             WHERE m2.sender_id = 'ai' 
             AND m2.receiver_id = ? 
             AND m2.is_read = 0) as unread_count,
            (SELECT m3.message_text 
             FROM messages m3 
             WHERE (m3.sender_id = 'ai' AND m3.receiver_id = ?) 
                OR (m3.sender_id = ? AND m3.receiver_id = 'ai')
             ORDER BY m3.created_at DESC 
             LIMIT 1) as last_message
    ");
    $stmt->execute([$user_id, $user_id, $user_id]);
    $aiChat = $stmt->fetch();
    
    echo "\nAI chat data: " . json_encode($aiChat);
    
    // Add AI counselor
    $chats[] = [
        'id' => 'ai',
        'username' => 'AI Counselor',
        'is_online' => 1,
        'last_active' => date('Y-m-d H:i:s'),
        'age' => null,
        'gender' => null,
        'unread_count' => $aiChat['unread_count'] ?? 0,
        'last_message' => $aiChat['last_message'] ?? 'Always online to help you',
        'last_message_time' => date('Y-m-d H:i:s')
    ];
    
    // Get human counselors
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
            (SELECT m3.created_at 
             FROM messages m3 
             WHERE (m3.sender_id = u.id AND m3.receiver_id = ?) 
                OR (m3.sender_id = ? AND m3.receiver_id = u.id)
             ORDER BY m3.created_at DESC 
             LIMIT 1) as last_message_time
        FROM users u 
        WHERE u.role = 'counselor'
        ORDER BY u.is_online DESC, u.last_active DESC
    ");
    $stmt->execute([$user_id, $user_id, $user_id, $user_id, $user_id]);
    $counselors = $stmt->fetchAll();
    
    echo "\nCounselor query result: " . json_encode($counselors);
    
    // Add human counselors to the list
    foreach ($counselors as $counselor) {
        $chats[] = [
            'id' => $counselor['id'],
            'username' => $counselor['username'],
            'is_online' => $counselor['is_online'],
            'last_active' => $counselor['last_active'],
            'age' => $counselor['age'],
            'gender' => $counselor['gender'],
            'unread_count' => $counselor['unread_count'] ?? 0,
            'last_message' => $counselor['last_message'] ?? 'No messages yet',
            'last_message_time' => $counselor['last_message_time'] ?? null
        ];
    }
    
    echo "\nFinal chats array: " . json_encode($chats);
    
} catch (PDOException $e) {
    echo "\nError: " . $e->getMessage();
}
?>
