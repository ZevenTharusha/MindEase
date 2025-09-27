<?php
require_once __DIR__.'/../config.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['uid'])) { echo ''; exit; }
try {
  $pdo = $GLOBALS['pdo'];
  $st = $pdo->prepare("UPDATE users SET is_online=1, last_active=NOW() WHERE id=?");
  $st->execute([ (int)$_SESSION['uid'] ]);
  echo 'ok';
} catch (Throwable $e) {
  error_log('ping error: '.$e->getMessage());
  echo '';
}
