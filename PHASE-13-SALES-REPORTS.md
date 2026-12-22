# PADAY.ID — Phase 13: Sales Reports & CSV Export

## Fitur
- Menu Admin > Laporan Penjualan.
- Filter tanggal pesanan, tanggal awal/akhir, dan status.
- Ringkasan omzet diterima, jumlah transaksi dibayar, total diskon, dan rata-rata transaksi.
- Rekap status pesanan dan metode pembayaran.
- Produk terlaris berdasarkan omzet.
- Rekap omzet per tanggal pembayaran.
- Daftar 100 pesanan terbaru sesuai periode dan filter status.
- Ekspor CSV seluruh pesanan sesuai periode dan status; file kompatibel dengan Excel.

## Definisi angka
- Omzet diterima hanya menjumlahkan `price` untuk status `dibayar` dan `selesai`, berdasarkan rentang `paid_at`.
- Jumlah pesanan dan daftar pesanan menggunakan rentang `created_at`.
- Filter status diterapkan pada daftar pesanan dan file CSV; kartu ringkasan omzet tetap menunjukkan seluruh pembayaran yang masuk pada rentang `paid_at`.
- Harga dan diskon mengikuti nilai yang tersimpan di tabel `orders`. Tidak ada perubahan transaksi atau perhitungan ulang harga historis.

## Instalasi
1. Backup source dan database.
2. Unggah seluruh isi paket Phase 13.
3. Pertahankan environment database (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`).
4. Tidak ada migrasi database untuk tahap ini.
5. Login admin dan buka menu Laporan Penjualan.

Tahap ini tidak mengubah struktur tabel atau status transaksi.
