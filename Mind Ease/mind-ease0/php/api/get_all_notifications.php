<?php
require_once __DIR__.'/../config.php';
require_once __DIR__.'/../utils/auth.php';

header('Content-Type: application/json');

try {
    auth_require();
    $user_id = auth_user();
    $role = auth_role();
    
    $pdo = $GLOBALS['pdo'];
    
    // Get notifications based on user role
    if ($role === 'student') {
        // Get notifications for students (messages from counselors and AI)
        $stmt = $pdo->prepare("
            SELECT DISTINCT
                m.id,
                m.created_at,
                CASE 
                    WHEN m.sender_id = 'ai' THEN 'AI Counselor'
                    ELSE u.username
                END as sender_name,
                CASE 
                    WHEN m.sender_id = 'ai' THEN 'New AI message'
                    ELSE 'New message'
                END as message,
                'message' as type,
                m.sender_id as chat_id
            FROM messages m
            LEFT JOIN users u ON u.id = m.sender_id AND m.sender_id != 'ai'
            WHERE m.receiver_id = ? 
            AND m.is_read = 0
            AND (u.role = 'counselor' OR m.sender_id = 'ai')
            ORDER BY m.created_at DESC
            LIMIT 50
        ");
        $stmt->execute([$user_id]);
    } else {
        // Get notifications for counselors (messages from students)
        $stmt = $pdo->prepare("
            SELECT DISTINCT
                m.id,
                m.created_at,
                u.username as sender_name,
                'New message' as message,
                'message' as type,
                m.sender_id as chat_id
            FROM messages m
            JOIN users u ON u.id = m.sender_id
            WHERE m.receiver_id = ? 
            AND m.is_read = 0
            AND u.role = 'student'
            ORDER BY m.created_at DESC
            LIMIT 50
        ");
        $stmt->execute([$user_id]);
    }
    
    $notifications = $stmt->fetchAll();
    
    echo json_encode([
        'ok' => true,
        'notifications' => $notifications
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'ok' => false,
        'msg' => 'Error loading notifications: ' . $e->getMessage()
    ]);
}