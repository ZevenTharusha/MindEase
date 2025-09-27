<?php
require_once __DIR__.'/php/config.php';
require_once __DIR__.'/php/utils/auth.php';

// Ensure user is logged in and is a student
auth_require();
if (auth_role() !== 'student') {
    header('Location: login.php');
    exit;
}

// Get user info
$user_id = auth_user();
$username = auth_username();
$role = auth_role();
?>
<!doctype html>
<html lang="en">
<head>
  <?php $cssHref = dirname($_SERVER['SCRIPT_NAME']) . '/assets/css/styles.css'; ?>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Chat — School Support</title>
  <link rel="stylesheet" href="<?= $cssHref ?>">
  <script src="assets/js/theme.js"></script>
  <script src="assets/js/enhanced-notification-system.js"></script>
  <style>
    .chat-container {
      display: flex;
      height: 100vh;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      position: relative;
    }
    
    /* Button styles for consistent visibility */
    .btn { 
      display:inline-flex; align-items:center; justify-content:center; 
      padding:10px 14px; border-radius:22px; border:1px solid transparent; 
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color:#fff; text-decoration:none; font-weight:500;
    }
    .btn:hover { filter: brightness(1.06); }
    .btn.ghost { 
      background: transparent; border-color: rgba(255,255,255,.6); color:#fff; 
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
    
    .search-box {
      width: 100%;
      padding: 10px;
      border: 1px solid rgba(0,0,0,0.2);
      border-radius: 8px;
      background: rgba(255,255,255,0.9);
      color: #333;
      margin-bottom: 15px;
      font-size: 14px;
    }
    
    .search-box::placeholder {
      color: #666;
    }
    
    /* Light mode overrides */
    [data-theme="light"] .search-box {
      border: 1px solid rgba(0,0,0,0.2);
      background: rgba(255,255,255,0.9);
      color: #333;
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
    
    [data-theme="dark"] .search-box {
      border: 1px solid rgba(71, 85, 105, 0.3);
      background: rgba(15, 23, 42, 0.8);
      color: white;
    }
    
    [data-theme="dark"] .search-box::placeholder {
      color: rgba(255,255,255,0.7);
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
    
    /* removed explicit offline red indicator per requirements */
    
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
      color: white;
      margin-bottom: 4px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    
    .chat-last-message {
      font-size: 12px;
      color: rgba(255,255,255,0.7);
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
    
          .chat-input {
      padding: 20px;
      background: rgba(255,255,255,0.1);
      backdrop-filter: blur(10px);
      border-top: 1px solid rgba(255,255,255,0.2);
      flex-shrink: 0;
    }
    
     .chat-header {
       padding: 20px;
       background: rgba(255,255,255,0.1);
       backdrop-filter: blur(10px);
       border-bottom: 1px solid rgba(255,255,255,0.2);
       display: flex;
       align-items: center;
       justify-content: space-between;
       min-height: 60px;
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
      display: flex;
      align-items: center;
      justify-content: flex-end;
      gap: 5px;
    }
    
    .security-badge {
      font-size: 10px;
      color: #10b981;
      opacity: 0.8;
      cursor: help;
    }
    
    /* Exercise Panel Styles */
    .exercise-panel {
      position: absolute;
      top: 0;
      right: 0;
      width: 320px;
      height: 100%;
      background: rgba(255,255,255,0.1);
      backdrop-filter: blur(10px);
      border-left: 1px solid rgba(255,255,255,0.2);
      z-index: 1000;
      transform: translateX(100%);
      transition: transform 0.3s ease;
    }
    
    .exercise-panel.show {
      transform: translateX(0);
    }
    
    .exercise-panel-header {
      padding: 20px;
      border-bottom: 1px solid rgba(255,255,255,0.2);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    
    .exercise-panel-header h4 {
      margin: 0;
      color: white;
      font-size: 16px;
      font-weight: 600;
    }
    
    .close-panel {
      background: none;
      border: none;
      color: white;
      font-size: 20px;
      cursor: pointer;
      padding: 5px;
      border-radius: 50%;
      width: 30px;
      height: 30px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background 0.2s ease;
    }
    
    .close-panel:hover {
      background: rgba(255,255,255,0.1);
    }
    
    .exercise-recommendations {
      padding: 20px;
      overflow-y: auto;
      height: calc(100% - 80px);
    }
    
    .exercise-suggestion {
      background: rgba(255,255,255,0.1);
      border-radius: 15px;
      padding: 15px;
      margin-bottom: 15px;
      transition: all 0.2s ease;
      cursor: pointer;
    }
    
    .exercise-suggestion:hover {
      background: rgba(255,255,255,0.15);
      transform: translateY(-2px);
    }
    
    .exercise-suggestion .exercise-icon {
      font-size: 24px;
      margin-bottom: 8px;
    }
    
    .exercise-suggestion .exercise-name {
      font-weight: 600;
      color: white;
      margin-bottom: 5px;
      font-size: 14px;
    }
    
    .exercise-suggestion .exercise-desc {
      font-size: 12px;
      color: rgba(255,255,255,0.8);
      line-height: 1.4;
    }
    
       display: flex;
       gap: 8px;
       align-items: center;
     }
     
     .action-btn {
       background: rgba(255,255,255,0.2);
       border: 1px solid rgba(255,255,255,0.3);
       color: white;
       padding: 8px;
       border-radius: 50%;
       cursor: pointer;
       transition: all 0.3s ease;
       width: 36px;
       height: 36px;
       display: flex;
       align-items: center;
       justify-content: center;
     }
     
     .action-btn:hover {
       background: rgba(255,255,255,0.3);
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
    
    .input-container {
      display: flex;
      align-items: flex-end;
      gap: 12px;
      width: 100%;
      max-width: 100%;
    }
    
    .send-btn {
      padding: 12px 20px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border: none;
      border-radius: 20px;
      cursor: pointer;
      font-weight: 500;
      transition: all 0.3s ease;
      flex-shrink: 0;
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
    
    .typing-indicator {
      padding: 10px 20px;
      color: rgba(255,255,255,0.7);
      font-style: italic;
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
    
    .no-chat-selected {
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100%;
      color: rgba(255,255,255,0.7);
      font-size: 18px;
    }

    /* Notification styles */
    .notification-toast {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background: white;
      color: #333;
      padding: 15px 20px;
      border-radius: 8px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
      z-index: 10000;
      max-width: 350px;
      transform: translateX(120%);
      opacity: 0;
      transition: transform 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55), 
                 opacity 0.3s ease,
                 box-shadow 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 15px;
      border-left: 4px solid #4CAF50;
      margin-bottom: 10px;
      backdrop-filter: blur(10px);
      background-color: rgba(255, 255, 255, 0.95);
    }
    
    [data-theme="dark"] .notification-toast {
      background-color: rgba(30, 30, 30, 0.95);
      color: #f0f0f0;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
    }
    
    .notification-toast.show {
      transform: translateX(0);
      opacity: 1;
    }
    
    .notification-toast:hover {
      box-shadow: 0 6px 25px rgba(0, 0, 0, 0.25);
    }
    
    .notification-content {
      flex: 1;
      font-size: 14px;
      line-height: 1.5;
    }
    
    .close-notification {
      background: rgba(0, 0, 0, 0.1);
      border: none;
      width: 24px;
      height: 24px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      cursor: pointer;
      color: #666;
      padding: 0;
      flex-shrink: 0;
      transition: all 0.2s ease;
    }
    
    .close-notification:hover {
      background: rgba(0, 0, 0, 0.15);
      color: #333;
    }
    
    [data-theme="dark"] .close-notification {
      background: rgba(255, 255, 255, 0.1);
      color: #aaa;
    }
    
    [data-theme="dark"] .close-notification:hover {
      background: rgba(255, 255, 255, 0.2);
      color: #fff;
    }
    
    .notification-toast.new_message {
      border-left-color: #4CAF50;
    }
    
    .notification-toast.status {
      border-left-color: #2196F3;
    }
    
    .notification-toast.suggestion {
      border-left-color: #FF9800;
    }
    
    .ai-chat-button {
      background: #4CAF50;
      color: white;
      border: none;
      padding: 6px 12px;
      border-radius: 6px;
      margin-top: 10px;
      cursor: pointer;
      font-size: 13px;
      display: inline-block;
      transition: all 0.2s ease;
      text-align: center;
    }
    
    .ai-chat-button:hover {
      background: #43A047;
      transform: translateY(-1px);
      box-shadow: 0 2px 8px rgba(76, 175, 80, 0.3);
    }
    
    /* Stack notifications */
    .notification-toast {
      margin-bottom: 10px;
    }
    
    .notification-toast:last-child {
      margin-bottom: 20px;
    }
    
    /* Animation for new notifications */
    @keyframes slideIn {
      from {
        transform: translateX(120%);
        opacity: 0;
      }
      to {
        transform: translateX(0);
        opacity: 1;
      }
    }
    
    .notification-toast {
      animation: slideIn 0.4s cubic-bezier(0.68, -0.55, 0.27, 1.55) forwards;
        line-height: 1.4;
    }
    
    .close-notification {
        background: none;
        border: none;
        color: rgba(255,255,255,0.6);
        font-size: 22px;
        cursor: pointer;
        padding: 0 0 0 10px;
        line-height: 1;
        transition: color 0.2s ease;
    }
    
    .close-notification:hover {
        color: white;
    }
    
    /* AI Chat Button */
    .ai-chat-button {
        display: block;
        margin-top: 10px;
        padding: 6px 12px;
        background: rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.2);
        color: white;
        border-radius: 4px;
        cursor: pointer;
        font-size: 13px;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }

    .notification-toast button:hover {
        background-color: #4CAF50;
        transform: scale(1.1);
    }
    
    /* Sidebar theme toggle button */
    .sidebar-theme-toggle {
        background: rgba(255,255,255,0.2);
        border: 1px solid rgba(255,255,255,0.3);
        color: white;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 16px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    
    .sidebar-theme-toggle:hover {
        background: rgba(255,255,255,0.3);
        transform: scale(1.1);
    }
    
    [data-theme="dark"] .sidebar-theme-toggle {
        background: rgba(71, 85, 105, 0.3);
        border: 1px solid rgba(71, 85, 105, 0.5);
    }
    
    [data-theme="dark"] .sidebar-theme-toggle:hover {
        background: rgba(71, 85, 105, 0.4);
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
    
    .chat-video {
        max-width: 300px;
        max-height: 200px;
        border-radius: 12px;
        background: rgba(0,0,0,0.1);
    }
    
    .video-message {
        margin: 8px 0;
    }
    
    .media-info {
        font-size: 12px;
        opacity: 0.8;
        margin-top: 4px;
        word-break: break-word;
    }
    
    .audio-player {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 12px;
        background: rgba(255,255,255,0.1);
        border-radius: 20px;
        margin: 8px 0;
    }
    
    .play-audio-btn {
        background: rgba(255,255,255,0.2);
        border: 1px solid rgba(255,255,255,0.3);
        color: white;
        padding: 6px 12px;
        border-radius: 15px;
        cursor: pointer;
        font-size: 12px;
        transition: all 0.3s ease;
        white-space: nowrap;
    }
    
    .play-audio-btn:hover {
        background: rgba(255,255,255,0.3);
        transform: scale(1.05);
    }
    
    .play-audio-btn.playing {
        background: #4CAF50;
        color: white;
    }
    
    .audio-info {
        font-size: 11px;
        opacity: 0.8;
        word-break: break-word;
    }
    
    .file-fallback {
        padding: 8px;
        background: rgba(255,255,255,0.1);
        border-radius: 8px;
        margin: 4px 0;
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
    
    /* Media input buttons */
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
    
    
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.2); }
        100% { transform: scale(1); }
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
        padding: 12px 15px;
        flex-shrink: 0;
        z-index: 10;
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        min-height: 50px;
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
  </style>
</head>
<body>
  <div class="chat-container">
    <!-- Sidebar -->
    <div class="sidebar">
      <div class="sidebar-header">
        <h3>Counselor Chats</h3>
        <input type="text" class="search-box" placeholder="Search counselors..." id="searchInput">
      </div>
      <div class="chat-list" id="chatList">
        <!-- Chat items will be loaded here -->
      </div>
    </div>
    
    <!-- Main Chat Area -->
    <div class="main-chat">
      <!-- Exercise Recommendations Panel -->
      <div class="exercise-panel" id="exercisePanel" style="display: none;">
        <div class="exercise-panel-header">
          <h4>💡 Suggested Exercises</h4>
          <button class="close-panel" id="closeExercisePanel">×</button>
        </div>
        <div class="exercise-recommendations" id="exerciseRecommendations">
          <!-- Exercise suggestions will appear here -->
        </div>
      </div>
             <div class="chat-header">
         <div class="chat-header-left">
           <button id="backToChats" class="back-to-chats">Back to Chats</button>
           <div class="chat-title" id="chatTitle">Select a chat to start messaging</div>
         </div>
         <div class="header-actions">
           <button id="modeToggle" class="btn ghost" title="Toggle theme">🌙</button>
           <a class="btn" href="exercises.php" title="Mind Relaxing Exercises">🧘 Exercises</a>
           <a class="btn" href="php/api/auth_logout.php">Logout</a>
         </div>
       </div>
      
      <div class="messages-container" id="messagesContainer">
        <div class="no-chat-selected">
          <div>
            <h3>Welcome, <?= htmlspecialchars($username) ?>!</h3>
            <p>Select a counselor or AI to start chatting</p>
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

  <script>
    window.currentUser = {
      id: <?= (int)$user_id ?>,
      username: '<?= htmlspecialchars($username) ?>',
      role: '<?= htmlspecialchars($role) ?>'
    };
    
    let currentChat = null;
    // Track which chat username is currently open for notification suppression
    window.activeChatUsername = '';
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
         const response = await fetch('php/api/get_chat_list.php');
         const data = await response.json();
         
         console.log('Chat list response:', data); // Debug log
         
         if (data.ok) {
           const chatList = document.getElementById('chatList');
           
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
           
           // Add all chats
           data.chats.forEach(chat => {
             const showOnlineIndicator = chat.is_online == 1;
             const showNewMessageIndicator = chat.unread_count > 0;
             
             console.log(`Chat ${chat.username}: unread_count = ${chat.unread_count}, showIndicator = ${showNewMessageIndicator}`);
             
             newContent += `
               <div class="chat-item" data-chat-id="${chat.id}">
                 <div class="chat-avatar">
                   ${chat.id === 'ai' ? '🤖' : chat.username.charAt(0).toUpperCase()}
                   ${showOnlineIndicator ? '<div class="online-indicator"></div>' : ''}
                   ${showNewMessageIndicator ? '<div class="new-message-indicator"></div>' : ''}
                 </div>
                 <div class="chat-info">
                   <div class="chat-name">${chat.username} ${showOnlineIndicator ? '🟢' : ''}</div>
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
      document.getElementById('chatTitle').textContent = 'Select a chat to start messaging';
       
       // Clear active chat
      currentChat = null;
      window.activeChatUsername = '';
       document.querySelectorAll('.chat-item').forEach(item => {
         item.classList.remove('active');
       });
       
       // Stop message polling
       if (chatPolling) {
         clearInterval(chatPolling);
         chatPolling = null;
       }
       
       // Clear messages and show welcome message
       const messagesContainer = document.getElementById('messagesContainer');
       if (messagesContainer) {
         messagesContainer.innerHTML = `
           <div class="no-chat-selected">
             <div>
               <h3>Welcome, ${window.currentUser.username}!</h3>
               <p>Select a counselor or AI to start chatting</p>
             </div>
           </div>
         `;
       }
       
       // Reset current chat
       currentChat = null;
       
       // Stop polling for messages
       if (chatPolling) {
         clearInterval(chatPolling);
         chatPolling = null;
       }
     });

     // Removed legacy hidden file input upload handlers in favor of enhanced flow below

     // Legacy voice recording functionality removed in favor of the enhanced version below.

     // Track online status and notification state
    let lastOnlineStatus = {};
    // Old notification system removed - using enhanced notification system
    
    // Select a chat
    async function selectChat(chatId) {
      // Remove active class from all chat items
      document.querySelectorAll('.chat-item').forEach(item => {
        item.classList.remove('active');
      });
      
      // Add active class to selected chat
      const selectedChatItem = document.querySelector(`[data-chat-id="${chatId}"]`);
      
      // Mobile: Show chat view and hide sidebar
      if (window.innerWidth <= 768) {
        document.querySelector('.main-chat').classList.add('mobile-active');
        document.querySelector('.sidebar').classList.add('mobile-hidden');
      }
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
      
      // Clear offline tracking when switching chats
      clearOfflineTracking();
      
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
      
      // Start polling for new messages every 200ms for ultra-fast messaging
      if (chatPolling) clearInterval(chatPolling);
      chatPolling = setInterval(() => loadMessages(chatId), 200);
    }
    
    // Seamless message loading with smart updates
    let lastMessageIds = {};
    let messageCache = {};
    
    async function loadMessages(chatId, forceReload = false) {
      try {
        const response = await fetch(`php/api/get_messages.php?chat_id=${chatId}`);
        const data = await response.json();
        
        if (data.ok) {
          const container = document.getElementById('messagesContainer');
          
          // Always set from API response (handles Mind Ease Ai display)
          document.getElementById('chatTitle').textContent = data.counselor_name || 'Counselor';
          
          // Get current message IDs
          const currentMessageIds = data.messages.map(m => m.id);
          const lastIds = lastMessageIds[chatId] || [];
          
          // Check if we need to update (new messages or force reload)
          const hasNewMessages = !arraysEqual(currentMessageIds, lastIds);
          
          if (hasNewMessages || forceReload || !messageCache[chatId]) {
            // Store current scroll position and check if user was at bottom
            const wasAtBottom = container.scrollTop + container.clientHeight >= container.scrollHeight - 10;
            
            // Only update if there are actual changes or it's a force reload
            if (forceReload || !messageCache[chatId]) {
              // Full reload - render all messages
              renderAllMessages(container, data.messages);
              messageCache[chatId] = data.messages;
            } else {
              // Incremental update - only add new messages
              const newMessages = data.messages.filter(msg => !lastIds.includes(msg.id));
              if (newMessages.length > 0) {
                // Remove temp messages before adding real ones
                document.querySelectorAll('.temp-message').forEach(tempMsg => {
                  tempMsg.remove();
                });
                appendNewMessages(container, newMessages);
                messageCache[chatId] = data.messages;
              }
            }
            
            // Update message IDs tracking
            lastMessageIds[chatId] = currentMessageIds;
            
            // Smart scroll behavior - only scroll if user was at bottom
            if (wasAtBottom || forceReload) {
              setTimeout(() => {
                container.scrollTop = container.scrollHeight;
              }, 10);
            }
          }
        }
      } catch (error) {
        console.error('Error loading messages:', error);
      }
    }
    
    function arraysEqual(a, b) {
      if (a.length !== b.length) return false;
      for (let i = 0; i < a.length; i++) {
        if (a[i] !== b[i]) return false;
      }
      return true;
    }
    
    function renderAllMessages(container, messages) {
      // Remove all temporary messages before rendering real messages
      container.querySelectorAll('.temp-message').forEach(tempMsg => tempMsg.remove());
      
      let content = '';
      messages.forEach(message => {
        content += createMessageHTML(message);
      });
      container.innerHTML = content;
    }
    
    function appendNewMessages(container, newMessages) {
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
    }
    
    function createMessageHTML(message) {
      let messageContent = message.message_text;
      let mediaContent = '';
      
      // Remove security badge display for cleaner UI
      const securityBadge = '';
      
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
        <div class="message ${message.sender_id == window.currentUser.id ? 'sent' : 'received'}" data-message-id="${message.id}">
          <div class="message-content">
            ${messageContent}
            ${mediaContent}
          </div>
          <div class="message-time">
            ${new Date(message.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}
            ${securityBadge}
          </div>
        </div>
      `;
    }
    
    // Add message to UI instantly for real-time feedback
    function addMessageToUI(message) {
      const container = document.getElementById('messagesContainer');
      if (!container) return;
      
      // Check if user was at bottom before adding message
      const wasAtBottom = container.scrollTop + container.clientHeight >= container.scrollHeight - 10;
      
      // Create message element
      const messageElement = document.createElement('div');
      messageElement.innerHTML = createMessageHTML(message);
      const messageDiv = messageElement.firstElementChild;
      
      // Add temp identifier for potential removal on error
      if (message.is_temp) {
        messageDiv.setAttribute('data-temp-id', message.id);
        messageDiv.classList.add('temp-message');
      }
      
      // Add smooth animation
      messageDiv.style.opacity = '0';
      messageDiv.style.transform = 'translateY(20px)';
      container.appendChild(messageDiv);
      
      // Animate in
      setTimeout(() => {
        messageDiv.style.transition = 'all 0.3s ease';
        messageDiv.style.opacity = '1';
        messageDiv.style.transform = 'translateY(0)';
      }, 10);
      
      // Auto-scroll if user was at bottom
      if (wasAtBottom) {
        setTimeout(() => {
          container.scrollTop = container.scrollHeight;
        }, 50);
      }
    }
    
    // Handle URL parameters for direct chat access
    const urlParams = new URLSearchParams(window.location.search);
    const chatParam = urlParams.get('user') || urlParams.get('chat');
    if (chatParam) {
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
          
          // Special handling for AI chat
          if (chatParam === 'ai' && item.dataset.chatId === 'ai') {
            item.click();
            foundChat = true;
            break;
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
    
    // Prevent duplicate message sending
    let isSending = false;
    
    // Real-time message sending with instant UI feedback
    async function sendMessage() {
      const input = document.getElementById('messageInput');
      const message = input.value.trim();
      
      if (!message || !currentChat || isSending) return;
      
      // Set sending flag to prevent duplicates
      isSending = true;
      
      // Clear input immediately for instant feedback
      input.value = '';
      
      // Generate unique temp ID
      const tempId = 'temp_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
      
      // Add message to UI immediately for instant feedback
      addMessageToUI({
        id: tempId,
        sender_id: window.currentUser.id,
        receiver_id: currentChat,
        message_text: message,
        created_at: new Date().toISOString(),
        is_temp: true
      });
      
      // Send message in background without blocking UI
      const formData = new FormData();
      formData.append('text', message);
      formData.append('to', currentChat);
      formData.append('type', 'text');
      
      try {
        const response = await fetch('php/api/send_message.php', {
          method: 'POST',
          body: formData
        });
        
        const data = await response.json();
        
        if (!data.ok) {
          console.error('Message send error:', data.msg);
          // Remove temp message and show error
          document.querySelector(`[data-temp-id="${tempId}"]`)?.remove();
          alert('Failed to send message: ' + data.msg);
        } else {
          // Check if AI responded with exercise recommendations
          if (data.exercise_recommendations && data.exercise_recommendations.length > 0) {
            showExerciseRecommendations(data.exercise_recommendations);
          }
        }
        // Success case: let polling system handle the real message update
      } catch (error) {
        console.error('Error sending message:', error);
        // Remove temp message and show error
        document.querySelector(`[data-temp-id="${tempId}"]`)?.remove();
        alert('Failed to send message. Please try again.');
      } finally {
        // Reset sending flag
        isSending = false;
      }
      
    }
    
    // Track pending offline messages to avoid duplicate notifications
    const pendingOfflineMessages = new Set();
    
    // Clear pending offline messages when switching chats
    function clearOfflineTracking() {
      pendingOfflineMessages.clear();
    }
    
    // Send button click handler
    document.getElementById('sendBtn').addEventListener('click', sendMessage);
    
    // Enter key handler for message input
    document.getElementById('messageInput').addEventListener('keypress', (e) => {
      if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        sendMessage();
      }
    });
    
    // Auto-resize textarea
    document.getElementById('messageInput').addEventListener('input', function() {
      this.style.height = 'auto';
      this.style.height = Math.min(this.scrollHeight, 100) + 'px';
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

    // Load chat list and start polling
    loadChatList();
    setInterval(loadChatList, 500);
    
    
    // Audio playback functionality
    function playAudio(audioSrc, button) {
      const audio = button.parentElement.querySelector('audio');
      
      if (audio.paused) {
        // Stop any other playing audio
        document.querySelectorAll('.play-audio-btn.playing').forEach(btn => {
          btn.classList.remove('playing');
          btn.textContent = '▶️ Play Voice Message';
          const otherAudio = btn.parentElement.querySelector('audio');
          if (otherAudio) {
            otherAudio.pause();
            otherAudio.currentTime = 0;
          }
        });
        
        // Play this audio
        audio.play();
        button.classList.add('playing');
        button.textContent = '⏸️ Playing...';
        
        audio.onended = () => {
          button.classList.remove('playing');
          button.textContent = '▶️ Play Voice Message';
        };
      } else {
        // Pause audio
        audio.pause();
        audio.currentTime = 0;
        button.classList.remove('playing');
        button.textContent = '▶️ Play Voice Message';
      }
    }
    
    // Image modal functionality
    function openImageModal(imageSrc) {
      // Create modal if it doesn't exist
      let modal = document.getElementById('imageModal');
      if (!modal) {
        modal = document.createElement('div');
        modal.id = 'imageModal';
        modal.className = 'image-modal';
        modal.innerHTML = `
          <span class="image-modal-close" onclick="closeImageModal()">&times;</span>
          <div class="image-modal-content">
            <img id="modalImage" src="" alt="Full size image">
          </div>
        `;
        document.body.appendChild(modal);
      }
    }
    
    function closeImageModal() {
      const modal = document.getElementById('imageModal');
      if (modal) {
        modal.style.display = 'none';
      }
    }
    
    // Audio player functionality
    function toggleAudio(button, src) {
      const audio = button.nextElementSibling;
      
      // Stop all other audio first
      document.querySelectorAll('.audio-message audio').forEach(otherAudio => {
        if (otherAudio !== audio && !otherAudio.paused) {
          otherAudio.pause();
          otherAudio.currentTime = 0;
          const otherBtn = otherAudio.previousElementSibling;
          otherBtn.textContent = ' Play Audio';
          otherBtn.classList.remove('playing');
        }
      });
      
      if (audio.paused) {
        audio.play();
        button.textContent = ' Pause';
        button.classList.add('playing');
        
        audio.onended = () => {
          button.textContent = ' Play Audio';
          button.classList.remove('playing');
        };
      } else {
        audio.pause();
        button.textContent = ' Play Audio';
        button.classList.remove('playing');
      }
    }
    
    
    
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
      
      // Refresh chat list with different intervals based on visibility
      let refreshInterval = setInterval(() => {
        if (!document[hidden]) {
          loadChatList().catch(console.error);
        }
      }, 200); // Refresh every 200ms when tab is active
      
      // When tab becomes visible, refresh immediately
      document.addEventListener(visibilityChange, () => {
        if (!document[hidden]) {
          loadChatList().catch(console.error);
        }
      });
      
      // Also refresh when window regains focus
      window.addEventListener('focus', () => {
        loadChatList().catch(console.error);
      });
      
      // Clean up interval when page is unloaded
      window.addEventListener('unload', () => {
        clearInterval(refreshInterval);
      });
    }
    
    // Start everything when page loads
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initializeChat);
    } else {
      initializeChat();
    }
    
    // Check online status function (placeholder - removed old implementation)
    function checkOnlineStatus() {
      // This function is no longer needed as we use the enhanced notification system
      // Keeping it as a placeholder to prevent errors
    }
    
    // Start online status checking (for students)
    if (window.currentUser.role === 'student') {
      checkOnlineStatus();
      setInterval(checkOnlineStatus, 5000);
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
    
    // Exercise panel functionality
    function showExerciseRecommendations(recommendations) {
      const panel = document.getElementById('exercisePanel');
      const container = document.getElementById('exerciseRecommendations');
      
      if (!recommendations || recommendations.length === 0) {
        panel.style.display = 'none';
        return;
      }
      
      let html = '';
      recommendations.forEach(exercise => {
        html += `
          <div class="exercise-suggestion" onclick="openExercise('${exercise.url}')">
            <div class="exercise-icon">${exercise.icon}</div>
            <div class="exercise-name">${exercise.name}</div>
            <div class="exercise-desc">${exercise.description}</div>
          </div>
        `;
      });
      
      container.innerHTML = html;
      panel.style.display = 'block';
      setTimeout(() => panel.classList.add('show'), 100);
    }
    
    function hideExercisePanel() {
      const panel = document.getElementById('exercisePanel');
      panel.classList.remove('show');
      setTimeout(() => panel.style.display = 'none', 300);
    }
    
    function openExercise(url) {
      window.open(url, '_blank');
    }
    
    // Close panel button handler
    document.getElementById('closeExercisePanel').addEventListener('click', hideExercisePanel);
    
    // Initialize everything on page load
    document.addEventListener('DOMContentLoaded', function() {
      loadChatList();
      startNotificationPolling();
      updateThemeButton();
    });
  </script>
</body>
</html>
