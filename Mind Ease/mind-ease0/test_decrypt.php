<?php
require_once 'php/config.php';
require_once 'php/utils/encryption.php';

echo "Testing decryption of existing messages...\n";

try {
    $pdo = $GLOBALS['pdo'];
    
    // Get a few encrypted messages from database
    $stmt = $pdo->prepare("SELECT id, message_text, is_encrypted FROM messages WHERE is_encrypted = 1 LIMIT 3");
    $stmt->execute();
    $messages = $stmt->fetchAll();
    
    echo "Found " . count($messages) . " encrypted messages\n\n";
    
    foreach ($messages as $msg) {
        echo "Message ID: " . $msg['id'] . "\n";
        echo "Encrypted: " . substr($msg['message_text'], 0, 50) . "...\n";
        
        try {
            $decrypted = MessageEncryption::decryptMessage($msg['message_text']);
            echo "Decrypted: " . $decrypted . "\n";
        } catch (Exception $e) {
            echo "Decryption failed: " . $e->getMessage() . "\n";
        }
        echo "---\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
