# Phase 26 — Smart Product Experience

## Tujuan
Membantu pengunjung menemukan produk yang relevan melalui susunan produk berbasis data pesanan, produk yang baru ditambahkan, serta riwayat penjelajahan lokal.

## Perubahan
- Menambahkan bagian **Produk terbaru** berdasarkan urutan ID produk menurun. Tabel `products` tidak memiliki kolom tanggal pembuatan, sehingga ID tertinggi dipakai sebagai indikator urutan penambahan.
- Menambahkan bagian **Paling diminati** berdasarkan jumlah pesanan dengan status `dibayar` atau `selesai`, dikelompokkan menurut `product_id`. Produk tanpa pesanan lunas tidak dimasukkan ke bagian ini.
- Menambahkan **Baru kamu lihat**. Ketika pengunjung membuka detail produk dari kartu beranda atau membuka pratinjau cepat, ID produk disimpan ke `localStorage` pada browser yang digunakan. Maksimal delapan ID disimpan dan maksimal empat ditampilkan.
- Menambahkan **Mungkin kamu juga suka** berdasarkan kategori produk terakhir yang dilihat. Rekomendasi mengecualikan produk yang sudah ada di riwayat dan maksimal empat produk ditampilkan.
- Menambahkan kontrol untuk menghapus riwayat produk yang baru dilihat.
- Menambahkan stylesheet responsif khusus Phase 26.

## Privasi dan batasan
- Riwayat penjelajahan disimpan secara lokal dengan key `paday-home-recent-v1`; tidak dikirim ke server dan tidak disinkronkan antarperangkat.
- Jika browser menonaktifkan atau menolak `localStorage`, bagian riwayat dan rekomendasi personal tidak akan muncul. Fitur katalog lainnya tetap berjalan.
- Rekomendasi kategori bukan model prediksi atau AI; rekomendasi ditentukan dari kategori produk terakhir yang dibuka.
- Produk terbaru memakai urutan ID karena tabel produk saat ini tidak menyediakan `created_at`.
- Produk paling diminati dihitung dari pesanan yang berstatus `dibayar` atau `selesai`; bukan dari klik atau kunjungan.

## Dampak teknis
- Tidak ada perubahan `schema.sql`, tabel, atau migrasi database.
- Tidak mengubah checkout, pembayaran, unduhan, kupon, maupun administrasi.
- Menambahkan `assets/css/paday-home-interactive-phase26.css`.
- Memperbarui `index.php`, `inc/home_blocks.php`, `layout.php`, dan `assets/js/site.js`.

## Pengujian setelah deploy
1. Pastikan bagian Produk terbaru menampilkan produk aktif dengan ID terbaru.
2. Pastikan bagian Paling diminati hanya menampilkan produk dengan pesanan dibayar/selesai.
3. Buka detail produk dari beranda, kembali ke beranda, dan pastikan produk muncul di Baru kamu lihat.
4. Buka pratinjau cepat dan pastikan produk juga masuk riwayat.
5. Pastikan rekomendasi berasal dari kategori produk terakhir yang dilihat.
6. Gunakan Hapus riwayat dan pastikan kedua bagian personal disembunyikan.
7. Uji desktop, HP, dan browser dengan `localStorage` dinonaktifkan.
