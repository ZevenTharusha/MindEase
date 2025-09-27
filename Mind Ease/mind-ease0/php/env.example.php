<?php
/**
 * Environment Configuration Example
 * 
 * Copy this file to `php/env.php` and update with your actual values
 */

return [
    // Database Configuration
    'db_host' => 'localhost',
    'db_name' => 'school_support_chat',
    'db_user' => 'your_database_username',
    'db_pass' => 'your_database_password',
    'db_port' => 3306,
    'db_charset' => 'utf8mb4',
    
    // Google Gemini API (Optional - for AI features)
    'GEMINI_API_KEY' => 'your_gemini_api_key_here',
    
    // Email Configuration (Optional - for notifications)
    'SMTP_HOST' => 'smtp.gmail.com',
    'SMTP_PORT' => 587,
    'SMTP_USER' => 'your_email@gmail.com',
    'SMTP_PASS' => 'your_email_password',
    'SMTP_SECURE' => 'tls',
    
    // Application Settings
    'APP_NAME' => 'Anonymous School Support Chat',
    'APP_URL' => 'http://localhost/mind-ease',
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
];
