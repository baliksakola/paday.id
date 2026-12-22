# Phase 34 — Frontend Performance Optimization

## Tujuan
Mengurangi permintaan stylesheet pada halaman beranda tanpa mengubah urutan cascade, tampilan, atau fitur yang tersedia.

## Perubahan
1. Menggabungkan 11 stylesheet beranda menjadi `assets/css/paday-home-bundle-phase34.css`.
2. Urutan CSS bundle mempertahankan urutan lama: home creative, UI Phase 21, interaksi Phase 22–28, visual Phase 30, lalu responsif Phase 33.
3. Halaman beranda sekarang memuat satu bundle untuk seluruh kelompok CSS tersebut (sebelumnya 11 permintaan stylesheet).
4. Halaman non-beranda tetap memuat UI Phase 21 dan responsif Phase 33 secara terpisah.
5. URL bundle memakai `filemtime` sebagai cache-busting, selaras dengan cache aset immutable satu tahun pada `.htaccess`.
6. File stylesheet sumber tetap disertakan agar mudah dipelihara dan diaudit.

## Batasan
- Tidak ada perubahan database, pembayaran, gambar, konten, atau perilaku JavaScript.
- Belum dilakukan pengukuran Lighthouse, WebPageTest, Core Web Vitals, maupun uji browser/hosting. Pengurangan request dapat diverifikasi dari struktur HTML; dampak terhadap waktu muat aktual harus diukur di staging/produksi.
