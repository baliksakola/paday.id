# Phase 22 — Beranda Interaktif PADAY.ID

## Tujuan
Meningkatkan interaksi pengunjung di halaman beranda tanpa mengubah alur bisnis, route, struktur database, konten CMS, atau fitur administrasi.

## Perubahan
- Menambahkan progress bar yang menunjukkan posisi scroll halaman.
- Header beranda memperoleh keadaan visual saat halaman digulir.
- Tombol kembali ke atas muncul setelah pengunjung melewati ambang scroll.
- Produk pilihan menjadi carousel horizontal dengan tombol sebelumnya/berikutnya, scroll sentuh/trackpad, dan navigasi keyboard.
- Testimoni menjadi carousel horizontal dengan kontrol yang sama.
- Foto hero memperoleh efek perspektif ringan pada perangkat dengan pointer presisi.
- Kartu layanan dan portofolio memperoleh efek tilt halus pada perangkat desktop.
- Menghormati `prefers-reduced-motion` dan menyediakan focus-visible pada kontrol.
- CSS Phase 22 hanya dimuat pada halaman beranda; halaman publik lainnya tidak menerima lapisan interaksi tambahan ini.

## Kompatibilitas
- Tidak ada perubahan database atau file SQL.
- Tidak ada perubahan proses pemesanan, pembayaran, autentikasi, CRM, laporan, keamanan, atau admin.
- Seluruh tema yang tersedia tetap menggunakan token warna tema aktif.
- Carousel menggunakan scroll native sehingga tetap dapat digunakan dengan sentuhan, trackpad, dan keyboard.
- Tidak menambahkan library JavaScript eksternal.

## Validasi
- Seluruh file PHP lolos `php -l`.
- `assets/js/site.js` lolos `node --check`.
- Pemeriksaan integrasi statis untuk stylesheet, progress bar, tombol kembali ke atas, carousel, keyboard, dan reduced-motion berhasil.
- Belum diuji secara langsung pada browser/hosting produksi. Lakukan pengujian staging pada desktop dan perangkat mobile sebelum deployment.
