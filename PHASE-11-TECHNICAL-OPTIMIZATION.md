# PADAY.ID — Tahap 11: Performa, Keamanan, dan Stabilitas Teknis

## Perubahan
1. Perbaikan aturan rewrite `robots.txt`. Sebelumnya permintaan `/robots.txt` diarahkan ke `robots.php`, padahal file statis yang tersedia adalah `robots.txt`. Aturan keliru dihapus.
2. Sitemap menggunakan rute publik `/sitemap.xml` yang diarahkan ke `sitemap.php`.
3. Cache browser jangka panjang untuk aset statis yang memiliki versi file melalui query string, termasuk CSS dan JavaScript.
4. Upgrade skema CMS sekarang diberi nomor versi dan hanya memeriksa/menerapkan perubahan sekali per sesi pengunjung. Ini mengurangi pemeriksaan INFORMATION_SCHEMA dan CREATE TABLE berulang pada setiap page load.
5. Penambahan kolom SEO artikel dan produk digabungkan ke mekanisme upgrade versi bersama.
6. Proteksi tambahan terhadap file konfigurasi, file backup, log, SQL, dan dotfiles melalui `.htaccess`.
7. Proteksi direktori uploads diperluas untuk menolak lebih banyak ekstensi skrip yang berpotensi dieksekusi.

## Tidak mengubah
- Tidak mengubah isi pesanan, produk, artikel, pengguna, atau data transaksi.
- Tidak mengubah kredensial Midtrans atau email.
- Tidak mengubah skema tabel selain kolom SEO yang sudah direncanakan pada Tahap 10.
- Tidak menambahkan pemeriksaan tautan eksternal otomatis. Pemeriksaan semacam itu perlu pembatasan SSRF dan kebijakan timeout yang lebih ketat agar tidak membuka celah keamanan.

## Validasi
- Sintaks PHP diperiksa dengan `php -l`.
- Aturan rewrite dan file robots diperiksa secara statis.
- ZIP diperiksa integritasnya.
- Belum dilakukan uji beban, uji browser lintas perangkat, atau pengujian langsung di hosting produksi.

## Pemasangan
1. Backup file dan database.
2. Pertahankan konfigurasi database produksi yang benar. Paket memakai environment variables `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS`.
3. Unggah keseluruhan source package dengan struktur folder tetap utuh.
4. Pastikan Apache mengizinkan `.htaccess`, `mod_rewrite`, `mod_headers`, `mod_expires`, dan `mod_deflate`. Jika modul tertentu tidak aktif, aturan dalam blok `IfModule` akan dilewati.
5. Periksa `https://paday.id/robots.txt` dan `https://paday.id/sitemap.xml`.
