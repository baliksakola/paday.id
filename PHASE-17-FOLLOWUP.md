# PADAY.ID — Phase 17: Follow-up Pelanggan

## Fitur
- Menambahkan menu admin **Follow-up**.
- Tiga kelompok tindak lanjut:
  1. Pengingat pembayaran untuk pesanan status Baru yang berumur minimal 24 jam.
  2. Pemeriksaan akses produk untuk pesanan status Dibayar yang telah dibayar minimal 48 jam.
  3. Pelanggan berulang dengan minimal dua pesanan dibayar/selesai dan tidak memiliki pembayaran baru selama minimal 30 hari.
- Membuat draft pesan WhatsApp yang disesuaikan dengan konteks pesanan/pelanggan.
- Tombol WhatsApp membuka percakapan dengan draft; admin meninjau dan mengirim sendiri.
- Pencatatan follow-up ke tabel `admin_logs` yang sudah tersedia.
- Masa jeda agar tindak lanjut tidak berulang terlalu sering:
  - Pengingat pembayaran: 24 jam.
  - Pemeriksaan akses: 7 hari.
  - Pelanggan berulang: 30 hari.
- Jumlah daftar dibatasi maksimal 250 baris per kelompok untuk menjaga beban halaman.

## Aturan dan keamanan
- Sistem tidak mengirim pesan WhatsApp otomatis dan tidak melakukan pengiriman massal.
- Admin harus menekan tombol WhatsApp, memeriksa isi pesan, lalu mengirim secara manual.
- Tombol **Catat sudah dikirim** hanya ditekan setelah pesan benar-benar terkirim. Aksi ini disimpan sebagai log aktivitas admin.
- Log follow-up menggunakan tabel `admin_logs` yang telah tersedia; tidak ada tabel baru.
- Pengingat pembayaran hanya menampilkan pesanan berstatus Baru dan bernilai lebih dari nol.
- Pemeriksaan akses hanya menampilkan pesanan berstatus Dibayar minimal 48 jam.
- Pelanggan berulang dihitung dari transaksi berstatus Dibayar/Selesai berdasarkan nomor WhatsApp.

## Batasan
- WhatsApp Business API tidak diintegrasikan. Pengiriman otomatis memerlukan penyedia API resmi, persetujuan penerima, konfigurasi webhook, dan pengelolaan biaya.
- Sistem belum menyimpan bukti bahwa pelanggan membaca pesan; log hanya menunjukkan admin mencatat pesan telah dikirim.
- Jika admin tidak menekan **Catat sudah dikirim**, sistem tidak mengetahui bahwa pesan telah dikirim.
- Kelompok pelanggan berulang tidak membuktikan pelanggan membutuhkan promosi; pesan harus relevan dan tidak dikirim secara berlebihan.

## Database dan instalasi
- Tidak ada perubahan skema database dan tidak ada migrasi SQL.
- Backup source code dan database sebelum deployment.
- Unggah seluruh source code dari paket Phase 17.
- Pertahankan environment database hosting `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS`.
- Uji pada staging: daftar follow-up, tautan WhatsApp, pencatatan log, dan masa jeda pengiriman.
