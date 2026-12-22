# Tahap 5 — Panduan deployment

Panduan ini menyiapkan PADAY.ID pada shared hosting. Ini **bukan** bukti bahwa website sudah terpasang atau berjalan. Lakukan lebih dulu pada subdomain/staging bila tersedia.

## 1. Persyaratan hosting

Pastikan paket hosting menyediakan:
- PHP 8.1+ (disarankan PHP 8.2 atau lebih baru).
- Ekstensi `pdo_mysql` dan `fileinfo`; `dom` disarankan.
- MySQL 8.0+ atau MariaDB 10.5+.
- HTTPS/SSL aktif.
- Akses File Manager/FTP dan phpMyAdmin.
- Akses terminal/SSH untuk menjalankan installer admin. Jika tidak tersedia, minta bantuan dukungan hosting; jangan menjalankan installer melalui browser.

## 2. Siapkan domain dan document root

1. Buat domain/subdomain untuk PADAY.ID.
2. Atur document root domain ke folder proyek `public/`, bukan ke root repository.
3. Folder `app/`, `database/`, dan `storage/` harus tetap berada di luar document root.
4. Unggah isi repository ke satu direktori privat, misalnya `/home/USERNAME/paday-app/`. Pastikan folder `public/` berada di dalam direktori tersebut.
5. Jangan mengunggah file rahasia seperti file konfigurasi lokal berisi password ke direktori publik.

Jika hosting tidak mengizinkan document root diarahkan ke `public/`, jangan langsung menaruh seluruh repository di `public_html`. Minta konfigurasi document root yang benar atau siapkan penyesuaian struktur dengan proteksi akses yang setara sebelum publikasi.

## 3. Buat database

1. Buat database MySQL/MariaDB dan user database khusus aplikasi dari panel hosting.
2. Berikan user hanya hak yang diperlukan pada database aplikasi tersebut.
3. Catat host database, port, nama database, username, dan password.
4. Buka phpMyAdmin, pilih database yang baru dibuat, lalu impor `database/schema.sql`.
5. Pastikan tabel inti seperti `admins`, `profile`, `projects`, `articles`, dan `site_settings` terbentuk.

Jangan gunakan database produksi yang sudah berisi data tanpa backup dan pemeriksaan terlebih dahulu.

## 4. Konfigurasi environment

Aplikasi membaca konfigurasi dari environment PHP berikut:

| Variabel | Isi |
|---|---|
| `DB_HOST` | Host database dari panel hosting |
| `DB_PORT` | Port database, umumnya 3306 |
| `DB_NAME` | Nama database |
| `DB_USER` | Username database |
| `DB_PASS` | Password database |
| `APP_BASE_URL` | URL dasar, misalnya `https://paday.id` |
| `APP_TIMEZONE` | `Asia/Jakarta` |
| `APP_SECRET` | Secret acak panjang dan unik |

Gunakan fitur environment variables pada hosting/PHP-FPM bila tersedia. Jangan menaruh kredensial di file yang dapat diunduh publik, di repository, atau di dalam `public/`. Bila paket hosting tidak menyediakan environment variables untuk PHP, minta petunjuk resmi penyedia hosting atau lakukan penyesuaian konfigurasi agar rahasia disimpan di luar document root dan dimuat secara aman. Jangan menganggap `.env.example` otomatis dibaca oleh PHP; file tersebut hanya contoh nama variabel.

Buat nilai `APP_SECRET` acak yang kuat dan simpan di password manager. Jangan menggunakan contoh atau nilai yang sama pada beberapa instalasi.

## 5. Permission penyimpanan

- Pastikan `storage/` dan `storage/uploads/` dapat ditulis oleh proses PHP.
- Gunakan permission minimum yang dibutuhkan; umumnya direktori 750 atau 755 sesuai konfigurasi user hosting.
- Jangan menggunakan 777 sebagai solusi permanen.
- Pertahankan aturan deny pada `storage/.htaccess`. Untuk Nginx, konfigurasi server harus menolak akses HTTP ke folder `storage/`; file `.htaccess` tidak berlaku pada Nginx.
- Pastikan backup mencakup database dan `storage/uploads/`.

## 6. Buat akun admin

Dari terminal/SSH, jalankan dari direktori root proyek:

```bash
php public/admin/install-admin.php admin@domain.com "Administrator"
```

Masukkan password unik minimal 12 karakter saat diminta. Jangan menuliskan password ke dokumentasi, chat, atau command history. Installer hanya berjalan melalui CLI.

Setelah akun dibuat:
1. Buka `https://domain-anda/admin/login.php`.
2. Login dan pastikan dashboard tampil.
3. Lindungi atau hapus akses ke script installer sesuai prosedur hosting setelah selesai. Script menolak request HTTP, tetapi sebaiknya tidak dibiarkan tersedia lebih lama dari yang diperlukan.

## 7. Aktifkan HTTPS

1. Aktifkan sertifikat SSL dari panel hosting.
2. Pastikan halaman publik dan admin dapat dibuka melalui HTTPS.
3. Atur redirect HTTP ke HTTPS melalui panel hosting atau konfigurasi web server.
4. Periksa bahwa cookie sesi menggunakan atribut Secure saat HTTPS aktif.

Jangan aktifkan HSTS sebelum HTTPS dan seluruh subdomain terkait benar-benar siap.

## 8. Smoke test sebelum publikasi

Lakukan pemeriksaan berikut satu per satu:

- [ ] Homepage tampil baik di desktop dan ponsel.
- [ ] Navigasi sepeda dan menu teks menuju halaman yang benar.
- [ ] Profil, portofolio, blog, artikel, dan portal dapat dibuka.
- [ ] Login admin berhasil; password salah ditolak; logout mengakhiri sesi.
- [ ] Profil dapat disimpan dan foto profil tampil.
- [ ] Proyek dapat dibuat, diedit, dipublikasikan, dan dihapus.
- [ ] Artikel dapat dibuat dan ditampilkan; uji sanitasi HTML dan rumus LaTeX.
- [ ] Tautan portal dapat dibuat dan tampil sesuai status.
- [ ] Unggah gambar valid berhasil; file non-gambar dan file di atas 5 MB ditolak.
- [ ] Form kontak menyimpan pesan; token CSRF tidak valid ditolak.
- [ ] URL langsung ke folder `storage/` tidak dapat diakses.
- [ ] Tidak ada error PHP fatal atau kredensial yang tampil di halaman.
- [ ] Backup database dan uploads berhasil dibuat dan dapat dipulihkan pada lingkungan uji.

Jika salah satu tes keamanan gagal, jangan publikasikan website.

## 9. Pengamanan operasional

- Aktifkan rate limiting login lintas-IP pada WAF/hosting; pembatasan aplikasi saat ini hanya berbasis session browser.
- Gunakan password admin unik dan jangan berbagi akun.
- Jadwalkan backup database dan uploads; uji proses restore secara berkala.
- Pantau error log PHP dan penggunaan disk.
- Perbarui PHP dan dependensi server secara berkala.
- Jangan tampilkan error detail kepada pengunjung pada production.

## Status setelah deployment

Deployment baru dapat dinyatakan selesai setelah konfigurasi hosting benar-benar diterapkan dan seluruh smoke test di atas lulus. Penggabungan kode ke branch `main` saja tidak melakukan deployment.