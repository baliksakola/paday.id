# SEO & Optimasi Teknis — PADAY.ID

## Fitur
- SEO title dan meta description yang dapat diatur pada editor artikel dan produk.
- Nilai fallback otomatis ke judul dan deskripsi yang sudah ada.
- Canonical URL dari template utama.
- Open Graph dan Twitter Card untuk berbagi tautan.
- Structured data JSON-LD untuk profil, artikel, dan produk.
- Sitemap dinamis di `/sitemap.php`.
- `robots.txt` dengan arahan sitemap dan pembatasan area admin/transaksi.
- Metadata artikel dan produk tersimpan pada kolom database tambahan.

## Aktivasi database
Kolom `meta_title` dan `meta_description` dibuat otomatis oleh mekanisme upgrade versi 11 di `config.php`. Upgrade dijalankan sekali per sesi pengunjung, bukan pada setiap permintaan halaman. Akun database tetap memerlukan izin `ALTER TABLE` saat migrasi pertama. Pastikan akun database memiliki izin `ALTER TABLE`. Backup database sebelum membuka panel admin setelah memasang file ini. Jika izin ALTER tidak tersedia, jalankan perintah berikut satu kali melalui phpMyAdmin:

```sql
ALTER TABLE posts
  ADD COLUMN meta_title VARCHAR(200) NOT NULL DEFAULT '',
  ADD COLUMN meta_description VARCHAR(320) NOT NULL DEFAULT '';

ALTER TABLE products
  ADD COLUMN meta_title VARCHAR(200) NOT NULL DEFAULT '',
  ADD COLUMN meta_description VARCHAR(320) NOT NULL DEFAULT '';
```

Jangan jalankan SQL di atas jika kolom tersebut sudah tersedia.

## Setelah deploy
1. Backup file dan database lama.
2. Unggah seluruh isi paket dan timpa file sesuai struktur direktori.
3. Buka website atau `/admin.php`; upgrade kolom SEO dijalankan otomatis saat sesi pertama setelah pembaruan.
4. Buka editor artikel dan produk, isi SEO title serta meta description.
5. Periksa `/sitemap.xml` dan `/robots.txt`.
6. Daftarkan `https://paday.id/sitemap.php` di Google Search Console.

## Catatan
- Sitemap hanya mencantumkan produk yang tampil dan artikel yang diterbitkan.
- `robots.txt` bukan sistem keamanan; proteksi direktori tetap bergantung pada aturan server dan autentikasi aplikasi.
- Keberhasilan crawling, indeksasi, rich results, dan tampilan preview WhatsApp/Google tidak dapat dijamin dari sisi kode saja.
- Pengujian pada paket ini bersifat statis; belum merupakan pengujian langsung pada hosting produksi.
