# PADAY.ID — Phase 12: Analytics & Performance Reporting

## Ringkasan
Tahap ini memperluas statistik bawaan tanpa mengganti tabel kunjungan lama. Dashboard Statistik tetap memakai data `visits` untuk tren dan halaman populer, lalu menambahkan tabel agregat `analytics_daily` untuk sumber trafik dan kategori perangkat.

## Perubahan
- Menambahkan tabel `analytics_daily` melalui migrasi versi skema 12.
- Mencatat sumber trafik: direct, internal, search, social, referral host, atau `utm_source`.
- Mengelompokkan perangkat menjadi mobile, tablet, dan desktop.
- Tetap mempertahankan statistik kunjungan lama dan pencatatan klik yang sudah tersedia.
- Mengecualikan sesi admin dan user-agent bot umum.
- Tidak menyimpan alamat IP, cookie pelacakan, ID pengunjung, atau URL referrer lengkap.
- Memperbarui halaman Admin > Statistik dengan ringkasan sumber trafik dan perangkat.

## Cara kerja dan batasan
- Angka kunjungan adalah pageview, bukan orang unik atau sesi unik.
- Klasifikasi sumber berdasarkan `utm_source` atau host referrer; browser yang menyembunyikan referrer akan masuk kategori direct.
- Filter bot memakai pola user-agent umum dan tidak menjamin semua bot terdeteksi.
- Data baru mulai terkumpul setelah versi ini dipasang. Data historis di tabel `visits` tidak memiliki sumber/perangkat, sehingga tidak direkonstruksi.

## Instalasi
1. Cadangkan file dan database sebelum mengganti source.
2. Unggah seluruh isi paket Phase 12 sesuai struktur folder.
3. Pastikan environment hosting tetap mengatur `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS`.
4. Buka situs dan Admin satu kali. Migrasi versi 12 membuat tabel `analytics_daily` otomatis.
5. Buka Admin > Statistik. Data sumber/perangkat akan muncul setelah kunjungan publik baru tercatat.

Jangan impor `schema.sql` ke database produksi yang sudah berjalan. Migrasi versi 12 dijalankan otomatis oleh `config.php`.
