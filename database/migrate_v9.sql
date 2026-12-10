-- PADAY.ID CMS v9.0: custom pages and block builder
-- Jalankan satu kali melalui phpMyAdmin pada database PADAY.ID.
CREATE TABLE IF NOT EXISTS pages (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(180) NOT NULL,
 slug VARCHAR(190) NOT NULL UNIQUE,
 blocks_json LONGTEXT NOT NULL,
 meta_title VARCHAR(180) DEFAULT NULL,
 meta_description VARCHAR(255) DEFAULT NULL,
 status ENUM('draft','published') NOT NULL DEFAULT 'draft',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_pages_status_updated (status, updated_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
