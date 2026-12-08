-- PADAY.ID SEO Phase 10
-- Jalankan HANYA jika kolom SEO belum tersedia. Backup database terlebih dahulu.
ALTER TABLE posts
  ADD COLUMN meta_title VARCHAR(200) NOT NULL DEFAULT '',
  ADD COLUMN meta_description VARCHAR(320) NOT NULL DEFAULT '';

ALTER TABLE products
  ADD COLUMN meta_title VARCHAR(200) NOT NULL DEFAULT '',
  ADD COLUMN meta_description VARCHAR(320) NOT NULL DEFAULT '';
