# Phase 36 — Complete Customer Journey UI/UX

## Ruang lingkup
Penyelarasan pengalaman publik dari katalog, detail produk, formulir pemesanan, status pesanan, hingga halaman konten.

## Perubahan
- Katalog: pencarian dan pengurutan lebih jelas, filter kategori lebih konsisten, kartu produk diseragamkan.
- Detail produk: galeri memiliki area media stabil, judul dan harga lebih mudah dipindai, panel pembelian sticky di desktop dan normal-flow di mobile.
- Checkout/pemesanan: formulir lebih nyaman, field dan tombol memiliki target sentuh yang memadai, ringkasan produk lebih mudah dibaca.
- Status pesanan: informasi status, petunjuk pembayaran, nota, dan unduhan memiliki pola panel yang konsisten.
- Blog, artikel, kategori, layanan, dan portfolio: lebar baca, tipografi, gambar, tabel, dan konten panjang ditangani lebih baik.
- Focus state keyboard dipertegas dan overflow konten panjang dikendalikan.

## Batasan
- Tidak mengubah proses order, Midtrans, kupon, WhatsApp, status pembayaran, token akses, dan pengiriman file.
- Tidak ada migrasi database.
- CSS ditambahkan sebagai lapisan terpisah agar mudah rollback.
- Belum diuji visual melalui browser/hosting produksi.
