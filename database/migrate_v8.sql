-- PADAY.ID CMS v8.0
-- Jalankan satu kali pada database yang sama melalui phpMyAdmin.
CREATE TABLE IF NOT EXISTS contact_messages (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 sender_name VARCHAR(120) NOT NULL,
 sender_email VARCHAR(190) NOT NULL,
 subject VARCHAR(180) NOT NULL DEFAULT '',
 message TEXT NOT NULL,
 status ENUM('unread','read') NOT NULL DEFAULT 'unread',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_status_created (status, created_at),
 INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
