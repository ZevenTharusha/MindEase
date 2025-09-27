// Enhanced notification system for Mind Ease chat application
class EnhancedNotificationSystem {
    constructor() {
        // Prevent multiple instances
        if (window.enhancedNotificationInstance) {
            return window.enhancedNotificationInstance;
        }
        
        this.checkInterval = null;
        this.isInitialized = false;
        this.notificationSound = null;
        this.activeNotifications = new Map();
        this.lastCheck = Math.floor(Date.now() / 1000);
        
        // Store instance globally
        window.enhancedNotificationInstance = this;
        
        this.init();
    }

    init() {
        if (this.isInitialized) return;
        
        // Initialize notification sound
        this.notificationSound = new Audio('assets/sounds/notify.mp3');
        this.notificationSound.volume = 0.5;
        
        // Start checking for notifications
        this.startNotificationCheck();
        this.isInitialized = true;
        
        // Inject CSS styles
        this.injectStyles();
    }

    startNotificationCheck() {
        if (this.checkInterval) clearInterval(this.checkInterval);
        this.checkInterval = setInterval(() => {
            this.checkForNotifications();
        }, 2000); // Check every 2 seconds
    }

    async checkForNotifications() {
        try {
            const response = await fetch(`php/api/check_notifications.php?last_check=${this.lastCheck}`);
            const data = await response.json();

            if (data.ok) {
                // Update bell icon if present
                const bell = document.getElementById('bell-count');
                if (bell) bell.textContent = data.count > 0 ? data.count : '0';

                // Process new notifications
                if (data.notifications && data.notifications.length > 0) {
                    data.notifications.forEach(notification => {
                        this.showNotification(notification);
                    });
                }

                // Update last check time
                this.lastCheck = data.last_check || Math.floor(Date.now() / 1000);
            }
        } catch (error) {
            console.error('Error checking for notifications:', error);
        }
    }

    showNotification(notification) {
        // Don't show duplicate notifications
        if (this.activeNotifications.has(notification.id)) {
            return;
        }

        // Smart notification suppression - don't show notifications from current chat partner
        if (notification.type === 'new_message') {
            const activeName = (window.activeChatUsername || '').trim();
            const activeId = (window.currentChat || '').toString().trim();
            const senderName = (notification.sender || notification.user_name || '').trim();
            const senderId = (notification.sender_id || '').toString().trim();
            
            // Suppress if chatting with the same person (by name or ID)
            if ((activeName && senderName && activeName === senderName) || 
                (activeId && senderId && activeId === senderId)) {
                return; // Do not show notification for the currently open chat
            }
            
            // Special case: suppress AI notifications when chatting with AI
            if ((activeId === 'ai' || activeName === 'Mind Ease AI' || activeName === 'ai_counselor') && 
                (senderName === 'Mind Ease AI' || senderName === 'ai_counselor' || senderId === 'ai')) {
                return;
            }
        }


        // Play notification sound
        this.playNotificationSound();

        // Create notification element
        const notificationElement = this.createNotificationElement(notification);
        
        // Calculate position based on existing notifications
        const existingNotifications = document.querySelectorAll('.enhanced-notification');
        const topOffset = 20 + (existingNotifications.length * 130); // 130px spacing between notifications
        
        // Set initial position
        notificationElement.style.top = `-200px`;
        notificationElement.style.right = '20px';
        
        document.body.appendChild(notificationElement);

        // Store reference
        this.activeNotifications.set(notification.id, {
            element: notificationElement,
            data: notification,
            targetTop: topOffset
        });

        // Add entrance animation
        setTimeout(() => {
            notificationElement.style.top = `${topOffset}px`;
            notificationElement.classList.add('show');
        }, 100);

        // Force auto-dismiss after 5 seconds with logging
        const autoDismissTimer = setTimeout(() => {
            console.log('Enhanced notification auto-dismissing:', notification.id);
            this.hideNotification(notification.id);
        }, 10000);
        
        // Store timer reference for cleanup
        notificationElement.autoDismissTimer = autoDismissTimer;
    }

    createNotificationElement(notification) {
        const notificationDiv = document.createElement('div');
        notificationDiv.className = 'enhanced-notification';
        notificationDiv.dataset.notificationId = notification.id;
        notificationDiv.dataset.notificationType = notification.type;

        // Choose icon based on notification type
        let icon = '💬';
        let actionButtons = '';

        switch (notification.type) {
            case 'new_message':
                icon = '💬';
                actionButtons = '';
                break;
            case 'counselor_offline':
                icon = '😴';
                actionButtons = '';
                break;
            case 'user_online':
                if (notification.user_role === 'ai') {
                    icon = '🤖';
                } else {
                    icon = notification.user_role === 'counselor' ? '👨‍⚕️' : '👨‍🎓';
                }
                actionButtons = '';
                break;
        }

        notificationDiv.innerHTML = `
            <div class="notification-content">
                <div class="notification-header">
                    <span class="notification-icon">${icon}</span>
                    <span class="notification-title">${notification.title}</span>
                    <button class="notification-close" data-action="dismiss">×</button>
                </div>
                <div class="notification-body">
                    <p class="notification-message">${notification.message}</p>
                </div>
            </div>
        `;

        // Add event listeners
        this.attachNotificationListeners(notificationDiv, notification);

        return notificationDiv;
    }

    attachNotificationListeners(element, notification) {
        // Close button
        const closeBtn = element.querySelector('[data-action="dismiss"]');
        closeBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            this.dismissNotification(notification.id);
        });
    }

    async handleNotificationAction(action, notification, button) {
        switch (action) {
            case 'view_chat':
                // Get the username from button data or notification
                const targetUser = button.dataset.sender || button.dataset.user || notification.sender || notification.user_name;
                
                if (targetUser) {
                    // Try to find and click the chat item first (if on chat page)
                    const chatItems = document.querySelectorAll('.chat-item');
                    let foundChat = false;
                    
                    for (let item of chatItems) {
                        // Check multiple possible selectors for username
                        const usernameSelectors = [
                            '.chat-info h4', 
                            '.chat-username', 
                            '.chat-name',
                            '.chat-info .chat-name'
                        ];
                        
                        for (let selector of usernameSelectors) {
                            const usernameEl = item.querySelector(selector);
                            if (usernameEl && usernameEl.textContent.trim() === targetUser) {
                                item.click();
                                foundChat = true;
                                break;
                            }
                        }
                        
                        if (foundChat) break;
                    }
                    
                    // If chat item found and clicked, dismiss notification
                    if (foundChat) {
                        this.dismissNotification(notification.id);
                        return;
                    }
                    
                    // If we can't find the chat item, navigate to chat page
                    const currentPage = window.location.pathname;
                    if (currentPage.includes('counselor.php')) {
                        window.location.href = `counselor.php?chat=${encodeURIComponent(targetUser)}`;
                    } else {
                        window.location.href = `chat.php?user=${encodeURIComponent(targetUser)}`;
                    }
                } else {
                    // Fallback to main chat page
                    const currentPage = window.location.pathname;
                    if (currentPage.includes('counselor.php')) {
                        window.location.href = 'counselor.php';
                    } else {
                        window.location.href = 'chat.php';
                    }
                }
                this.dismissNotification(notification.id);
                break;

            case 'chat_ai':
                // Try to find and click AI chat item first
                const aiChatItem = document.querySelector('.chat-item[data-chat-id="ai"]');
                if (aiChatItem) {
                    aiChatItem.click();
                    this.dismissNotification(notification.id);
                    return;
                }
                
                // Navigate to AI chat based on current page
                const currentPage = window.location.pathname;
                if (currentPage.includes('counselor.php')) {
                    window.location.href = 'counselor.php?chat=ai';
                } else {
                    window.location.href = 'chat.php?user=ai';
                }
                this.dismissNotification(notification.id);
                break;

            case 'wait':
                // Just dismiss the notification
                this.dismissNotification(notification.id);
                break;
        }
    }

    async dismissNotification(notificationId) {
        // Send dismiss request to server
        try {
            await fetch('php/api/check_notifications.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `dismiss_notification=${encodeURIComponent(notificationId)}`
            });
        } catch (error) {
            console.error('Error dismissing notification:', error);
        }

        // Hide notification
        this.hideNotification(notificationId);
    }

    hideNotification(notificationId) {
        const notificationData = this.activeNotifications.get(notificationId);
        if (notificationData) {
            const element = notificationData.element;
            
            console.log('Enhanced notification hiding:', notificationId);
            
            // Clear any pending timer
            if (element.autoDismissTimer) {
                clearTimeout(element.autoDismissTimer);
            }
            
            // Force fade out animation
            element.style.transition = 'all 0.3s ease';
            element.style.opacity = '0';
            element.style.transform = 'translateX(100%)';
            element.classList.remove('show');
            
            setTimeout(() => {
                if (element.parentNode) {
                    element.parentNode.removeChild(element);
                    console.log('Enhanced notification removed from DOM:', notificationId);
                }
                this.activeNotifications.delete(notificationId);
                
                // Reposition remaining notifications
                this.repositionNotifications();
            }, 300);
        }
    }

    repositionNotifications() {
        const remainingNotifications = Array.from(this.activeNotifications.values());
        remainingNotifications.forEach((notificationData, index) => {
            const newTop = 20 + (index * 130);
            notificationData.element.style.top = `${newTop}px`;
            notificationData.targetTop = newTop;
        });
    }

    playNotificationSound() {
        try {
            this.notificationSound.currentTime = 0;
            this.notificationSound.play().catch(e => {
                console.log('Could not play notification sound:', e);
            });
        } catch (error) {
            console.log('Notification sound error:', error);
        }
    }

    injectStyles() {
        const styles = `
            .enhanced-notification {
                position: fixed;
                right: 20px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                border-radius: 12px;
                box-shadow: 0 8px 32px rgba(0,0,0,0.3);
                z-index: 10000;
                opacity: 0;
                transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
                max-width: 400px;
                min-width: 320px;
                border: 1px solid rgba(255,255,255,0.2);
                backdrop-filter: blur(10px);
            }

            .enhanced-notification.show {
                opacity: 1;
            }

            .notification-content {
                padding: 0;
            }

            .notification-header {
                display: flex;
                align-items: center;
                padding: 16px 20px 12px 20px;
                border-bottom: 1px solid rgba(255,255,255,0.1);
            }

            .notification-icon {
                font-size: 20px;
                margin-right: 12px;
                flex-shrink: 0;
            }

            .notification-title {
                flex: 1;
                font-size: 16px;
                font-weight: 600;
                margin: 0;
            }

            .notification-close {
                background: rgba(255,255,255,0.1);
                color: white;
                border: none;
                border-radius: 50%;
                width: 28px;
                height: 28px;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                font-size: 18px;
                font-weight: bold;
                transition: all 0.2s ease;
                flex-shrink: 0;
            }

            .notification-close:hover {
                background: rgba(255,255,255,0.2);
                transform: scale(1.1);
            }

            .notification-body {
                padding: 12px 20px 16px 20px;
            }

            .notification-message {
                margin: 0 0 16px 0;
                font-size: 14px;
                line-height: 1.4;
                color: rgba(255,255,255,0.9);
            }

            .notification-actions {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
            }

            .notification-action {
                background: rgba(255,255,255,0.2);
                color: white;
                border: none;
                border-radius: 8px;
                padding: 8px 16px;
                font-size: 13px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.2s ease;
                flex-shrink: 0;
            }

            .notification-action:hover {
                background: rgba(255,255,255,0.3);
                transform: translateY(-1px);
            }

            .notification-action.secondary {
                background: rgba(255,255,255,0.1);
            }

            .notification-action.secondary:hover {
                background: rgba(255,255,255,0.2);
            }

            /* Stacking notifications */
            .enhanced-notification:nth-of-type(1) { z-index: 10000; }
            .enhanced-notification:nth-of-type(2) { z-index: 9999; top: 140px; }
            .enhanced-notification:nth-of-type(3) { z-index: 9998; top: 260px; }
            .enhanced-notification:nth-of-type(4) { z-index: 9997; top: 380px; }

            /* Mobile responsive */
            @media (max-width: 480px) {
                .enhanced-notification {
                    right: 10px;
                    left: 10px;
                    max-width: none;
                    min-width: auto;
                }
                
                .notification-header,
                .notification-body {
                    padding-left: 16px;
                    padding-right: 16px;
                }
                
                .notification-message {
                    font-size: 13px;
                }
                
                .notification-action {
                    padding: 6px 12px;
                    font-size: 12px;
                }
            }

            /* Dark theme support */
            [data-theme="dark"] .enhanced-notification {
                background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
                border: 1px solid rgba(255,255,255,0.3);
            }

            /* Animation for multiple notifications */
            .enhanced-notification:not(:first-child) {
                animation-delay: 0.1s;
            }

            /* Notification type specific styles */
            .enhanced-notification[data-notification-type="counselor_offline"] {
                background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            }

            .enhanced-notification[data-notification-type="user_online"] {
                background: linear-gradient(135deg, #00d2d3 0%, #54a0ff 100%);
            }

            .enhanced-notification[data-notification-type="new_message"] {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }
        `;

        const styleSheet = document.createElement('style');
        styleSheet.textContent = styles;
        document.head.appendChild(styleSheet);
    }

    destroy() {
        if (this.checkInterval) {
            clearInterval(this.checkInterval);
            this.checkInterval = null;
        }
        
        // Remove all active notifications
        this.activeNotifications.forEach((notificationData) => {
            if (notificationData.element.parentNode) {
                notificationData.element.parentNode.removeChild(notificationData.element);
            }
        });
        this.activeNotifications.clear();
        
        this.isInitialized = false;
    }
}

// Global instance
let enhancedNotificationSystem = null;

// Initialize function
function initEnhancedNotifications() {
    if (!enhancedNotificationSystem) {
        enhancedNotificationSystem = new EnhancedNotificationSystem();
    }
}

// Disable auto-initialization to prevent duplicates
// Pages should manually initialize with: new EnhancedNotificationSystem()

// Cleanup when page unloads
window.addEventListener('beforeunload', () => {
    if (enhancedNotificationSystem) {
        enhancedNotificationSystem.destroy();
    }
});

// Export for manual initialization if needed
window.EnhancedNotificationSystem = EnhancedNotificationSystem;
window.initEnhancedNotifications = initEnhancedNotifications;
