<?php
/**
 * Migration Script: Encrypt Existing Unencrypted Messages
 * This script encrypts all existing plaintext messages in the database
 */

require_once '../config.php';
require_once '../utils/encryption.php';

try {
    $pdo = $GLOBALS['pdo'];
    
    echo "<h2>Migrating Existing Messages to Encrypted Format</h2>";
    
    // Check if encryption keys are configured
    if (!MessageEncryption::areKeysConfigured()) {
        echo "<p style='color: red;'>❌ Error: Encryption keys are not configured in .env file</p>";
        echo "<p>Please run the key generation command first:</p>";
        echo "<pre>php -r \"require_once 'php/utils/encryption.php'; \$keys = MessageEncryption::generateKeys(); echo 'MESSAGE_ENCRYPTION_KEY=' . \$keys['MESSAGE_ENCRYPTION_KEY'] . PHP_EOL; echo 'MESSAGE_HMAC_KEY=' . \$keys['MESSAGE_HMAC_KEY'] . PHP_EOL;\"</pre>";
        exit;
    }
    
    // Get all unencrypted messages
    $stmt = $pdo->prepare("SELECT id, message_text FROM messages WHERE is_encrypted = 0 OR is_encrypted IS NULL");
    $stmt->execute();
    $messages = $stmt->fetchAll();
    
    $totalMessages = count($messages);
    echo "<p>Found {$totalMessages} unencrypted messages to migrate.</p>";
    
    if ($totalMessages === 0) {
        echo "<p style='color: green;'>✅ No messages need migration. All messages are already encrypted.</p>";
        exit;
    }
    
    $migratedCount = 0;
    $failedCount = 0;
    
    // Begin transaction for safety
    $pdo->beginTransaction();
    
    try {
        foreach ($messages as $message) {
            try {
                // Encrypt the message
                $encryptedText = MessageEncryption::encryptMessage($message['message_text']);
                
                // Update the message with encrypted version
                $updateStmt = $pdo->prepare("UPDATE messages SET message_text = ?, is_encrypted = 1 WHERE id = ?");
                $updateStmt->execute([$encryptedText, $message['id']]);
                
                $migratedCount++;
                
                // Show progress every 100 messages
                if ($migratedCount % 100 === 0) {
                    echo "<p>Migrated {$migratedCount}/{$totalMessages} messages...</p>";
                    flush();
                }
                
            } catch (Exception $e) {
                error_log("Failed to encrypt message ID {$message['id']}: " . $e->getMessage());
                $failedCount++;
            }
        }
        
        // Commit transaction
        $pdo->commit();
        
        echo "<p style='color: green;'>✅ Migration completed successfully!</p>";
        echo "<p><strong>Summary:</strong></p>";
        echo "<ul>";
        echo "<li>Total messages: {$totalMessages}</li>";
        echo "<li>Successfully migrated: {$migratedCount}</li>";
        echo "<li>Failed: {$failedCount}</li>";
        echo "</ul>";
        
        if ($failedCount > 0) {
            echo "<p style='color: orange;'>⚠️ Some messages failed to encrypt. Check error logs for details.</p>";
        }
        
    } catch (Exception $e) {
        $pdo->rollback();
        throw $e;
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Migration Error: " . $e->getMessage() . "</p>";
    echo "<p>Please ensure the database connection is working and encryption keys are configured.</p>";
}
?>
