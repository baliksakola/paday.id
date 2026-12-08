-- INSTALASI BARU (database kosong). Import SEKALI di phpMyAdmin.
CREATE TABLE IF NOT EXISTS admins(id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) UNIQUE NOT NULL, password_hash VARCHAR(255) NOT NULL, totp_secret VARCHAR(64) NULL, totp_on TINYINT(1) NOT NULL DEFAULT 0, totp_backup TEXT NULL, role VARCHAR(20) NOT NULL DEFAULT 'admin') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS settings(k VARCHAR(50) PRIMARY KEY, v TEXT) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS categories(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL UNIQUE, slug VARCHAR(100) NOT NULL UNIQUE, description VARCHAR(255), icon VARCHAR(30) NOT NULL DEFAULT 'box', sort INT NOT NULL DEFAULT 0) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS products(id INT AUTO_INCREMENT PRIMARY KEY, category_id INT NULL, name VARCHAR(150) NOT NULL, description TEXT, price INT NOT NULL DEFAULT 0, sort INT NOT NULL DEFAULT 0, demo_url VARCHAR(255) NOT NULL DEFAULT '', preview_file VARCHAR(255) NOT NULL DEFAULT '', long_desc TEXT NULL, file_format VARCHAR(120) NOT NULL DEFAULT '', features TEXT NULL, digital_file VARCHAR(255) NOT NULL DEFAULT '', digital_name VARCHAR(200) NOT NULL DEFAULT '', visible TINYINT(1) NOT NULL DEFAULT 1, featured TINYINT(1) NOT NULL DEFAULT 0, badge VARCHAR(20) NOT NULL DEFAULT '', old_price INT NOT NULL DEFAULT 0, ask_brief TINYINT(1) NOT NULL DEFAULT 0, meta_title VARCHAR(200) NOT NULL DEFAULT '', meta_description VARCHAR(320) NOT NULL DEFAULT '') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS product_images(id INT AUTO_INCREMENT PRIMARY KEY, product_id INT NOT NULL, file VARCHAR(255) NOT NULL, sort INT NOT NULL DEFAULT 0, KEY(product_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS login_attempts(id INT AUTO_INCREMENT PRIMARY KEY, ip VARCHAR(45) NOT NULL, ts INT NOT NULL, KEY(ip,ts)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS orders(id INT AUTO_INCREMENT PRIMARY KEY, code VARCHAR(20) NOT NULL UNIQUE, view_key CHAR(32) NOT NULL UNIQUE, product_id INT NULL, product_name VARCHAR(150) NOT NULL, price INT NOT NULL DEFAULT 0, buyer_name VARCHAR(100) NOT NULL, buyer_wa VARCHAR(20) NOT NULL, buyer_email VARCHAR(120) NOT NULL DEFAULT '', note TEXT NULL, status VARCHAR(12) NOT NULL DEFAULT 'baru', admin_note TEXT NULL, downloads INT NOT NULL DEFAULT 0, max_downloads INT NOT NULL DEFAULT 0, expires_at INT NULL, paid_at INT NULL, created_at INT NOT NULL, ip VARCHAR(45) NOT NULL DEFAULT '', institution VARCHAR(150) NOT NULL DEFAULT '', brief TEXT NULL, coupon_code VARCHAR(40) NOT NULL DEFAULT '', discount INT NOT NULL DEFAULT 0, pay_method VARCHAR(20) NOT NULL DEFAULT 'manual', mt_status VARCHAR(30) NOT NULL DEFAULT '', mt_url VARCHAR(255) NOT NULL DEFAULT '', mt_at INT NOT NULL DEFAULT 0, mt_try INT NOT NULL DEFAULT 0, KEY(status), KEY(created_at), KEY(ip,created_at)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS faqs(id INT AUTO_INCREMENT PRIMARY KEY, q VARCHAR(255) NOT NULL, ans TEXT NOT NULL, sort INT NOT NULL DEFAULT 0) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS testimonials(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, role VARCHAR(150) NOT NULL DEFAULT '', body TEXT NOT NULL, sort INT NOT NULL DEFAULT 0) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS pages(slug VARCHAR(30) PRIMARY KEY, title VARCHAR(150) NOT NULL, body MEDIUMTEXT NOT NULL, sort INT NOT NULL DEFAULT 0) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS coupons(id INT AUTO_INCREMENT PRIMARY KEY, code VARCHAR(40) NOT NULL UNIQUE, type VARCHAR(10) NOT NULL DEFAULT 'percent', value INT NOT NULL DEFAULT 0, min_total INT NOT NULL DEFAULT 0, max_uses INT NOT NULL DEFAULT 0, used INT NOT NULL DEFAULT 0, expires_at INT NULL, product_id INT NOT NULL DEFAULT 0, active TINYINT(1) NOT NULL DEFAULT 1, note VARCHAR(150) NOT NULL DEFAULT '') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS visits(day DATE NOT NULL, path VARCHAR(160) NOT NULL, hits INT NOT NULL DEFAULT 0, PRIMARY KEY(day,path)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS clicks(day DATE NOT NULL, label VARCHAR(100) NOT NULL, hits INT NOT NULL DEFAULT 0, PRIMARY KEY(day,label)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS posts(id INT AUTO_INCREMENT PRIMARY KEY, slug VARCHAR(120) NOT NULL UNIQUE, title VARCHAR(200) NOT NULL, excerpt VARCHAR(300) NOT NULL DEFAULT '', body MEDIUMTEXT NOT NULL, image VARCHAR(255) NOT NULL DEFAULT '', published TINYINT(1) NOT NULL DEFAULT 0, created_at INT NOT NULL, deleted_at INT NULL DEFAULT NULL, meta_title VARCHAR(200) NOT NULL DEFAULT '', meta_description VARCHAR(320) NOT NULL DEFAULT '', KEY(published,created_at)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS links(id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(150) NOT NULL, url VARCHAR(255) NOT NULL, sort INT NOT NULL DEFAULT 0, image VARCHAR(255) NOT NULL DEFAULT '') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO settings(k,v) VALUES
('site_name','Pakday Projek'),
('owner','Dani Yayang Abdullah, S.Pd.'),
('tagline','Website, administrasi guru, dan produk digital untuk pendidikan.'),
('about','Guru Matematika dan Wakasek Sarana dan Prasarana di SMKS Budi Mandiri Tanjungsari. Saya membuat website dan perangkat administrasi yang siap pakai untuk membantu pekerjaan guru dan sekolah.'),
('whatsapp','6289626262624'),
('photo',''),
('theme','retro'),('theme_accent',''),('site_mode','light'),('site_mode_rev','1'),('site_font','manrope'),('site_font_size','20'),('site_shape','soft'),('site_content_width','wide'),('site_layout','editorial'),
('favicon',''),
('schema_v','11'),
('home_order','services,about,etalase,featured,portal,kontak'),('home_hide','steps,quote,faq,blog'),('mt_env','sandbox'),
('step1_t','Pilih produk'),('step1_d','Jelajahi etalase, lihat demo atau preview, lalu klik Pesan.'),
('step2_t','Isi data & transfer'),('step2_d','Isi data pemesan, transfer sesuai petunjuk, lalu konfirmasi lewat WhatsApp.'),
('step3_t','Terima pesanan'),('step3_d','Produk digital bisa langsung diunduh. Untuk jasa, kami menghubungi Anda lewat WhatsApp.')
ON DUPLICATE KEY UPDATE k=k;

INSERT IGNORE INTO categories(name,slug,description,icon,sort) VALUES
('Projek Web','projek-web','Website jadi dan jasa pembuatan website. Lihat demo sebelum membeli.','web',1),
('Administrasi Guru','administrasi-guru','Perangkat ajar, modul, dan dokumen administrasi guru. Lihat preview-nya.','book',2),
('Projek Lainnya','projek-lainnya','Template dokumen sekolah dan produk digital lainnya.','box',3);

INSERT INTO products(category_id,name,description,price,sort,demo_url) VALUES
((SELECT id FROM categories WHERE slug='projek-web'),'Website Sekolah (Contoh)','Website profil sekolah lengkap dengan berita dan galeri.',1500000,1,'https://example.com'),
((SELECT id FROM categories WHERE slug='projek-web'),'Jasa Pembuatan Website','Website sesuai kebutuhan Anda, dari desain sampai online.',2500000,2,''),
((SELECT id FROM categories WHERE slug='administrasi-guru'),'Paket Perangkat Ajar (Contoh)','Modul ajar, ATP, dan KKTP siap edit.',75000,1,''),
((SELECT id FROM categories WHERE slug='projek-lainnya'),'Template Surat Dinas (Contoh)','Kumpulan template surat resmi sekolah format Word.',50000,1,''),
((SELECT id FROM categories WHERE slug='projek-lainnya'),'Produk Digital (Contoh)','Deskripsi produk digital lain.',25000,2,'');

INSERT INTO links(title,url,sort) VALUES
('Contoh Proyek 1 (ganti di admin)','https://example.com',1),
('Contoh Proyek 2 (ganti di admin)','https://example.com',2);

INSERT INTO faqs(q,ans,sort) VALUES
('Bagaimana cara memesan?','Klik Pesan pada produk, isi data pemesan, transfer sesuai petunjuk, lalu konfirmasi lewat WhatsApp.',1),
('Bagaimana cara mengunduh produk digital?','Setelah pembayaran dikonfirmasi, buka halaman pesanan Anda. Tombol Unduh akan muncul di sana.',2),
('Bagaimana jika ada kendala?','Hubungi kami lewat WhatsApp. Kami siap membantu.',3);

INSERT INTO pages(slug,title,body,sort) VALUES
('syarat','Syarat & Ketentuan','Dengan memesan di {situs}, Anda menyetujui ketentuan berikut.

## Layanan
{situs} menyediakan produk digital (misalnya perangkat administrasi guru dan template dokumen) serta jasa pembuatan website. Deskripsi, harga, dan isi setiap produk tertera di halaman produknya.

## Pemesanan dan pembayaran
- Pemesanan dilakukan melalui formulir pesanan di situs ini.
- Pembayaran dilakukan dengan transfer sesuai petunjuk di halaman pesanan, lalu dikonfirmasi lewat WhatsApp.
- Pesanan diproses setelah pembayaran kami terima.

## Pengiriman produk digital
Setelah pembayaran dikonfirmasi, tombol unduh tersedia di halaman pesanan Anda. Tautan unduhan memiliki batas waktu dan jumlah unduhan yang tertera di halaman tersebut. Simpan file Anda segera setelah diunduh.

## Jasa pembuatan website
Ruang lingkup, tenggat, dan biaya jasa disepakati bersama lewat WhatsApp sebelum pengerjaan dimulai.

## Perubahan
Harga dan isi produk dapat berubah sewaktu-waktu. Pesanan yang sudah dibayar mengikuti harga saat pemesanan.

## Kontak
Pertanyaan dapat disampaikan lewat WhatsApp {whatsapp}.',1),
('privasi','Kebijakan Privasi','Kebijakan ini menjelaskan data yang dikumpulkan {situs} dan cara penggunaannya.

## Data yang kami kumpulkan
- Nama, nomor WhatsApp, dan email (opsional) yang Anda isi saat memesan.
- Nama instansi, catatan, atau keterangan kebutuhan jika Anda mengisinya.
- Alamat IP saat membuat pesanan, untuk mencegah penyalahgunaan formulir.

## Penggunaan data
Data dipakai untuk memproses pesanan, menghubungi Anda terkait pesanan, dan membuat bukti pembayaran. Kami tidak menjual data Anda kepada pihak lain. Ringkasan pesanan dapat diteruskan ke aplikasi pesan milik admin (misalnya Telegram) agar pesanan segera ditindaklanjuti.

## Penyimpanan
Data disimpan pada basis data situs ini dan hanya dapat diakses oleh admin.

## Cookie dan penyimpanan lokal
Situs memakai penyimpanan lokal peramban untuk mengingat pilihan tema terang atau gelap. Formulir dan halaman admin memakai cookie sesi untuk keamanan.

## Hak Anda
Anda dapat meminta data pesanan Anda diperbarui atau dihapus dengan menghubungi kami lewat WhatsApp {whatsapp}.',2),
('lisensi','Lisensi & Pengembalian Dana','## Lisensi penggunaan
Produk digital dari {situs} dilisensikan untuk penggunaan pribadi atau satu instansi pembeli. Anda boleh mengubah file untuk keperluan sendiri.

## Yang tidak diperbolehkan
- Menjual ulang, membagikan, atau mengunggah ulang file produk, baik utuh maupun sebagian, tanpa izin tertulis.
- Mengklaim file produk sebagai karya sendiri untuk dijual.

## Bantuan
Jika file rusak atau tidak dapat dibuka, hubungi kami lewat WhatsApp {whatsapp} untuk mendapat file pengganti.

## Pengembalian dana
Karena berupa produk digital yang langsung dapat diunduh, pembayaran pada dasarnya tidak dapat dikembalikan setelah file diunduh. Pengembalian dana dapat dipertimbangkan jika file tidak dapat digunakan dan masalahnya tidak dapat kami perbaiki.',3);


CREATE TABLE IF NOT EXISTS post_revisions(
 id BIGINT AUTO_INCREMENT PRIMARY KEY, post_id INT NOT NULL, admin_id INT NULL,
 title VARCHAR(200) NOT NULL, slug VARCHAR(120) NOT NULL, excerpt VARCHAR(300) NOT NULL DEFAULT '',
 body MEDIUMTEXT NOT NULL, image VARCHAR(255) NOT NULL DEFAULT '', published TINYINT(1) NOT NULL DEFAULT 0,
 created_at INT NOT NULL, KEY(post_id,created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS admin_logs(
 id BIGINT AUTO_INCREMENT PRIMARY KEY, admin_id INT NULL, username VARCHAR(50) NOT NULL DEFAULT '',
 action VARCHAR(80) NOT NULL, detail VARCHAR(255) NOT NULL DEFAULT '', ip VARCHAR(45) NOT NULL DEFAULT '',
 created_at INT NOT NULL, KEY(created_at), KEY(admin_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
