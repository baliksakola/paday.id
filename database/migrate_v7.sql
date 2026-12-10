-- PADAY.ID CMS v7.0
-- Jalankan satu kali pada database yang sama melalui phpMyAdmin.
CREATE TABLE IF NOT EXISTS page_views (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 page_path VARCHAR(255) NOT NULL,
 referrer_host VARCHAR(190) DEFAULT NULL,
 visitor_key CHAR(64) NOT NULL,
 visit_date DATE NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_visit_date (visit_date),
 INDEX idx_page_date (page_path, visit_date),
 INDEX idx_visitor_date (visitor_key, visit_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
