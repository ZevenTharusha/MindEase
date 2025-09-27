<?php
require_once '../config.php';
require_once '../utils/auth.php';

header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');

// Ensure user is logged in
auth_require();
$user_id = auth_user();

// Handle POST request to dismiss notification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $notificationId = $input['notification_id'] ?? $_POST['dismiss_notification'] ?? null;
    
    if ($notificationId) {
        // Initialize session variables if not set
        if (!isset($_SESSION['notification_state'])) {
            $_SESSION['notification_state'] = [
                'viewed_notifications' => [],
                'last_online_check' => [],
                'dismissed_notifications' => []
            ];
        }
        
        // Add to dismissed notifications if not already there
        if (!in_array($notificationId, $_SESSION['notification_state']['dismissed_notifications'])) {
            $_SESSION['notification_state']['dismissed_notifications'][] = $notificationId;
        }
        
        echo json_encode(['ok' => true, 'message' => 'Notification dismissed']);
    } else {
        echo json_encode(['ok' => false, 'message' => 'No notification ID provided']);
    }
} else {
    echo json_encode(['ok' => false, 'message' => 'Invalid request method']);
}
?>
