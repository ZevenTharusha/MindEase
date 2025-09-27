<?php
/**
 * Cron job script for Anonymous School Support Chat
 * 
 * This script handles:
 * 1. Deleting expired messages (older than 7 days and not kept)
 * 2. Auto-replying with AI when counselors don't respond within 5 minutes
 * 
 * Run this script every 5 minutes via cron:
 * */5 * * * * php /path/to/your/project/php/cron/cleanup.php
 */

require_once __DIR__.'/../config.php';

// Set error reporting for cron
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__.'/cron_errors.log');

function logCron($message) {
    $timestamp = date('Y-m-d H:i:s');
    echo "[$timestamp] $message\n";
    error_log("[$timestamp] $message");
}

try {
    $pdo = $GLOBALS['pdo'];
    
    logCron("Starting cleanup process...");
    
    // 1. Delete expired messages (older than 7 days and not kept)
    $deleteStmt = $pdo->prepare("
        DELETE FROM messages 
        WHERE expires_at < NOW() 
        AND is_kept = 0
        AND sender_id != 0  -- Don't delete AI messages
    ");
    $deleteStmt->execute();
    $deletedCount = $deleteStmt->rowCount();
    
    logCron("Deleted $deletedCount expired messages");
    
    // 2. Handle AI auto-replies for counselor-student conversations
    // Find conversations where:
    // - Last message is from student to counselor
    // - Counselor hasn't replied in 5 minutes
    // - AI hasn't already auto-replied
    
    $autoReplyStmt = $pdo->prepare("
        SELECT DISTINCT
            m.sender_id as student_id,
            m.receiver_id as counselor_id,
            m.created_at as last_message_time,
            u.username as student_name
        FROM messages m
        JOIN users u ON m.sender_id = u.id
        WHERE m.receiver_id IN (SELECT id FROM users WHERE role = 'counselor')
        AND m.sender_id IN (SELECT id FROM users WHERE role = 'student')
        AND m.created_at < DATE_SUB(NOW(), INTERVAL 5 MINUTE)
        AND NOT EXISTS (
            SELECT 1 FROM messages m2 
            WHERE m2.sender_id = m.receiver_id 
            AND m2.receiver_id = m.sender_id 
            AND m2.created_at > m.created_at
        )
        AND NOT EXISTS (
            SELECT 1 FROM ai_responses ar 
            WHERE ar.conversation_id = CONCAT(m.sender_id, '-', m.receiver_id)
            AND ar.last_message_time = m.created_at
            AND ar.ai_reply_sent = 1
        )
    ");
    
    $autoReplyStmt->execute();
    $conversations = $autoReplyStmt->fetchAll();
    
    $aiRepliesSent = 0;
    
    foreach ($conversations as $conv) {
        try {
            // Generate AI response
            $aiResponse = generateAIResponse("A student messaged a counselor but hasn't received a reply in 5 minutes. Please provide a supportive response.", $conv['student_id']);
            
            // Insert AI response
            $insertStmt = $pdo->prepare("
                INSERT INTO messages (sender_id, receiver_id, message_text, expires_at)
                VALUES (0, ?, ?, DATE_ADD(NOW(), INTERVAL 7 DAY))
            ");
            $insertStmt->execute([$conv['student_id'], $aiResponse]);
            
            // Mark as AI replied
            $aiResponseStmt = $pdo->prepare("
                INSERT INTO ai_responses (conversation_id, last_message_time, ai_reply_sent)
                VALUES (?, ?, 1)
                ON DUPLICATE KEY UPDATE ai_reply_sent = 1
            ");
            $aiResponseStmt->execute([
                $conv['student_id'] . '-' . $conv['counselor_id'],
                $conv['last_message_time']
            ]);
            
            $aiRepliesSent++;
            logCron("Sent AI auto-reply to student {$conv['student_name']} (ID: {$conv['student_id']})");
            
        } catch (Exception $e) {
            logCron("Error sending AI auto-reply: " . $e->getMessage());
        }
    }
    
    logCron("Sent $aiRepliesSent AI auto-replies");
    
    // 3. Update online status for users inactive for more than 10 minutes
    $offlineStmt = $pdo->prepare("
        UPDATE users 
        SET is_online = 0 
        WHERE last_active < DATE_SUB(NOW(), INTERVAL 10 MINUTE)
        AND is_online = 1
    ");
    $offlineStmt->execute();
    $offlineCount = $offlineStmt->rowCount();
    
    logCron("Marked $offlineCount users as offline");
    
    logCron("Cleanup process completed successfully");
    
} catch (Exception $e) {
    logCron("Error in cleanup process: " . $e->getMessage());
    exit(1);
}

/**
 * Generate AI response using Google Gemini API
 */
function generateAIResponse($prompt, $userId) {
    $env = $GLOBALS['env'];
    
    if (empty($env['GEMINI_API_KEY'])) {
        return "I'm here to help you! A counselor will respond to your message soon. In the meantime, please know that your concerns are important and you're not alone.";
    }
    
    try {
        $fullPrompt = "You are a supportive school counselor AI. A student is waiting for a counselor response. Please provide a brief, empathetic message (under 100 words) to let them know they're heard and help is coming. Be encouraging and supportive. Context: " . $prompt;
        
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key=" . $env['GEMINI_API_KEY'];
        $data = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $fullPrompt]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.7,
                'maxOutputTokens' => 150
            ]
        ];
        
        $options = [
            'http' => [
                'header' => "Content-type: application/json\r\n",
                'method' => 'POST',
                'content' => json_encode($data),
                'timeout' => 10
            ]
        ];
        
        $context = stream_context_create($options);
        $result = file_get_contents($url, false, $context);
        
        if ($result === FALSE) {
            throw new Exception('Failed to get AI response');
        }
        
        $response = json_decode($result, true);
        
        if (isset($response['candidates'][0]['content']['parts'][0]['text'])) {
            return $response['candidates'][0]['content']['parts'][0]['text'];
        } else {
            throw new Exception('Invalid AI response format');
        }
        
    } catch (Exception $e) {
        error_log("AI Response Error: " . $e->getMessage());
        return "I'm here to help you! A counselor will respond to your message soon. Please know that your concerns are important and you're not alone.";
    }
}
