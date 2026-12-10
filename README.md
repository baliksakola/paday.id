# Pixel Persona CMS — PHP Native + MySQL

Personal website bergaya pixel art dengan CMS admin. Dibangun menggunakan PHP 8.1+, MySQL/MariaDB, PDO, HTML/CSS/JavaScript, dan dapat dipasang pada shared hosting yang mendukung PHP dan MySQL.

## Fitur
- Website publik responsif: profil, portal link, projek, tulisan, dan panel musik.
- Dashboard admin dengan autentikasi, logout, dan ganti password.
- CRUD projek, artikel, dan portal link.
- Pengaturan profil, foto profil, judul situs, dan teks panel musik.
- Upload gambar JPG/PNG/WEBP/GIF maksimal 3 MB.
- Prepared statements PDO, password hashing, session hardening, dan CSRF token pada formulir admin.

## Persyaratan
- PHP 8.1 atau lebih baru
- MySQL 5.7+ / MariaDB 10.4+
- Ekstensi PHP: PDO MySQL, fileinfo, mbstring
- Apache dengan mod_rewrite tidak diwajibkan; `.htaccess` dipakai untuk hardening dasar.

## Instalasi di hosting + phpMyAdmin
1. Buat database dan user MySQL dari panel hosting. Berikan hak akses user ke database tersebut.
2. Buka phpMyAdmin, pilih database yang dibuat, lalu tab **Import** dan impor `database/schema.sql`. File SQL tidak membuat database otomatis; database harus sudah dipilih.
3. Upload seluruh isi folder proyek ke `public_html` (atau folder domain/subdomain yang dituju).
4. Salin `config/config.example.php` menjadi `config/config.php`, lalu isi host, nama database, username, dan password MySQL dari hosting.
5. Jika website dipasang di subfolder, isi `base_url`, misalnya `https://domainkamu.com/namafolder`. Jika dipasang di root domain, biarkan kosong.
6. Buat hash password admin. Cara yang disarankan: jalankan PHP CLI di komputer/server:
   ```bash
   php -r "echo password_hash('GantiPasswordKuat!2026', PASSWORD_DEFAULT), PHP_EOL;"
   ```
   Salin hasil hash, lalu jalankan SQL berikut melalui phpMyAdmin (ganti hash dan username):
   ```sql
   INSERT INTO admins (username, password_hash)
   VALUES ('admin', 'PASTE_HASH_DI_SINI');
   ```
   Gunakan password unik yang panjang; jangan gunakan contoh password di atas untuk akun sebenarnya.
7. Pastikan folder `uploads/` dapat ditulis oleh PHP (umumnya permission 755; ikuti ketentuan hosting).
8. Buka `https://domainkamu.com/admin/login.php`, login, lalu kelola website.
9. Setelah instalasi, simpan cadangan database dan file secara berkala.

## URL
- Website: `https://domainkamu.com/`
- Admin: `https://domainkamu.com/admin/login.php`

## Catatan keamanan & operasional
- Gunakan HTTPS/SSL aktif.
- Jangan letakkan `config.php` di folder publik lain atau membagikan kredensial database.
- Hapus file instalasi/arsip ZIP dari `public_html` setelah ekstraksi.
- Batasi akses admin dengan password kuat dan perbarui secara berkala.
- Upload dibatasi ke tipe gambar yang dikenali oleh MIME dan nama file acak. Tetap perbarui PHP dan hosting.
- Penghapusan item memakai tautan GET pada starter ini untuk kemudahan; untuk penggunaan produksi yang lebih ketat, ubah aksi hapus menjadi POST dengan CSRF (direkomendasikan sebelum situs dipublikasikan).
- Form artikel saat ini menyimpan teks biasa dan menampilkan baris baru; editor WYSIWYG dapat ditambahkan berikutnya.
- Ini starter CMS satu-admin, belum mencakup multi-user/role, komentar, pencarian, pagination, atau backup otomatis.

## Struktur
```text
pixel-persona-cms/
├── admin/              # Login, dashboard, CRUD, pengaturan
├── app/                # Bootstrap, PDO, auth, helper
├── assets/              # CSS dan JavaScript
├── config/              # Contoh konfigurasi database
├── database/schema.sql  # Skema MySQL
├── uploads/             # Media yang diunggah
├── article.php
└── index.php
```
