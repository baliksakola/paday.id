# PADAY.ID — Paket Sumber Lengkap V9 + SEO Phase 10

Paket ini merupakan keseluruhan source website berdasarkan V9 dan rangkaian pengembangan sampai CMS/Portfolio Patch 09, ditambah SEO Phase 10 dan optimasi teknis Phase 11. Ini bukan paket file tambahan untuk ditempel satu per satu.

## Yang disertakan
- Seluruh source PHP, CSS, JavaScript, font, aset, dan direktori pendukung yang ada pada paket dasar.
- CMS dan fitur admin dari rangkaian pengembangan sebelumnya.
- Editor SEO untuk artikel dan produk.
- Meta title dan meta description dengan fallback otomatis.
- Canonical URL berdasarkan domain utama pada konfigurasi.
- Open Graph + Twitter Cards.
- Structured data JSON-LD untuk halaman utama, artikel, dan produk.
- Sitemap dinamis (`sitemap.php`) dan `robots.txt`.
- Schema database terbaru dan SQL migrasi untuk database lama.

## Penting sebelum dipasang
- Buat backup file website dan database yang sedang aktif.
- Jangan mengimpor `schema.sql` ke database produksi yang sudah berisi data. File itu hanya untuk instalasi database baru.
- Untuk database lama, kolom SEO ditambahkan otomatis saat panel admin dibuka. Akun database perlu izin ALTER TABLE. Alternatifnya, periksa kolom lalu jalankan `migrate-seo-10.sql` satu kali.
- Jangan menjalankan migrasi jika kolom `meta_title` dan `meta_description` sudah ada.
- Pertahankan file konfigurasi produksi yang benar. Jangan menimpa konfigurasi hosting dengan nilai contoh atau konfigurasi dari lingkungan lain.
- Unggah keseluruhan isi paket dengan struktur direktori tetap utuh.

## Validasi
Validasi sintaks PHP dijalankan pada seluruh file PHP dalam paket. Belum dilakukan pengujian langsung terhadap database, Midtrans, email, DNS, hosting, Google Search Console, maupun perilaku crawler produksi.

## Tambahan Tahap 11
- Memperbaiki rewrite robots.txt yang sebelumnya mengarah ke endpoint yang tidak tersedia.
- Mengaktifkan cache jangka panjang untuk aset statis berversi.
- Mengurangi pemeriksaan migrasi database berulang dengan versi skema per sesi.
- Memperkuat proteksi file sensitif dan folder uploads.
- Rincian: `PHASE-11-TECHNICAL-OPTIMIZATION.md`.

## Phase 12 — Analytics & Performance Reporting
- Statistik sumber trafik dan jenis perangkat berbasis data agregat.
- Tabel analytics_daily dibuat otomatis melalui migrasi skema versi 12.
- Pelacakan tidak menyimpan alamat IP, cookie pelacakan, identitas pengunjung, atau URL referrer lengkap.
- Admin > Statistik menampilkan sumber trafik dan perangkat selain tren, halaman populer, klik, dan pesanan.
- Data historis tetap pada tabel kunjungan lama; sumber/perangkat hanya tersedia untuk kunjungan setelah pembaruan.

## Phase 13 — Sales Reports & CSV Export
- Menambahkan menu Laporan Penjualan pada panel admin.
- Filter periode tanggal pesanan dan status.
- Ringkasan omzet dibayar/selesai, transaksi, diskon, dan rata-rata nilai transaksi.
- Rekap metode pembayaran, produk terlaris, serta omzet per tanggal pembayaran.
- Ekspor CSV sesuai rentang tanggal dan status.
- Tidak ada perubahan skema database maupun transaksi.

## Phase 14 — Payment Reconciliation & Financial Summary
- Menambahkan menu Rekonsiliasi Pembayaran.
- Deteksi ketidaksesuaian status pesanan, paid_at, dan status Midtrans.
- Ekspor daftar temuan ke CSV.
- Laporan Penjualan memisahkan nilai sebelum diskon, diskon, dan omzet diterima setelah diskon.
- Tidak ada perubahan database dan tidak ada perubahan status otomatis.

## Phase 15 — Customer Relationship Management
- Menambahkan menu Pelanggan / CRM berbasis riwayat pesanan.
- Identitas pelanggan dikelompokkan berdasarkan nomor WhatsApp; email menjadi cadangan jika nomor kosong.
- Menampilkan jumlah pesanan, transaksi dibayar, total belanja, dan tanggal pesanan terakhir.
- Pencarian pelanggan, filter pelanggan berulang, pengurutan, detail riwayat, dan ekspor CSV.
- Tidak ada tabel baru, migrasi database, atau perubahan otomatis pada status pesanan.
- Rincian dan batasan: `PHASE-15-CRM.md`.

## Phase 16 — Analitik Promosi & Kupon
- Menambahkan menu Analitik Promosi untuk mengevaluasi penggunaan kode kupon.
- Ringkasan jumlah pemakaian, konversi menjadi pembayaran, diskon terealisasi, omzet bersih, dan pesanan belum dibayar/batal.
- Kinerja per kode kupon, termasuk kode aktif yang belum digunakan dan riwayat kupon yang sudah dihapus.
- Analisis pelanggan berulang dan pelanggan berulang yang pernah memakai kupon.
- Ekspor analitik per kode kupon ke CSV.
- Tidak ada perubahan skema database atau perubahan transaksi otomatis.
- Rincian perhitungan dan batasan: `PHASE-16-PROMOTION-ANALYTICS.md`.

## Phase 17 — Follow-up Pelanggan
- Menambahkan pusat tindak lanjut untuk pesanan belum dibayar, pemeriksaan akses setelah pembayaran, dan pelanggan berulang.
- Menyediakan draft pesan WhatsApp yang ditinjau dan dikirim manual oleh admin.
- Mencatat follow-up pada admin_logs dan menerapkan masa jeda 24 jam, 7 hari, dan 30 hari sesuai jenis.
- Tidak mengirim pesan otomatis, tidak ada integrasi WhatsApp Business API, dan tidak ada perubahan skema database.
- Rincian: `PHASE-17-FOLLOWUP.md`.


## Phase 18 — Pusat Notifikasi Admin
Lihat `PHASE-18-NOTIFICATION-CENTER.md`.


## Phase 19 — Audit Trail dan Keamanan Admin
Lihat `PHASE-19-AUDIT-SECURITY.md` dan `FINAL-RELEASE-README.md` untuk detail rilis akhir.
