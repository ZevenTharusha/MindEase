<?php
require_once __DIR__.'/../config.php';
require_once __DIR__.'/../utils/auth.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Update online status if user is logged in
if (isset($_SESSION['uid'])) {
    try {
        $pdo = $GLOBALS['pdo'];
        $stmt = $pdo->prepare("UPDATE users SET is_online = 0, last_active = NOW() WHERE id = ?");
        $stmt->execute([$_SESSION['uid']]);
    } catch (PDOException $e) {
        error_log("Error updating online status during logout: " . $e->getMessage());
    }
}

// Clear all session data
session_unset();
session_destroy();

// Redirect to login page
header('Location: ../../login.php');
exit;
