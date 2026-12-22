# Phase 24 — Product Quick View & Related Products

## Tujuan
Memudahkan pengunjung memahami produk dari beranda tanpa harus langsung berpindah ke halaman detail.

## Perubahan
- Menambahkan tombol **Pratinjau cepat** pada kartu produk di blok jelajah beranda.
- Menambahkan dialog pratinjau yang menampilkan nama, kategori, badge, deskripsi, gambar, harga, dan harga lama bila ada.
- Menambahkan tautan ke halaman detail produk.
- Menampilkan maksimal tiga produk lain dari kategori yang sama berdasarkan data produk yang sudah dimuat di beranda.
- Modal dapat ditutup melalui tombol tutup, klik backdrop, atau tombol Escape.
- Konten modal diisi menggunakan DOM text APIs, bukan menyisipkan deskripsi produk sebagai HTML.
- Memperbaiki atribut pencarian dan kategori pada kartu produk beranda agar pencarian/filter Phase 23 membaca data yang benar.
- Menambahkan CSS responsif khusus Phase 24.

## Dampak teknis
- Tidak ada perubahan database atau skema.
- Tidak ada layanan eksternal baru.
- Data rekomendasi berasal dari produk yang sudah ditampilkan di beranda; bukan personalisasi berbasis riwayat atau pelacakan perilaku.
- Produk terkait hanya ditampilkan jika ada produk lain dalam kategori yang sama pada daftar beranda.

## Pengujian yang perlu dilakukan setelah deploy
1. Buka beranda desktop dan HP.
2. Klik Pratinjau cepat pada beberapa produk.
3. Periksa nama, deskripsi, gambar, badge, harga, dan tautan detail.
4. Uji tutup melalui tombol, backdrop, dan Escape.
5. Uji produk gratis, produk diskon, dan produk tanpa gambar.
6. Uji pencarian dan filter kategori Phase 23.
