<?php
require_once '../config.php';
require_once '../utils/auth.php';
require_once '../utils/encryption.php';
require_once '../utils/email.php';
require_once '../utils/email_templates.php';

header('Content-Type: application/json');

// Ensure user is logged in
auth_require();
$senderId = (int)auth_user();

$to = isset($_POST['to']) ? $_POST['to'] : '';
$type = $_POST['type'] ?? 'text';
$text = trim($_POST['text'] ?? '');

// Handle AI chat
if ($to === 'ai') {
    if (empty($text)) {
        echo json_encode(['ok' => false, 'msg' => 'Message is required']);
        exit;
    }
    
    // Forward to AI chat handler
    $input = json_encode(['message' => $text]);
    
    // Temporarily store input for AI handler
    $_POST['ai_message'] = $text;
    
    // Include AI chat handler
    include 'ai_chat.php';
    exit;
}

// Convert to int for regular users
$to = (int)$to;

if (!$to || ($type === 'text' && $text === '')) {
  echo json_encode(['ok' => false, 'msg' => 'Invalid request']);
  exit;
}

try {
  $pdo = $GLOBALS['pdo'];

  // If the receiver is the AI user (ai_counselor), route to AI handler
  try {
    $check = $pdo->prepare("SELECT username FROM users WHERE id = ? LIMIT 1");
    $check->execute([$to]);
    $row = $check->fetch();
    if ($row && $row['username'] === 'ai_counselor') {
      if (empty($text)) {
        echo json_encode(['ok' => false, 'msg' => 'Message is required']);
        exit;
      }
      $_POST['ai_message'] = $text;
      include 'ai_chat.php';
      return; // Ensure no further execution
    }
  } catch (Throwable $inner) {
    // If user lookup fails, proceed with normal flow; main try/catch will handle DB errors
  }

  if ($type === 'text') {
    // Encrypt the message before storing
    $encryptedText = MessageEncryption::encryptMessage($text);
    
    // Insert using actual schema: message_text/message_type
    $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, message_text, message_type, is_encrypted) VALUES (?, ?, ?, 'text', 1)");
    $stmt->execute([$senderId, $to, $encryptedText]);
  } else {
    // Fallback: unsupported type via this endpoint
    echo json_encode(['ok'=>false, 'msg'=>'Unsupported type']);
    exit;
  }

  // Update last active
  $upd = $pdo->prepare("UPDATE users SET last_active = NOW() WHERE id = ?");
  $upd->execute([$senderId]);

  // Notify counselor by email if they are offline (non-blocking best-effort)
  try {
    // Skip if receiver is AI
    $uStmt = $pdo->prepare("SELECT id, username, role, email, is_online, last_active FROM users WHERE id = ? LIMIT 1");
    $uStmt->execute([$to]);
    $receiver = $uStmt->fetch();

    if ($receiver && ($receiver['role'] ?? '') === 'counselor') {
      $email = trim($receiver['email'] ?? '');
      $isOnline = (int)($receiver['is_online'] ?? 0) === 1;

      // Determine offline using same 2-minute grace as check_user_online.php
      $considerOffline = !$isOnline;
      if ($considerOffline && !empty($receiver['last_active'])) {
        $lastActive = new DateTime($receiver['last_active']);
        $diff = (new DateTime())->diff($lastActive);
        $minutesOffline = ($diff->days * 24 * 60) + ($diff->h * 60) + $diff->i;
        // If less than 2 minutes, treat as online
        if ($minutesOffline < 2) {
          $considerOffline = false;
        }
      }

      if ($considerOffline && $email !== '') {
        // Get sender display name
        $sStmt = $pdo->prepare("SELECT username FROM users WHERE id = ? LIMIT 1");
        $sStmt->execute([$senderId]);
        $sender = $sStmt->fetch();
        $senderName = $sender['username'] ?? 'A student';

        $appName = $GLOBALS['env']['APP_NAME'] ?? 'Mind Ease';
        $appUrl  = $GLOBALS['env']['APP_URL'] ?? '';
        $subject = sprintf('%s: New Message from Student', $appName);
        $dashboardUrl = $appUrl ? rtrim($appUrl, '/').'/counselor.php' : '';
        $counselorName = $receiver['username'] ?? 'Counselor';
        $body = me_counselor_new_message_email($appName, $counselorName, $senderName, $dashboardUrl);

        // Best-effort; ignore result to avoid affecting core flow
        me_send_mail($email, $subject, $body);
      }
    }
  } catch (Throwable $mailErr) {
    error_log('offline_notify error: ' . $mailErr->getMessage());
  }

  echo json_encode(['ok' => true]);
} catch (Throwable $e) {
  error_log('send_message error: '.$e->getMessage());
  echo json_encode(['ok' => false, 'msg' => 'server_error']);
}
