# Phase 31 — Homepage Section Editor

## Fitur
- Editor konten bagian Jasa & Layanan: judul, deskripsi, dan tiga kartu layanan.
- Editor bagian Portfolio: label, judul, dan deskripsi. Gambar/tautan karya tetap dikelola pada menu Portfolio.
- Editor bagian Tentang: label, judul, isi profil, dan empat fakta.
- Editor bagian Kontak: label, judul, teks aksen, deskripsi, dan label tombol.
- Pengaturan tujuan dua tombol Hero.
- Upload gambar Hero khusus (JPG/PNG/WebP maksimal 8 MB), terpisah dari foto profil situs, dengan opsi hapus.
- Kontrol visual, susunan section, banner promo, dan fitur sebelumnya tetap dipertahankan.

## Keamanan dan penyimpanan
- Semua teks disimpan sebagai teks biasa dan di-escape saat ditampilkan.
- URL tombol hanya menerima alamat relatif atau HTTPS; skema berbahaya dan URL protocol-relative ditolak.
- Gambar diproses melalui helper upload yang sudah digunakan aplikasi dan disimpan di direktori upload.
- Pengaturan menggunakan tabel `settings`; tidak ada perubahan skema database.

## Catatan pengelolaan
- Foto hero khusus mengesampingkan foto profil hanya pada komponen hero. Foto profil situs dan data SEO tetap menggunakan pengaturan foto profil.
- Data portfolio (termasuk gambar dan tautan karya) tidak disalin; pengelolaannya tetap melalui menu Portfolio.

## Validasi
Pemeriksaan sintaks PHP/JavaScript, integrasi statis, dan integritas ZIP dilakukan sebelum rilis. Pengujian browser dan hosting produksi perlu dilakukan di staging.
