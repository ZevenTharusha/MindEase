<?php
/**
 * Security Utilities for Mind Ease Application
 * Provides HTTPS enforcement and security headers
 */

class SecurityManager {
    
    /**
     * Enforce HTTPS if configured
     */
    public static function enforceHTTPS() {
        $forceHTTPS = $_ENV['FORCE_HTTPS'] ?? 'false';
        
        if (strtolower($forceHTTPS) === 'true' && !self::isHTTPS()) {
            $redirectURL = 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            header("Location: $redirectURL", true, 301);
            exit();
        }
    }
    
    /**
     * Check if current request is HTTPS
     */
    public static function isHTTPS() {
        return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
               $_SERVER['SERVER_PORT'] == 443 ||
               (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
    }
    
    /**
     * Set security headers
     */
    public static function setSecurityHeaders() {
        // Prevent XSS attacks
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('X-XSS-Protection: 1; mode=block');
        
        // Content Security Policy (adjust as needed for your app)
        header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self';");
        
        // HSTS if using HTTPS
        if (self::isHTTPS()) {
            header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
        }
        
        // Referrer policy
        header('Referrer-Policy: strict-origin-when-cross-origin');
        
        // Feature policy
        header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    }
    
    /**
     * Initialize security measures
     */
    public static function initialize() {
        self::enforceHTTPS();
        self::setSecurityHeaders();
    }
}
?>
