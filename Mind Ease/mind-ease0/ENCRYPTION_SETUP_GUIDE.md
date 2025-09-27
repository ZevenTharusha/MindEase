# Mind Ease Chat Encryption Setup Guide

## Overview
Your chat application now includes production-ready AES-256-CBC encryption with HMAC integrity verification for all messages. This ensures secure storage and retrieval of chat messages.

## 🔧 Setup Instructions

### 1. Configure Encryption Keys

First, generate secure encryption keys:

```bash
php -r "require_once 'php/utils/encryption.php'; $keys = MessageEncryption::generateKeys(); echo 'MESSAGE_ENCRYPTION_KEY=' . $keys['MESSAGE_ENCRYPTION_KEY'] . PHP_EOL; echo 'MESSAGE_HMAC_KEY=' . $keys['MESSAGE_HMAC_KEY'] . PHP_EOL;"
```

Copy the output and add these keys to your `.env` file:

```env
MESSAGE_ENCRYPTION_KEY=your_generated_encryption_key_here
MESSAGE_HMAC_KEY=your_generated_hmac_key_here
```

### 2. Update Database Schema

Run the database migration to add encryption support:

```
http://localhost/your-app/php/db/add_encryption_column.php
```

This adds the `is_encrypted` column to your messages table.

### 3. Migrate Existing Messages (Optional)

If you have existing unencrypted messages, run the migration script:

```
http://localhost/your-app/php/db/migrate_existing_messages.php
```

**⚠️ Important:** This will encrypt all existing messages. Make a database backup first!

### 4. Enable HTTPS (Recommended)

Set `FORCE_HTTPS=true` in your `.env` file to enforce HTTPS connections:

```env
FORCE_HTTPS=true
```

## 🔒 Security Features Implemented

### ✅ Encryption
- **Algorithm**: AES-256-CBC with random IV per message
- **Key Management**: Environment-based secure key storage
- **Integrity**: HMAC-SHA256 verification prevents tampering

### ✅ Backward Compatibility
- Existing unencrypted messages continue to work
- Automatic detection of encrypted vs unencrypted messages
- Graceful fallback for decryption failures

### ✅ UI Security Indicators
- 🔒 badge appears next to encrypted messages
- Visual confirmation of message security status

### ✅ Security Headers
- XSS protection
- Content Security Policy
- HSTS for HTTPS connections
- Frame options and content type protection

## 📁 Files Modified/Created

### Core Encryption
- `php/utils/encryption.php` - Main encryption utility class
- `php/utils/security.php` - Security headers and HTTPS enforcement

### API Updates
- `php/api/send_message.php` - Now encrypts outgoing messages
- `php/api/get_messages.php` - Decrypts messages on retrieval
- `php/api/get_counselor_messages.php` - Counselor message decryption
- `php/api/ai_chat.php` - AI chat encryption support
- `php/api/fetch_messages.php` - Legacy schema compatibility

### Database
- `php/db/add_encryption_column.php` - Schema migration
- `php/db/migrate_existing_messages.php` - Message migration script

### Configuration
- `.env.example` - Updated with encryption key placeholders
- `php/config.php` - Security initialization

### UI
- `chat.php` - Added security badge display in messages

## 🚀 How It Works

1. **Message Sending**: Messages are encrypted before database storage
2. **Message Retrieval**: Messages are decrypted when fetched from database
3. **Key Management**: Keys stored securely in environment variables
4. **Integrity**: HMAC prevents message tampering
5. **Versioning**: Format versioning supports future encryption upgrades

## 🔄 Migration Process

The system supports a gradual migration:
1. New messages are automatically encrypted
2. Old messages remain readable until migrated
3. Migration script encrypts all existing messages
4. UI shows security status for each message

## 🛡️ Security Best Practices

- Keep encryption keys secure and never commit them to version control
- Use HTTPS in production (`FORCE_HTTPS=true`)
- Regularly rotate encryption keys using the versioning system
- Monitor logs for decryption failures
- Backup database before running migrations

## 🧪 Testing

Test the encryption system:
1. Send new messages and verify they show the 🔒 badge
2. Check that old messages still display correctly
3. Verify HTTPS redirection works (if enabled)
4. Test on both mobile and desktop interfaces

Your chat application now provides enterprise-grade message encryption while maintaining full backward compatibility!
