# Phase 35 — Premium Redesign & Image Delivery

## Arah desain
PADAY.ID diperbarui ke arah **modern editorial digital studio**: lebih tenang, tegas, premium, dan mudah dipindai. Komposisi hero dibuat lebih fokus, kartu lebih konsisten, ruang antarbagian lebih teratur, serta kontrol lebih nyaman disentuh.

## Perubahan visual
- Header sticky dengan permukaan translucent dan navigasi berbentuk pill.
- Hero dengan hierarki judul lebih kuat, komposisi foto lebih rapi, dan CTA lebih jelas.
- Section layanan, katalog, portofolio, profil, promo, dan kontak memakai sistem radius, border, shadow, dan spacing yang konsisten.
- Kartu produk lebih bersih, gambar memakai rasio konsisten, dan kontrol lebih mudah digunakan.
- Halaman dalam mendapatkan penyelarasan dasar pada lebar konten, form, tombol, dan focus state.
- Breakpoint tablet dan mobile dirapikan; katalog menjadi dua kolom pada ponsel dan filter kategori dapat digeser.
- Menghormati `prefers-reduced-motion`.

## Pengiriman gambar
- Hero image sekarang diberi preload dari URL gambar aktual yang sudah divalidasi oleh kode halaman beranda, dengan `fetchpriority=high`.
- Elemen hero tetap memakai `fetchpriority=high` dan `decoding=async`.
- Produk dan gambar konten di bawah fold tetap memakai lazy loading.
- Upload gambar JPG, PNG, dan WebP tetap dipertahankan; helper `shrink()` tetap berjalan sesuai konfigurasi sebelumnya.
- Rasio media katalog distabilkan melalui CSS untuk mengurangi pergeseran layout.

## Kompatibilitas dan batasan
- Tidak mengubah skema database, data, kredensial, pembayaran, endpoint, atau alur admin.
- CSS baru merupakan lapisan override terpisah; stylesheet dan preset lama tetap disimpan.
- Tidak mengonversi file upload lama secara massal karena perlu audit file dan backup untuk menghindari perubahan referensi database.
- Belum melakukan pengukuran Lighthouse/Core Web Vitals atau pengujian browser/hosting. Hasil visual perlu diperiksa di staging pada desktop dan perangkat mobile.
