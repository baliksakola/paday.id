-- PADAY.ID — UPDATE DATABASE EXISTING INSTALLATION
-- Untuk database PADAY.ID yang SUDAH BERISI DATA.
-- Jalankan setelah backup database. Jangan jalankan schema.sql pada database produksi.
-- Skrip ini hanya menambah kolom/tabel yang belum ada. Tidak menghapus atau mengubah isi baris.

SET @db_name = DATABASE();

-- Kolom tambahan untuk kompatibilitas aplikasi.
SET @q = IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db_name AND TABLE_NAME='admins' AND COLUMN_NAME='role')=0,
  'ALTER TABLE admins ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT ''admin''',
  'SELECT ''admins.role sudah tersedia'' AS info'
);
PREPARE paday_stmt FROM @q; EXECUTE paday_stmt; DEALLOCATE PREPARE paday_stmt;

SET @q = IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db_name AND TABLE_NAME='posts' AND COLUMN_NAME='deleted_at')=0,
  'ALTER TABLE posts ADD COLUMN deleted_at INT NULL DEFAULT NULL',
  'SELECT ''posts.deleted_at sudah tersedia'' AS info'
);
PREPARE paday_stmt FROM @q; EXECUTE paday_stmt; DEALLOCATE PREPARE paday_stmt;

SET @q = IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db_name AND TABLE_NAME='posts' AND COLUMN_NAME='meta_title')=0,
  'ALTER TABLE posts ADD COLUMN meta_title VARCHAR(200) NOT NULL DEFAULT ''''',
  'SELECT ''posts.meta_title sudah tersedia'' AS info'
);
PREPARE paday_stmt FROM @q; EXECUTE paday_stmt; DEALLOCATE PREPARE paday_stmt;

SET @q = IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db_name AND TABLE_NAME='posts' AND COLUMN_NAME='meta_description')=0,
  'ALTER TABLE posts ADD COLUMN meta_description VARCHAR(320) NOT NULL DEFAULT ''''',
  'SELECT ''posts.meta_description sudah tersedia'' AS info'
);
PREPARE paday_stmt FROM @q; EXECUTE paday_stmt; DEALLOCATE PREPARE paday_stmt;

SET @q = IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db_name AND TABLE_NAME='products' AND COLUMN_NAME='meta_title')=0,
  'ALTER TABLE products ADD COLUMN meta_title VARCHAR(200) NOT NULL DEFAULT ''''',
  'SELECT ''products.meta_title sudah tersedia'' AS info'
);
PREPARE paday_stmt FROM @q; EXECUTE paday_stmt; DEALLOCATE PREPARE paday_stmt;

SET @q = IF(
  (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=@db_name AND TABLE_NAME='products' AND COLUMN_NAME='meta_description')=0,
  'ALTER TABLE products ADD COLUMN meta_description VARCHAR(320) NOT NULL DEFAULT ''''',
  'SELECT ''products.meta_description sudah tersedia'' AS info'
);
PREPARE paday_stmt FROM @q; EXECUTE paday_stmt; DEALLOCATE PREPARE paday_stmt;

-- Tabel tambahan. CREATE IF NOT EXISTS mempertahankan tabel dan baris yang sudah ada.
CREATE TABLE IF NOT EXISTS post_revisions(
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  post_id INT NOT NULL,
  admin_id INT NULL,
  title VARCHAR(200) NOT NULL,
  slug VARCHAR(120) NOT NULL,
  excerpt VARCHAR(300) NOT NULL DEFAULT '',
  body MEDIUMTEXT NOT NULL,
  image VARCHAR(255) NOT NULL DEFAULT '',
  published TINYINT(1) NOT NULL DEFAULT 0,
  created_at INT NOT NULL,
  KEY(post_id,created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS admin_logs(
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  admin_id INT NULL,
  username VARCHAR(50) NOT NULL DEFAULT '',
  action VARCHAR(80) NOT NULL,
  detail VARCHAR(255) NOT NULL DEFAULT '',
  ip VARCHAR(45) NOT NULL DEFAULT '',
  created_at INT NOT NULL,
  KEY(created_at),
  KEY(admin_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS analytics_daily(
  day DATE NOT NULL,
  path VARCHAR(160) NOT NULL,
  source VARCHAR(100) NOT NULL DEFAULT 'direct',
  device VARCHAR(20) NOT NULL DEFAULT 'desktop',
  hits INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY(day,path,source,device),
  KEY(day),
  KEY(source,day),
  KEY(device,day)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS home_events(
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  event_day DATE NOT NULL,
  event_key VARCHAR(40) NOT NULL,
  target_id INT UNSIGNED NOT NULL DEFAULT 0,
  target_label VARCHAR(160) NOT NULL DEFAULT '',
  section_key VARCHAR(40) NOT NULL DEFAULT '',
  created_at INT UNSIGNED NOT NULL,
  KEY(event_day),
  KEY(event_key,event_day),
  KEY(target_id,event_key,event_day),
  KEY(section_key,event_day)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SELECT 'PADAY.ID database update selesai. Tidak ada data lama yang dihapus atau ditimpa.' AS result;
