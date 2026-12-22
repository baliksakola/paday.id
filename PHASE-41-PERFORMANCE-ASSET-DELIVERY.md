# Phase 41 — Performance & Asset Delivery

## Perubahan
1. `.htaccess` kini mencoba Brotli jika `mod_brotli` tersedia, dengan DEFLATE sebagai fallback. Keduanya mencakup HTML, teks, CSS, JavaScript, JSON, dan SVG.
2. Cache aset dibedakan:
   - CSS, JavaScript, dan WOFF2: satu tahun + `immutable`. URL CSS/JS pada layout memakai `filemtime` sebagai cache-busting.
   - Gambar: 30 hari tanpa `immutable`, agar gambar upload yang diganti pada nama file sama tidak tertahan cache browser selama setahun.
3. Ditambahkan `tools/performance-audit.php` untuk inventaris ukuran CSS, JavaScript, font, dan gambar di folder `uploads`.

## Menjalankan inventaris
```bash
php tools/performance-audit.php
```
Perintah ini CLI-only dan read-only. Tidak mengubah database atau file.

## Keputusan yang sengaja tidak dilakukan
- Tidak menggabungkan/minify seluruh CSS dan JavaScript karena dapat mengubah urutan cascade, pemuatan kondisional beranda, dan perilaku skrip.
- Tidak mengonversi gambar secara massal karena source package tidak memuat file media produksi di `uploads/` dan konversi tanpa memeriksa kualitas/dimensi berisiko merusak aset.
- Tidak menambahkan preload gambar hero generik: URL hero berasal dari pengaturan database, sehingga perlu diuji pada instance yang memiliki konfigurasi aktual.
- Tidak menambahkan lazy loading ke gambar di atas fold secara membabi buta; gambar produk sudah memakai `loading="lazy"` dan `decoding="async"`.

## Verifikasi yang perlu dilakukan di hosting
1. Jalankan `php tools/performance-audit.php`.
2. Buka DevTools → Network, pastikan respons CSS/JS memiliki query versi dan cache header sesuai.
3. Periksa `Content-Encoding: br` atau `gzip` untuk HTML/CSS/JS bila modul server mendukungnya.
4. Pastikan gambar yang baru diganti muncul setelah refresh normal; jika tidak, lakukan hard refresh dan periksa cache/proxy.
5. Jalankan PageSpeed Insights atau Lighthouse pada URL produksi/staging untuk mengukur LCP, INP, CLS, dan TTFB.

## Batasan
Tidak ada pengukuran Core Web Vitals dari server/browser aktual dalam proses ini. Efektivitas Brotli, DEFLATE, header cache, TTFB, dan skor Lighthouse bergantung pada konfigurasi hosting dan jaringan.
