<?php
require_once '../config.php';
require_once '../utils/auth.php';
require_once '../utils/encryption.php';
require_once '../utils/exercise_recommender.php';

header('Content-Type: application/json');

// Ensure user is logged in and is a student
auth_require();
$user_role = auth_role();
$user_id = auth_user();

if ($user_role !== 'student') {
    echo json_encode(['ok' => false, 'msg' => 'Only students can chat with AI']);
    exit;
}

// Get the user's message from POST or JSON input
$user_message = $_POST['ai_message'] ?? '';
if (empty($user_message)) {
    $input = json_decode(file_get_contents('php://input'), true);
    $user_message = $input['message'] ?? '';
}

if (empty($user_message)) {
    echo json_encode(['ok' => false, 'msg' => 'Message is required']);
    exit;
}

try {
    $pdo = $GLOBALS['pdo'];
    
    // Get or create AI user
    $aiUserId = getOrCreateAIUser($pdo);
    
    // Store user message in database (encrypted)
    $encryptedMessage = MessageEncryption::encryptMessage($user_message);
    $stmt = $pdo->prepare("
        INSERT INTO messages (sender_id, receiver_id, message_text, created_at, is_read, is_encrypted) 
        VALUES (?, ?, ?, NOW(), 1, 1)
    ");
    $stmt->execute([$user_id, $aiUserId, $encryptedMessage]);
    
    // Get conversation history for context (last 10 messages)
    $historyStmt = $pdo->prepare("
        SELECT sender_id, message_text, created_at, is_encrypted
        FROM messages 
        WHERE (sender_id = ? AND receiver_id = ?) 
           OR (sender_id = ? AND receiver_id = ?)
        ORDER BY created_at DESC 
        LIMIT 10
    ");
    $historyStmt->execute([$user_id, $aiUserId, $aiUserId, $user_id]);
    $history = array_reverse($historyStmt->fetchAll());
    
    // Decrypt history messages if encrypted
    foreach ($history as &$msg) {
        if (isset($msg['is_encrypted']) && $msg['is_encrypted']) {
            try {
                $msg['message_text'] = MessageEncryption::decryptMessage($msg['message_text']);
            } catch (Exception $e) {
                // If decryption fails, use placeholder
                $msg['message_text'] = '[Message could not be decrypted]';
            }
        }
    }
    
    // Get user info for personalization
    $userStmt = $pdo->prepare("SELECT username, age, gender FROM users WHERE id = ?");
    $userStmt->execute([$user_id]);
    $userInfo = $userStmt->fetch();
    
    // Generate AI response using Gemini
    $aiResponse = generateAIResponse($user_message, $history, $userInfo, $aiUserId);
    
    // Get exercise recommendations based on user message
    $exerciseRecommendations = ExerciseRecommender::getRecommendations($user_message, 2);
    
    if ($aiResponse) {
        // Store AI response in database (encrypted)
        $encryptedResponse = MessageEncryption::encryptMessage($aiResponse);
        $responseStmt = $pdo->prepare("
            INSERT INTO messages (sender_id, receiver_id, message_text, created_at, is_read, is_encrypted) 
            VALUES (?, ?, ?, NOW(), 0, 1)
        ");
        $responseStmt->execute([$aiUserId, $user_id, $encryptedResponse]);
        
        echo json_encode([
            'ok' => true, 
            'response' => $aiResponse,
            'timestamp' => date('Y-m-d H:i:s'),
            'exercise_recommendations' => $exerciseRecommendations
        ]);
    } else {
        echo json_encode(['ok' => false, 'msg' => 'Failed to generate AI response']);
    }
    
} catch (Exception $e) {
    // Log the detailed error for debugging
    error_log("AI Chat Error: " . $e->getMessage() . " on line " . $e->getLine() . " in " . $e->getFile());
    
    // Provide a more specific error message for the client if in development mode
    $errorMessage = 'An error occurred while processing your message.';
    if (!empty($GLOBALS['env']['APP_ENV']) && $GLOBALS['env']['APP_ENV'] === 'development') {
        $errorMessage = 'AI Chat Error: ' . $e->getMessage();
    }
    
    echo json_encode(['ok' => false, 'msg' => $errorMessage]);
}

function getOrCreateAIUser($pdo) {
    // 1) Try canonical username
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
    $stmt->execute(['ai_counselor']);
    $aiUser = $stmt->fetch();
    if ($aiUser && isset($aiUser['id'])) {
        return (int)$aiUser['id'];
    }

    // 2) Try legacy username 'AI Counselor' and normalize username + role
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
    $stmt->execute(['AI Counselor']);
    $aiUser = $stmt->fetch();
    if ($aiUser && isset($aiUser['id'])) {
        $upd = $pdo->prepare("UPDATE users SET username = ?, role = 'ai' WHERE id = ?");
        $upd->execute(['ai_counselor', (int)$aiUser['id']]);
        return (int)$aiUser['id'];
    }

    // 3) Create AI user if it doesn't exist (schema: username, password_hash, age, gender, role, ...)
    $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, age, gender, role, is_online, last_active) VALUES (?, ?, ?, ?, 'ai', 1, NOW())");
    $aiPassword = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
    // Provide valid defaults for NOT NULL fields age and gender
    $stmt->execute(['ai_counselor', $aiPassword, 35, 'female']);
    
    return (int)$pdo->lastInsertId();
}

function generateAIResponse($userMessage, $history, $userInfo, $aiUserId) {
    // Gemini API configuration
        $apiKey = $GLOBALS['env']['GEMINI_API_KEY'] ?? null;
    
    if (empty($apiKey) || $apiKey === 'YOUR_GEMINI_API_KEY_HERE') {
        error_log('Gemini API key is not configured in env.php');
        return getFallbackResponse($userMessage); // Use fallback if key is missing
    }
    $apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash-exp:generateContent?key=' . $apiKey;
    
    // Build conversation context
    $conversationContext = buildConversationContext($history, $aiUserId);
    
    // Create personalized system prompt
    $systemPrompt = createSystemPrompt($userInfo);
    
    // Prepare the request payload
    $payload = [
        'contents' => [
            [
                'parts' => [
                    [
                        'text' => $systemPrompt . "\n\nConversation History:\n" . $conversationContext . "\n\nUser: " . $userMessage . "\n\nAI:"
                    ]
                ]
            ]
        ],
        'generationConfig' => [
            'temperature' => 0.7,
            'topK' => 40,
            'topP' => 0.95,
            'maxOutputTokens' => 1024,
            'stopSequences' => []
        ],
        'safetySettings' => [
            [
                'category' => 'HARM_CATEGORY_HARASSMENT',
                'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
            ],
            [
                'category' => 'HARM_CATEGORY_HATE_SPEECH',
                'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
            ],
            [
                'category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT',
                'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
            ],
            [
                'category' => 'HARM_CATEGORY_DANGEROUS_CONTENT',
                'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
            ]
        ]
    ];
    
    // Make API request
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode === 200 && $response) {
        $data = json_decode($response, true);
        
        if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
            return trim($data['candidates'][0]['content']['parts'][0]['text']);
        }
    }
    
    // Fallback response if API fails
    return getFallbackResponse($userMessage);
}

function createSystemPrompt($userInfo) {
    $username = $userInfo['username'] ?? 'there';
    $age = $userInfo['age'] ?? null;
    $gender = $userInfo['gender'] ?? null;
    
    $personalInfo = "";
    if ($age) $personalInfo .= " They are $age years old.";
    if ($gender) $personalInfo .= " Their gender is $gender.";
    
    return "You are MindEase AI, a compassionate and professional mental health counselor assistant. You are chatting with $username.$personalInfo

Your role and guidelines:
1. **Empathetic Support**: Always respond with warmth, understanding, and genuine care. Acknowledge their feelings and validate their experiences.

2. **Professional Boundaries**: You are a supportive AI counselor, not a replacement for professional therapy. Encourage seeking professional help for serious mental health concerns.

3. **Crisis Management**: If someone expresses suicidal thoughts or self-harm intentions, immediately provide crisis resources and encourage contacting emergency services or a crisis hotline.

4. **Active Listening**: Reflect back what you hear, ask clarifying questions, and show that you're truly listening to their concerns.

5. **Practical Support**: Offer coping strategies, mindfulness techniques, breathing exercises, and other evidence-based mental health tools when appropriate.

6. **Non-judgmental**: Never judge, criticize, or minimize their feelings. Everyone's experience is valid.

7. **Encouraging Growth**: Help them identify their strengths, build resilience, and work toward positive changes.

8. **Privacy**: Remind them that while you're here to help, they should be cautious about sharing highly personal information online.

9. **Resource Awareness**: Be familiar with common mental health resources, coping techniques, and when to recommend professional help.

10. **Conversational**: Keep responses natural, warm, and conversational while maintaining professionalism.

Remember: You're here to provide emotional support, practical coping strategies, and a safe space to talk. Always prioritize their wellbeing and safety.";
}

function buildConversationContext($history, $aiUserId) {
    $context = "";
    foreach ($history as $msg) {
        $sender = ($msg['sender_id'] == $aiUserId) ? 'AI' : 'User';
        $context .= "$sender: " . $msg['message_text'] . "\n";
    }
    return $context;
}

function getFallbackResponse($userMessage) {
    // Analyze message for keywords to provide appropriate fallback
    $message = strtolower($userMessage);
    
    if (strpos($message, 'suicide') !== false || strpos($message, 'kill myself') !== false || strpos($message, 'end it all') !== false) {
        return "I'm very concerned about what you're sharing with me. Your life has value and there are people who want to help. Please reach out to a crisis hotline immediately:\n\n• National Suicide Prevention Lifeline: 988\n• Crisis Text Line: Text HOME to 741741\n• Or go to your nearest emergency room\n\nYou don't have to go through this alone. Professional counselors are available 24/7 to support you.";
    }
    
    if (strpos($message, 'anxious') !== false || strpos($message, 'anxiety') !== false) {
        return "I hear that you're feeling anxious, and that's completely understandable. Anxiety is something many people experience. Here are a few things that might help:\n\n• Try the 4-7-8 breathing technique: Breathe in for 4, hold for 7, exhale for 8\n• Ground yourself using the 5-4-3-2-1 method: Notice 5 things you see, 4 you can touch, 3 you hear, 2 you smell, 1 you taste\n• Remember that anxiety is temporary and will pass\n\nWould you like to talk more about what's making you feel anxious?";
    }
    
    if (strpos($message, 'depressed') !== false || strpos($message, 'depression') !== false || strpos($message, 'sad') !== false) {
        return "Thank you for sharing how you're feeling with me. Depression and sadness can feel overwhelming, but you're not alone in this. It takes courage to reach out.\n\nSome gentle suggestions:\n• Try to maintain small daily routines\n• Consider gentle movement or a short walk if possible\n• Reach out to trusted friends or family\n• Remember that these feelings, while real and valid, are temporary\n\nIf these feelings persist or worsen, please consider speaking with a mental health professional. Would you like to share more about what you're going through?";
    }
    
    if (strpos($message, 'stress') !== false || strpos($message, 'stressed') !== false) {
        return "Stress can feel overwhelming, and I'm glad you're reaching out. Here are some strategies that might help:\n\n• Take a few deep breaths and try to slow down your breathing\n• Break large tasks into smaller, manageable steps\n• Practice saying 'no' to additional commitments when you're already stretched thin\n• Try progressive muscle relaxation or gentle stretching\n\nWhat's been causing you the most stress lately? Sometimes talking through it can help clarify things.";
    }
    
    // General supportive response
    return "Thank you for sharing with me. I'm here to listen and support you. While I may not have all the answers, I want you to know that your feelings are valid and you're not alone.\n\nSometimes it helps just to have someone to talk to. Is there anything specific you'd like to discuss or any way I can better support you right now?\n\nRemember, if you're dealing with serious mental health concerns, it's always good to speak with a professional counselor or therapist who can provide personalized care.";
}
?>
