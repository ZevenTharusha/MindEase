<?php
require_once __DIR__.'/php/config.php';
require_once __DIR__.'/php/utils/auth.php';

// Ensure user is logged in
auth_require();
$user_id = auth_user();
$role = auth_role();

try {
    $pdo = $GLOBALS['pdo'];
    
    echo "<h2>Debug Online Status</h2>";
    echo "<p>Current User: " . auth_username() . " (ID: $user_id, Role: $role)</p>";
    
    // Check current user's online status
    $stmt = $pdo->prepare("SELECT is_online, last_active FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $currentUser = $stmt->fetch();
    
    echo "<h3>Current User Status:</h3>";
    echo "<p>is_online: " . ($currentUser['is_online'] ? '1' : '0') . "</p>";
    echo "<p>last_active: " . $currentUser['last_active'] . "</p>";
    
    // Update online status
    $stmt = $pdo->prepare("UPDATE users SET is_online = 1, last_active = NOW() WHERE id = ?");
    $stmt->execute([$user_id]);
    echo "<p>✅ Updated online status for current user</p>";
    
    // Check all users
    $stmt = $pdo->prepare("SELECT id, username, role, is_online, last_active FROM users ORDER BY role, username");
    $stmt->execute();
    $users = $stmt->fetchAll();
    
    echo "<h3>All Users Status:</h3>";
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>ID</th><th>Username</th><th>Role</th><th>is_online</th><th>last_active</th></tr>";
    
    foreach ($users as $user) {
        $onlineStatus = $user['is_online'] ? '1 (Online)' : '0 (Offline)';
        $rowColor = $user['is_online'] ? 'background-color: #90EE90;' : 'background-color: #FFB6C1;';
        echo "<tr style='$rowColor'>";
        echo "<td>" . $user['id'] . "</td>";
        echo "<td>" . $user['username'] . "</td>";
        echo "<td>" . $user['role'] . "</td>";
        echo "<td>" . $onlineStatus . "</td>";
        echo "<td>" . $user['last_active'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Test the API endpoints
    echo "<h3>API Test Results:</h3>";
    
    if ($role === 'student') {
        $stmt = $pdo->prepare("
            SELECT 
                u.id,
                u.username,
                u.is_online,
                u.last_active,
                u.age,
                u.gender,
                (SELECT COUNT(*) FROM messages m2 
                 WHERE m2.sender_id = u.id 
                 AND m2.receiver_id = ? 
                 AND m2.is_read = 0) as unread_count
            FROM users u
            WHERE u.role = 'counselor'
            ORDER BY u.is_online DESC
        ");
        $stmt->execute([$user_id]);
        $counselors = $stmt->fetchAll();
        
        echo "<h4>Counselors for Student:</h4>";
        foreach ($counselors as $counselor) {
            echo "<p>Counselor: " . $counselor['username'] . " - Online: " . ($counselor['is_online'] ? 'Yes' : 'No') . " - Unread: " . $counselor['unread_count'] . "</p>";
        }
    } else {
        $stmt = $pdo->prepare("
            SELECT DISTINCT 
                u.id,
                u.username,
                u.age,
                u.gender,
                u.is_online,
                u.last_active,
                (SELECT COUNT(*) FROM messages m2 
                 WHERE m2.sender_id = u.id 
                 AND m2.receiver_id = ? 
                 AND m2.is_read = 0) as unread_count
            FROM users u
            INNER JOIN messages m ON (m.sender_id = u.id AND m.receiver_id = ?) 
                             OR (m.sender_id = ? AND m.receiver_id = u.id)
            WHERE u.role = 'student'
            ORDER BY m.created_at DESC
        ");
        $stmt->execute([$user_id, $user_id, $user_id]);
        $students = $stmt->fetchAll();
        
        echo "<h4>Students for Counselor:</h4>";
        foreach ($students as $student) {
            echo "<p>Student: " . $student['username'] . " - Online: " . ($student['is_online'] ? 'Yes' : 'No') . " - Unread: " . $student['unread_count'] . "</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<p>Error: " . $e->getMessage() . "</p>";
}
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { margin: 10px 0; }
th, td { padding: 8px; text-align: left; }
</style>
