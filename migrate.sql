-- JALANKAN SEKALI SAJA di phpMyAdmin (database situs Anda)
CREATE TABLE IF NOT EXISTS categories(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL UNIQUE, slug VARCHAR(100) NOT NULL UNIQUE, description VARCHAR(255), sort INT NOT NULL DEFAULT 0);
INSERT IGNORE INTO categories(name,slug,description,sort) VALUES
('Projek Web','projek-web','Website jadi dan jasa pembuatan website. Lihat demo sebelum membeli.',1),
('Administrasi Guru','administrasi-guru','Perangkat ajar, modul, dan dokumen administrasi guru. Lihat preview-nya.',2),
('Projek Lainnya','projek-lainnya','Template dokumen sekolah dan produk digital lainnya.',3);
ALTER TABLE products ADD COLUMN category_id INT NULL, ADD COLUMN demo_url VARCHAR(255) NOT NULL DEFAULT '', ADD COLUMN preview_file VARCHAR(255) NOT NULL DEFAULT '';
UPDATE products p JOIN categories c ON c.name=CASE p.category WHEN 'Website Jadi' THEN 'Projek Web' WHEN 'Administrasi Guru' THEN 'Administrasi Guru' ELSE 'Projek Lainnya' END SET p.category_id=c.id;
ALTER TABLE products DROP COLUMN category;
UPDATE products SET demo_url='https://example.com' WHERE name LIKE 'Website Sekolah%';
