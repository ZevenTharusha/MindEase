// Global notification system for exercise pages
class ExerciseNotificationSystem {
    constructor() {
        this.checkInterval = null;
        this.lastMessageCount = 0;
        this.isInitialized = false;
        this.notificationSound = null;
        this.notificationDismissed = false;
        this.lastNotifiedCount = 0;
        this.repeatTimer = null;
        this.init();
    }

    init() {
        if (this.isInitialized) return;
        this.notificationSound = new Audio('assets/sounds/notify.mp3');
        this.notificationSound.volume = 0.5;
        this.startNotificationCheck();
        this.isInitialized = true;
    }

    startNotificationCheck() {
        if (this.checkInterval) clearInterval(this.checkInterval);
        this.checkInterval = setInterval(() => {
            this.checkForNewMessages();
        }, 500); // 0.5 seconds
    }

    async checkForNewMessages() {
        try {
            const response = await fetch('php/api/check_notifications.php');
            const data = await response.json();

            // Update bell icon if present
            const bell = document.getElementById('bell-count');
            if (bell) bell.textContent = data.count > 0 ? data.count : '0';

            if (data.ok) {
                // Reset notification state if no unread messages
                if (data.count === 0) {
                    this.lastMessageCount = 0;
                    this.notificationDismissed = true; // Mark as dismissed when no messages
                    this.hideNotification();
                    this.clearRepeatTimer();
                    return;
                }

                // Only show notification for new messages that weren't previously shown
                if (data.count > this.lastMessageCount && this.lastMessageCount === 0) {
                    this.notificationDismissed = false;
                    this.showNotification(`You have new message${data.count > 1 ? 's' : ''} from your counselor!`);
                    this.playNotificationSound();
                    this.lastNotifiedCount = data.count;
                    this.startRepeatTimer();
                }
                
                // Update the last message count
                this.lastMessageCount = data.count;
            }
        } catch (error) {
            console.error('Error checking for notifications:', error);
        }
    }

    showNotification(message) {
        // Remove existing notifications
        document.querySelectorAll('.exercise-notification').forEach(n => n.remove());

        const notification = document.createElement('div');
        notification.className = 'exercise-notification';
        notification.innerHTML = `
            <div class="notification-content">
                <span class="notification-icon">💬</span>
                <span class="notification-text">${message}</span>
                <button class="notification-action" id="view-message-btn">View Message</button>
                <button class="notification-close" id="close-notification-btn">×</button>
            </div>
        `;

        document.body.appendChild(notification);

        // Add entrance animation
        setTimeout(() => {
            notification.classList.add('show');
        }, 100);

        // Button handlers
        notification.querySelector('#view-message-btn').onclick = () => {
            window.location.href = 'notifications.php'; // Change to your notification page if needed
            this.notificationDismissed = false;
            this.hideNotification();
            this.clearRepeatTimer();
        };
        notification.querySelector('#close-notification-btn').onclick = (e) => {
            e.stopPropagation();
            this.notificationDismissed = true;
            this.hideNotification();
            this.clearRepeatTimer();
        };

        // Force auto-dismiss after 5 seconds with logging
        const autoDismissTimer = setTimeout(() => {
            console.log('Basic notification auto-dismissing');
            this.notificationDismissed = true;
            this.hideNotification();
            this.clearRepeatTimer();
        }, 5000);
        
        // Store timer reference
        notification.autoDismissTimer = autoDismissTimer;
    }

    hideNotification() {
        document.querySelectorAll('.exercise-notification').forEach(n => {
            n.classList.remove('show');
            setTimeout(() => n.remove(), 300);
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

    startRepeatTimer() {
        this.clearRepeatTimer();
        this.repeatTimer = setInterval(() => {
            if (!this.notificationDismissed && this.lastMessageCount > 0) {
                this.showNotification(`You have new message${this.lastMessageCount > 1 ? 's' : ''} from your counselor!`);
            }
        }, 20000); // every 20 seconds
    }

    clearRepeatTimer() {
        if (this.repeatTimer) {
            clearInterval(this.repeatTimer);
            this.repeatTimer = null;
        }
    }

    destroy() {
        if (this.checkInterval) {
            clearInterval(this.checkInterval);
            this.checkInterval = null;
        }
        this.clearRepeatTimer();
        this.isInitialized = false;
    }
}

// CSS styles for notifications
const notificationStyles = `
.exercise-notification {
    position: fixed;
    top: 20px;
    right: 20px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 12px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.3);
    z-index: 10000;
    transform: translateX(100%);
    opacity: 0;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    max-width: 400px;
    min-width: 320px;
    border: 1px solid rgba(255,255,255,0.2);
    backdrop-filter: blur(10px);
}

.exercise-notification.show {
    transform: translateX(0);
    opacity: 1;
}

.exercise-notification .notification-content {
    padding: 16px 20px;
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.exercise-notification .notification-icon {
    font-size: 20px;
    flex-shrink: 0;
}

.exercise-notification .notification-text {
    flex: 1;
    font-size: 14px;
    font-weight: 500;
    line-height: 1.4;
}

.exercise-notification .notification-action {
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

.exercise-notification .notification-action:hover {
    background: rgba(255,255,255,0.3);
    transform: translateY(-1px);
}

.exercise-notification .notification-close {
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

.exercise-notification .notification-close:hover {
    background: rgba(255,255,255,0.2);
    transform: scale(1.1);
}

@media (max-width: 480px) {
    .exercise-notification {
        right: 10px;
        left: 10px;
        max-width: none;
        min-width: auto;
    }
    
    .exercise-notification .notification-content {
        padding: 14px 16px;
        gap: 10px;
    }
    
    .exercise-notification .notification-text {
        font-size: 13px;
    }
    
    .exercise-notification .notification-action {
        padding: 6px 12px;
        font-size: 12px;
    }
}
`;

// Inject CSS styles
const styleSheet = document.createElement('style');
styleSheet.textContent = notificationStyles;
document.head.appendChild(styleSheet);

// Initialize notification system when DOM is ready
let exerciseNotificationSystem = null;

function initExerciseNotifications() {
    if (!exerciseNotificationSystem) {
        exerciseNotificationSystem = new ExerciseNotificationSystem();
    }
}

// Auto-initialize when script loads
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initExerciseNotifications);
} else {
    initExerciseNotifications();
}

// Cleanup when page unloads
window.addEventListener('beforeunload', () => {
    if (exerciseNotificationSystem) {
        exerciseNotificationSystem.destroy();
    }
});

// Simulated server response for testing
// This part should be removed or commented out in production
if (location.hostname === 'localhost' || location.hostname === '127.0.0.1') {
    setInterval(() => {
        fetch('php/api/check_notifications.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ ok: true, count: Math.floor(Math.random() * 5) }),
        });
    }, 5000);
}

// Bell icon HTML (to be added where the bell icon should appear in your HTML)
// <div class="bell-container">
//     <span class="bell-icon">🔔</span>
//     <span id="bell-count" class="bell-badge">0</span>
// </div>
