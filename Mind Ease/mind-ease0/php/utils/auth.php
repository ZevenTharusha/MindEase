<?php
require_once __DIR__ . '/../config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

function auth_require() {
  $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
  if (!isset($_SESSION['uid'])) { 
    header('Location: ' . $base . '/login.php'); 
    exit; 
  }
}

function auth_user() { 
  return $_SESSION['uid'] ?? null; 
}

function auth_role() { 
  return $_SESSION['role'] ?? null; 
}

function auth_username() {
  return $_SESSION['username'] ?? null;
}

function set_online(int $uid, int $online) {
  try {
    $pdo = $GLOBALS['pdo'];
    $stmt = $pdo->prepare("UPDATE users SET is_online = ?, last_active = NOW() WHERE id = ?");
    $stmt->execute([$online, $uid]);
  } catch (PDOException $e) {
    error_log("Error updating online status: " . $e->getMessage());
  }
}

function is_logged_in() {
  return isset($_SESSION['uid']);
}

function require_role($role) {
  auth_require();
  if ($_SESSION['role'] !== $role) {
    $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
    header('Location: ' . $base . '/chat.php');
    exit;
  }
}
