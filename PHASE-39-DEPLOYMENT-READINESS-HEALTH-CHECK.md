# Phase 39 — Deployment Readiness & Read-only Health Check

## Tujuan
Menambahkan pemeriksaan pra-deployment yang dapat dijalankan langsung di server melalui SSH/Terminal Hostinger. Pemeriksaan ini membantu menemukan konfigurasi environment yang belum diisi, ekstensi PHP yang hilang, direktori yang tidak tersedia, proteksi direktori, kegagalan koneksi database, dan tabel inti yang belum ada.

## Cara menjalankan
Dari direktori root PADAY.ID:

```bash
php tools/health-check.php
```

Script sengaja **CLI-only**. Jika dipanggil melalui browser, ia mengembalikan 404. Script tidak memanggil `config.php`, tidak menjalankan migrasi otomatis, tidak menulis file, tidak mengubah database, dan tidak menampilkan nilai kredensial.

## Pemeriksaan
- PHP minimal 8.0 dan ekstensi PDO, PDO MySQL, JSON.
- cURL dan Fileinfo sebagai peringatan bila tidak tersedia.
- Environment `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` tanpa mencetak nilainya.
- Keberadaan file/direktori aplikasi dan akses tulis pada `uploads/` serta `files/`.
- Keberadaan proteksi `.htaccess` pada direktori upload/private files.
- Koneksi database, versi server, tabel inti, dan charset database.

## Interpretasi hasil
- `FAIL`: perlu diselesaikan sebelum deployment.
- `WARN`: perlu ditinjau; tidak selalu menghalangi aplikasi berjalan.
- `PASS`: pemeriksaan terkait berhasil.
- Exit code `0` berarti pemeriksaan statis/koneksi lolos; `1` berarti ada kegagalan.

## Batasan
Lolosnya health check bukan bukti bahwa website telah lolos pengujian browser, keamanan dinamis, pembayaran Midtrans, email, Telegram, upload, unduh, atau beban trafik. Proteksi `.htaccess` harus tetap diuji melalui HTTP pada hosting aktual. Script hanya memeriksa keberadaan file proteksi, bukan efektivitas aturan server.

## Checklist setelah health check
1. Backup source dan database produksi.
2. Jalankan paket di staging bila tersedia.
3. Jalankan health check melalui SSH/Terminal.
4. Uji beranda, katalog, pencarian, detail produk, checkout, status pesanan, login admin, upload, unduh, dan halaman admin.
5. Uji pembayaran sandbox Midtrans; jangan melakukan transaksi produksi untuk tes.
6. Pastikan folder `uploads/` dan `files/` beserta isinya tetap dipertahankan.
7. Siapkan rollback source dan database.
8. Jangan impor `schema.sql` ke database produksi yang sudah berjalan.

