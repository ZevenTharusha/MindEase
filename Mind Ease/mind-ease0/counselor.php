<?php
require_once __DIR__.'/php/config.php';
require_once __DIR__.'/php/utils/auth.php';

// Ensure user is logged in and is a counselor
auth_require();
if (auth_role() !== 'counselor') {
    header('Location: login.php');
    exit;
}

// Get user info
$user_id = auth_user();
$username = auth_username();
$role = auth_role();

// Update online status
try {
    $pdo = $GLOBALS['pdo'];
    $stmt = $pdo->prepare("UPDATE users SET is_online = 1, last_active = NOW() WHERE id = ?");
    $stmt->execute([$user_id]);
} catch (Exception $e) {
    // Continue even if update fails
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Counselor Chat — School Support</title>
    <script src="assets/js/theme.js"></script>
    <script src="assets/js/enhanced-notification-system.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            overflow: hidden;
        }
        
        .chat-container {
            display: flex;
            height: 100vh;
        }
        
                 .sidebar {
             width: 380px;
             background: rgba(255,255,255,0.1);
             backdrop-filter: blur(10px);
             border-right: 1px solid rgba(255,255,255,0.2);
             display: flex;
             flex-direction: column;
         }
        
        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }
        
        .sidebar-header h3 {
            color: white;
            margin-bottom: 15px;
        }
        
        .counselor-info {
            background: rgba(255,255,255,0.1);
            padding: 15px;
            border-radius: 10px;
            color: white;
            margin-bottom: 15px;
        }
        
        .counselor-info h4 {
            margin-bottom: 5px;
        }
        
        .online-status {
            display: inline-block;
            width: 10px;
            height: 10px;
            background: #4CAF50;
            border-radius: 50%;
            margin-right: 8px;
        }
        
        .counselor-info p {
            opacity: 0.9;
        }
        
        .search-box {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 10px;
            background: rgba(255,255,255,0.1);
            color: white;
            margin-top: 15px;
            font-size: 14px;
        }
        
        .search-box::placeholder {
            color: rgba(255,255,255,0.7);
        }
        
        .search-box:focus {
            outline: none;
            border-color: rgba(255,255,255,0.6);
            background: rgba(255,255,255,0.15);
        }
        
        /* Dark mode overrides */
        [data-theme="dark"] body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }
        
        [data-theme="dark"] .chat-container {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }
        
        [data-theme="dark"] .sidebar {
            background: rgba(15, 23, 42, 0.8);
            border-right: 1px solid rgba(71, 85, 105, 0.3);
        }
        
        [data-theme="dark"] .sidebar-header {
            border-bottom: 1px solid rgba(71, 85, 105, 0.3);
        }
        
        [data-theme="dark"] .counselor-info {
            background: rgba(71, 85, 105, 0.3);
        }
        
        [data-theme="dark"] .search-box {
            border: 1px solid rgba(71, 85, 105, 0.3);
            background: rgba(15, 23, 42, 0.8);
            color: white;
        }
        
        [data-theme="dark"] .search-box::placeholder {
            color: rgba(255,255,255,0.7);
        }
        
        [data-theme="dark"] .search-box:focus {
            border-color: rgba(71, 85, 105, 0.6);
            background: rgba(15, 23, 42, 0.9);
        }
        
        [data-theme="dark"] .chat-item {
            background: rgba(71, 85, 105, 0.2);
            border: 1px solid rgba(71, 85, 105, 0.1);
        }
        
        [data-theme="dark"] .chat-item:hover {
            background: rgba(71, 85, 105, 0.3);
            border-color: rgba(71, 85, 105, 0.4);
        }
        
        [data-theme="dark"] .chat-item.active {
            background: rgba(71, 85, 105, 0.4);
            border-color: rgba(71, 85, 105, 0.6);
        }
        
        [data-theme="dark"] .main-chat {
            background: rgba(15, 23, 42, 0.6);
        }
        
        [data-theme="dark"] .chat-header {
            background: rgba(15, 23, 42, 0.8);
            border-bottom: 1px solid rgba(71, 85, 105, 0.3);
        }
        
        [data-theme="dark"] .back-to-chats {
            background: rgba(71, 85, 105, 0.3);
            border: 1px solid rgba(71, 85, 105, 0.5);
        }
        
        [data-theme="dark"] .back-to-chats:hover {
            background: rgba(71, 85, 105, 0.4);
        }
        
        [data-theme="dark"] .messages-container {
            background: rgba(15, 23, 42, 0.4);
        }
        
        [data-theme="dark"] .message.received {
            background: rgba(71, 85, 105, 0.3);
            color: white;
        }
        
        [data-theme="dark"] .message.sent {
            background: rgba(99, 102, 241, 0.8);
            color: white;
        }
        
        [data-theme="dark"] .chat-input {
            background: rgba(15, 23, 42, 0.8);
            border-top: 1px solid rgba(71, 85, 105, 0.3);
        }
        
        [data-theme="dark"] .message-input {
            background: rgba(71, 85, 105, 0.2);
            border: 1px solid rgba(71, 85, 105, 0.3);
            color: white;
        }
        
        [data-theme="dark"] .message-input::placeholder {
            color: rgba(255,255,255,0.6);
        }
        
        [data-theme="dark"] .send-btn {
            background: rgba(99, 102, 241, 0.8);
            border: 1px solid rgba(99, 102, 241, 0.6);
        }
        
        [data-theme="dark"] .send-btn:hover {
            background: rgba(99, 102, 241, 1);
        }
        
        .chat-list {
            flex: 1;
            overflow-y: auto;
            padding: 10px;
        }
        
        .chat-item {
            display: flex;
            align-items: center;
            padding: 12px;
            margin-bottom: 8px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.05);
            color: white;
        }
        
        .chat-item:hover {
            background: rgba(255,255,255,0.1);
        }
        
        .chat-item.active {
            background: rgba(255,255,255,0.2);
        }
        
        .chat-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            margin-right: 12px;
            position: relative;
        }
        
        .online-indicator {
            position: absolute;
            bottom: 2px;
            right: 2px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #4CAF50;
            border: 2px solid white;
            animation: pulse 2s infinite;
            z-index: 10;
        }
        
        .offline-indicator {
            position: absolute;
            bottom: 2px;
            right: 2px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #f44336;
            border: 2px solid white;
            z-index: 10;
        }
        
        .new-message-indicator {
            position: absolute;
            top: 2px;
            right: 2px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #2196F3;
            border: 2px solid white;
            animation: bounce 1s infinite;
            z-index: 10;
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(76, 175, 80, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(76, 175, 80, 0); }
            100% { box-shadow: 0 0 0 0 rgba(76, 175, 80, 0); }
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-3px); }
            60% { transform: translateY(-1px); }
        }
        
        .chat-info {
            flex: 1;
            min-width: 0;
        }
        
        .chat-name {
            font-weight: 500;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .chat-details {
            font-size: 12px;
            opacity: 0.7;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .chat-last-message {
            font-size: 12px;
            opacity: 0.7;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .main-chat {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: rgba(255,255,255,0.05);
        }
        
                 .chat-header {
             padding: 20px;
             background: rgba(255,255,255,0.1);
             backdrop-filter: blur(10px);
             border-bottom: 1px solid rgba(255,255,255,0.2);
             display: flex;
             align-items: center;
             justify-content: space-between;
         }
         
         .chat-header-left {
             display: flex;
             align-items: center;
             gap: 15px;
         }
         
         .back-to-chats {
             background: rgba(255,255,255,0.2);
             border: 1px solid rgba(255,255,255,0.3);
             color: white;
             padding: 8px 12px;
             border-radius: 20px;
             cursor: pointer;
             font-size: 14px;
             transition: all 0.3s ease;
             display: none;
         }
         
         .back-to-chats:hover {
             background: rgba(255,255,255,0.3);
             transform: translateY(-1px);
         }
         
         .back-to-chats.visible {
             display: block;
         }
        
        .chat-title {
            color: white;
            font-size: 18px;
            font-weight: 500;
        }
        
        .header-actions {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 14px;
            border-radius: 22px;
            border: 1px solid transparent;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            cursor: pointer;
        }
        
        .btn:hover {
            filter: brightness(1.06);
        }
        
        .btn.ghost {
            background: transparent;
            border-color: rgba(255,255,255,.6);
            color: #fff;
        }
        
        .messages-container {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .message {
            max-width: 70%;
            padding: 12px 16px;
            border-radius: 18px;
            position: relative;
            animation: fadeInUp 0.3s ease;
        }
        
        .message.sent {
            align-self: flex-end;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-bottom-right-radius: 4px;
        }
        
        .message.received {
            align-self: flex-start;
            background: rgba(255,255,255,0.1);
            color: white;
            border-bottom-left-radius: 4px;
        }
        
        .message-time {
            font-size: 11px;
            opacity: 0.7;
            margin-top: 4px;
        }
        
        .chat-input {
            padding: 20px;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-top: 1px solid rgba(255,255,255,0.2);
            flex-shrink: 0;
        }
        
        .input-container {
            display: flex;
            gap: 10px;
            align-items: flex-end;
        }
        
        .input-actions {
            display: flex;
            gap: 5px;
            align-items: center;
        }
        
        .action-btn {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .action-btn:hover {
            background: rgba(255,255,255,0.2);
            transform: scale(1.1);
        }
        
        .action-btn.recording {
            background: #f44336;
            animation: pulse 1s infinite;
        }
        
        .message-input {
            flex: 1;
            padding: 12px;
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 20px;
            background: rgba(255,255,255,0.1);
            color: white;
            resize: none;
            min-height: 20px;
            max-height: 100px;
        }
        
        .message-input::placeholder {
            color: rgba(255,255,255,0.7);
        }
        
        .send-btn {
            padding: 12px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .send-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        
        .send-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }
        
        .no-chat-selected {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: rgba(255,255,255,0.7);
            font-size: 18px;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Additional mobile keyboard handling styles */
        @media (max-width: 768px) {
            /* Keyboard open state adjustments */
            body.keyboard-open .messages-container {
                padding-bottom: 10px;
            }
            
            body.keyboard-open .chat-input {
                position: relative;
                bottom: 0;
            }
            
            /* Ensure input stays visible when keyboard opens */
            .message-input {
                font-size: 16px !important; /* Prevent zoom on iOS */
                -webkit-appearance: none;
                border-radius: 20px;
            }
            
            /* Smooth transitions for keyboard animations */
            .messages-container {
                transition: padding-bottom 0.3s ease;
            }
            
            .chat-input {
                transition: all 0.3s ease;
            }
        }
        
        /* Mobile Responsive Styles */
        @media (max-width: 768px) {
            /* Enable dynamic viewport units */
            html {
                height: 100%;
                height: 100vh;
                height: 100dvh;
            }
            
            body {
                height: 100%;
                height: 100vh;
                height: 100dvh;
                overflow: hidden;
            }
            
            .chat-container {
                flex-direction: column;
                height: 100%;
                height: 100vh;
                height: 100dvh;
                position: relative;
                overflow: hidden;
            }
            
            .sidebar {
                width: 100%;
                height: 100%;
                height: 100vh;
                height: 100dvh;
                position: fixed;
                top: 0;
                left: 0;
                z-index: 1;
                transition: transform 0.3s ease;
                transform: translateX(0);
                overflow: hidden;
            }
            
            .sidebar.mobile-hidden {
                transform: translateX(-100%);
            }
            
            .main-chat {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                height: 100vh;
                height: 100dvh;
                z-index: 2;
                transform: translateX(100%);
                transition: transform 0.3s ease;
                background: rgba(255,255,255,0.01);
                backdrop-filter: blur(20px);
                display: flex;
                flex-direction: column;
                overflow: hidden;
            }
            
            .main-chat.mobile-active {
                transform: translateX(0);
            }
            
            .sidebar-header {
                padding: 15px;
                flex-shrink: 0;
                background: rgba(255,255,255,0.1);
                backdrop-filter: blur(10px);
                z-index: 3;
            }
            
            .sidebar-header h3 {
                margin: 0 0 10px 0;
                font-size: 20px;
            }
            
            .search-box {
                margin-bottom: 10px;
            }
            
            .chat-list {
                padding: 5px 10px;
                flex: 1;
                overflow-y: auto;
                -webkit-overflow-scrolling: touch;
            }
            
            .chat-item {
                padding: 15px 12px;
                margin-bottom: 5px;
                border-radius: 12px;
                border-bottom: 1px solid rgba(255,255,255,0.1);
            }
            
            .chat-avatar {
                width: 50px;
                height: 50px;
                margin-right: 15px;
            }
            
            .chat-name {
                font-size: 16px;
                font-weight: 600;
            }
            
            .chat-last-message {
                font-size: 14px;
                margin-top: 5px;
            }
            
            .chat-header {
                padding: 15px;
                flex-shrink: 0;
                z-index: 10;
                background: rgba(255,255,255,0.1);
                backdrop-filter: blur(10px);
            }
            
            .back-to-chats {
                display: block !important;
                padding: 10px 15px;
                font-size: 16px;
            }
            
            .chat-title {
                font-size: 18px;
            }
            
            .header-actions {
                gap: 6px;
                flex-wrap: wrap;
                justify-content: flex-end;
            }
            
            .header-actions .btn {
                padding: 6px 10px;
                font-size: 12px;
                white-space: nowrap;
                min-width: auto;
                flex-shrink: 0;
            }
            
            .messages-container {
                flex: 1;
                padding: 15px;
                overflow-y: auto;
                -webkit-overflow-scrolling: touch;
                padding-bottom: 20px;
            }
            
            .message {
                max-width: 85%;
                padding: 12px 16px;
                font-size: 16px;
            }
            
            .chat-input {
                flex-shrink: 0;
                padding: 15px;
                background: rgba(255,255,255,0.1);
                backdrop-filter: blur(10px);
                border-top: 1px solid rgba(255,255,255,0.2);
                position: relative;
                z-index: 100;
            }
            
            /* Dark mode mobile adjustments */
            [data-theme="dark"] .sidebar {
                background: rgba(15, 23, 42, 0.95);
            }
            
            [data-theme="dark"] .main-chat {
                background: rgba(15, 23, 42, 0.02);
                backdrop-filter: blur(20px);
            }
            
            [data-theme="dark"] .chat-header {
                background: rgba(15, 23, 42, 0.9);
            }
            
            [data-theme="dark"] .chat-input {
                background: rgba(15, 23, 42, 0.9);
            }
            
            [data-theme="dark"] .sidebar-header {
                background: rgba(15, 23, 42, 0.8);
            }
        }
        
        /* Tablet responsive adjustments */
        @media (max-width: 1024px) and (min-width: 769px) {
            .sidebar {
                width: 320px;
            }
            
            .chat-header {
                padding: 18px;
            }
            
            .messages-container {
                padding: 18px;
            }
            
            .chat-input {
                padding: 18px;
            }
        }
        
        /* Media message styles */
        .audio-message {
            margin: 8px 0;
        }
        
        .play-audio-btn {
            background: rgba(255,255,255,0.2);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            padding: 8px 12px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .play-audio-btn:hover {
            background: rgba(255,255,255,0.3);
            transform: scale(1.05);
        }
        
        .play-audio-btn.playing {
            background: #4CAF50;
            color: white;
        }
        
        .image-message {
            margin: 8px 0;
        }
        
        .chat-image {
            max-width: 250px;
            max-height: 200px;
            border-radius: 12px;
            cursor: pointer;
            transition: transform 0.3s ease;
            object-fit: cover;
        }
        
        .chat-image:hover {
            transform: scale(1.02);
        }
        
        .file-message {
            margin: 8px 0;
        }
        
        .file-link {
            color: #4CAF50;
            text-decoration: none;
            font-weight: 500;
        }
        
        .file-link:hover {
            text-decoration: underline;
        }
        
        /* Image modal */
        .image-modal {
            display: none;
            position: fixed;
            z-index: 10000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.9);
            backdrop-filter: blur(5px);
        }
        
        .image-modal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            max-width: 90%;
            max-height: 90%;
        }
        
        .image-modal img {
            width: 100%;
            height: auto;
            border-radius: 8px;
        }
        
        .image-modal-close {
            position: absolute;
            top: 20px;
            right: 30px;
            color: white;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
            z-index: 10001;
        }
        
        .image-modal-close:hover {
            opacity: 0.7;
        }
        
        
    </style>
</head>
<body>
    <div class="chat-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h3>Student Chats</h3>
                <input type="text" class="search-box" placeholder="Search students..." id="searchInput">
            </div>
            <div class="chat-list" id="chatList">
                <!-- Chat items will be loaded here -->
            </div>
        </div>
        
        <!-- Main Chat Area -->
        <div class="main-chat">
                         <div class="chat-header">
                 <div class="chat-header-left">
                     <button id="backToChats" class="back-to-chats">Back to Chats</button>
                     <div class="chat-title" id="chatTitle">Select a student to start messaging</div>
                 </div>
                 <div class="header-actions">
                     <button id="modeToggle" class="btn ghost" title="Toggle theme">🌙</button>
                      <a class="btn" href="php/api/auth_logout.php">Logout</a>
                 </div>
             </div>
            
            <div class="messages-container" id="messagesContainer">
                <div class="no-chat-selected">
                    <div>
                        <h3>Welcome, <?= htmlspecialchars($username) ?>!</h3>
                        <p>Select a student to start counseling</p>
                    </div>
                </div>
            </div>
            
            <div class="chat-input" id="chatInput" style="display: none;">
                <div class="input-container">
                    <textarea 
                        class="message-input" 
                        placeholder="Type your message..." 
                        id="messageInput"
                        rows="1"
                    ></textarea>
                    <button class="send-btn" id="sendBtn">Send</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Image Modal -->
    <div id="imageModal" class="image-modal">
        <span class="image-modal-close">&times;</span>
        <div class="image-modal-content">
            <img id="modalImage" src="" alt="Full size image">
        </div>
    </div>

    <!-- Hidden file input -->
    <input type="file" id="fileInput" style="display: none;" accept="image/*,video/*,.pdf,.doc,.docx">

    <script>
        window.currentUser = {
            id: <?= (int)$user_id ?>,
            username: '<?= htmlspecialchars($username) ?>',
            role: '<?= htmlspecialchars($role) ?>'
        };
        
        let currentChat = null;
        // Track which chat username is currently open for notification suppression
        window.activeChatUsername = '';
        window.currentChat = null; // Global reference for notification system
        let chatPolling = null;
        let notificationPolling = null;
        let lastNotificationCount = 0;
        
                 // Smart chat list updating with completely invisible refresh
         let lastChatData = null;
         let isRefreshing = false;
         async function loadChatList() {
             if (isRefreshing) return;
             isRefreshing = true;
             
             try {
                 const response = await fetch('php/api/get_counselor_chats.php');
                 const data = await response.json();
                 
                 if (data.ok) {
                     const chatList = document.getElementById('chatList');
                     
                     if (data.chats.length === 0) {
                         chatList.innerHTML = '<div style="color: rgba(255,255,255,0.7); text-align: center; padding: 20px;">No students have messaged you yet</div>';
                         isRefreshing = false;
                         return;
                     }
                     
                     // Check if data actually changed
                     const currentData = JSON.stringify(data.chats);
                     if (lastChatData === currentData) {
                         isRefreshing = false;
                         return;
                     }
                     lastChatData = currentData;
                     
                     // Store current scroll position and active state
                     const scrollTop = chatList.scrollTop;
                     const activeChatId = document.querySelector('.chat-item.active')?.dataset.chatId;
                     
                     // Get old chat states for comparison
                     const oldChats = Array.from(chatList.children).map(item => ({
                         id: item.dataset.chatId,
                         unread: item.querySelector('.new-message-indicator') !== null,
                         lastMessage: item.querySelector('.chat-last-message')?.textContent
                     }));
                     
                     // Create new content
                     let newContent = '';
                     
                     data.chats.forEach(chat => {
                        const showOnlineIndicator = chat.is_online == 1;
                        const showNewMessageIndicator = chat.unread_count > 0;
                        
                        newContent += `
                            <div class="chat-item" data-chat-id="${chat.id}" data-username="${chat.username}">
                                <div class="chat-avatar">
                                    ${chat.username.charAt(0).toUpperCase()}
                                    ${showOnlineIndicator ? '<div class="online-indicator"></div>' : '<div class="offline-indicator"></div>'}
                                    ${showNewMessageIndicator ? '<div class="new-message-indicator"></div>' : ''}
                                </div>
                                <div class="chat-info">
                                    <div class="chat-name">${chat.username} ${showOnlineIndicator ? '🟢' : ''}</div>
                                    <div class="chat-details">${chat.age} years, ${chat.gender}</div>
                                    <div class="chat-last-message">${chat.last_message || 'No messages yet'}</div>
                                </div>
                            </div>
                        `;
                        
                    });
                     
                     // Update content smoothly without flickering
                     chatList.innerHTML = newContent;
                     
                     // Restore scroll position and active state
                     chatList.scrollTop = scrollTop;
                     if (activeChatId) {
                         const activeItem = document.querySelector(`[data-chat-id="${activeChatId}"]`);
                         if (activeItem) activeItem.classList.add('active');
                     }
                     
                     // Add click handlers
                     document.querySelectorAll('.chat-item').forEach(item => {
                         item.addEventListener('click', () => {
                             selectChat(item.dataset.chatId);
                         });
                     });
                 }
             } catch (error) {
                 console.error('Error loading chat list:', error);
             } finally {
                 isRefreshing = false;
             }
         }
        
                 // Back to chats functionality
        document.getElementById('backToChats').addEventListener('click', () => {
           // Mobile: Hide chat view and show sidebar
           if (window.innerWidth <= 768) {
               document.querySelector('.main-chat').classList.remove('mobile-active');
               document.querySelector('.sidebar').classList.remove('mobile-hidden');
           }
           
           // Hide chat input and show welcome message
           document.getElementById('chatInput').style.display = 'none';
           document.getElementById('backToChats').classList.remove('visible');
           
           // Reset chat title
           document.getElementById('chatTitle').textContent = 'Select a student to start counseling';
           
           // Clear active chat
           document.querySelectorAll('.chat-item').forEach(item => {
               item.classList.remove('active');
           });
           
           // Reset current chat
           currentChat = null;
           window.currentChat = null;
           window.activeChatUsername = '';
           
           // Show welcome message
           const container = document.getElementById('messagesContainer');
           if (container) {
               container.innerHTML = `
                   <div class="no-chat-selected">
                       <div>
                           <h3>Welcome, ${window.currentUser.username}!</h3>
                           <p>Select a student from the list to start chatting.</p>
                       </div>
                   </div>
               `;
           }
           
           // Clear polling
           if (chatPolling) {
               clearInterval(chatPolling);
               chatPolling = null;
           }
       });
        
        // Select a chat
        async function selectChat(chatId) {
            // Mobile: Show chat view and hide sidebar
            if (window.innerWidth <= 768) {
                document.querySelector('.main-chat').classList.add('mobile-active');
                document.querySelector('.sidebar').classList.add('mobile-hidden');
            }
            
            // Remove active class from all chat items
            document.querySelectorAll('.chat-item').forEach(item => {
                item.classList.remove('active');
            });
            
            // Add active class to selected chat
            const selectedChatItem = document.querySelector(`[data-chat-id="${chatId}"]`);
            if (selectedChatItem) {
                selectedChatItem.classList.add('active');
                // Set active chat username for notification suppression
                const nameEl = selectedChatItem.querySelector('.chat-name');
                if (nameEl) {
                    window.activeChatUsername = nameEl.textContent.trim().replace(/\s*🟢\s*$/, '');
                } else if (selectedChatItem.dataset.username) {
                    window.activeChatUsername = selectedChatItem.dataset.username.trim();
                }
            }
            
            currentChat = chatId;
            window.currentChat = chatId; // Update global reference for notification system
             
             // Clear message cache for this chat to force reload
             if (messageCache[chatId]) {
                 delete messageCache[chatId];
             }
             if (lastMessageIds[chatId]) {
                 delete lastMessageIds[chatId];
             }
             
             // Show chat input and back button
             document.getElementById('chatInput').style.display = 'block';
             document.getElementById('backToChats').classList.add('visible');
             
             // Load messages with force reload for initial load
             await loadMessages(chatId, true);
             
             // Start polling for new messages every 0.5 seconds for instant messaging
             if (chatPolling) clearInterval(chatPolling);
             chatPolling = setInterval(() => loadMessages(chatId), 500);
         }
        
        // Seamless message loading with smart updates
        let lastMessageIds = {};
        let messageCache = {};
        
        async function loadMessages(chatId, forceReload = false) {
            try {
                const response = await fetch(`php/api/get_counselor_messages.php?chat_id=${chatId}`);
                const data = await response.json();
                
                if (data.ok) {
                    const container = document.getElementById('messagesContainer');
                    document.getElementById('chatTitle').textContent = `Chat with ${data.student_name}`;
                    
                    // Get current message IDs for comparison
                    const currentMessageIds = data.messages.map(m => m.id);
                    const currentIdsString = currentMessageIds.join(',');
                    
                    // Skip update if no changes and not forced reload
                    if (!forceReload && lastMessageIds[chatId] === currentIdsString) {
                        return;
                    }
                    
                    // Determine if we need full reload or just append new messages
                    const needsFullReload = forceReload || !lastMessageIds[chatId];
                    let newMessages = [];
                    
                    if (!needsFullReload && lastMessageIds[chatId]) {
                        const lastIds = lastMessageIds[chatId].split(',').filter(id => id);
                        newMessages = data.messages.filter(msg => !lastIds.includes(msg.id.toString()));
                    }
                    
                    lastMessageIds[chatId] = currentIdsString;
                    
                    // Store current scroll position
                    const wasAtBottom = container.scrollTop + container.clientHeight >= container.scrollHeight - 10;
                    const oldScrollTop = container.scrollTop;
                    
                    if (needsFullReload) {
                        // Full reload - render all messages
                        renderAllMessages(container, data.messages);
                    } else if (newMessages.length > 0) {
                        // Append only new messages
                        appendNewMessages(container, newMessages);
                    }
                    
                    // Scroll management
                    if (needsFullReload || wasAtBottom) {
                        container.scrollTop = container.scrollHeight;
                    }
                } else {
                    console.error('Failed to load messages:', data.error);
                }
            } catch (error) {
                console.error('Error loading messages:', error);
            }
        }
        
        function renderAllMessages(container, messages) {
            let content = '';
            messages.forEach(message => {
                content += createMessageHTML(message);
            });
            container.innerHTML = content;
        }
        
        function appendNewMessages(container, newMessages) {
            const wasAtBottom = container.scrollTop + container.clientHeight >= container.scrollHeight - 10;
            
            newMessages.forEach(message => {
                const messageElement = document.createElement('div');
                messageElement.innerHTML = createMessageHTML(message);
                const messageDiv = messageElement.firstElementChild;
                
                // Add smooth animation for new messages
                messageDiv.style.opacity = '0';
                messageDiv.style.transform = 'translateY(20px)';
                container.appendChild(messageDiv);
                
                // Animate in
                setTimeout(() => {
                    messageDiv.style.transition = 'all 0.3s ease';
                    messageDiv.style.opacity = '1';
                    messageDiv.style.transform = 'translateY(0)';
                }, 10);
            });
            
            // Auto-scroll if user was at bottom
            if (wasAtBottom) {
                setTimeout(() => {
                    container.scrollTop = container.scrollHeight;
                }, 50);
            }
        }
        
        function createMessageHTML(message) {
                        let messageContent = message.message_text;
                        let mediaContent = '';
                        
                        // Handle audio attachments
                        if (message.audio_attachment) {
                            mediaContent = `
                                <div class="audio-message">
                                    <button class="play-audio-btn" onclick="playAudio('uploads/voices/${message.audio_attachment}', this)">
                                        ▶️ Play Voice Message
                                    </button>
                                    <audio style="display: none;" preload="none">
                                        <source src="uploads/voices/${message.audio_attachment}" type="audio/wav">
                                        <source src="uploads/voices/${message.audio_attachment}" type="audio/mpeg">
                                    </audio>
                                </div>
                            `;
                        }
                        
                        // Handle media attachments
                        if (message.file_attachment) {
                            const fileExt = message.file_attachment.split('.').pop().toLowerCase();
                            const fileName = message.message_text.replace('📎 ', '');
                            
                            if (['jpg', 'jpeg', 'png', 'gif', 'webp', 'heic', 'heif'].includes(fileExt)) {
                                mediaContent = `
                                    <div class="image-message">
                                        <img src="uploads/${message.file_attachment}" 
                                             alt="${fileName}" 
                                             class="chat-image"
                                             onclick="openImageModal('uploads/${message.file_attachment}')"
                                             loading="lazy"
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                        <div class="file-fallback" style="display:none;">
                                            <a href="uploads/${message.file_attachment}" target="_blank" class="file-link">
                                                🖼️ ${fileName}
                                            </a>
                                        </div>
                                    </div>
                                `;
                            } else if (['mp4', 'webm', 'mov', 'avi'].includes(fileExt)) {
                                mediaContent = `
                                    <div class="video-message">
                                        <video controls class="chat-video" preload="metadata">
                                            <source src="uploads/${message.file_attachment}" type="video/${fileExt === 'mov' ? 'quicktime' : fileExt}">
                                            Your browser does not support the video tag.
                                        </video>
                                        <div class="media-info">${fileName}</div>
                                    </div>
                                `;
                            } else if (['mp3', 'wav', 'ogg', 'm4a'].includes(fileExt)) {
                                mediaContent = `
                                    <div class="audio-message">
                                        <div class="audio-player">
                                            <button class="play-audio-btn" onclick="toggleAudio(this, 'uploads/${message.file_attachment}')">
                                                ▶️ Play Audio
                                            </button>
                                            <audio preload="metadata">
                                                <source src="uploads/${message.file_attachment}" type="audio/${fileExt === 'm4a' ? 'mp4' : fileExt}">
                                            </audio>
                                            <div class="audio-info">${fileName}</div>
                                        </div>
                                    </div>
                                `;
                            } else {
                                mediaContent = `
                                    <div class="file-message">
                                        <a href="uploads/${message.file_attachment}" target="_blank" class="file-link">
                                            📎 ${fileName}
                                        </a>
                                    </div>
                                `;
                            }
                        }
                        
                        return `
                            <div class="message ${message.sender_id == window.currentUser.id ? 'sent' : 'received'}">
                                <div class="message-content">
                                    ${messageContent}
                                    ${mediaContent}
                                </div>
                                <div class="message-time">${new Date(message.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}</div>
                            </div>
                        `;
        }
        
                 // Send message with completely invisible refresh
         async function sendMessage() {
             const input = document.getElementById('messageInput');
             const message = input.value.trim();
             
             if (!message || !currentChat) return;
             
             // Clear input immediately for instant feedback
             input.value = '';
             
             // Send message in background without any visual feedback
            const formData = new FormData();
            formData.append('text', message);
            formData.append('to', currentChat);
             
             fetch('php/api/send_message.php', {
                 method: 'POST',
                 body: formData
             }).then(response => response.json())
             .then(data => {
                 if (!data.ok) {
                     console.error('Message send error:', data.msg);
                 }
             }).catch(error => {
                 console.error('Error sending message:', error);
             });
             
             // Background refresh without any visual indication
             setTimeout(() => {
                 loadMessages(currentChat);
                 loadChatList();
             }, 100);
         }
        
        // Auto-resize textarea
        document.getElementById('messageInput').addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 100) + 'px';
        });
        
        // Send message on Enter (but allow Shift+Enter for new line)
        document.getElementById('messageInput').addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });
        
        // Send button click
        document.getElementById('sendBtn').addEventListener('click', sendMessage);
        
        
        
        // Audio player functionality
        function toggleAudio(button, src) {
            const audio = button.nextElementSibling;
            
            // Stop all other audio first
            document.querySelectorAll('.audio-message audio').forEach(otherAudio => {
                if (otherAudio !== audio && !otherAudio.paused) {
                    otherAudio.pause();
                    otherAudio.currentTime = 0;
                    const otherBtn = otherAudio.previousElementSibling;
                    otherBtn.textContent = '▶️ Play Audio';
                    otherBtn.classList.remove('playing');
                }
            });
            
            if (audio.paused) {
                audio.play();
                button.textContent = '⏸️ Pause';
                button.classList.add('playing');
                
                audio.onended = () => {
                    button.textContent = '▶️ Play Audio';
                    button.classList.remove('playing');
                };
            } else {
                audio.pause();
                button.textContent = '▶️ Play Audio';
                button.classList.remove('playing');
            }
        }
        
        // Audio playback (legacy voice messages)
        function playAudio(src, button) {
            const audio = button.nextElementSibling;
            
            if (audio.paused) {
                // Stop all other audio
                document.querySelectorAll('.play-audio-btn').forEach(btn => {
                    const otherAudio = btn.nextElementSibling;
                    if (!otherAudio.paused) {
                        otherAudio.pause();
                        btn.innerHTML = '▶️ Play Voice Message';
                        btn.classList.remove('playing');
                    }
                });
                
                audio.src = src;
                audio.play();
                button.innerHTML = '⏸️ Pause';
                button.classList.add('playing');
                
                audio.onended = () => {
                    button.innerHTML = '▶️ Play Voice Message';
                    button.classList.remove('playing');
                };
            } else {
                audio.pause();
                button.innerHTML = '▶️ Play Voice Message';
                button.classList.remove('playing');
            }
        }
        
        // Image modal
        function openImageModal(src) {
            const modal = document.getElementById('imageModal');
            const modalImg = document.getElementById('modalImage');
            modal.style.display = 'block';
            modalImg.src = src;
        }
        
        // Close image modal
        document.querySelector('.image-modal-close').addEventListener('click', function() {
            document.getElementById('imageModal').style.display = 'none';
        });
        
        document.getElementById('imageModal').addEventListener('click', function(e) {
            if (e.target === this) {
                this.style.display = 'none';
            }
        });
        
        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            document.querySelectorAll('.chat-item').forEach(item => {
                const name = item.querySelector('.chat-name').textContent.toLowerCase();
                if (name.includes(searchTerm)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        });
        
        
        // Theme toggle is now handled automatically by theme.js
        
        // Force update theme button specifically for counselor interface
        function updateCounselorThemeButton() {
            const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
            const modeToggle = document.getElementById('modeToggle');
            if (modeToggle) {
                const newIcon = currentTheme === 'dark' ? '☀️' : '🌙';
                modeToggle.innerHTML = newIcon;
                modeToggle.title = currentTheme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode';
            }
        }
        
        // Update immediately and on theme changes
        setTimeout(updateCounselorThemeButton, 50);
        setTimeout(updateCounselorThemeButton, 200);
        setTimeout(updateCounselorThemeButton, 500);
        window.addEventListener('themeChanged', updateCounselorThemeButton);
        
        // Also override the click handler to ensure immediate update
        document.getElementById('modeToggle').addEventListener('click', () => {
            setTimeout(updateCounselorThemeButton, 10);
        });
        
        
        // Initialize chat functionality when page loads
        function initializeChat() {
            // Old notification polling removed - using enhanced notification system
            
            // Load initial chat list
            loadChatList().catch(console.error);
            
            // Set up chat list auto-refresh with visibility awareness
            let visibilityChange, hidden;
            if (typeof document.hidden !== 'undefined') {
                hidden = 'hidden';
                visibilityChange = 'visibilitychange';
            } else if (typeof document.msHidden !== 'undefined') {
                hidden = 'msHidden';
                visibilityChange = 'msvisibilitychange';
            } else if (typeof document.webkitHidden !== 'undefined') {
                hidden = 'webkitHidden';
                visibilityChange = 'webkitvisibilitychange';
            }
            
            let refreshInterval;
            
            function startAutoRefresh() {
                refreshInterval = setInterval(() => {
                    if (!document[hidden]) {
                        loadChatList();
                    }
                }, 500); // Reduced to 500ms for real-time updates
            }
            
            function stopAutoRefresh() {
                if (refreshInterval) {
                    clearInterval(refreshInterval);
                    refreshInterval = null;
                }
            }
            
            // Start auto-refresh
            startAutoRefresh();
            
            // Handle visibility changes
            if (visibilityChange) {
                document.addEventListener(visibilityChange, function() {
                    if (document[hidden]) {
                        stopAutoRefresh();
                    } else {
                        loadChatList(); // Immediate refresh when becoming visible
                        startAutoRefresh();
                    }
                });
            }
            
            // Check if we need to open a specific chat from URL parameter
            const urlParams = new URLSearchParams(window.location.search);
            const chatParam = urlParams.get('chat');
            if (chatParam) {
              // Wait for chat list to load, then find and select the specific chat
              const waitForChatAndSelect = () => {
                const chatItems = document.querySelectorAll('.chat-item');
                let foundChat = false;
                
                for (let item of chatItems) {
                  const usernameSelectors = ['.chat-info h4', '.chat-username', '.chat-name', '.chat-info .chat-name'];
                  
                  for (let selector of usernameSelectors) {
                    const usernameEl = item.querySelector(selector);
                    if (usernameEl && usernameEl.textContent.trim() === chatParam) {
                      item.click();
                      foundChat = true;
                      break;
                    }
                  }
                  
                  if (foundChat) break;
                }
                
                // If not found, try again after a short delay
                if (!foundChat && chatItems.length > 0) {
                  setTimeout(waitForChatAndSelect, 500);
                }
              };
              
              setTimeout(waitForChatAndSelect, 1000);
            }
        }
        
        // Start everything when page loads
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initializeChat);
        } else {
            initializeChat();
        }
        
        
        // Theme is already handled by theme.js
        
        // Update online status periodically - more frequently for better accuracy
        setInterval(async () => {
            try {
                await fetch('php/api/update_online_status.php');
            } catch (error) {
                console.error('Failed to update online status:', error);
            }
        }, 10000); // Every 10 seconds for better real-time status
        
        // Also update when page becomes visible
        document.addEventListener('visibilitychange', async () => {
            if (!document.hidden) {
                try {
                    await fetch('php/api/update_online_status.php');
                } catch (error) {
                    console.error('Failed to update online status:', error);
                }
            }
        });
        
        // Mobile viewport and keyboard handling
        let initialViewportHeight = window.innerHeight;
        let isKeyboardOpen = false;
        
        // Function to handle viewport changes (keyboard open/close detection)
        function handleViewportChange() {
            const currentHeight = window.innerHeight;
            const heightDifference = initialViewportHeight - currentHeight;
            const threshold = 150; // Minimum height change to consider keyboard open
            
            if (heightDifference > threshold && !isKeyboardOpen) {
                // Keyboard opened
                isKeyboardOpen = true;
                document.body.classList.add('keyboard-open');
                
                // Scroll to bottom of messages to keep input visible
                const messagesContainer = document.getElementById('messagesContainer');
                if (messagesContainer) {
                    setTimeout(() => {
                        messagesContainer.scrollTop = messagesContainer.scrollHeight;
                    }, 100);
                }
            } else if (heightDifference <= threshold && isKeyboardOpen) {
                // Keyboard closed
                isKeyboardOpen = false;
                document.body.classList.remove('keyboard-open');
            }
        }
        
        // Listen for viewport changes
        window.addEventListener('resize', handleViewportChange);
        window.addEventListener('orientationchange', () => {
            setTimeout(() => {
                initialViewportHeight = window.innerHeight;
                handleViewportChange();
            }, 500);
        });
        
        // Visual Viewport API support (better keyboard detection)
        if (window.visualViewport) {
            window.visualViewport.addEventListener('resize', () => {
                const heightDifference = window.innerHeight - window.visualViewport.height;
                const threshold = 150;
                
                if (heightDifference > threshold && !isKeyboardOpen) {
                    isKeyboardOpen = true;
                    document.body.classList.add('keyboard-open');
                    
                    const messagesContainer = document.getElementById('messagesContainer');
                    if (messagesContainer) {
                        setTimeout(() => {
                            messagesContainer.scrollTop = messagesContainer.scrollHeight;
                        }, 100);
                    }
                } else if (heightDifference <= threshold && isKeyboardOpen) {
                    isKeyboardOpen = false;
                    document.body.classList.remove('keyboard-open');
                }
            });
        }
        
        // Handle input focus/blur for additional keyboard detection
        const messageInput = document.getElementById('messageInput');
        if (messageInput) {
            messageInput.addEventListener('focus', () => {
                setTimeout(() => {
                    const messagesContainer = document.getElementById('messagesContainer');
                    if (messagesContainer) {
                        messagesContainer.scrollTop = messagesContainer.scrollHeight;
                    }
                }, 300);
            });
            
            // Prevent zoom on iOS
            messageInput.addEventListener('touchstart', (e) => {
                if (messageInput.style.fontSize !== '16px') {
                    messageInput.style.fontSize = '16px';
                }
            });
        }
        
        // Handle window resize for mobile/desktop switching
        window.addEventListener('resize', () => {
            if (window.innerWidth > 768) {
                // Desktop: Remove mobile classes
                document.querySelector('.main-chat').classList.remove('mobile-active');
                document.body.classList.remove('keyboard-open');
                isKeyboardOpen = false;
            }
        });
        
        // Initialize mobile state on page load
        document.addEventListener('DOMContentLoaded', () => {
            initialViewportHeight = window.innerHeight;
            
            if (window.innerWidth <= 768) {
                // Mobile: Ensure chat view is hidden initially
                document.querySelector('.main-chat').classList.remove('mobile-active');
            }
            
            // Set initial font size to prevent zoom on iOS
            const messageInput = document.getElementById('messageInput');
            if (messageInput && /iPad|iPhone|iPod/.test(navigator.userAgent)) {
                messageInput.style.fontSize = '16px';
            }
        });
        
        // Initialize Enhanced Notification System
        if (typeof EnhancedNotificationSystem !== 'undefined') {
            window.notificationSystem = new EnhancedNotificationSystem();
        }
        
        // Global showNotification function for compatibility
        function showNotification(message, type = 'info') {
          // Create notification element
          const notification = document.createElement('div');
          notification.className = 'notification-toast show';
          notification.innerHTML = `
            <div class="notification-content">${message}</div>
            <button class="close-notification">×</button>
          `;
          
          // Add unique ID for tracking
          const notificationId = 'notif_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
          notification.id = notificationId;
          
          // Add close button functionality
          const closeBtn = notification.querySelector('.close-notification');
          closeBtn.onclick = () => {
            removeNotification(notification);
          };
          
          // Add to page
          document.body.appendChild(notification);
          console.log('Notification created:', notificationId);
          
          // Force auto-dismiss after 10 seconds - multiple fallbacks
          const autoDismissTimer = setTimeout(() => {
            console.log('Auto-dismissing notification:', notificationId);
            removeNotification(notification);
          }, 10000);
          
          // Store timer reference on element for potential cleanup
          notification.autoDismissTimer = autoDismissTimer;
        }
        
        // Helper function to remove notifications
        function removeNotification(notification) {
          if (!notification || !notification.parentElement) return;
          
          console.log('Removing notification:', notification.id);
          
          // Clear any pending timer
          if (notification.autoDismissTimer) {
            clearTimeout(notification.autoDismissTimer);
          }
          
          // Animate out
          notification.style.transition = 'all 0.3s ease';
          notification.style.opacity = '0';
          notification.style.transform = 'translateX(100%)';
          notification.classList.remove('show');
          
          // Remove from DOM
          setTimeout(() => {
            if (notification.parentElement) {
              notification.remove();
              console.log('Notification removed from DOM:', notification.id);
            }
          }, 300);
        }
    </script>
</body>
</html>
