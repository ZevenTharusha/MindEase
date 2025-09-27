<?php
require_once '../config.php';
require_once '../utils/auth.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');

// Ensure user is logged in
auth_require();
$user_id = auth_user();
$user_role = auth_role();

// Initialize session variables for notification tracking
if (!isset($_SESSION['notification_state'])) {
    $_SESSION['notification_state'] = [
        'viewed_notifications' => [],
        'last_online_check' => [],
        'dismissed_notifications' => []
    ];
}

$response = [
    'ok' => true, 
    'notifications' => [],
    'count' => 0,
    'debug' => []
];

// Get the last check time from the request or use current time
$lastCheck = isset($_GET['last_check']) ? (int)$_GET['last_check'] : (time() - 30);
$currentTime = time();

$notifications = [];
$viewedNotifications = $_SESSION['notification_state']['viewed_notifications'];
$dismissedNotifications = $_SESSION['notification_state']['dismissed_notifications'];

// Add debug info
$response['debug']['request'] = [
    'user_id' => $user_id,
    'user_role' => $user_role,
    'last_check' => $lastCheck,
    'current_time' => $currentTime,
    'time_diff' => $currentTime - $lastCheck
];

try {
    $pdo = $GLOBALS['pdo'];
    
    // 1. Check for new messages received by the logged-in user
    $stmt = $pdo->prepare("
        SELECT m.id, u.username as sender_name, u.role as sender_role, m.created_at, m.message_text
        FROM messages m
        JOIN users u ON m.sender_id = u.id
        WHERE m.receiver_id = ? AND m.is_read = 0
        AND m.created_at > FROM_UNIXTIME(?)
        ORDER BY m.created_at DESC
        LIMIT 10
    ");
    $stmt->execute([$user_id, $lastCheck]);
    $newMessages = $stmt->fetchAll();
    
    if (!empty($newMessages)) {
        // Group messages by sender
        $messagesBySender = [];
        foreach ($newMessages as $message) {
            $sender = $message['sender_name'];
            $senderRole = $message['sender_role'];
            if (!isset($messagesBySender[$sender])) {
                $messagesBySender[$sender] = ['count' => 0, 'role' => $senderRole];
            }
            $messagesBySender[$sender]['count']++;
        }
        
        // Create notifications for each sender
        foreach ($messagesBySender as $sender => $data) {
            $count = $data['count'];
            $senderRole = $data['role'];
            $notificationKey = 'message_' . md5($sender . '_' . $lastCheck);
            
            // Only add if not dismissed
            if (!in_array($notificationKey, $dismissedNotifications)) {
                $isAI = (strtolower($sender) === 'ai_counselor' || strtolower($sender) === 'ai counselor');
                $displaySender = $isAI ? 'Mind Ease AI' : $sender;
                $roleText = $isAI ? '' : (($user_role === 'counselor') ? 'student ' : '');
                $notifications[] = [
                    'id' => $notificationKey,
                    'type' => 'new_message',
                    'title' => 'New Message' . ($count > 1 ? 's' : ''),
                    'message' => "You have " . $count . " new message" . ($count > 1 ? 's' : '') . " from {$roleText}{$displaySender}",
                    'count' => $count,
                    'sender' => $displaySender,
                    'sender_role' => $isAI ? 'ai' : $senderRole,
                    'action' => 'view_chat',
                    'persistent' => true,
                    'timestamp' => time()
                ];
            }
        }
    }
    
    // 2. For students: Check if they're trying to message offline counselors
    if ($user_role === 'student') {
        // Check if student sent a message to an offline counselor recently
        $stmt = $pdo->prepare("
            SELECT DISTINCT u.id, u.username, u.is_online, u.last_active,
                   m.created_at as last_message_time
            FROM users u
            INNER JOIN messages m ON m.receiver_id = u.id
            WHERE m.sender_id = ? 
            AND u.role = 'counselor'
            AND u.is_online = 0
            AND m.created_at > FROM_UNIXTIME(?)
            ORDER BY m.created_at DESC
        ");
        $stmt->execute([$user_id, $lastCheck]);
        $offlineCounselors = $stmt->fetchAll();
        
        foreach ($offlineCounselors as $counselor) {
            $notificationKey = 'offline_counselor_' . $counselor['id'] . '_' . strtotime($counselor['last_message_time']);
            
            // Only show if not dismissed
            if (!in_array($notificationKey, $dismissedNotifications)) {
                $notifications[] = [
                    'id' => $notificationKey,
                    'type' => 'counselor_offline',
                    'title' => 'Counselor Offline',
                    'message' => "{$counselor['username']} is currently offline. Would you like to chat with our AI counselor instead?",
                    'counselor_name' => $counselor['username'],
                    'action' => 'suggest_ai_chat',
                    'persistent' => true,
                    'timestamp' => time()
                ];
            }
        }
    }
    
    // 3. Check for users coming back online (for both students and counselors)
    $stmt = $pdo->prepare("
        SELECT DISTINCT u.id, u.username, u.role, u.is_online, u.last_active
        FROM users u
        INNER JOIN messages m ON (m.sender_id = u.id AND m.receiver_id = ?) 
                             OR (m.sender_id = ? AND m.receiver_id = u.id)
        WHERE u.id != ?
        AND u.is_online = 1
        AND u.last_active > FROM_UNIXTIME(?)
    ");
    $stmt->execute([$user_id, $user_id, $user_id, $lastCheck]);
    $onlineUsers = $stmt->fetchAll();
    
    foreach ($onlineUsers as $user) {
        $lastOnlineKey = 'last_online_' . $user['id'];
        $wasOffline = isset($_SESSION['notification_state']['last_online_check'][$lastOnlineKey]) && 
                     $_SESSION['notification_state']['last_online_check'][$lastOnlineKey] == 0;
        
        if ($wasOffline) {
            $notificationKey = 'user_online_' . $user['id'] . '_' . time();
            
            if (!in_array($notificationKey, $dismissedNotifications)) {
                $isAI = (strtolower($user['username']) === 'ai_counselor' || strtolower($user['username']) === 'ai counselor');
                $roleText = $isAI ? 'AI' : (($user['role'] === 'counselor') ? 'Counselor' : 'Student');
                $displayName = $isAI ? 'Mind Ease AI' : $user['username'];
                $notifications[] = [
                    'id' => $notificationKey,
                    'type' => 'user_online',
                    'title' => $roleText . ' Online',
                    'message' => "{$roleText} {$displayName} is now online",
                    'user_name' => $displayName,
                    'user_role' => $isAI ? 'ai' : $user['role'],
                    'action' => 'view_chat',
                    'persistent' => true,
                    'timestamp' => time()
                ];
            }
        }
        
        // Update the online status tracking
        $_SESSION['notification_state']['last_online_check'][$lastOnlineKey] = 1;
    }
    
    // Track offline users
    $stmt = $pdo->prepare("
        SELECT DISTINCT u.id, u.username, u.role, u.is_online
        FROM users u
        INNER JOIN messages m ON (m.sender_id = u.id AND m.receiver_id = ?) 
                             OR (m.sender_id = ? AND m.receiver_id = u.id)
        WHERE u.id != ?
        AND u.is_online = 0
    ");
    $stmt->execute([$user_id, $user_id, $user_id]);
    $offlineUsers = $stmt->fetchAll();
    
    foreach ($offlineUsers as $user) {
        $lastOnlineKey = 'last_online_' . $user['id'];
        $_SESSION['notification_state']['last_online_check'][$lastOnlineKey] = 0;
    }
    
    // Handle dismiss notification requests
    if (isset($_POST['dismiss_notification'])) {
        $notificationId = $_POST['dismiss_notification'];
        if (!in_array($notificationId, $_SESSION['notification_state']['dismissed_notifications'])) {
            $_SESSION['notification_state']['dismissed_notifications'][] = $notificationId;
        }
    }
    
    // Get total unread count
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM messages WHERE receiver_id = ? AND is_read = 0");
    $stmt->execute([$user_id]);
    $totalUnread = $stmt->fetch()['total'];
    
    // Update session state
    $_SESSION['notification_state']['viewed_notifications'] = $viewedNotifications;
    $_SESSION['last_notification_check'] = time();
    
    $response['notifications'] = $notifications;
    $response['count'] = $totalUnread;
    $response['last_check'] = $currentTime;
    
    echo json_encode($response);
    
} catch (PDOException $e) {
    error_log("Error checking notifications: " . $e->getMessage());
    echo json_encode(['ok' => false, 'msg' => 'Failed to check notifications']);
}
