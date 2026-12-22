# PHASE 19 — Audit Trail dan Keamanan Admin

## Fitur
- Menu **Keamanan** khusus admin utama.
- Ringkasan percobaan autentikasi gagal selama 30 hari.
- Daftar IP dengan minimal lima percobaan gagal dalam 15 menit terakhir.
- Status akun admin/editor dan status 2FA.
- Daftar peristiwa autentikasi gagal yang baru.
- Percobaan login gagal dan kegagalan verifikasi dua langkah dicatat ke `admin_logs` dengan identitas `SYSTEM`.
- Halaman Aktivitas dapat difilter berdasarkan rentang tanggal dan kata kunci.
- Ekspor audit log ke CSV.
- Akses menu Keamanan, Aktivitas, Pengguna, Pengaturan, Cadangan, dan ekspor audit dibatasi untuk admin utama.

## Catatan keamanan
- Mekanisme pembatasan login yang telah ada tetap digunakan: 5 percobaan gagal per IP dalam 15 menit.
- Audit log menyimpan IP untuk keperluan pemeriksaan admin. Batasi akses akun admin dan lindungi file ekspor.
- Catatan login gagal pada audit log mulai tersedia setelah versi ini dipasang. Percobaan lama tetap dapat dihitung dari tabel `login_attempts` selama datanya belum dibersihkan.
- Tidak ada kata sandi, token, atau kode 2FA yang dicatat ke audit log.
- Tidak ada tabel atau migrasi database baru.

## Pengujian
- Seluruh file PHP diperiksa dengan `php -l`.
- Pemeriksaan statis route, akses role, fungsi halaman, ekspor audit, dan pencatatan login.
- `schema.sql` dibandingkan dengan paket Phase 18 dan tidak berubah.
