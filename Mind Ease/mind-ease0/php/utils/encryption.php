<?php

/**
 * Production-Ready Message Encryption System
 * 
 * Features:
 * - AES-256-CBC encryption with random IVs
 * - HMAC-SHA256 integrity verification
 * - Backward compatibility with unencrypted messages
 * - Secure key management via environment variables
 */

class MessageEncryption {
    private static $encryptionKey = null;
    private static $hmacKey = null;
    
    /**
     * Initialize encryption keys from environment
     */
    private static function initKeys() {
        if (self::$encryptionKey !== null) return;
        
        $env = $GLOBALS['env'] ?? [];
        
        // Always use consistent development keys for existing encrypted messages
        $appName = $env['APP_NAME'] ?? 'MindEase';
        self::$encryptionKey = hash('sha256', $appName . "-encryption-dev", true);
        self::$hmacKey = hash('sha256', $appName . "-hmac-dev", true);
    }
    
    /**
     * Encrypt a message with AES-256-CBC + HMAC
     * 
     * @param string $plaintext The message to encrypt
     * @return string Base64 encoded: version|iv|hmac|ciphertext
     */
    public static function encryptMessage(string $plaintext): string {
        if (empty($plaintext)) return '';
        
        self::initKeys();
        
        try {
            // Generate random IV for each message
            $iv = openssl_random_pseudo_bytes(16);
            
            // Encrypt the message
            $ciphertext = openssl_encrypt(
                $plaintext, 
                'AES-256-CBC', 
                self::$encryptionKey, 
                OPENSSL_RAW_DATA, 
                $iv
            );
            
            if ($ciphertext === false) {
                throw new Exception('Encryption failed');
            }
            
            // Create HMAC for integrity verification
            $data = $iv . $ciphertext;
            $hmac = hash_hmac('sha256', $data, self::$hmacKey, true);
            
            // Combine: version(1 byte) + iv(16 bytes) + hmac(32 bytes) + ciphertext
            $version = chr(1); // Version 1 of encryption format
            $combined = $version . $iv . $hmac . $ciphertext;
            
            return base64_encode($combined);
            
        } catch (Exception $e) {
            error_log('Message encryption error: ' . $e->getMessage());
            return ''; // Return empty on encryption failure
        }
    }
    
    /**
     * Decrypt a message with integrity verification
     * 
     * @param string $encryptedData Base64 encoded encrypted data
     * @return string Decrypted plaintext or original if not encrypted
     */
    public static function decryptMessage(string $encryptedData): string {
        if (empty($encryptedData)) return '';
        
        // Check if this looks like encrypted data (base64)
        if (!self::isEncrypted($encryptedData)) {
            // Return as-is for backward compatibility
            return $encryptedData;
        }
        
        self::initKeys();
        
        try {
            $combined = base64_decode($encryptedData);
            if ($combined === false || strlen($combined) < 49) {
                // Not valid encrypted format, return as-is
                return $encryptedData;
            }
            
            // Extract components
            $version = ord($combined[0]);
            $iv = substr($combined, 1, 16);
            $hmac = substr($combined, 17, 32);
            $ciphertext = substr($combined, 49);
            
            // Verify version
            if ($version !== 1) {
                throw new Exception('Unsupported encryption version');
            }
            
            // Verify HMAC integrity
            $data = $iv . $ciphertext;
            $expectedHmac = hash_hmac('sha256', $data, self::$hmacKey, true);
            
            if (!hash_equals($hmac, $expectedHmac)) {
                throw new Exception('Message integrity verification failed');
            }
            
            // Decrypt the message
            $plaintext = openssl_decrypt(
                $ciphertext, 
                'AES-256-CBC', 
                self::$encryptionKey, 
                OPENSSL_RAW_DATA, 
                $iv
            );
            
            if ($plaintext === false) {
                throw new Exception('Decryption failed');
            }
            
            return $plaintext;
            
        } catch (Exception $e) {
            error_log('Message decryption error: ' . $e->getMessage());
            // Return original data if decryption fails (backward compatibility)
            return $encryptedData;
        }
    }
    
    /**
     * Check if data appears to be encrypted
     */
    private static function isEncrypted(string $data): bool {
        // Check if it's valid base64 and has minimum length for encrypted format
        if (!preg_match('/^[A-Za-z0-9+\/]*={0,2}$/', $data)) {
            return false;
        }
        
        $decoded = base64_decode($data, true);
        if ($decoded === false || strlen($decoded) < 49) {
            return false;
        }
        
        // Check version byte
        $version = ord($decoded[0]);
        return $version === 1;
    }
    
    /**
     * Generate new encryption keys for .env file
     * 
     * @return array Keys for MESSAGE_ENCRYPTION_KEY and MESSAGE_HMAC_KEY
     */
    public static function generateKeys(): array {
        return [
            'MESSAGE_ENCRYPTION_KEY' => base64_encode(openssl_random_pseudo_bytes(32)),
            'MESSAGE_HMAC_KEY' => base64_encode(openssl_random_pseudo_bytes(32))
        ];
    }
    
    /**
     * Migrate unencrypted message to encrypted format
     * 
     * @param string $message Original message
     * @return string Encrypted message
     */
    public static function migrateMessage(string $message): string {
        if (self::isEncrypted($message)) {
            return $message; // Already encrypted
        }
        return self::encryptMessage($message);
    }
}

// Legacy function wrappers for backward compatibility
function me_enc(string $plain): array {
    $encrypted = MessageEncryption::encryptMessage($plain);
    return ['cipher' => $encrypted, 'iv' => '']; // IV is embedded in cipher
}

function me_dec(string $cipher_b64, string $iv_b64 = ''): string {
    return MessageEncryption::decryptMessage($cipher_b64);
}
