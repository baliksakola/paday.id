-- PADAY.ID DEMO SEED — ADDITIVE ONLY.
-- Import into the EXISTING PADAY.ID database after confirming the application tables exist.
-- This file does not create/replace the database, does not import schema.sql, and does not delete rows.
-- Existing settings, categories, products, posts, orders, counters and admin accounts are preserved.
-- Re-running is designed to avoid duplicate demo records.
-- Admin: aday. Password hash corresponds to the temporary password provided by the site owner.
-- IMPORTANT: the temporary admin password is weak; change it immediately after first login. Existing 'aday' accounts are never modified.

INSERT INTO admins(username,password_hash,role)
SELECT 'aday','$2y$12$oMxzTZhpSqAA4FXZ5FrPFeWzc.d8rWFaJISMJBVGiVS1bhCy9RZ7a','admin'
WHERE NOT EXISTS(SELECT 1 FROM admins WHERE username='aday');

-- Existing settings are preserved; only missing keys are added.
INSERT IGNORE INTO settings(k,v) VALUES
('site_name','PADAY.ID'),
('owner','Dayang'),
('tagline','Ruang personal untuk pendidikan, teknologi, ide, dan perjalanan.'),
('about','Guru Matematika yang suka membaca, mengeksplorasi teknologi, membangun produk digital, dan bersepeda. PADAY.ID menjadi ruang untuk menyimpan karya, eksperimen, tulisan, dan layanan digital.'),
('theme','retro'),('site_mode','light'),('site_mode_rev','2'),('site_font','nunito'),('site_font_size','16'),
('site_shape','soft'),('site_content_width','standard'),('site_layout','editorial'),
('home_order','services,about,etalase,featured,portal,blog,kontak'),
('home_hide','steps,quote,faq'),
('home_hero_kicker','GURU MATEMATIKA • DIGITAL MAKER • CYCLING'),
('home_hero_title','Berpikir jernih.'),
('home_hero_accent','Membuat hal berguna.'),
('home_hero_lead','Saya Dayang — guru matematika yang tertarik pada teknologi, literasi, dan proses kreatif.'),
('home_hero_support','Di sini saya mengumpulkan karya, eksperimen digital, catatan membaca, dan hal-hal yang saya pelajari sepanjang perjalanan.'),
('home_hero_cta_primary','Jelajahi karya'),
('home_hero_cta_secondary','Baca tulisan'),
('home_hero_meta_left','TEACH • READ • BUILD • RIDE'),
('home_hero_meta_right','PERSONAL SPACE / INDONESIA')
; -- Existing setting values are intentionally not modified.

INSERT IGNORE INTO categories(name,slug,description,sort) VALUES
('Web & Produk Digital','web-produk-digital','Website, aplikasi, template, dan eksperimen digital.',1),
('Pendidikan & Guru','pendidikan-guru','Perangkat ajar, alat bantu pembelajaran, dan administrasi sekolah.',2),
('Template & Produktivitas','template-produktivitas','Template siap pakai untuk kerja, belajar, dan organisasi.',3)
; -- Existing category values are intentionally not modified.

-- Existing demo and real products are preserved.
INSERT INTO products(category_id,name,description,price,sort,demo_url,preview_file,long_desc,file_format,features,visible,featured,badge,old_price,ask_brief,meta_title,meta_description)
SELECT c.id,p.name,p.description,p.price,p.sort,'','',p.long_desc,p.file_format,p.features,1,p.featured,p.badge,p.old_price,p.ask_brief,p.meta_title,p.meta_description
FROM categories c
JOIN (
 SELECT 'web-produk-digital' slug,'DEMO: Portal Ujian PaDay' name,'Portal ujian numerik, logika, dan Kraepelin dengan pengelolaan sesi serta laporan hasil.' description,250000 price,1 sort,'assets/img/demo-cover-portal.svg' preview_file,'Contoh produk digital untuk simulasi katalog. Portal ini menggambarkan alur peserta, modul tes, penilaian, dan rekap hasil.' long_desc,'Web application' file_format,'Login peserta sederhana|Pengaturan modul ujian|Rekap hasil|Ekspor laporan' features,1 featured,'DEMO' badge,0 old_price,1 ask_brief,'Portal Ujian PaDay' meta_title,'Contoh portal ujian digital' meta_description
 UNION ALL SELECT 'web-produk-digital','DEMO: FinTrack Paday','Aplikasi pencatatan pemasukan, pengeluaran, tagihan, cicilan, dan aset.',75000,2,'assets/img/demo-cover-fintrack.svg','Aplikasi pencatatan keuangan personal dengan dashboard, kalender transaksi, dan backup data.','Android / Web','Pemasukan dan pengeluaran|Tagihan dan cicilan|Aset dan utang|Backup dan restore',1,'DEMO',0,0,'FinTrack Paday','Contoh aplikasi pengelolaan keuangan personal'
 UNION ALL SELECT 'web-produk-digital','DEMO: Website Profil Sekolah','Website sekolah dengan berita, program keahlian, galeri, dan informasi PPDB.',1500000,3,'assets/img/demo-cover-school.svg','Contoh proyek website sekolah yang menampilkan informasi institusi dan konten yang dapat dikelola admin.','PHP Native / MySQL','Profil sekolah|Berita dan artikel|Galeri kegiatan|Informasi penerimaan siswa',1,'DEMO',0,1,'Website Profil Sekolah','Contoh proyek website sekolah'
 UNION ALL SELECT 'pendidikan-guru','DEMO: Jurnal Harian Guru','Pencatatan agenda mengajar, materi, kehadiran, dan refleksi pembelajaran.',45000,1,'assets/img/demo-cover-jurnal.svg','Contoh sistem jurnal harian guru yang menyimpan kegiatan pembelajaran dan rekap periodik.','Spreadsheet / Web','Data guru dan mata pelajaran|Agenda per kelas|Catatan refleksi|Rekap dan cetak A4',1,'DEMO',0,0,'Jurnal Harian Guru','Contoh alat administrasi guru'
 UNION ALL SELECT 'pendidikan-guru','DEMO: Bank Soal Numerik & Logika','Kumpulan soal numerik dan logika untuk latihan serta asesmen.',35000,2,'assets/img/demo-cover-soal.svg','Contoh bank soal dengan pilihan jawaban, kategori, dan pengelompokan paket.','DOCX / XLSX','Soal numerik|Soal cerita|Logika dasar|Kunci jawaban dan pembahasan',1,'DEMO',0,0,'Bank Soal Numerik dan Logika','Contoh bank soal pembelajaran'
 UNION ALL SELECT 'pendidikan-guru','DEMO: Perangkat Ajar Matematika','Contoh perangkat ajar matematika dengan tujuan, aktivitas, dan asesmen.',55000,3,'assets/img/demo-cover-math.svg','Contoh materi pembelajaran matematika yang dapat disesuaikan dengan kebutuhan kelas.','DOCX / PDF','Tujuan pembelajaran|Aktivitas dan latihan|Asesmen|Refleksi',1,'DEMO',0,0,'Perangkat Ajar Matematika','Contoh perangkat ajar matematika'
 UNION ALL SELECT 'template-produktivitas','DEMO: Project Tracker','Template pemantauan pekerjaan, penanggung jawab, tenggat, dan progres.',25000,1,'assets/img/demo-cover-tracker.svg','Contoh tracker proyek untuk mengelola pekerjaan dalam beberapa tahapan.','XLSX','Daftar tugas|Prioritas|Status dan tenggat|Ringkasan progres',1,'DEMO',0,0,'Project Tracker','Contoh template pengelolaan proyek'
 UNION ALL SELECT 'template-produktivitas','DEMO: Template Administrasi Sekolah','Paket contoh format administrasi dan dokumen kerja sekolah.',40000,2,'assets/img/demo-cover-admin.svg','Contoh format dokumen administrasi sekolah untuk kebutuhan pengelolaan kegiatan.','DOCX / XLSX','Surat dan formulir|Rekap data|Format agenda|Dokumen siap edit',1,'DEMO',0,0,'Template Administrasi Sekolah','Contoh template administrasi sekolah'
 UNION ALL SELECT 'template-produktivitas','DEMO: Reading Notes','Template catatan membaca untuk merangkum ide, kutipan, dan refleksi.',18000,3,'assets/img/demo-cover-reading.svg','Contoh sistem catatan membaca yang membantu menyimpan ide penting dari buku.','PDF / DOCX','Identitas buku|Ringkasan bab|Kutipan penting|Refleksi pribadi',1,'DEMO',0,0,'Reading Notes','Contoh template catatan membaca'
) p ON p.slug=c.slug
WHERE NOT EXISTS(SELECT 1 FROM products x WHERE x.name=p.name);


INSERT INTO product_images(product_id,file,sort)
SELECT p.id,
 CASE p.name
  WHEN 'DEMO: Portal Ujian PaDay' THEN 'assets/img/demo-cover-portal.svg'
  WHEN 'DEMO: FinTrack Paday' THEN 'assets/img/demo-cover-fintrack.svg'
  WHEN 'DEMO: Website Profil Sekolah' THEN 'assets/img/demo-cover-school.svg'
  WHEN 'DEMO: Jurnal Harian Guru' THEN 'assets/img/demo-cover-jurnal.svg'
  WHEN 'DEMO: Bank Soal Numerik & Logika' THEN 'assets/img/demo-cover-soal.svg'
  WHEN 'DEMO: Perangkat Ajar Matematika' THEN 'assets/img/demo-cover-math.svg'
  WHEN 'DEMO: Project Tracker' THEN 'assets/img/demo-cover-tracker.svg'
  WHEN 'DEMO: Template Administrasi Sekolah' THEN 'assets/img/demo-cover-admin.svg'
  ELSE 'assets/img/demo-cover-reading.svg'
 END,1
FROM products p
WHERE p.name LIKE 'DEMO:%'
AND NOT EXISTS(SELECT 1 FROM product_images i WHERE i.product_id=p.id);

-- Existing demo and real posts are preserved.
INSERT IGNORE INTO posts(slug,title,excerpt,body,image,published,created_at,meta_title,meta_description) VALUES
('demo-matematika-melatih-cara-berpikir','Matematika Bukan Sekadar Menghitung','Matematika membantu kita membaca pola, menyusun alasan, dan mengambil keputusan dengan lebih terstruktur.','<p>Matematika sering dipersempit menjadi kegiatan menghitung angka dan menghafal rumus. Padahal, inti pembelajaran matematika adalah membangun cara berpikir.</p><h2>Mencari pola</h2><p>Ketika siswa mengamati urutan bilangan, membandingkan data, atau menyelesaikan masalah sehari-hari, mereka sedang belajar mengenali pola. Kemampuan ini berguna jauh di luar ruang kelas.</p><h2>Menyusun alasan</h2><p>Jawaban yang benar penting, tetapi alasan di balik jawaban juga penting. Siswa perlu menjelaskan mengapa sebuah strategi dipilih dan bagaimana kesimpulan diperoleh.</p><h2>Menghubungkan dengan kehidupan</h2><p>Persentase dapat digunakan untuk membaca diskon, statistika membantu memahami informasi, dan peluang melatih kita berpikir tentang ketidakpastian.</p><p>Matematika menjadi lebih bermakna ketika siswa melihat hubungan antara konsep dan kehidupan nyata.</p>','',1,UNIX_TIMESTAMP(DATE_SUB(NOW(),INTERVAL 8 DAY)),'Matematika dan cara berpikir','Matematika melatih pola pikir, logika, dan pemecahan masalah.'),
('demo-membangun-proyek-digital-kecil','Mulai dari Masalah Kecil, Bangun Produk Digital','Produk digital yang berguna biasanya berawal dari masalah sederhana yang sering ditemui.','<p>Membangun aplikasi tidak selalu harus dimulai dari ide besar. Sering kali, proyek yang paling berguna justru lahir dari pekerjaan berulang yang terasa merepotkan.</p><h2>Amati proses</h2><p>Catat pekerjaan yang sering dilakukan, data yang harus diulang, dan bagian yang rawan terlupakan. Dari sana kita dapat menemukan kebutuhan yang nyata.</p><h2>Buat versi sederhana</h2><p>Mulai dari satu alur utama. Pastikan pengguna dapat menyelesaikan pekerjaan inti sebelum menambahkan fitur tambahan.</p><h2>Uji dan perbaiki</h2><p>Minta orang lain mencoba. Perhatikan bagian yang membingungkan, bukan hanya bagian yang terlihat menarik.</p><p>Teknologi yang baik bukan yang paling rumit, melainkan yang membantu pekerjaan menjadi lebih jelas dan efisien.</p>','',1,UNIX_TIMESTAMP(DATE_SUB(NOW(),INTERVAL 6 DAY)),'Membangun produk digital','Langkah praktis membangun produk digital dari masalah sehari-hari.'),
('demo-membaca-dengan-catatan','Membaca Lebih Aktif dengan Catatan','Catatan singkat membantu mengubah kegiatan membaca menjadi proses berpikir dan mengingat.','<p>Membaca bukan hanya menyelesaikan halaman. Kita juga perlu memberi ruang untuk berhenti, menghubungkan gagasan, dan mempertanyakan isi bacaan.</p><h2>Catat ide, bukan semua kalimat</h2><p>Tulis inti gagasan dengan bahasa sendiri. Cara ini membantu menguji apakah kita benar-benar memahami bacaan.</p><h2>Simpan pertanyaan</h2><p>Pertanyaan yang muncul saat membaca sering menjadi pintu untuk belajar lebih jauh. Simpan pertanyaan tersebut bersama ringkasan.</p><h2>Hubungkan dengan pengalaman</h2><p>Tuliskan satu hal yang dapat diterapkan atau dibandingkan dengan pengalaman sehari-hari.</p>','',1,UNIX_TIMESTAMP(DATE_SUB(NOW(),INTERVAL 4 DAY)),'Membaca aktif dan membuat catatan','Cara membuat catatan membaca yang ringkas dan bermanfaat.'),
('demo-bersepeda-dan-konsistensi','Bersepeda Mengajarkan Konsistensi','Perjalanan pendek yang dilakukan rutin sering lebih berarti daripada target besar yang tidak pernah dimulai.','<p>Bersepeda mengajarkan bahwa kemajuan tidak selalu terlihat dari satu perjalanan. Ada ritme, persiapan, perawatan, dan kebiasaan yang dibangun perlahan.</p><h2>Atur ritme</h2><p>Kecepatan bukan satu-satunya ukuran. Menjaga kayuhan tetap stabil membantu kita menyelesaikan perjalanan dengan lebih nyaman.</p><h2>Rawat perlengkapan</h2><p>Tekanan ban, rem, rantai, dan posisi berkendara perlu diperiksa. Perawatan kecil mencegah masalah yang lebih besar.</p><h2>Nikmati proses</h2><p>Rute pendek pun dapat menjadi ruang untuk mengamati lingkungan dan memberi jeda dari rutinitas.</p>','',1,UNIX_TIMESTAMP(DATE_SUB(NOW(),INTERVAL 2 DAY)),'Bersepeda dan konsistensi','Pelajaran tentang konsistensi dari kebiasaan bersepeda.'),
('demo-memilih-alat-digital-guru','Memilih Alat Digital untuk Pekerjaan Guru','Alat digital seharusnya mengurangi pekerjaan berulang, bukan menambah kerumitan baru.','<p>Banyak aplikasi menawarkan fitur yang terlihat menarik. Namun, kebutuhan utama guru biasanya lebih sederhana: menyimpan data, mengaksesnya kembali, dan menyelesaikan administrasi dengan akurat.</p><h2>Mulai dari kebutuhan</h2><p>Tentukan pekerjaan yang ingin dibantu. Jangan memilih aplikasi hanya karena daftar fiturnya panjang.</p><h2>Perhatikan alur kerja</h2><p>Pastikan aplikasi mudah digunakan dari perangkat yang tersedia dan tidak membuat guru harus menginput data berkali-kali.</p><h2>Jaga data</h2><p>Backup, hak akses, dan keamanan akun harus menjadi bagian dari pertimbangan sejak awal.</p>','',1,UNIX_TIMESTAMP(DATE_SUB(NOW(),INTERVAL 1 DAY)),'Alat digital untuk guru','Panduan memilih alat digital yang tepat untuk pekerjaan guru.'),
('demo-merancang-website-personal','Merancang Website Personal yang Punya Arah','Website personal yang baik menunjukkan identitas, karya, dan cara berpikir pemiliknya.','<p>Website personal bukan sekadar kumpulan tautan. Ia dapat menjadi ruang untuk memperlihatkan minat, proses belajar, dan hasil karya.</p><h2>Jelaskan siapa Anda</h2><p>Gunakan perkenalan singkat yang konkret. Hindari daftar klaim yang terlalu umum.</p><h2>Pilih karya yang relevan</h2><p>Tampilkan proyek yang menunjukkan kemampuan dan proses. Jelaskan masalah, pendekatan, dan hasilnya.</p><h2>Rawat secara berkala</h2><p>Artikel, catatan, dan proyek baru membuat website berkembang seiring perjalanan pemiliknya.</p>','',1,UNIX_TIMESTAMP(NOW()),'Merancang website personal','Cara membangun website personal yang menampilkan identitas dan karya.'),
('demo-mengelola-ide','Sistem Sederhana untuk Menyimpan Ide','Ide yang baik perlu dicatat, disusun, dan ditinjau kembali agar dapat berkembang menjadi pekerjaan nyata.','<p>Ide sering muncul saat kita sedang mengerjakan hal lain. Tanpa tempat penyimpanan yang sederhana, banyak ide akan hilang sebelum sempat diuji.</p><h2>Tangkap dengan cepat</h2><p>Catat satu atau dua kalimat. Jangan memaksa diri menyusun semuanya saat ide baru muncul.</p><h2>Kelompokkan</h2><p>Pisahkan ide pendidikan, teknologi, bacaan, dan proyek pribadi agar mudah ditinjau.</p><h2>Pilih langkah berikutnya</h2><p>Setiap ide yang dipilih harus memiliki tindakan kecil yang dapat dilakukan.</p>','',1,UNIX_TIMESTAMP(NOW()),'Mengelola ide dan proyek','Sistem sederhana untuk menangkap, mengelompokkan, dan menjalankan ide.'),
('demo-belajar-dari-proses','Belajar dari Proses, Bukan Hanya Hasil','Evaluasi proses membantu kita memahami apa yang berhasil dan apa yang perlu diperbaiki.','<p>Hasil akhir memang mudah dilihat, tetapi proses memberi informasi yang lebih kaya. Ketika sesuatu tidak berjalan sesuai rencana, catatan proses membantu menemukan penyebabnya.</p><h2>Dokumentasikan keputusan</h2><p>Tulis alasan memilih pendekatan tertentu. Ini berguna ketika proyek perlu dilanjutkan setelah beberapa waktu.</p><h2>Evaluasi dengan bukti</h2><p>Gunakan data, umpan balik, dan hasil pengujian. Hindari menilai hanya berdasarkan perasaan sesaat.</p><h2>Perbaiki satu hal</h2><p>Perubahan kecil yang konsisten sering menghasilkan kualitas yang lebih baik daripada perubahan besar tanpa arah.</p>','',1,UNIX_TIMESTAMP(NOW()),'Belajar dari proses','Pentingnya dokumentasi dan evaluasi dalam proses belajar dan berkarya.')
; -- Existing posts are intentionally not modified.

-- Existing FAQs are preserved.
INSERT INTO faqs(q,ans,sort)
SELECT x.q,x.ans,x.sort FROM (
 SELECT 'DEMO: Apa itu PADAY.ID?' q,'PADAY.ID adalah ruang personal untuk karya, catatan, eksperimen teknologi, dan layanan digital.' ans,1 sort
 UNION ALL SELECT 'DEMO: Apakah produk dapat dicoba?','Setiap produk dapat memiliki tautan demo atau preview. Hubungi admin jika membutuhkan penjelasan tambahan.',2
 UNION ALL SELECT 'DEMO: Bagaimana cara memesan?','Pilih produk, isi data pemesanan, lalu ikuti instruksi pembayaran yang tersedia.',3
 UNION ALL SELECT 'DEMO: Apakah menerima proyek khusus?','Ya. Kebutuhan khusus dapat dibahas melalui halaman kontak sebelum pekerjaan dimulai.',4
 UNION ALL SELECT 'DEMO: Bagaimana dukungan setelah pembelian?','Dukungan diberikan sesuai ruang lingkup produk atau layanan yang disepakati.',5
) x WHERE NOT EXISTS(SELECT 1 FROM faqs f WHERE f.q=x.q);

-- Existing testimonials are preserved.
INSERT INTO testimonials(name,role,body,sort)
SELECT x.name,x.role,x.body,x.sort FROM (
 SELECT 'DEMO: Rina P.' name,'Guru Matematika' role,'Format administrasinya membantu pekerjaan lebih terstruktur dan mudah diperbarui.' body,1 sort
 UNION ALL SELECT 'DEMO: Fajar S.','Pengelola Sekolah','Informasi layanan disajikan jelas dan proses konsultasi mudah dipahami.',2
 UNION ALL SELECT 'DEMO: Nabila A.','Pengguna Produk Digital','Template mudah disesuaikan dengan kebutuhan kerja sehari-hari.',3
) x WHERE NOT EXISTS(SELECT 1 FROM testimonials t WHERE t.name=x.name);

-- Existing portfolio links are preserved.
INSERT INTO links(title,url,sort)
SELECT x.title,x.url,x.sort FROM (
 SELECT 'DEMO: Portal Ujian PaDay' title,'https://example.com/portal-ujian' url,1 sort
 UNION ALL SELECT 'DEMO: FinTrack Paday','https://example.com/fintrack',2
 UNION ALL SELECT 'DEMO: PaDayFlow','https://example.com/padayflow',3
 UNION ALL SELECT 'DEMO: Jurnal Harian Guru','https://example.com/jurnal-guru',4
) x WHERE NOT EXISTS(SELECT 1 FROM links l WHERE l.title=x.title);

INSERT IGNORE INTO coupons(code,type,value,min_total,max_uses,used,expires_at,product_id,active,note)
VALUES('PADAYDEMO','percent',15,0,100,0,UNIX_TIMESTAMP(DATE_ADD(NOW(),INTERVAL 90 DAY)),0,1,'Kupon simulasi; nonaktifkan sebelum transaksi nyata.')
; -- Existing coupon configuration and usage counters are preserved.

INSERT IGNORE INTO visits(day,path,hits) VALUES
(CURDATE(),'/','86'),(CURDATE(),'/katalog.php','42'),(CURDATE(),'/blog.php','31'),
(DATE_SUB(CURDATE(),INTERVAL 1 DAY),'/','74'),(DATE_SUB(CURDATE(),INTERVAL 1 DAY),'/katalog.php','38'),
(DATE_SUB(CURDATE(),INTERVAL 2 DAY),'/','63'),(DATE_SUB(CURDATE(),INTERVAL 2 DAY),'/produk.php','29')
; -- Existing analytics counters are preserved.
INSERT IGNORE INTO clicks(day,label,hits) VALUES
(CURDATE(),'Hero CTA / Jelajahi karya',24),(CURDATE(),'Navigasi / Blog',17),(CURDATE(),'Produk / Pratinjau cepat',13),
(DATE_SUB(CURDATE(),INTERVAL 1 DAY),'Hero CTA / Jelajahi karya',19)
; -- Existing click counters are preserved.

-- Demo orders use zero value and DEMO codes so they never inflate sales revenue.
INSERT INTO orders(code,view_key,product_id,product_name,price,buyer_name,buyer_wa,buyer_email,note,status,admin_note,downloads,max_downloads,expires_at,paid_at,created_at,ip,institution,brief,coupon_code,discount,pay_method,mt_status,mt_url,mt_at,mt_try)
SELECT 'DEMO-PADAY-001',MD5('DEMO-PADAY-001'),NULL,'DEMO: Konsultasi Website',0,'DEMO: Calon klien','0000000000','demo1@example.invalid','Data simulasi; bukan pesanan nyata.','baru','DEMO DATA',0,0,NULL,NULL,UNIX_TIMESTAMP(DATE_SUB(NOW(),INTERVAL 3 DAY)),'127.0.0.1','DEMO','Konsultasi kebutuhan website','',0,'manual','','',0,0
WHERE NOT EXISTS(SELECT 1 FROM orders WHERE code='DEMO-PADAY-001');
INSERT INTO orders(code,view_key,product_id,product_name,price,buyer_name,buyer_wa,buyer_email,note,status,admin_note,downloads,max_downloads,expires_at,paid_at,created_at,ip,institution,brief,coupon_code,discount,pay_method,mt_status,mt_url,mt_at,mt_try)
SELECT 'DEMO-PADAY-002',MD5('DEMO-PADAY-002'),NULL,'DEMO: Template Administrasi',0,'DEMO: Pengguna','0000000000','demo2@example.invalid','Data simulasi; bukan pesanan nyata.','batal','DEMO DATA',0,0,NULL,NULL,UNIX_TIMESTAMP(DATE_SUB(NOW(),INTERVAL 2 DAY)),'127.0.0.1','DEMO','Mencoba alur pemesanan','PADAYDEMO',0,'manual','','',0,0
WHERE NOT EXISTS(SELECT 1 FROM orders WHERE code='DEMO-PADAY-002');


-- Version history and audit examples for the admin workspace.
INSERT INTO post_revisions(post_id,admin_id,title,slug,excerpt,body,image,published,created_at)
SELECT p.id,(SELECT id FROM admins WHERE username='aday' LIMIT 1),p.title,p.slug,p.excerpt,p.body,p.image,p.published,p.created_at
FROM posts p
WHERE p.slug LIKE 'demo-%'
AND NOT EXISTS(SELECT 1 FROM post_revisions v WHERE v.post_id=p.id);

INSERT INTO admin_logs(admin_id,username,action,detail,ip,created_at)
SELECT a.id,'aday','demo_seed','Data contoh dashboard dimuat', '127.0.0.1',UNIX_TIMESTAMP(DATE_SUB(NOW(),INTERVAL 2 DAY))
FROM admins a WHERE a.username='aday'
AND NOT EXISTS(SELECT 1 FROM admin_logs l WHERE l.username='aday' AND l.action='demo_seed');

-- Analytics tables are also created by the application migration; create here
-- so the sample dashboard is populated immediately after importing the seed.
CREATE TABLE IF NOT EXISTS analytics_daily(
 day DATE NOT NULL,path VARCHAR(160) NOT NULL,source VARCHAR(100) NOT NULL DEFAULT 'direct',
 device VARCHAR(20) NOT NULL DEFAULT 'desktop',hits INT UNSIGNED NOT NULL DEFAULT 0,
 PRIMARY KEY(day,path,source,device),KEY(day),KEY(source,day),KEY(device,day)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS home_events(
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,event_day DATE NOT NULL,event_key VARCHAR(40) NOT NULL,
 target_id INT UNSIGNED NOT NULL DEFAULT 0,target_label VARCHAR(160) NOT NULL DEFAULT '',
 section_key VARCHAR(40) NOT NULL DEFAULT '',created_at INT UNSIGNED NOT NULL,
 KEY(event_day),KEY(event_key,event_day),KEY(target_id,event_key,event_day),KEY(section_key,event_day)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT IGNORE INTO analytics_daily(day,path,source,device,hits) VALUES
(CURDATE(),'/','direct','desktop',34),(CURDATE(),'/','google','mobile',29),
(CURDATE(),'/katalog.php','direct','mobile',21),(CURDATE(),'/blog.php','google','desktop',15),
(DATE_SUB(CURDATE(),INTERVAL 1 DAY),'/','direct','desktop',27),
(DATE_SUB(CURDATE(),INTERVAL 1 DAY),'/produk.php','google','mobile',12)
; -- Existing analytics counters are preserved.
INSERT INTO home_events(event_day,event_key,target_id,target_label,section_key,created_at)
SELECT x.event_day,x.event_key,x.target_id,x.target_label,x.section_key,x.created_at FROM (
 SELECT CURDATE() event_day,'hero_cta_click' event_key,0 target_id,'Jelajahi karya' target_label,'hero' section_key,UNIX_TIMESTAMP() created_at
 UNION ALL SELECT CURDATE(),'product_impression',1,'DEMO: Portal Ujian PaDay','etalase',UNIX_TIMESTAMP()
 UNION ALL SELECT CURDATE(),'product_quick_view',1,'DEMO: Portal Ujian PaDay','etalase',UNIX_TIMESTAMP()
 UNION ALL SELECT CURDATE(),'blog_open',0,'Matematika Bukan Sekadar Menghitung','blog',UNIX_TIMESTAMP()
 UNION ALL SELECT CURDATE(),'contact_click',0,'Kontak','kontak',UNIX_TIMESTAMP()
) x WHERE NOT EXISTS(SELECT 1 FROM home_events h WHERE h.event_day=x.event_day AND h.event_key=x.event_key AND h.target_label=x.target_label);

-- End of demo seed.
