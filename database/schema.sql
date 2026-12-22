-- PADAY.ID — database foundation
-- MySQL 8.0+ / MariaDB 10.5+ | InnoDB | utf8mb4
-- Import this file into a NEW database. It does not contain default admin credentials.

SET NAMES utf8mb4;
SET time_zone = '+07:00';

CREATE TABLE IF NOT EXISTS admins (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(120) NOT NULL,
  username VARCHAR(190) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  last_login_at DATETIME NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_admins_username (username),
  KEY idx_admins_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS site_settings (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  setting_key VARCHAR(120) NOT NULL,
  setting_value LONGTEXT NULL,
  setting_group VARCHAR(60) NOT NULL DEFAULT 'general',
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_settings_key (setting_key),
  KEY idx_settings_group (setting_group)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS profile (
  id TINYINT UNSIGNED NOT NULL,
  full_name VARCHAR(160) NOT NULL,
  display_name VARCHAR(100) NOT NULL DEFAULT 'Dayang',
  professional_title VARCHAR(190) NOT NULL DEFAULT 'Guru Matematika',
  short_bio TEXT NULL,
  full_bio LONGTEXT NULL,
  email VARCHAR(190) NULL,
  phone VARCHAR(40) NULL,
  whatsapp VARCHAR(40) NULL,
  address VARCHAR(255) NULL,
  photo_media_id BIGINT UNSIGNED NULL,
  cv_file_media_id BIGINT UNSIGNED NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cv_experiences (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  position_title VARCHAR(180) NOT NULL,
  organization VARCHAR(180) NOT NULL,
  location VARCHAR(180) NULL,
  description TEXT NULL,
  start_date DATE NULL,
  end_date DATE NULL,
  is_current TINYINT(1) NOT NULL DEFAULT 0,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_experience_order (sort_order, start_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cv_education (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  institution VARCHAR(180) NOT NULL,
  qualification VARCHAR(180) NULL,
  field_of_study VARCHAR(180) NULL,
  description TEXT NULL,
  start_year SMALLINT UNSIGNED NULL,
  end_year SMALLINT UNSIGNED NULL,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_education_order (sort_order, end_year)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cv_skills (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  skill_name VARCHAR(120) NOT NULL,
  skill_group VARCHAR(80) NOT NULL DEFAULT 'Umum',
  proficiency TINYINT UNSIGNED NULL,
  sort_order INT NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  KEY idx_skills_order (skill_group, sort_order),
  CONSTRAINT chk_skill_proficiency CHECK (proficiency IS NULL OR proficiency BETWEEN 1 AND 100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS projects (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  title VARCHAR(190) NOT NULL,
  slug VARCHAR(210) NOT NULL,
  summary VARCHAR(500) NULL,
  description LONGTEXT NULL,
  project_url VARCHAR(500) NULL,
  repository_url VARCHAR(500) NULL,
  cover_media_id BIGINT UNSIGNED NULL,
  status ENUM('draft','published','archived') NOT NULL DEFAULT 'draft',
  featured TINYINT(1) NOT NULL DEFAULT 0,
  sort_order INT NOT NULL DEFAULT 0,
  published_at DATETIME NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_projects_slug (slug),
  KEY idx_projects_listing (status, featured, sort_order, published_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS article_categories (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(120) NOT NULL,
  description VARCHAR(255) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  UNIQUE KEY uq_article_categories_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS articles (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  author_id BIGINT UNSIGNED NULL,
  category_id BIGINT UNSIGNED NULL,
  title VARCHAR(220) NOT NULL,
  slug VARCHAR(240) NOT NULL,
  excerpt VARCHAR(500) NULL,
  body_html LONGTEXT NULL,
  math_source LONGTEXT NULL,
  cover_media_id BIGINT UNSIGNED NULL,
  status ENUM('draft','published','scheduled','archived') NOT NULL DEFAULT 'draft',
  allow_comments TINYINT(1) NOT NULL DEFAULT 0,
  published_at DATETIME NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_articles_slug (slug),
  KEY idx_articles_listing (status, published_at),
  KEY idx_articles_category (category_id),
  CONSTRAINT fk_articles_author FOREIGN KEY (author_id) REFERENCES admins(id) ON DELETE SET NULL,
  CONSTRAINT fk_articles_category FOREIGN KEY (category_id) REFERENCES article_categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS portal_links (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  title VARCHAR(160) NOT NULL,
  description VARCHAR(300) NULL,
  url VARCHAR(500) NOT NULL,
  icon VARCHAR(80) NULL,
  link_group VARCHAR(100) NOT NULL DEFAULT 'Aplikasi',
  open_new_tab TINYINT(1) NOT NULL DEFAULT 1,
  is_visible TINYINT(1) NOT NULL DEFAULT 1,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_portal_links_listing (is_visible, link_group, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS media_library (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  uploaded_by BIGINT UNSIGNED NULL,
  original_name VARCHAR(255) NOT NULL,
  stored_name VARCHAR(255) NOT NULL,
  relative_path VARCHAR(500) NOT NULL,
  mime_type VARCHAR(100) NOT NULL,
  file_extension VARCHAR(12) NOT NULL,
  file_size BIGINT UNSIGNED NOT NULL,
  alt_text VARCHAR(255) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_media_stored_name (stored_name),
  KEY idx_media_created (created_at),
  CONSTRAINT fk_media_uploader FOREIGN KEY (uploaded_by) REFERENCES admins(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS contact_messages (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  sender_name VARCHAR(140) NOT NULL,
  sender_email VARCHAR(190) NOT NULL,
  subject VARCHAR(190) NOT NULL,
  message_body TEXT NOT NULL,
  status ENUM('unread','read','replied','archived') NOT NULL DEFAULT 'unread',
  ip_hash CHAR(64) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_contact_status_date (status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Initial editable site copy and identity defaults.
INSERT INTO site_settings (setting_key, setting_value, setting_group) VALUES
('site_title', 'PADAY.ID — Ruang Dani Yayang', 'general'),
('site_description', 'Profil, karya, catatan matematika, dan portal digital Dani (Dayang).', 'general'),
('home_title', 'Selamat datang di bengkel Dayang', 'homepage'),
('home_subtitle', 'Tempat merawat ide, merakit karya, dan menempuh perjalanan.', 'homepage'),
('contact_email', '', 'contact'),
('social_instagram', '', 'social'),
('social_youtube', '', 'social'),
('social_tiktok', '', 'social')
ON DUPLICATE KEY UPDATE setting_key = VALUES(setting_key);

INSERT INTO profile (id, full_name, display_name, professional_title, short_bio)
VALUES (1, 'Dani Yayang Abdullah', 'Dayang', 'Guru Matematika · Wakasek Sarana Prasarana', 'Guru matematika dan pengelola sarana prasarana di SMKS Budi Mandiri Tanjungsari.')
ON DUPLICATE KEY UPDATE id = VALUES(id);

INSERT INTO article_categories (name, slug, description, sort_order) VALUES
('Matematika', 'matematika', 'Materi, latihan, dan pembahasan matematika.', 1),
('Pendidikan', 'pendidikan', 'Catatan seputar pembelajaran dan sekolah.', 2),
('Teknologi', 'teknologi', 'Website, aplikasi, dan eksperimen digital.', 3),
('Catatan', 'catatan', 'Pemikiran dan cerita personal.', 4)
ON DUPLICATE KEY UPDATE name = VALUES(name);
