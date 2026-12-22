# Phase 42 — Technical SEO & Search Visibility

## Perubahan
- Canonical URL pada shared page head sekarang membuang parameter tracking/parameter tidak dikenal.
- Halaman produk mempertahankan `?id=` sebagai identitas konten; kategori dan artikel mempertahankan slug `?s=`.
- Sitemap dinamis mencakup halaman utama, halaman statis utama, kategori yang memiliki produk aktif, produk aktif, dan artikel yang dipublikasikan.
- `robots.txt` dan `robots.php` diselaraskan untuk mengecualikan area admin, pemesanan, pembayaran, status pesanan, nota, unduhan, endpoint internal, konfigurasi, dan file privat.
- Halaman kategori memiliki BreadcrumbList JSON-LD; arsip blog memiliki CollectionPage JSON-LD.
- Cache gambar `.htaccess` diselaraskan menjadi 30 hari tanpa `immutable`, sementara CSS/JS/font versi tetap dapat memakai cache panjang.

## Canonical URL
Canonical menggunakan origin tetap `https://paday.id` dari konfigurasi aplikasi, bukan Host header dari request. Parameter UTM dan parameter tidak dikenal tidak masuk canonical. ID produk dan slug kategori/artikel tetap dipertahankan karena membedakan konten.

## Sitemap
Endpoint: `https://paday.id/sitemap.xml` (rewrite ke `sitemap.php`).
Sitemap hanya menambahkan produk yang `visible=1`, kategori yang memiliki produk aktif, dan artikel yang `published=1` serta belum dihapus. URL dideduplikasi.

## Robots
Robots adalah arahan crawling, bukan mekanisme kontrol akses. Endpoint transaksi dan file privat tetap wajib dilindungi autentikasi/otorisasi di aplikasi dan server. `Disallow` tidak menjamin URL tidak muncul di indeks jika URL diketahui dari sumber lain.

## Metadata dan structured data
- Shared head sudah menghasilkan title, description, canonical, Open Graph, Twitter Card, dan JSON-LD ketika halaman menyediakannya.
- Produk tetap menggunakan Product/Offer JSON-LD dari halaman produk.
- Artikel tetap menggunakan BlogPosting JSON-LD.
- Kategori ditambahkan BreadcrumbList; arsip blog ditambahkan CollectionPage.
- Tidak ditambahkan rating/review palsu, harga/stock yang tidak berasal dari database, atau Organization markup yang mengarang identitas/legal entity.

## Verifikasi yang perlu dilakukan
1. Buka `https://paday.id/robots.txt` dan pastikan sitemap URL benar.
2. Buka `https://paday.id/sitemap.xml`; validasi XML dan pastikan URL produk/kategori/artikel sesuai konten aktif.
3. Periksa source HTML pada beranda, katalog, kategori, produk, blog, dan artikel. Pastikan canonical hanya satu dan tidak memuat UTM.
4. Uji produk dengan query `?id=...&utm_source=test`; canonical harus tetap ke `?id=...`.
5. Uji kategori/artikel dengan `?s=slug&utm_source=test`; canonical hanya mempertahankan slug.
6. Uji halaman pesanan dan pembayaran; harus tetap memiliki `noindex,nofollow`.
7. Verifikasi Search Console setelah deployment. Submit sitemap dan pantau laporan indexing.

## Batasan
Tidak ada akses ke Search Console, server produksi, data ranking, maupun crawl eksternal pada tahap ini. Perubahan source tidak membuktikan bahwa Google telah meng-crawl atau mengindeks ulang halaman. Structured data perlu divalidasi dengan Rich Results Test/Schema Markup Validator setelah deployment.
