# Phase 32 — Homepage Preview & Draft Mode

## Fitur
- Simpan pengaturan homepage sebagai draft tanpa mengubah tampilan publik.
- Pratinjau draft memakai URL bertoken yang terikat pada sesi admin aktif.
- Pratinjau hanya aktif bila sesi admin terautentikasi, token cocok, dan aktivitas admin belum lebih dari 30 menit.
- Pita indikator pada halaman pratinjau menjelaskan bahwa halaman belum dipublikasikan dan menyediakan tautan kembali ke editor.
- Tombol terpisah untuk menyimpan draft dan mempublikasikan perubahan.
- Draft dapat dibuang; versi publik tetap tidak berubah.
- Saat dipublikasikan, snapshot draft disalin ke pengaturan publik dan draft dihapus.
- Pengelolaan gambar hero mendukung draft, penggantian, penerbitan, dan pembuangan file draft yang tidak lagi dipakai.

## Keamanan
- Draft disimpan pada key `home_draft_json` dalam tabel `settings`; tidak ada migrasi database.
- Token preview dibuat dengan `random_bytes(24)` dan dibandingkan menggunakan `hash_equals`.
- Token tidak cukup dengan sendirinya: sesi admin dan batas aktivitas 30 menit juga wajib terpenuhi.
- Halaman preview mengirim header no-store/no-cache.
- Pengunjung tanpa sesi admin yang sah selalu melihat pengaturan publik.

## Operasional
1. Buka Admin → Beranda.
2. Edit konten dan pilih **Simpan sebagai draft**.
3. Klik **Pratinjau draft** untuk memeriksa hasilnya.
4. Kembali ke editor dan pilih **Publikasikan perubahan** jika sudah siap.
5. Jika tidak jadi digunakan, pilih **Buang draft**.

## Validasi
PHP lint, JavaScript syntax check, integrasi statis, dan integritas ZIP dilakukan. Pengujian browser dan hosting produksi belum dilakukan.
