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
3. Atur environment database dan integrasi eksternal pada hosting.
4. Jalankan pemeriksaan dan UAT di staging.
5. Jangan impor `schema.sql` ke database produksi yang sudah berjalan.
6. Deploy ke produksi hanya setelah alur admin, katalog, pemesanan, pembayaran, unduhan, dan notifikasi diuji.

## Status
Source telah melewati pemeriksaan statis lokal. Pengujian runtime, database, layanan eksternal, dan hosting masih harus dilakukan pada staging.


## Demo data (opsional)
File `PADAY-DEMO-SEED.sql` mengisi contoh konten untuk melihat CMS secara menyeluruh: produk, artikel blog, FAQ, testimoni, tautan portfolio, kupon, statistik kunjungan, dan pesanan simulasi bernilai nol. File ini **bukan** bagian dari instalasi schema baru dan harus dijalankan hanya setelah tabel tersedia. Jalankan pada database demo/staging atau setelah backup database. Baris yang dibuat memakai awalan `DEMO:` / kode `DEMO-PADAY`.

Seed tersebut juga menambahkan akun admin sementara:
- Username: `aday`
- Password awal: sesuai kredensial sementara yang disepakati pemilik situs.
- Ganti password segera setelah login pertama.

## Konfigurasi keamanan database
Aplikasi sekarang hanya membaca kredensial database dari environment hosting (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`). Jangan menaruh password database di source code. Karena kredensial database sebelumnya pernah tersimpan dalam source, ganti password database di panel hosting dan perbarui environment variables sebelum deployment.
