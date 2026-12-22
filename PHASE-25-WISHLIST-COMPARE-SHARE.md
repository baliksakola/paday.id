# Phase 25 — Wishlist, Product Compare & Share

## Tujuan
Memberi pengunjung alat sederhana untuk menyimpan produk yang diminati, membandingkan beberapa pilihan, dan membagikan tautan produk dari beranda.

## Perubahan
- Menambahkan tombol Favorit pada setiap kartu produk di blok Jelajahi PADAY.ID.
- Status favorit disimpan secara lokal di browser melalui `localStorage` dengan key `paday-home-wishlist-v1`; tidak dikirim ke server.
- Menambahkan filter **Favorit saya** yang dapat digabungkan dengan pencarian dan filter kategori.
- Menambahkan tombol Bandingkan pada setiap kartu produk.
- Pengunjung dapat memilih maksimal tiga produk dan membandingkan kategori, harga, deskripsi, serta tautan detail.
- Daftar perbandingan hanya disimpan selama halaman terbuka dan akan kosong ketika halaman dimuat ulang.
- Menambahkan tombol Bagikan menggunakan Web Share API jika tersedia; jika tidak, sistem mencoba menyalin URL produk ke clipboard.
- Menambahkan notifikasi singkat untuk tindakan favorit, perbandingan, dan berbagi.
- Menambahkan stylesheet responsif khusus Phase 25.

## Batasan dan privasi
- Wishlist disimpan hanya pada browser/perangkat yang digunakan. Tidak ada akun, sinkronisasi lintas perangkat, atau penyimpanan ke database.
- Daftar perbandingan tidak disimpan permanen.
- Tidak ada analytics baru atau pelacakan perilaku pengunjung.
- Tombol berbagi menggunakan native share sheet jika didukung browser; fallback menyalin URL.
- Fitur bekerja untuk produk yang dimuat di blok Jelajahi beranda.

## Dampak teknis
- Tidak ada perubahan database atau skema.
- Tidak ada perubahan proses checkout, pembayaran, pesanan, atau admin.
- Menambahkan `assets/css/paday-home-interactive-phase25.css` dan menautkannya pada halaman beranda.

## Pengujian setelah deploy
1. Tambahkan dan hapus beberapa produk dari Favorit.
2. Muat ulang halaman dan pastikan status Favorit tetap tersimpan pada browser yang sama.
3. Aktifkan filter Favorit, lalu kombinasikan dengan pencarian dan kategori.
4. Pilih dua produk dan buka perbandingan; pastikan data yang dibandingkan sesuai.
5. Pastikan produk keempat tidak dapat ditambahkan sebelum pilihan sebelumnya dihapus.
6. Uji tombol Bagikan pada browser dengan Web Share API dan browser tanpa dukungan tersebut.
7. Uji seluruh kontrol pada desktop dan HP, termasuk dialog perbandingan dan tombol tutup.
