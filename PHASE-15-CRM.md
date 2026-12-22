# PADAY.ID — Phase 15: Customer Relationship Management (CRM)

## Fitur
- Menambahkan menu **Pelanggan / CRM** pada panel admin.
- Mengelompokkan transaksi menjadi profil pelanggan berdasarkan nomor WhatsApp yang sudah dinormalisasi saat checkout.
- Menggunakan email sebagai identitas cadangan hanya jika nomor WhatsApp kosong.
- Menampilkan jumlah pelanggan, pelanggan berulang, jumlah transaksi dibayar/selesai, dan omzet dari transaksi yang dibayar/selesai.
- Pencarian berdasarkan nama, WhatsApp, email, dan instansi.
- Filter pelanggan berulang (minimal dua pesanan) atau pelanggan dengan satu pesanan.
- Pengurutan berdasarkan total belanja, pesanan terbaru, jumlah pesanan, dan nama.
- Detail riwayat hingga 100 pesanan untuk satu pelanggan.
- Ekspor daftar pelanggan ke CSV sesuai rentang tanggal, pencarian, dan jenis pelanggan.

## Aturan perhitungan
- Periode filter menggunakan `orders.created_at` (tanggal pesanan).
- Jumlah pesanan menghitung semua status.
- Jumlah transaksi dibayar dan total belanja hanya menghitung status `dibayar` dan `selesai`.
- Total belanja menggunakan `orders.price`, yaitu nilai akhir setelah diskon.
- Identitas utama adalah nomor WhatsApp yang tersimpan sebagai digit dengan awalan kode negara 62 oleh proses checkout.
- Email hanya menjadi identitas alternatif jika nomor WhatsApp kosong.
- Pesanan tanpa nomor WhatsApp dan tanpa email diperlakukan sebagai pelanggan terpisah per pesanan.

## Batasan
- CRM dihitung langsung dari tabel `orders`; tidak membuat tabel pelanggan baru dan tidak mengubah data pesanan.
- Perubahan nomor WhatsApp atau email dari waktu ke waktu dapat membuat satu orang tampil sebagai lebih dari satu profil.
- Nomor yang dipakai bersama oleh beberapa orang dapat menggabungkan transaksi mereka ke satu profil.
- Halaman menampilkan maksimal 300 profil dan maksimal 100 transaksi pada detail profil. Ekspor CSV mencakup seluruh profil sesuai filter.
- Ringkasan kartu menampilkan seluruh pelanggan dalam periode tanggal, sedangkan tabel mengikuti pencarian dan filter jenis pelanggan.
- Ini bukan sistem akun pelanggan; tidak ada login pelanggan, segmentasi otomatis, atau kampanye pemasaran.

## Database dan instalasi
- Tidak ada perubahan skema database dan tidak ada file migrasi yang perlu dijalankan.
- Backup source dan database sebelum deployment.
- Unggah seluruh source code dari paket Phase 15.
- Pertahankan konfigurasi environment database hosting: `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS`.
- Uji pada staging terlebih dahulu, kemudian periksa menu Pelanggan / CRM, pencarian, detail riwayat, dan ekspor CSV.
