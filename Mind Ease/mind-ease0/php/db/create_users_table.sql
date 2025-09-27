-- Create users table with proper schema matching the signup form
CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  age INT UNSIGNED NOT NULL,
  gender ENUM('male', 'female') NOT NULL,
  role ENUM('student', 'counselor', 'ai') NOT NULL DEFAULT 'student',
  is_online TINYINT(1) NOT NULL DEFAULT 0,
  last_active TIMESTAMP NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_username (username),
  INDEX idx_role (role),
  INDEX idx_online (is_online)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create messages table for chat functionality
CREATE TABLE IF NOT EXISTS messages (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  sender_id INT UNSIGNED NOT NULL,
  receiver_id INT UNSIGNED NOT NULL,
  message_text TEXT NOT NULL,
  message_type ENUM('text', 'audio', 'system') NOT NULL DEFAULT 'text',
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  expires_at TIMESTAMP NULL,
  is_kept TINYINT(1) NOT NULL DEFAULT 0,
  kept_by INT UNSIGNED NULL,
  INDEX idx_conversation (sender_id, receiver_id, created_at),
  INDEX idx_receiver (receiver_id, created_at),
  INDEX idx_expires (expires_at),
  INDEX idx_unread (receiver_id, is_read),
  FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (kept_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create AI responses table for automatic AI replies
CREATE TABLE IF NOT EXISTS ai_responses (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  conversation_id VARCHAR(100) NOT NULL,
  last_message_time TIMESTAMP NOT NULL,
  ai_reply_sent TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_conversation (conversation_id),
  INDEX idx_last_message (last_message_time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample counselors
INSERT INTO users (username, password_hash, age, gender, role) VALUES 
('counselor1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 35, 'female', 'counselor'),
('counselor2', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 40, 'male', 'counselor')
ON DUPLICATE KEY UPDATE id=id;
