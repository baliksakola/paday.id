# Phase 47 — Light Mode Contact Layout Fix

## Perubahan
- Mengunci warna judul utama ke warna gelap pada mode terang dengan selector lebih spesifik.
- Menjaga teks aksen tetap biru.
- Memperlebar batas judul dari 15ch menjadi 26ch pada desktop agar pemenggalan baris lebih wajar.
- Menambah line-height menjadi 1.13 untuk menghilangkan kesan huruf bertumpuk.
- Mengatur ulang ukuran dan lebar judul pada layar kecil.
- Memastikan deskripsi dan kedua tombol memiliki kontras yang cukup.
- Aturan hanya berlaku saat `data-theme="light"`; mode gelap tidak disentuh.

## File
- `assets/css/paday-light-contact-fix.css`

## Database
- Tidak ada perubahan database.

## Validasi
- CSS diperiksa keseimbangan kurung kurawal.
- Arsip ZIP diperiksa integritasnya.
- Browser/hosting produksi belum diuji langsung. Setelah deploy, lakukan hard refresh dan periksa desktop serta mobile pada mode terang dan gelap.
