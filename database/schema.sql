-- Import file ini setelah memilih database tujuan di phpMyAdmin.

CREATE TABLE IF NOT EXISTS admins (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(80) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS settings (
 setting_key VARCHAR(100) PRIMARY KEY,
 setting_value TEXT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS projects (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(180) NOT NULL,
 category VARCHAR(100) DEFAULT '',
 description TEXT,
 project_url VARCHAR(500) DEFAULT '',
 image VARCHAR(255) DEFAULT NULL,
 meta_title VARCHAR(180) DEFAULT NULL,
 meta_description VARCHAR(255) DEFAULT NULL,
 sort_order INT DEFAULT 0,
 status ENUM('draft','published') NOT NULL DEFAULT 'draft',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX(status,sort_order)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS posts (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(220) NOT NULL,
 slug VARCHAR(240) NOT NULL UNIQUE,
 category VARCHAR(100) DEFAULT 'Umum',
 content LONGTEXT NOT NULL,
 image VARCHAR(255) DEFAULT NULL,
 meta_title VARCHAR(180) DEFAULT NULL,
 meta_description VARCHAR(255) DEFAULT NULL,
 status ENUM('draft','published') NOT NULL DEFAULT 'draft',
 published_at DATETIME DEFAULT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX(status,published_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS portal_links (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(100) NOT NULL,
 url VARCHAR(500) NOT NULL,
 description VARCHAR(255) DEFAULT '',
 icon VARCHAR(30) DEFAULT '↗',
 sort_order INT DEFAULT 0,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT IGNORE INTO settings(setting_key,setting_value) VALUES
('site_title','Pixel Persona'),
('profile_name','NAMA KAMU'),
('profile_tagline','Guru Matematika • Penyuka Sepeda • Penikmat Hiphop'),
('profile_bio','Saya percaya angka punya cerita, perjalanan punya pelajaran, dan musik selalu punya beat untuk menemani keduanya.'),
('music_title','HIPHOP MODE: ON'),
('music_caption','Good beats • Good thoughts • Good day');

-- Buat hash password admin menggunakan password_hash() PHP.
-- Jalankan langkah 4 pada README untuk membuat akun admin pertama.

CREATE TABLE IF NOT EXISTS media (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 filename VARCHAR(255) NOT NULL,
 original_name VARCHAR(255) NOT NULL,
 mime_type VARCHAR(100) NOT NULL,
 file_size INT UNSIGNED NOT NULL DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY(filename)
) ENGINE=InnoDB;
