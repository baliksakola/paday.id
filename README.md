# PADAY.ID — Personal Workshop

Website personal Dani Yayang Abdullah: profil/CV, portofolio, blog dan materi matematika, portal aplikasi, serta kontak. Dibangun menggunakan PHP native, PDO, MySQL/MariaDB, HTML, CSS, JavaScript, dan SVG.

## Kebutuhan

- PHP 8.1 atau lebih baru (disarankan 8.2+).
- Ekstensi PDO MySQL dan Fileinfo. Ekstensi DOM disarankan untuk sanitasi HTML artikel.
- MySQL 8.0+ atau MariaDB 10.5+.
- HTTPS untuk website publik dan panel admin.

## Struktur aplikasi

Kode website publik berada di `public/`. Pada deployment Hostinger Git dengan source directory `./` dan root directory `public_html`, file `.htaccess` di root repository meneruskan permintaan publik ke folder `public/` serta menolak akses langsung ke `app/`, `database/`, `docs/`, dan `storage/`. Jika hosting memungkinkan pengaturan document root langsung ke `public/`, itu tetap pilihan yang lebih baik. Jangan mengubah source directory menjadi `./public` saja karena aplikasi juga membutuhkan folder `app/`.

## Setup lokal

1. Buat database MySQL/MariaDB baru.
2. Import `database/schema.sql`.
3. Atur environment variables sesuai `.env.example`: `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`, `APP_BASE_URL`, `APP_TIMEZONE`, dan `APP_SECRET`.
4. Pastikan PHP dapat menulis ke `storage/uploads/`.
5. Arahkan document root ke `public/`.
6. Buat akun admin melalui CLI:

```bash
php public/admin/install-admin.php admin@domain.com "Administrator"
```

Script akan meminta password melalui terminal. Gunakan password unik minimal 12 karakter. Script tidak menyediakan akun atau password default. Jalankan dari CLI, bukan browser.

7. Buka `/admin/login.php` untuk masuk ke panel.

## Fitur panel admin

- Login admin dengan `password_hash()` / `password_verify()`, status akun aktif, regenerasi session ID, dan pembatasan percobaan login berbasis session.
- Edit profil utama, pengalaman, pendidikan, dan keahlian.
- Tambah, edit, hapus proyek dan status publikasi.
- Kelola artikel, kategori, status publikasi, sumber LaTeX, dan gambar sampul.
- Kelola tautan portal, visibilitas, kelompok, dan urutan.
- Baca pesan pengunjung dan ubah statusnya.
- Unggah gambar JPG, PNG, WEBP, atau GIF maksimal 5 MB.
- CSRF token untuk form admin, prepared statements, output escaping, validasi URL, dan sanitasi HTML artikel berbasis allowlist.
- File media disimpan di luar folder publik dan disajikan melalui `public/media.php`.

## Catatan keamanan operasional

- Jangan commit kredensial database atau `APP_SECRET`.
- Gunakan HTTPS dan password admin yang kuat.
- Batasi akses filesystem sehingga `storage/` tidak dapat diakses langsung. File `.htaccess` disediakan sebagai perlindungan tambahan untuk Apache; konfigurasi Nginx harus memiliki aturan deny yang setara.
- Pembatasan login saat ini berbasis session, bukan rate limiter lintas-IP. Untuk instalasi publik, aktifkan rate limiting di level hosting/WAF.
- Backup database dan folder `storage/uploads/` secara berkala.
- Rich-text HTML hanya menerima elemen allowlist. Jika ekstensi DOM tidak tersedia, isi artikel otomatis ditampilkan sebagai teks aman.
- Rumus LaTeX dirender menggunakan MathJax dari CDN ketika halaman artikel memiliki sumber rumus.

## Status pengembangan

Kode fondasi dan panel admin telah digabungkan ke branch `main`. Deployment ke hosting belum dilakukan dan pengujian runtime pada PHP/MySQL belum selesai.

Panduan deployment: [docs/tahap-5-panduan-deployment.md](docs/tahap-5-panduan-deployment.md).

Dokumentasi tahap sebelumnya: `docs/struktur-proyek.md`, `docs/tahap-2-halaman-bengkel.md`, `docs/tahap-3-halaman-konten.md`, dan `docs/tahap-4-panel-admin.md`.
