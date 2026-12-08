# PADAY.ID

Repository source code PADAY.ID (PHP Native + MySQL).

## Struktur utama
- `adm/` — modul administrasi
- `assets/` — CSS, JavaScript, font, dan gambar
- `inc/` — helper dan komponen internal
- `files/` — direktori file privat
- `uploads/` — file unggahan
- `tools/` — audit dan health-check lokal

## Konfigurasi
Aplikasi membaca kredensial database dari environment:
`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.

Jangan commit file `.env`, kredensial, backup database, atau file unggahan pengguna.

## Instalasi dan deployment
1. Backup source, database, dan file fisik `uploads/` serta `files/`.
2. Siapkan staging dengan versi PHP dan ekstensi yang dibutuhkan.
3. Pastikan environment `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS` menggunakan kredensial database yang sudah ada.
4. Untuk database produksi yang sudah berisi data, gunakan `PADAY-UPDATE-EXISTING.sql` setelah backup. Skrip ini hanya menambah kolom/tabel yang belum tersedia.
5. `schema.sql` hanya untuk instalasi baru pada database kosong. Jangan impor file ini ke database produksi yang sudah berjalan.
6. Jalankan pemeriksaan dan UAT di staging.
7. Deploy ke produksi hanya setelah alur admin, katalog, pemesanan, pembayaran, unduhan, dan notifikasi diuji.

## Status
Source telah melewati pemeriksaan statis lokal. Pengujian runtime, database, layanan eksternal, dan hosting masih harus dilakukan pada staging.


## Demo data (opsional)
File `PADAY-DEMO-SEED.sql` mengisi contoh konten untuk melihat CMS secara menyeluruh: produk, artikel blog, FAQ, testimoni, tautan portfolio, kupon, statistik kunjungan, dan pesanan simulasi bernilai nol. File ini **bukan** bagian dari instalasi schema baru dan harus dijalankan hanya setelah tabel tersedia. Jalankan pada database demo/staging atau setelah backup database. Baris yang dibuat memakai awalan `DEMO:` / kode `DEMO-PADAY`.

Seed tersebut juga menambahkan akun admin sementara:
- Username: `aday`
- Password awal: sesuai kredensial sementara yang disepakati pemilik situs.
- Ganti password segera setelah login pertama.

## Konfigurasi keamanan database
Aplikasi membaca kredensial dari environment hosting (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`). Password tidak disimpan sebagai nilai cadangan di source code. Isi `DB_PASS` di environment hosting dengan password database yang SAMA seperti yang sedang digunakan; jangan membuat password baru hanya untuk upload source. Jangan commit `.env`, kredensial, backup database, atau file unggahan pengguna.
