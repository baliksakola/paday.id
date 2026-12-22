# PADAY.ID — Phase 14: Payment Reconciliation & Financial Summary

## Fitur
- Menu admin Rekonsiliasi.
- Pemeriksaan konsistensi status pesanan, paid_at, pay_method, dan mt_status.
- Indikator temuan untuk status dibayar tanpa paid_at, paid_at pada pesanan baru, Midtrans settlement/capture tetapi pesanan belum dibayar, dan status dibayar yang bertentangan dengan status Midtrans tertentu.
- Filter periode berdasarkan tanggal pesanan.
- Ekspor temuan ke CSV.
- Laporan Penjualan menampilkan nilai sebelum diskon, diskon, dan omzet diterima setelah diskon.

## Definisi keuangan
- `orders.price` menyimpan harga akhir setelah diskon saat pesanan dibuat.
- `orders.discount` menyimpan nilai diskon.
- Nilai sebelum diskon dihitung sebagai `price + discount`.
- Omzet diterima dihitung dari `price` pada pesanan berstatus `dibayar` atau `selesai`, berdasarkan `paid_at`.
- Rekonsiliasi adalah indikator pemeriksaan, bukan bukti settlement bank. Verifikasi manual melalui dashboard Midtrans atau mutasi rekening sebelum mengubah status.

## Batasan
- Tidak melakukan panggilan API Midtrans.
- Tidak mengubah status pesanan secara otomatis.
- Tidak menyimpan gross_amount Midtrans tambahan; kecocokan nominal transaksi historis tidak dapat diverifikasi ulang dari tabel orders saja.
- Tidak ada perubahan skema database.

## Instalasi
1. Backup source dan database.
2. Unggah seluruh isi paket Phase 14.
3. Pertahankan environment database `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.
4. Tidak perlu menjalankan migrasi SQL.
5. Login admin, buka menu Rekonsiliasi dan Laporan Penjualan.
