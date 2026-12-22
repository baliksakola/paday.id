# PADAY.ID — Struktur proyek

Aplikasi dibuat dengan PHP native, PDO, MySQL/MariaDB, HTML, CSS, JavaScript, dan SVG. Tidak membutuhkan Node.js, proses build, atau framework berat sehingga cocok untuk shared hosting.

## Struktur direktori target

\`\`\`text
paday.id/
├── app/
│   ├── bootstrap.php          # Inisialisasi aplikasi dan session
│   ├── config/
│   │   ├── app.php             # Konfigurasi umum
│   │   └── database.php        # Koneksi PDO
│   ├── core/
│   │   ├── Auth.php            # Autentikasi admin
│   │   ├── Csrf.php            # Token CSRF
│   │   ├── Validator.php       # Validasi input
│   │   ├── Upload.php          # Validasi dan penyimpanan media
│   │   └── View.php            # Helper tampilan
│   ├── models/                 # Akses data dengan prepared statement
│   └── views/                  # Komponen tampilan
├── public/
│   ├── index.php               # Halaman bengkel interaktif
│   ├── profile.php             # Profil dan CV
│   ├── portfolio.php           # Portofolio
│   ├── article.php             # Detail artikel
│   ├── blog.php                # Daftar blog/materi
│   ├── portal.php              # Kumpulan link dan aplikasi
│   ├── contact.php             # Form kontak
│   ├── admin/                  # Panel admin
│   └── assets/
│       ├── css/
│       ├── js/
│       └── svg/
├── storage/
│   ├── uploads/                # File unggahan, bukan direktori publik bebas
│   └── logs/
├── database/
│   └── schema.sql
├── docs/
│   └── struktur-proyek.md
├── .env.example
└── README.md
\`\`\`

## Catatan deployment

- Idealnya document root domain diarahkan ke direktori \`public/\`.
- Jika shared hosting mengharuskan \`public_html\`, isi direktori publik dapat ditempatkan di sana; direktori \`app/\`, \`storage/\`, dan file konfigurasi tetap berada di luar document root bila struktur hosting memungkinkan.
- Kredensial database dan rahasia aplikasi disimpan di konfigurasi server, bukan di repository.
- Folder upload membatasi tipe file, ukuran, nama file acak, MIME yang diperiksa dari isi file, serta ekstensi yang diizinkan.
- Admin dibuat melalui proses instalasi/CLI dengan \`password_hash()\`; tidak ada akun admin dan password bawaan di database.
- Seluruh query data menggunakan PDO prepared statements. Output teks di-escape saat dirender; konten HTML artikel melewati sanitasi allowlist sebelum ditampilkan.
- Token CSRF digunakan pada seluruh form yang mengubah data. Session admin memakai cookie HttpOnly, Secure saat HTTPS, SameSite, dan regenerasi session ID setelah login.
- Rumus matematika disimpan sebagai sumber LaTeX terpisah dari konten artikel agar bisa dirender di halaman artikel pada tahap implementasi.

## Model data

| Tabel | Fungsi |
|---|---|
| \`admins\` | Akun pengelola website |
| \`site_settings\` | Judul, deskripsi, teks halaman utama, dan tautan sosial |
| \`profile\` | Identitas dan ringkasan profil utama |
| \`cv_experiences\` | Riwayat pekerjaan/pengalaman |
| \`cv_education\` | Riwayat pendidikan |
| \`cv_skills\` | Keahlian |
| \`projects\` | Portofolio dan proyek |
| \`article_categories\` | Kategori blog dan materi |
| \`articles\` | Artikel, materi, HTML terkontrol, dan sumber LaTeX |
| \`portal_links\` | Link aplikasi dan portal |
| \`media_library\` | Metadata gambar/dokumen yang diunggah |
| \`contact_messages\` | Pesan dari pengunjung |

## Batas Tahap 1

Tahap ini hanya menetapkan arsitektur, direktori target, dan skema database. Belum mengubah halaman aktif, belum membuat panel admin, dan belum menjalankan migrasi ke database hosting.
