# Phase 40 — Functional Route Audit & End-to-End QA

## Perubahan paket
- `tools/functional-audit.php`: audit statis file route inti, file sumber, asset CSS/JS yang dirujuk halaman utama, serta file proteksi direktori.
- CLI-only dan read-only; tidak mengakses atau mengubah database.
- `PHASE-40-FUNCTIONAL-QA.md`: matriks pengujian manual untuk alur pengunjung, transaksi, unduhan, dan admin.

## Menjalankan audit statis
Dari direktori root proyek:

```bash
php tools/functional-audit.php
```

Audit akan mengembalikan exit code `1` jika file route/asset penting hilang. Pemeriksaan CSRF, callback pembayaran, dan alur browser sengaja ditandai `MANUAL`, karena tidak bisa dibuktikan hanya dengan memindai source code.

## Matriks pengujian staging

### A. Pengunjung dan katalog
| ID | Skenario | Langkah | Hasil yang diharapkan |
|---|---|---|---|
| PUB-01 | Beranda | Buka `/` pada desktop dan ponsel | Tidak ada error; navigasi dan konten tampil |
| PUB-02 | Katalog | Buka `katalog.php`, gunakan pencarian dan pengurutan | Daftar sesuai kata kunci dan urutan |
| PUB-03 | Kategori | Buka kategori dari navigasi/kartu | Produk sesuai kategori |
| PUB-04 | Detail produk | Buka satu produk | Judul, harga, deskripsi, gambar dan CTA konsisten |
| PUB-05 | Halaman konten | Buka layanan, portfolio, blog, FAQ, testimoni | Halaman terbuka dan tautan internal berfungsi |
| PUB-06 | Responsif | Uji lebar 360px, 768px, dan desktop | Tidak ada overflow horizontal yang mengganggu |

### B. Pemesanan dan pembayaran
| ID | Skenario | Langkah | Hasil yang diharapkan |
|---|---|---|---|
| ORD-01 | Form pemesanan | Pesan produk uji dengan data valid | Pesanan tercatat sekali |
| ORD-02 | Validasi input | Kirim form dengan field wajib kosong/tidak valid | Ditolak dengan pesan yang jelas |
| ORD-03 | Status pesanan | Buka tautan status pesanan | Hanya data pesanan terkait yang ditampilkan |
| PAY-01 | Buat pembayaran | Mulai pembayaran pada akun sandbox | Token/redirect sandbox berhasil |
| PAY-02 | Callback | Selesaikan transaksi sandbox | Signature diverifikasi dan status tersinkron |
| PAY-03 | Callback duplikat | Simulasikan notifikasi yang sama lebih dari sekali | Tidak membuat pembayaran/pesanan ganda |
| PAY-04 | Pembayaran gagal/kedaluwarsa | Gunakan skenario sandbox yang sesuai | Status berubah sesuai respons provider |
| PAY-05 | Nota | Buka nota dari pesanan uji | Rincian dan status sesuai database |

**Penting:** jangan menguji pembayaran menggunakan transaksi uang sungguhan. Pastikan mode sandbox dan kredensial sandbox digunakan.

### C. File dan unduhan
| ID | Skenario | Langkah | Hasil yang diharapkan |
|---|---|---|---|
| FILE-01 | Upload admin | Unggah file uji dengan tipe yang diizinkan | File tersimpan di lokasi yang benar |
| FILE-02 | Validasi file | Coba ekstensi/jenis file yang tidak diizinkan | Ditolak |
| FILE-03 | Unduh sah | Akses unduhan menggunakan pesanan yang memenuhi syarat | File dapat diunduh |
| FILE-04 | Unduh tanpa izin | Ubah token/ID atau akses tanpa hak | Ditolak; file privat tidak terekspos |
| FILE-05 | Eksekusi upload | Coba akses file skrip uji di folder upload | Tidak dieksekusi oleh server |

### D. Admin dan keamanan
| ID | Skenario | Langkah | Hasil yang diharapkan |
|---|---|---|---|
| ADM-01 | Login | Login dengan akun admin uji | Dashboard terbuka |
| ADM-02 | Login gagal | Gunakan password salah | Ditolak tanpa membocorkan detail |
| ADM-03 | Logout | Klik logout | Sesi berakhir; halaman terlindungi meminta login |
| ADM-04 | CRUD konten | Buat, edit, dan hapus draft konten uji | Perubahan tersimpan sesuai aksi |
| ADM-05 | CSRF | Kirim POST tanpa token atau token salah | Ditolak |
| ADM-06 | Hak akses | Akses fungsi admin tanpa login | Ditolak/diarahkan ke login |
| ADM-07 | File privat | Akses langsung URL dalam `/files/` | Server menolak akses langsung |
| ADM-08 | Secret hygiene | Periksa source, log, dan response | Tidak ada password/token/kredensial yang tercetak |

## Catatan hasil
Catat untuk setiap ID: `PASS`, `FAIL`, atau `BLOCKED`, browser/perangkat, waktu uji, dan bukti screenshot/log. Jangan menandai skenario lulus sebelum benar-benar dijalankan pada staging.

## Batasan audit otomatis
Audit otomatis ini hanya memeriksa keberadaan file route dan asset yang terdeteksi secara statis. Ia tidak menjalankan PHP page melalui web server, tidak login, tidak membuat transaksi, tidak menguji database produksi, dan tidak membuktikan keamanan callback atau file access. Hasil `PASS` bukan sertifikasi keamanan atau bukti aplikasi bebas bug.

## Rekomendasi urutan rilis
1. Backup source dan database.
2. Deploy ke staging dengan environment terpisah.
3. Jalankan `php tools/health-check.php`.
4. Jalankan `php tools/functional-audit.php`.
5. Jalankan matriks manual di atas.
6. Perbaiki seluruh `FAIL`, ulangi tes regresi.
7. Setelah disetujui, deploy ke produksi dan ulangi smoke test ringan.
8. Simpan paket rollback dan backup database.
