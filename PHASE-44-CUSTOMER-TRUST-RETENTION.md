# Phase 44 — Customer Trust & Retention

## Perubahan
- FAQ memiliki kolom pencarian langsung untuk menyaring pertanyaan tanpa reload.
- FAQ menerbitkan structured data `FAQPage` hanya ketika data FAQ tersedia; isi schema berasal langsung dari tabel `faqs`.
- Halaman FAQ menyediakan jalur bantuan WhatsApp dengan pesan awal yang netral.
- Halaman status pesanan menampilkan kode pesanan secara terpisah, tombol salin tautan status, dan peringatan agar tautan privat tidak dibagikan.
- Tautan bantuan pada halaman status membawa kode pesanan sebagai konteks; tautan WhatsApp hanya ditampilkan jika nomor WhatsApp terkonfigurasi.
- Menambahkan tautan FAQ, layanan, dan bantuan pada halaman status.
- Seluruh styling berada pada `assets/css/paday-trust-retention-phase44.css`.

## Batasan dan keamanan
- Tidak ada perubahan skema database, status pesanan, pembayaran, kuota unduhan, atau otorisasi unduhan.
- URL status tetap menggunakan `view_key` sebagai token akses. Karena itu URL harus diperlakukan sebagai informasi privat.
- Structured data hanya mencerminkan FAQ yang benar-benar tersimpan; tidak menambahkan testimoni, jaminan, kebijakan, atau klaim layanan baru.
- Salin tautan menggunakan Clipboard API dengan fallback `execCommand`; jika browser menolak, pengguna dapat menyalin URL dari bilah alamat.

## Pengujian
- Jalankan `php -l` untuk seluruh file PHP.
- Uji FAQ kosong dan FAQ berisi data, pencarian hasil cocok/tidak cocok, serta schema JSON-LD.
- Uji status pesanan `baru`, `dibayar`, `selesai`, dan `batal`; periksa tombol salin pada HTTPS dan fallback.
- Uji tampilan mobile dan desktop.
- Uji tautan WhatsApp hanya jika nomor telah diisi pada pengaturan.

Audit statis tidak menggantikan pengujian browser dan staging pada hosting aktual.
