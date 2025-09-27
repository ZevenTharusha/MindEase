<?php
/**
 * Environment Configuration
 * 
 * Database and application settings for Anonymous School Support Chat
 */

return [
    // Database Configuration
    'DB_HOST' => 'localhost',
    'DB_NAME' => 'school_support_chat',
    'DB_USER' => 'root',
    'DB_PASS' => '',
    'DB_PORT' => 3306,
    'DB_CHARSET' => 'utf8mb4',
    
    // Google Gemini API (Optional - for AI features)
    'GEMINI_API_KEY' => 'AIzaSyCaaDIkJVrvkrn8oOUvsdWbbobV_MXwERw',
    
    // Email Configuration (Optional - for notifications)
    'SMTP_HOST' => 'smtp.gmail.com',
    'SMTP_PORT' => 587,
    'SMTP_USER' => '',
    'SMTP_PASS' => '',
    'SMTP_SECURE' => 'tls',
    
    // Application Settings
    'APP_NAME' => 'Anonymous School Support Chat',
    'APP_URL' => 'http://localhost/Yasiru/mind-ease',
    'APP_ENV' => 'development', // development, production
    
    // Security Settings
    'SESSION_TIMEOUT' => 3600, // 1 hour
    'PASSWORD_MIN_LENGTH' => 6,
    'USERNAME_MIN_LENGTH' => 3,
    'USERNAME_MAX_LENGTH' => 20,
    
    // Chat Settings
    'MESSAGE_EXPIRY_DAYS' => 7,
    'AI_AUTO_REPLY_MINUTES' => 5,
    'ONLINE_TIMEOUT_MINUTES' => 10,
    
    // File Upload Settings
    'MAX_FILE_SIZE' => 5242880, // 5MB
    'ALLOWED_FILE_TYPES' => ['jpg', 'jpeg', 'png', 'gif', 'mp3', 'wav'],
    'UPLOAD_PATH' => __DIR__ . '/../uploads/',
    
    // Logging
    'LOG_LEVEL' => 'info', // debug, info, warning, error
    'LOG_PATH' => __DIR__ . '/logs/',
    
    // Development Settings (disable in production)
    'DEBUG_MODE' => true,
    'SHOW_ERRORS' => true,
    
    // Counselor Access Code (for signup)
    'COUNSELOR_ACCESS_CODE' => 'counselor2024',
    
    // Rate Limiting
    'RATE_LIMIT_REQUESTS' => 100, // requests per hour
    'RATE_LIMIT_WINDOW' => 3600, // 1 hour in seconds

    // Message Encryption Keys
    'MESSAGE_ENCRYPTION_KEY' => 'YWJjZGVmZ2hpamtsbW5vcHFyc3R1dnd4eXoxMjM0NTY3ODkwYWJjZGVmZ2hpams=',
    'MESSAGE_HMAC_KEY' => 'MTIzNDU2Nzg5MGFiY2RlZmdoaWprbG1ub3BxcnN0dXZ3eHl6YWJjZGVmZ2hpams=',

    'SMTP_HOST' => 'smtp.gmail.com',
'SMTP_PORT' => 587,
'SMTP_USER' => 'sivalimindease@gmail.com',
'SMTP_PASS' => 'hbjw inbq voot rpja',
'SMTP_SECURE' => 'tls',
'SMTP_FROM' => 'sivalimindease@gmail.com',
'SMTP_FROM_NAME' => 'Mind Ease Notifications',
'APP_NAME' => 'Mind Ease',
'APP_URL' => 'http://localhost/mind-ease',
];
