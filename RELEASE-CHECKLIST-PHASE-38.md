# Checklist Rilis PADAY.ID — Phase 38

## Sebelum deployment
1. Backup seluruh source website yang sedang aktif.
2. Backup database MySQL dari Hostinger/phpMyAdmin.
3. Simpan salinan konfigurasi environment database dan Midtrans di tempat aman.
4. Lakukan deployment pertama ke staging/subdomain bila tersedia.
5. Pastikan PHP version dan ekstensi yang dibutuhkan (PDO MySQL, fileinfo, mbstring; GD untuk optimasi gambar) tersedia.

## Saat deployment
1. Ekstrak paket full source.
2. Salin source ke staging/production sesuai prosedur backup dan rollback.
3. Pertahankan nilai environment `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` yang sudah dipakai.
4. Pertahankan isi folder `uploads/` dan `files/` dari server aktif; jangan menggantinya dengan folder kosong dari paket.
5. Jangan mengimpor `schema.sql` ke database production. Paket Phase 36–38 tidak membutuhkan migrasi database.
6. Pastikan `.htaccess`, `uploads/.htaccess`, dan `files/.htaccess` terpasang.
7. Jangan menyalin kredensial rahasia ke file publik atau dokumentasi.

## Sesudah deployment
1. Buka homepage pada desktop dan ponsel.
2. Uji katalog: pencarian, filter kategori, dan pengurutan.
3. Uji detail produk, galeri, demo, tombol pesan, dan WhatsApp.
4. Buat pesanan uji gratis dan pesanan berbayar dengan metode sandbox sebelum transaksi live.
5. Uji status pesanan, nota, akses unduhan, batas unduhan, dan masa berlaku.
6. Login admin; periksa dashboard, menu, produk, pesanan, media, laporan, pengaturan, serta mode terang/gelap.
7. Periksa header keamanan dari browser/devtools atau alat pemeriksa header.
8. Jalankan Lighthouse untuk homepage, katalog, detail produk, dan halaman checkout.

## Rollback
Jika terjadi masalah, pulihkan source dan database dari backup yang dibuat sebelum deployment. Jangan melakukan rollback source saja bila ada perubahan database eksternal yang dilakukan terpisah.
