# Phase 23 — Penemuan Produk dan Konsultasi di Beranda

## Perubahan
- Menambahkan bagian jelajah produk pada beranda dengan maksimal 8 produk aktif, diprioritaskan berdasarkan status featured lalu urutan katalog.
- Pencarian langsung berdasarkan nama dan deskripsi produk.
- Filter kategori langsung tanpa reload halaman, termasuk kategori Lainnya untuk produk tanpa kategori.
- Status jumlah hasil dan pesan saat tidak ada hasil.
- Tombol konsultasi WhatsApp mengambang muncul setelah pengunjung menggulir halaman; nomor dan pesan awal memakai pengaturan WhatsApp yang sudah ada.
- Tombol WhatsApp hanya ditampilkan jika nomor WhatsApp tersedia.
- Tampilan mengikuti token tema aktif dan menyesuaikan desktop/mobile.

## Batasan dan kompatibilitas
- Tidak ada perubahan skema database, proses checkout, pembayaran, atau admin.
- Tidak menambahkan library eksternal.
- Produk di beranda dibatasi 8 item; tautan Lihat semua produk membuka katalog penuh.
- Filter dan pencarian hanya bekerja pada produk yang ditampilkan di beranda.

## Validasi
- Perlu menjalankan PHP lint dan pemeriksaan sintaks JavaScript.
- Belum diuji langsung pada browser atau hosting produksi. Lakukan UAT desktop/mobile sebelum deploy.
