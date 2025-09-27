<?php
require_once __DIR__.'/../config.php';
header('Content-Type: application/json; charset=utf-8');

try {
  $pdo = $GLOBALS['pdo'];
  $stmt = $pdo->query("SELECT id, name, COALESCE(specialization,'Counselor') AS specialization, email, is_online FROM users WHERE role='counselor' ORDER BY is_online DESC, name ASC");
  $items = $stmt->fetchAll();
  echo json_encode(['ok'=>true, 'items'=>$items, 'ai'=>['id'=>-1,'name'=>'AI Counselor','specialization'=>'Sinhala/English/Singlish','email'=>'noreply@ai']]);
} catch (Throwable $e) {
  error_log('list_counselors error: '.$e->getMessage());
  http_response_code(500);
  echo json_encode(['ok'=>false]);
}
