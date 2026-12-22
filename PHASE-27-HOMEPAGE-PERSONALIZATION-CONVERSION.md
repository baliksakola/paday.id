# Phase 27 — Homepage Personalization & Conversion

## Perubahan
- Menambahkan tab **Pengaturan → Promosi beranda** untuk mengaktifkan/nonaktifkan banner promosi dan mengelola judul, deskripsi, CTA, tautan, serta waktu akhir promo.
- Banner tampil di bawah hero dan sebelum area penjelajahan produk.
- Countdown menggunakan zona waktu Asia/Jakarta dan banner tidak ditampilkan jika waktu akhir telah lewat.
- Menambahkan bagian **Penawaran pilihan** dari produk aktif yang ditandai Unggulan dan memiliki diskon, badge, atau harga gratis.
- Menambahkan bagian **Produk gratis** dari produk aktif dengan harga Rp0.
- Tombol produk tetap menggunakan halaman detail yang sudah ada. Kartu produk tetap mendukung preview, favorit, perbandingan, dan berbagi karena memakai komponen kartu yang sama.

## Kontrol admin
- Banner dikendalikan melalui `Pengaturan → Promosi beranda`.
- Produk penawaran dipilih melalui pengaturan produk yang sudah ada: aktifkan **Unggulan**, lalu isi badge atau harga lama/diskon bila relevan.
- Produk gratis dikelola dengan harga produk `0` dan status produk aktif.

## Database
- Tidak ada perubahan tabel atau kolom.
- Pengaturan promosi disimpan di tabel `settings` yang sudah ada.
- Query hanya membaca kolom produk dan pesanan yang sudah tersedia.

## Validasi yang perlu dilakukan saat deployment
- Simpan banner dan periksa tampil di beranda.
- Atur waktu akhir promo beberapa menit ke depan dan pastikan countdown selesai lalu banner hilang.
- Matikan banner dan pastikan tidak tampil.
- Tandai satu produk sebagai Unggulan dengan badge/diskon; pastikan muncul di Penawaran pilihan.
- Atur satu produk aktif dengan harga Rp0; pastikan muncul di Produk gratis.
- Uji desktop dan HP, termasuk preview/favorit/compare/share.

Pengujian langsung pada hosting produksi belum dilakukan.
