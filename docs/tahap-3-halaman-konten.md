# Tahap 3 — Halaman konten publik

Tahap ini menambahkan halaman publik dan fondasi akses data untuk PADAY.ID. Seluruh perubahan berada di branch `rebuild/foundation`.

## Halaman yang dibuat

- `public/profile.php` — profil, ringkasan, pengalaman, pendidikan, dan keahlian.
- `public/portfolio.php` — daftar proyek berstatus `published`.
- `public/blog.php` — daftar artikel yang sudah terbit.
- `public/article.php` — detail artikel berdasarkan slug.
- `public/portal.php` — tautan aplikasi yang terlihat.
- `public/contact.php` — formulir pesan yang menyimpan data melalui PDO.
- `public/assets/css/pages.css` — gaya responsif halaman konten.

## Fondasi aplikasi

- `app/bootstrap.php` menyediakan helper escaping HTML, query PDO prepared statement, pengaturan situs, URL, session, token CSRF, dan layout.
- `app/config/database.php` membaca konfigurasi dari environment: `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS`.
- `app/config/app.php` mengatur nama aplikasi, URL dasar opsional, dan zona waktu.
- Bila database belum dikonfigurasi atau koneksi gagal, halaman tetap dapat dibuka dan menampilkan status konten kosong atau data profil fallback. Kegagalan dicatat ke error log server.

## Perilaku dan batasan

- Navigasi bagian sepeda dan kartu menu di beranda sekarang membuka halaman yang sesuai.
- Halaman publik hanya menampilkan proyek/artikel yang dipublikasikan dan tautan portal yang terlihat.
- Formulir kontak memvalidasi input, memakai token CSRF, honeypot, dan prepared statement. Pesan hanya akan tersimpan jika database aktif.
- Konten artikel saat ini ditampilkan sebagai teks yang di-escape. HTML kaya belum diaktifkan karena sanitasi allowlist harus dibuat bersama editor admin pada tahap 4.
- Sumber LaTeX ditampilkan sebagai teks sumber; rendering rumus visual akan ditambahkan bersama editor artikel.
- Panel admin, login, pengelolaan media, dan CRUD belum dibuat.

## Konfigurasi database lokal/hosting

Atur environment berikut di server. Jangan menyimpan kredensial asli ke repository:

```text
DB_HOST=localhost
DB_NAME=nama_database
DB_USER=user_database
DB_PASS=password_database
APP_BASE_URL=
APP_TIMEZONE=Asia/Jakarta
APP_SECRET=ganti-dengan-rahasia-acak-panjang
```

Import `database/schema.sql` sebelum menguji data dinamis. Jika memakai shared hosting tanpa dukungan environment variable, metode konfigurasi privat akan disiapkan dalam panduan deployment tahap 5; jangan menaruh file rahasia di dalam document root.

## Pemeriksaan sebelum tahap berikutnya

1. Import schema ke database MySQL/MariaDB.
2. Atur environment database.
3. Buka halaman profil, portofolio, blog, portal, dan kontak.
4. Kirim pesan uji melalui formulir dan pastikan tersimpan di `contact_messages`.
5. Tambahkan satu proyek, artikel, dan tautan secara manual ke database untuk menguji query daftar.
