# Pixel Persona CMS — PHP Native + MySQL

Personal website bergaya pixel art dengan CMS admin. Dibangun menggunakan PHP 8.1+, MySQL/MariaDB, PDO, HTML/CSS/JavaScript, dan dapat dipasang pada shared hosting yang mendukung PHP dan MySQL.

## Fitur
- Website publik responsif: profil, portal link, projek, tulisan, dan panel musik.
- Dashboard admin dengan autentikasi, logout, dan ganti password.
- Homepage Builder untuk mengubah headline, CTA, judul section, dan visibilitas section.
- Markdown Article Editor dengan toolbar format, heading, list, quote, code, dan tautan aman.
- Halaman detail projek dengan metadata SEO dan sitemap XML dinamis.
- Theme Studio untuk mengubah palet warna dari admin.
- Media Library, Theme Studio, dan unduh backup database SQL.
- CRUD projek, artikel, dan portal link dengan penghapusan POST + CSRF.\n- Pembatasan percobaan login berbasis sesi.
- Pengaturan profil, foto profil, judul situs, dan teks panel musik.
- Upload gambar JPG/PNG/WEBP/GIF maksimal 3 MB.
- Prepared statements PDO, password hashing, session hardening, dan CSRF token pada formulir admin.

## Fitur visual builder v6
- Atur urutan section About, Portal, Projects, Writings, dan Music melalui drag-and-drop atau tombol panah di `/admin/homepage.php`.
- Urutan dan visibilitas disimpan pada tabel `settings`; tidak perlu migrasi database.
- Media Library mendukung pencarian, filter format, dan salin URL.
- Music Corner dapat menampilkan tautan playlist eksternal dari Pengaturan Website.

## Fitur konten dan SEO v5
- Editor artikel menggunakan Markdown terbatas; HTML mentah di-escape agar tidak dieksekusi.
- Halaman detail projek: `/project.php?id=ID`.
- Sitemap dinamis: `/sitemap.php`; robots.txt menunjuk ke sitemap.
- Meta title dan description tersedia pada form artikel dan projek.

## Homepage Builder
Masuk ke `/admin/homepage.php` untuk mengatur teks hero, judul bagian, tombol, tagline footer, dan menampilkan/menyembunyikan section homepage. Semua perubahan disimpan pada tabel `settings`; tidak memerlukan perubahan schema database.

## Persyaratan
- PHP 8.1 atau lebih baru
- MySQL 5.7+ / MariaDB 10.4+
- Ekstensi PHP: PDO MySQL, fileinfo, mbstring
- Apache dengan mod_rewrite tidak diwajibkan; `.htaccess` dipakai untuk hardening dasar.

## Instalasi khusus Niagahoster
Menu dapat berbeda menurut paket dan panel akun. Alur umum:
1. Login ke Member Area Niagahoster dan buka pengelolaan hosting/domain.
2. Buka File Manager dan masuk ke folder `public_html` domain tujuan.
3. Buat database MySQL dan user melalui menu Database. Catat nama database, username, password, dan host database.
4. Buka phpMyAdmin dari menu Database, pilih database, lalu impor `database/schema.sql`.
5. Lanjutkan pengaturan file konfigurasi di bagian instalasi umum.

Referensi: [Panduan pengguna hosting Niagahoster](https://cdn.hostinger.com/Niagahoster/Panduan-Pengguna-Hosting-Niagahoster.pdf) dan [Panduan cPanel Niagahoster](https://cdn.hostinger.com/Niagahoster/Panduan-Lengkap-cPanel-untuk-Pemula.pdf).

## Instalasi umum di hosting + phpMyAdmin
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

## Deploy pada domain utama paday.id (Niagahoster hPanel)
1. Di hPanel, pastikan `paday.id` sudah ditambahkan/terhubung ke paket hosting. Pastikan DNS domain mengarah ke nameserver atau IP yang ditampilkan Niagahoster; propagasi DNS dapat memerlukan waktu.
2. Aktifkan SSL/HTTPS dari panel hosting. Uji domain dengan `https://`.
3. Untuk domain utama, buka File Manager → `public_html`. Upload ZIP paket ke folder ini, ekstrak ke folder sementara, lalu pindahkan ISI folder `pixel-persona-cms/` (bukan folder pembungkusnya) langsung ke `public_html`. Pastikan `index.php`, `admin/`, `app/`, `assets/`, `config/`, `database/`, dan `uploads/` berada langsung di `public_html`.
4. Buat database dan user MySQL di panel hosting; gunakan host database yang ditampilkan panel (sering `localhost`, tetapi ikuti nilai akun hosting).
5. Buka phpMyAdmin dari hPanel, pilih database yang baru dibuat, tab Import, pilih `database/schema.sql`, lalu jalankan impor. Gunakan schema ini untuk instalasi baru.
6. Di File Manager, salin `config/config.example.php` menjadi `config/config.php`. Edit file baru itu dengan host, nama database, username, dan password dari hPanel. Untuk domain utama di root `public_html`, biarkan `base_url` kosong. Jangan pernah membagikan isi `config.php`.
7. Buat hash password admin secara lokal dengan PHP CLI menggunakan perintah pada bagian Instalasi umum. Ganti password contoh dengan password kuat milikmu, lalu jalankan INSERT SQL pada phpMyAdmin.
8. Pastikan folder `uploads/` writable (biasanya permission 755). Setelah login, uji edit profil, upload gambar, tambah projek, tambah tulisan, dan unduh backup SQL.

## URL
- Website: `https://domainkamu.com/`
- Admin: `https://domainkamu.com/admin/login.php`

## Catatan keamanan & operasional
- Gunakan HTTPS/SSL aktif.
- Jangan letakkan `config.php` di folder publik lain atau membagikan kredensial database.
- Hapus file instalasi/arsip ZIP dari `public_html` setelah ekstraksi.
- Batasi akses admin dengan password kuat dan perbarui secara berkala.
- Upload dibatasi ke tipe gambar yang dikenali oleh MIME dan nama file acak. Tetap perbarui PHP dan hosting.
- Login memiliki pembatasan percobaan berbasis sesi. Ini lapisan dasar; gunakan password kuat dan proteksi tambahan dari panel hosting bila tersedia.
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

## PADAY.ID CMS v7.0
- Visitor Analytics first-party dengan page views, halaman populer, dan tren 14 hari.
- Life Timeline untuk pengalaman mengajar, pendidikan, perjalanan, dan pencapaian.
- Skills Tree untuk keahlian berdasarkan kategori dan level visual.
- Data timeline dan skills disimpan sebagai JSON pada tabel `settings`.
- Analytics tidak menyimpan alamat IP, user-agent, atau URL referer lengkap.

### Upgrade database v7
Jalankan `database/migrate_v7.sql` satu kali pada database PADAY.ID melalui phpMyAdmin. Migrasi hanya menambahkan tabel `page_views`; tabel dan data lain tidak diubah.

## PADAY.ID CMS v8.0
- Contact form publik dengan validasi server-side, CSRF, honeypot, dan pembatasan pengiriman per sesi.
- Contact Inbox admin untuk membaca, mengubah status, membalas via aplikasi email, dan menghapus pesan.
- Theme Collection: Pixel Dark, Retro Arcade, Neon City, Mono Terminal, Sunset 8-Bit, serta Custom Colors.
- Live preview warna tema pada halaman Theme Studio.
- Kontak disimpan ke tabel `contact_messages`.

### Upgrade database v8
Jalankan `database/migrate_v8.sql` satu kali melalui phpMyAdmin pada database PADAY.ID. Migrasi hanya menambahkan tabel `contact_messages`.
Setelah update, uji formulir kontak dan pastikan kebijakan privasi situs menjelaskan data nama, email, subjek, dan pesan yang disimpan.

## PADAY.ID CMS v9.0
- Block Page Builder untuk membuat halaman custom tanpa menulis PHP.
- Jenis blok: heading, rich text (Markdown terbatas), image, button, callout, divider.
- Setiap halaman mendukung draft/published, slug, SEO title dan description.
- Halaman publik: `page.php?slug=nama-halaman`; halaman published juga muncul di navigasi homepage.
- Sitemap dinamis menyertakan halaman custom yang published.

### Upgrade database v9
Jalankan `database/migrate_v9.sql` satu kali melalui phpMyAdmin. Migrasi hanya menambahkan tabel `pages`.

## PADAY.ID CMS v10.0 — Hybrid Visual Studio
- Live Preview lokal yang diperbarui saat konten diedit.
- Preview viewport Desktop, Tablet, dan Mobile.
- Template halaman: Personal Profile, Project Portfolio, Long-form Story, Landing Page.
- Undo/Redo hingga 60 langkah; shortcut Ctrl/Cmd+Z dan Ctrl/Cmd+Shift+Z di luar input.
- Tidak membutuhkan migrasi SQL tambahan; menggunakan tabel `pages` dari migrasi v9.
- Preview berjalan di iframe sandbox dan meng-escape teks sebelum ditampilkan.

### Upgrade v10
Upload dan timpa file paket v10 ke `public_html`. Pertahankan `config/config.php`, `uploads/`, dan database. Jangan import ulang `schema.sql` atau `migrate_v9.sql`. Pastikan migrasi v9 sebelumnya sudah dijalankan.
