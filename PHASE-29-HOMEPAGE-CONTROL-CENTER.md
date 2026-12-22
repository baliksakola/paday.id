# Phase 29 — Homepage Control Center

## Tujuan
Membuat pengelolaan halaman beranda dapat dilakukan melalui admin tanpa mengubah source code.

## Fitur
- Menu Beranda diperbarui menjadi Homepage Control Center.
- Mengatur urutan sembilan bagian: Hero, Banner Promosi, Jelajahi Produk, Produk Terbaru & Populer, Penawaran & Produk Gratis, Jasa & Layanan, Portfolio, Tentang Saya, dan Kontak.
- Mengaktifkan atau menyembunyikan bagian. Kontak tetap menjadi bagian terakhir.
- Mengubah jumlah produk katalog beranda (4–16) dan jumlah produk per koleksi (2–8).
- Mengubah headline, deskripsi, dan CTA hero.
- Mengubah judul dan deskripsi area jelajahi produk.
- Mengubah judul koleksi produk terbaru, populer, penawaran, dan gratis.
- Mengaktifkan banner promosi serta mengubah judul, deskripsi, teks CTA, dan URL tujuan.
- Validasi URL banner: URL eksternal harus HTTPS; protokol berbahaya dan URL protocol-relative ditolak.
- Perubahan dicatat pada admin activity log.

## Kompatibilitas
- Instalasi yang masih menyimpan urutan homepage versi lama akan menggunakan susunan default baru pada tampilan pertama.
- Pengaturan lama untuk menyembunyikan Portfolio/Tentang Saya tetap dibaca.
- Tidak ada perubahan schema database dan tidak diperlukan impor SQL.
- Produk, koleksi, dan gambar tetap memakai tabel dan struktur yang sudah ada.

## Lokasi
Admin → Beranda.

## Catatan validasi
Pemeriksaan sintaks PHP dan JavaScript dilakukan secara lokal. Tampilan browser, drag-and-drop lintas perangkat, serta perilaku aktual di hosting produksi tetap perlu diuji setelah deployment.
