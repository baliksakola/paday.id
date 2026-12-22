# Phase 30 — Visual Homepage Builder

## Fitur
- Kontrol kerapatan layout: ringkas, seimbang, lapang.
- Pilihan latar antarbagian: polos, lembut, kontras.
- Perataan hero: kiri atau tengah.
- Bentuk sudut kartu: lembut, membulat, tegas.
- Warna aksen beranda: mengikuti tema situs atau biru, ungu, hijau, oranye, merah muda.
- Pratinjau kombinasi pilihan secara langsung di panel Admin → Beranda.
- Nilai pilihan divalidasi menggunakan whitelist server-side; tidak menerima CSS, HTML, atau JavaScript bebas.
- Pengaturan disimpan pada tabel `settings` yang sudah ada.

## Dampak teknis
- Tidak ada perubahan skema database dan tidak perlu import SQL.
- Pengaturan lama, tema situs, urutan/visibilitas section, konten, promo, analitik beranda, dan fitur lain tetap dipertahankan.
- CSS publik hanya dimuat pada halaman beranda; CSS panel hanya dimuat pada Admin → Beranda.
- Atribut data pada body dibatasi pada nilai whitelist.

## Validasi yang dilakukan
- Pemeriksaan sintaks PHP seluruh file.
- Pemeriksaan sintaks JavaScript inline dan file JS.
- Pemeriksaan integrasi atribut, penyimpanan, stylesheet, dan kontrol admin.
- Pemeriksaan integritas ZIP.

## Batas pengujian
Belum dilakukan pengujian visual lintas-browser maupun pengujian langsung pada hosting paday.id. Lakukan uji staging sebelum mengganti source produksi.
