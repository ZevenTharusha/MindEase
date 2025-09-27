<?php
require_once __DIR__.'/php/config.php';
require_once __DIR__.'/php/utils/auth.php';

// Ensure user is logged in
auth_require();

try {
    $pdo = $GLOBALS['pdo'];
    
    echo "<h2>Force Online Status</h2>";
    
    // Set all counselors as online
    $stmt = $pdo->prepare("UPDATE users SET is_online = 1, last_active = NOW() WHERE role = 'counselor'");
    $stmt->execute();
    echo "<p>✅ Set all counselors as online</p>";
    
    // Set all students as online
    $stmt = $pdo->prepare("UPDATE users SET is_online = 1, last_active = NOW() WHERE role = 'student'");
    $stmt->execute();
    echo "<p>✅ Set all students as online</p>";
    
    // Show current status
    $stmt = $pdo->prepare("SELECT username, role, is_online, last_active FROM users ORDER BY role, username");
    $stmt->execute();
    $users = $stmt->fetchAll();
    
    echo "<h3>Current Status:</h3>";
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Username</th><th>Role</th><th>Online</th><th>Last Active</th></tr>";
    
    foreach ($users as $user) {
        $onlineStatus = $user['is_online'] ? '🟢 Online' : '🔴 Offline';
        $rowColor = $user['is_online'] ? 'background-color: #90EE90;' : 'background-color: #FFB6C1;';
        echo "<tr style='$rowColor'>";
        echo "<td>" . $user['username'] . "</td>";
        echo "<td>" . $user['role'] . "</td>";
        echo "<td>" . $onlineStatus . "</td>";
        echo "<td>" . $user['last_active'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<p><a href='chat.php' style='background: #4CAF50; color: white; padding: 10px; text-decoration: none; border-radius: 5px;'>Go to Student Chat</a></p>";
    echo "<p><a href='counselor.php' style='background: #2196F3; color: white; padding: 10px; text-decoration: none; border-radius: 5px;'>Go to Counselor Chat</a></p>";
    
} catch (Exception $e) {
    echo "<p>Error: " . $e->getMessage() . "</p>";
}
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { margin: 10px 0; }
th, td { padding: 8px; text-align: left; }
</style>
