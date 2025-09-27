<?php
require_once __DIR__.'/../config.php';
require_once __DIR__.'/../utils/encryption.php';
if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json; charset=utf-8');

$me = (int)($_SESSION['uid'] ?? 0);
$other = isset($_GET['with']) ? (int)$_GET['with'] : 0;
$before = isset($_GET['before']) ? (int)$_GET['before'] : PHP_INT_MAX;
$limit = 20;

try {
  $pdo = $GLOBALS['pdo'];
  
  // Try new schema first (message_text, is_encrypted)
  $stmt = $pdo->prepare("SELECT id,sender_id,receiver_id,message_type,message_text,is_encrypted,created_at FROM messages WHERE ((sender_id=? AND receiver_id=?) OR (sender_id=? AND receiver_id=?)) AND id < ? ORDER BY id DESC LIMIT ?");
  $stmt->execute([$me, $other, $other, $me, $before, $limit]);
  $rows = $stmt->fetchAll();
  
  if (empty($rows)) {
    // Fallback to old schema (cipher_text, iv) if new schema returns no results
    $stmt = $pdo->prepare("SELECT id,sender_id,receiver_id,msg_type,cipher_text,iv,mime,file_path,created_at FROM messages WHERE ((sender_id=? AND receiver_id=?) OR (sender_id=? AND receiver_id=?)) AND id < ? ORDER BY id DESC LIMIT ?");
    $stmt->execute([$me, $other, $other, $me, $before, $limit]);
    $rows = $stmt->fetchAll();
    
    $out = [];
    foreach ($rows as $row) {
      $row['text'] = me_dec($row['cipher_text'], $row['iv']);
      unset($row['cipher_text'], $row['iv']);
      $out[] = $row;
    }
  } else {
    // Process new schema with encryption support
    $out = [];
    foreach ($rows as $row) {
      if (isset($row['is_encrypted']) && $row['is_encrypted']) {
        try {
          $row['text'] = MessageEncryption::decryptMessage($row['message_text']);
        } catch (Exception $e) {
          error_log('Message decryption failed for message ID ' . $row['id'] . ': ' . $e->getMessage());
          $row['text'] = '[Message could not be decrypted]';
        }
      } else {
        $row['text'] = $row['message_text'];
      }
      
      // Map message_type to msg_type for compatibility
      if (isset($row['message_type'])) {
        $row['msg_type'] = $row['message_type'];
      }
      
      unset($row['message_text'], $row['is_encrypted'], $row['message_type']);
      $out[] = $row;
    }
  }
  
  echo json_encode(['ok'=>true,'items'=>array_reverse($out)]);
} catch (Throwable $e) {
  error_log('fetch_messages error: '.$e->getMessage());
  http_response_code(500);
  echo json_encode(['ok'=>false]);
}
