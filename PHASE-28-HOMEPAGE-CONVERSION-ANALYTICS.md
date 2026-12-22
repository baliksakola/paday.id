# Phase 28 — Homepage Conversion Analytics

## Tujuan
Mengukur interaksi beranda untuk membantu evaluasi banner, katalog, dan kartu produk.

## Event yang dicatat
- Impresi dan klik banner promosi.
- Impresi produk, pembukaan quick view, dan klik detail.
- Tambah/hapus favorit dan perbandingan.
- Klik bagikan, pencarian, filter kategori, CTA hero, katalog, dan WhatsApp.

## Privasi
- Tidak menyimpan alamat IP, user-agent, referrer, fingerprint, nama, email, nomor WhatsApp, atau ID pengunjung.
- Tidak menghubungkan aktivitas anonim ke pesanan individual.
- Browser melakukan deduplikasi impresi per sesi dengan sessionStorage.
- Endpoint menerima event whitelist, membatasi laju 180 event per sesi per menit, dan memeriksa Origin/Referer bila tersedia.

## Dashboard
Admin utama dapat membuka **Analitik Beranda** dan memfilter tanggal. Dashboard menampilkan total event, impresi produk, quick view, klik detail, impresi/klik promo, event harian, jenis event, produk yang paling berinteraksi, dan bagian beranda yang aktif.
Pesanan dibayar dan omzet ditampilkan sebagai konteks keseluruhan situs, bukan hasil atribusi beranda.

## Database
Migrasi versi 13 membuat tabel `home_events` secara otomatis melalui config.php. Tidak perlu mengimpor schema.sql secara manual. Tabel tidak menyimpan data pengenal pengunjung.
