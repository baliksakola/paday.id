<?php
// Beranda personal PADAY.ID — tanpa katalog atau elemen penjualan.
$css = 'assets/pixel/home.css';
$js = 'assets/pixel/home.js';
$title = 'PADAY.ID — Ruang Personal';
$desc = 'Ruang personal seorang guru Matematika yang menyukai membaca, teknologi, dan bersepeda.';
$hobbies = [
 ['math','∑','Matematika','Mengajar, membongkar pola, dan menemukan cara sederhana untuk menjelaskan hal yang rumit.','math'],
 ['read','▤','Membaca','Mengumpulkan sudut pandang baru dari buku, catatan, dan percakapan.','read'],
 ['tech','⌘','Teknologi','Mengeksplorasi web, perangkat lunak, dan ide yang bisa diwujudkan menjadi sesuatu.','tech'],
 ['ride','↗','Bersepeda','Menjaga ritme, menikmati jalan, dan memberi ruang untuk berpikir.','ride'],
];
?><!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title) ?></title><meta name="description" content="<?= e($desc) ?>">
<link rel="canonical" href="<?= e(site_base()) ?>/">
<meta property="og:type" content="website"><meta property="og:title" content="<?= e($title) ?>"><meta property="og:description" content="<?= e($desc) ?>">
<meta name="theme-color" content="#11131b"><link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="<?= $css ?>?v=<?= @filemtime(__DIR__ . '/../' . $css) ?>">
</head>
<body>
<header class="px-top"><a class="px-brand" href="/" aria-label="PADAY.ID beranda"><span class="px-mark">P.</span><span>PADAY<span class="px-dot">/</span>ID</span></a>
<nav aria-label="Navigasi utama"><a href="#profil">Profil</a><a href="#minat">Minat</a><a href="portfolio.php">Karya</a><a href="blog.php">Catatan</a><a class="px-nav-contact" href="#kontak">Sapa saya <span>↗</span></a></nav></header>
<main>
<section class="px-hero" id="top">
 <div class="px-hero-copy"><p class="px-eyebrow"><i></i> PERSONAL SPACE / EST. 2024</p>
 <h1>Berpikir.<br><em>Mencipta.</em><br>Terus bergerak.</h1>
 <p class="px-intro">Saya seorang guru Matematika yang tertarik pada ide, teknologi, cerita, dan perjalanan sederhana di atas sepeda.</p>
 <div class="px-hero-actions"><a class="px-button" href="#profil">Kenali saya <span>↓</span></a><a class="px-text-link" href="portfolio.php">Jelajahi karya ↗</a></div>
 <div class="px-index"><span>01 — 04</span><span>TEACHER · READER · MAKER · RIDER</span></div></div>
 <div class="px-scene-wrap"><div class="px-scene-label">FIG. 01 / MY LITTLE UNIVERSE</div><div class="px-scene"><?php readfile(__DIR__ . '/pixel_room.svg'); ?><span class="px-scene-orbit orbit-a"></span><span class="px-scene-orbit orbit-b"></span><span class="px-scene-caption">a room for curious minds<span>✳</span></span></div><div class="px-scene-foot"><span>PIXEL ROOM / 001</span><span>MADE OF SMALL THINGS</span></div></div>
</section>
<section class="px-manifesto" id="profil"><div class="px-section-tag">01 / SEDIKIT TENTANG SAYA</div><div class="px-manifesto-body"><h2>Rasa ingin tahu adalah <em>mesin penggerak.</em></h2><p>Saya menikmati proses belajar dan membuat sesuatu. Di ruang kelas, saya bertemu logika. Di luar kelas, saya menemukan inspirasi dari buku, teknologi, dan perjalanan. PADAY.ID adalah tempat semua hal itu bertemu.</p></div><div class="px-side-note">LESS NOISE.<br>MORE MEANING.</div></section>
<section class="px-interests" id="minat"><div class="px-section-head"><div><div class="px-section-tag">02 / HAL YANG SAYA SUKAI</div><h2>Empat sisi, <em>satu perjalanan.</em></h2></div><span class="px-count">[ 04 ITEMS ]</span></div><div class="px-interest-grid">
<?php foreach($hobbies as $i=>$h): ?><article class="px-interest px-<?=e($h[4])?>"><div class="px-interest-top"><span>0<?= $i+1 ?> / INTEREST</span><span class="px-interest-symbol"><?=e($h[1])?></span></div><h3><?=e($h[2])?></h3><p><?=e($h[3])?></p><span class="px-interest-line"></span></article><?php endforeach; ?>
</div></section>
<section class="px-note"><span class="px-note-symbol">“</span><p>Tidak harus selalu cepat. Yang penting tetap <em>bergerak dan bertumbuh.</em></p><span class="px-note-credit">A PERSONAL REMINDER / EVERYDAY</span></section>
<section class="px-links"><div class="px-section-tag">03 / JELAJAHI LEBIH JAUH</div><a href="portfolio.php"><span class="px-link-no">01</span><span><b>Karya & eksperimen</b><small>Proyek, ide, dan hal yang sedang dibangun.</small></span><i>↗</i></a><a href="blog.php"><span class="px-link-no">02</span><span><b>Catatan & bacaan</b><small>Pikiran, pembelajaran, dan cerita.</small></span><i>↗</i></a></section>
<section class="px-contact" id="kontak"><div class="px-contact-copy"><div class="px-section-tag">04 / OPEN TO GOOD CONVERSATIONS</div><h2>Punya cerita atau ide?<br><em>Mari terhubung.</em></h2><p>Untuk obrolan tentang pendidikan, matematika, teknologi, buku, atau rute bersepeda.</p></div><div class="px-contact-links">
<?php if($wa!==''): ?><a href="https://wa.me/<?=e($wa)?>" target="_blank" rel="noopener">WhatsApp <span>↗</span></a><?php endif; ?>
<?php foreach(['email'=>'Email','instagram'=>'Instagram','youtube'=>'YouTube'] as $key=>$label): $value=trim((string)($s[$key]??''));$href=$key==='email'?'mailto:'.$value:$value;if($value===''||!preg_match('~^(https?://|mailto:)~i',$href))continue; ?><a href="<?=e($href)?>" target="_blank" rel="noopener"><?=$label?> <span>↗</span></a><?php endforeach; ?>
</div></section>
</main><footer class="px-footer"><a class="px-brand" href="/"><span class="px-mark">P.</span><span>PADAY<span class="px-dot">/</span>ID</span></a><span>BUILT WITH CURIOSITY · © <?=date('Y')?> PADAY.ID</span><a href="#top">Kembali ke atas ↑</a></footer>
<script src="<?= $js ?>?v=<?= @filemtime(__DIR__ . '/../' . $js) ?>" defer></script></body></html>