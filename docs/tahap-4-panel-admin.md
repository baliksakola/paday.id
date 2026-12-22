# Tahap 4 — Panel admin

Panel admin dasar PADAY.ID telah ditambahkan pada branch `rebuild/foundation`. Tidak ada perubahan ke branch utama atau deployment.

## Fitur

- Login dan logout admin.
- Dashboard ringkasan jumlah proyek, artikel, tautan, dan pesan belum dibaca.
- Profil utama termasuk foto profil.
- Tambah dan hapus pengalaman, pendidikan, serta keahlian pada CV.
- CRUD proyek dengan status draft/published/archived, proyek pilihan, URL, dan gambar sampul.
- CRUD artikel dengan kategori, slug, ringkasan, status publikasi, isi HTML terbatas, sumber LaTeX, dan gambar sampul.
- CRUD tautan portal, termasuk kelompok, ikon, urutan, visibilitas, dan perilaku tab.
- Pembuatan kategori artikel; pengubahan/penghapusan kategori belum tersedia.
- Daftar media dan unggah gambar; penghapusan media belum tersedia.
- Daftar pesan kontak dan perubahan status.
- Upload media gambar dengan validasi MIME, ukuran maksimum 5 MB, nama acak, dan penyimpanan di luar document root.
- Endpoint `public/media.php` menyajikan file berdasarkan ID database dan MIME allowlist.

## File utama

- `app/core/Auth.php`
- `app/core/Csrf.php`
- `app/core/Validator.php`
- `app/core/Upload.php`
- `app/core/Content.php`
- `app/core/View.php`
- `public/admin/login.php`
- `public/admin/index.php`
- `public/admin/logout.php`
- `public/admin/install-admin.php`
- `public/assets/css/admin.css`
- `public/media.php`

## Membuat akun admin

Setelah schema database diimpor dan environment database aktif, jalankan melalui terminal/CLI dari root proyek:

```bash
php public/admin/install-admin.php admin@domain.com "Administrator"
```

Password diminta secara interaktif dan minimal 12 karakter. Tidak ada akun admin bawaan. Endpoint installer akan mengembalikan 404 bila diakses melalui HTTP karena hanya boleh berjalan dari CLI.

## Kontrol keamanan yang diterapkan

- Password disimpan menggunakan `password_hash()` dan diverifikasi dengan `password_verify()`.
- Session ID diregenerasi setelah login dan logout.
- Cookie session menggunakan HttpOnly, SameSite=Lax, dan Secure saat HTTPS.
- Semua operasi tulis panel admin memerlukan CSRF token.
- Query menggunakan PDO prepared statements.
- Teks output di-escape; konten artikel disanitasi dengan allowlist elemen dan atribut tautan.
- URL eksternal dibatasi ke skema HTTP/HTTPS.
- Upload memeriksa ukuran, MIME dari isi file, dan validitas gambar.
- Folder `storage/` memiliki aturan Apache `Require all denied` sebagai perlindungan tambahan.

## Batasan yang harus diketahui

- Belum ada pengujian runtime pada server PHP/MySQL atau hosting karena database dan environment deployment belum dikonfigurasi.
- Login throttling saat ini berbasis session browser. Untuk penggunaan publik, tambahkan rate limiting lintas-IP di WAF/hosting.
- Pengelolaan admin multi-user/role belum tersedia; semua admin aktif memiliki akses pengelolaan penuh.
- Fitur reset password, audit log, backup terjadwal, dan penghapusan media yatim belum dibuat.
- Data pengalaman, pendidikan, dan keahlian saat ini dapat ditambah/dihapus, tetapi belum memiliki form edit khusus.
- Formulir artikel menggunakan textarea HTML sederhana, bukan editor WYSIWYG. Sanitasi allowlist tetap diterapkan sebelum penyimpanan dan saat ditampilkan.
- Rendering LaTeX menggunakan MathJax CDN, sehingga perlu koneksi internet dari browser pengunjung.

## Checklist uji sebelum deployment

1. Import schema pada database uji.
2. Set environment variables termasuk `APP_SECRET` acak yang kuat.
3. Jalankan installer admin dari CLI.
4. Login, logout, dan coba login dengan password salah berulang.
5. Uji tambah/edit/hapus proyek, artikel, dan tautan; uji tambah/hapus data CV; uji pembuatan kategori dan perubahan status pesan.
6. Uji upload gambar valid, file bukan gambar, dan gambar di atas 5 MB.
7. Uji artikel berisi HTML dan tautan berbahaya untuk memastikan sanitasi.
8. Uji form kontak, CSRF, serta tampilan gambar dan rumus di halaman publik.
9. Periksa permission folder dan pastikan `storage/` tidak dapat diakses langsung.
