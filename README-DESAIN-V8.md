# Dayang Fresh V8 — Mobile Responsive & Section Dividers

V8 memfokuskan pembaruan pada kerapian tampilan di ponsel dan pemisah antarbagian beranda.

## Perubahan

- Susunan hero pada ponsel menjadi portrait-first: foto profil tampil lebih awal, lalu headline, deskripsi, dan tombol.
- Ukuran foto menggunakan rasio portrait 4:5 dan ukuran fleksibel agar tidak terlalu tinggi atau sempit di layar kecil.
- Ukuran headline, deskripsi, tombol, metadata, dan kartu disesuaikan untuk lebar 320–760 px.
- Tombol hero ditata dua kolom pada mayoritas ponsel dan satu kolom pada layar sangat sempit.
- Kartu layanan dan portfolio menjadi satu kolom di ponsel.
- Metadata portfolio, item Tentang Saya, CTA, footer, dan navigasi bawah disesuaikan agar tidak saling bertumpuk.
- Navigasi bawah dipastikan muncul hingga breakpoint 760 px, termasuk tablet kecil.
- Lebar container dan padding disesuaikan untuk mencegah konten terlalu sempit atau melebar keluar layar.
- Setiap section memiliki garis pemisah. Warna latar memakai variasi lembut dari palet tema, bukan warna yang berdiri sendiri, sehingga tetap konsisten saat tema CMS berubah.
- Efek hover kartu dinonaktifkan pada perangkat sentuh agar tidak meninggalkan state hover yang mengganggu.

## File yang diubah

Hanya `assets/css/home-creative.css` yang berubah. Tidak ada perubahan PHP, database, konfigurasi, upload, atau alur transaksi.

## Pemasangan

1. Backup website terlebih dahulu.
2. Ekstrak patch ke root website dan izinkan file `assets/css/home-creative.css` ditimpa.
3. Bersihkan cache browser/CDN bila digunakan.
4. Buka website di ponsel dan lakukan hard refresh.

Paket lengkap berisi seluruh file website. Untuk website V7 yang sedang aktif, gunakan paket patch.
