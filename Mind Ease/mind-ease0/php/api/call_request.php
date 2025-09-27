<?php
require_once __DIR__.'/../config.php';
require_once __DIR__.'/../utils/email.php';
if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json; charset=utf-8');

$student = (int)($_SESSION['uid'] ?? 0);
$counselor = (int)($_POST['counselor_id'] ?? 0);
$note = trim($_POST['note'] ?? '');
if (!$student || !$counselor) { http_response_code(400); echo json_encode(['ok'=>false]); exit; }

try {
  $pdo = $GLOBALS['pdo'];
  $st = $pdo->prepare("INSERT INTO call_requests (student_id, counselor_id, note) VALUES (?, ?, ?)");
  $st->execute([$student, $counselor, $note]);

  $stuStmt = $pdo->prepare("SELECT name,email FROM users WHERE id = ?");
  $stuStmt->execute([$student]);
  $stu = $stuStmt->fetch();
  $coStmt = $pdo->prepare("SELECT name,email FROM users WHERE id = ?");
  $coStmt->execute([$counselor]);
  $co = $coStmt->fetch();
  if ($co && !empty($co['email'])) {
    $studentName = $stu['name'] ?? 'Student';
    me_send_mail($co['email'], 'Missed Call Alert', '<p>Student ('.htmlspecialchars($studentName).') tried to call you. Please contact them soon.</p>');
  }

  echo json_encode(['ok'=>true]);
} catch (Throwable $e) {
  error_log('call_request error: '.$e->getMessage());
  http_response_code(500);
  echo json_encode(['ok'=>false]);
}
