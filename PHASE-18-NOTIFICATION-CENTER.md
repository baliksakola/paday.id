# PHASE 18 — Pusat Notifikasi Admin dan Ringkasan Operasional

## Fitur
- Menu baru **Pusat Notifikasi** pada panel admin.
- Ringkasan pesanan baru dalam 24 jam terakhir.
- Ringkasan pembayaran berhasil dalam 24 jam terakhir (status `dibayar` atau `selesai`).
- Daftar pesanan berstatus `baru` yang belum dibayar lebih dari 24 jam.
- Peringatan kupon aktif yang kuotanya telah terpakai minimal 80%, tetapi belum habis.
- Ringkasan aktivitas follow-up dari `admin_logs` selama 7 hari terakhir.
- Tautan langsung dari setiap daftar ke halaman pengelolaan terkait.
- Pintasan Pusat Notifikasi pada dashboard dan indikator angka di menu.

## Cara kerja dan batasan
- Data dihitung saat halaman Pusat Notifikasi dibuka; halaman tidak menjalankan polling otomatis.
- Tidak ada push notification, cron, atau pengiriman pesan otomatis yang ditambahkan.
- Notifikasi pembayaran merupakan ringkasan status di database, bukan verifikasi independen terhadap mutasi rekening atau dashboard Midtrans.
- Kupon tanpa batas penggunaan (`max_uses = 0`) tidak masuk kategori hampir habis.
- Tidak ada tabel atau migrasi database baru. Implementasi memakai `orders`, `coupons`, dan `admin_logs` yang sudah tersedia.

## Pengujian
- Seluruh file PHP diperiksa dengan `php -l`.
- Pemeriksaan integrasi statis untuk route, fungsi halaman, query, menu, dan ikon.
- Arsip ZIP diuji integritasnya.

## Instalasi
1. Cadangkan source code dan database produksi.
2. Ekstrak seluruh isi paket ke lingkungan staging terlebih dahulu.
3. Pertahankan konfigurasi database dan environment variables produksi; `config.php` paket menggunakan `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS`.
4. Jangan impor `schema.sql` ke database yang sudah berjalan.
5. Uji login admin, halaman Ringkasan, Pusat Notifikasi, daftar pesanan, kupon, dan Follow-up.
6. Setelah staging lolos, deploy sesuai prosedur hosting.

Paket ini belum diuji langsung pada akun hosting atau database produksi PADAY.ID.
