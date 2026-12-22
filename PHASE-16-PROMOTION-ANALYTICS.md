# PADAY.ID — Phase 16: Analitik Promosi & Kupon

## Fitur
- Menambahkan menu admin **Analitik Promosi**.
- Filter berdasarkan rentang tanggal pesanan dan kode kupon.
- Menampilkan jumlah kupon aktif saat ini, jumlah pesanan yang memakai kupon, konversi menjadi pembayaran, diskon terealisasi, dan omzet bersih.
- Rekap nilai sebelum diskon, diskon terealisasi, omzet bersih, pesanan menunggu pembayaran, dan pesanan batal.
- Analisis pelanggan dengan minimal dua pesanan dan pelanggan berulang yang pernah menggunakan kupon.
- Kinerja per kode kupon: jumlah pemakaian, pesanan dibayar, rasio konversi, diskon, omzet bersih, tanggal terakhir dipakai, serta status kupon saat ini.
- Kupon yang masih tersimpan tetapi belum dipakai dalam rentang tanggal tetap ditampilkan dengan angka pemakaian nol.
- Riwayat kode yang telah dihapus tetap terlihat jika pernah tersimpan pada pesanan.
- Ekspor analitik per kode kupon ke CSV.

## Aturan perhitungan
- Periode filter menggunakan `orders.created_at` (tanggal pesanan).
- Pesanan yang memakai kupon dikenali dari `orders.coupon_code` yang tidak kosong.
- Transaksi dibayar adalah status `dibayar` atau `selesai`.
- Diskon terealisasi menjumlahkan `orders.discount` hanya untuk transaksi dibayar/selesai.
- Omzet bersih menjumlahkan `orders.price` hanya untuk transaksi dibayar/selesai.
- Nilai sebelum diskon dihitung dari `orders.price + orders.discount`.
- Rasio konversi = jumlah pesanan berkupon dengan status Dibayar/Selesai dibagi seluruh pesanan yang memakai kupon pada rentang tanggal.
- Pelanggan berulang dihitung berdasarkan identitas WhatsApp; email digunakan jika nomor WhatsApp kosong. Pembelian berulang dihitung dari semua pesanan dalam rentang tanggal, bukan hanya pesanan berkupon.

## Batasan interpretasi
- Rasio konversi adalah metrik deskriptif, bukan bukti bahwa kupon menyebabkan pembelian.
- Data yang tersedia tidak mencatat paparan kupon kepada calon pembeli yang tidak jadi memesan. Karena itu, conversion rate marketing secara menyeluruh tidak dapat dihitung.
- Identitas pelanggan dapat terpisah jika nomor WhatsApp/email berubah, atau tergabung jika kontak yang sama digunakan beberapa orang.
- Status kupon saat ini mengikuti tabel `coupons`; kupon yang sudah dihapus hanya memiliki riwayat penggunaan pada pesanan.
- Tidak mengubah kuota, diskon, status pesanan, atau data transaksi.

## Database dan instalasi
- Tidak ada perubahan skema database dan tidak ada migrasi SQL.
- Backup source code dan database sebelum deployment.
- Unggah seluruh source code dari paket Phase 16.
- Pertahankan environment database hosting `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS`.
- Uji pada staging: menu Analitik Promosi, filter tanggal, filter kode, data kupon aktif/tidak aktif, dan ekspor CSV.
