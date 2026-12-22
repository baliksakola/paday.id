# Dayang Fresh V9 — Mobile Hero & Profile Image Fix

V9 memperbaiki masalah yang terlihat pada screenshot iPhone:

- Hero mobile memakai alur satu kolom yang tegas: foto di atas, teks di bawah.
- Container, portrait frame, dan headline memiliki lebar eksplisit agar tidak menyusut menjadi kolom sangat sempit.
- Headline memakai pemenggalan kata normal; `overflow-wrap:anywhere` dihapus dari judul hero agar tidak terpecah per karakter.
- Foto profil dicari melalui `realpath()` di dalam folder `uploads`, bukan bergantung pada current working directory PHP.
- Path foto dinormalisasi jika database menyimpan path dengan awalan `/`.
- URL gambar dibuat dari path upload yang tervalidasi; URL HTTPS lama tetap didukung.
- Jika URL gambar gagal dimuat, avatar inisial muncul sebagai fallback, bukan teks placeholder “YOUR PHOTO GOES HERE”.
- Komposisi foto, stiker, tombol, metadata, dan strip identitas disesuaikan untuk ponsel 320–760 px.

## File yang berubah
- `index.php`
- `assets/css/home-creative.css`

Tidak ada perubahan skema database, data produk, transaksi, atau dashboard admin.

## Pemasangan
1. Backup website dan database.
2. Ekstrak patch V9 ke root website, timpa `index.php` dan `assets/css/home-creative.css`.
3. Jangan hapus folder `uploads`.
4. Bersihkan cache browser/CDN lalu hard refresh.
5. Di Admin → Pengaturan → Tampilan, pastikan foto profil tersimpan dan preview foto terlihat. Buka beranda dari HP.

Jika foto masih tidak tampil setelah V9, periksa apakah file benar-benar ada di `uploads/` dan dapat diakses oleh PHP/web server. V9 tidak mengubah nama atau memindahkan file foto.
