<?php
// PADAY.ID — hybrid personal workspace + portfolio homepage. No sales content.
$css='assets/pixel/home.css';
$title='PADAY.ID — Ruang Karya, Belajar, dan Berkembang';
$desc='Ruang personal Dani Yayang Abdullah: guru Matematika, pembaca, penggemar teknologi, dan pesepeda.';
$interests=[
 ['math','∑','Matematika','Mengajar, merancang pembelajaran, dan mengeksplorasi ide-ide matematis.'],
 ['read','▤','Membaca','Menjelajahi buku, memperluas wawasan, dan menemukan sudut pandang baru.'],
 ['tech','⌘','Teknologi','Mengeksplorasi web, membangun aplikasi, dan mencoba hal digital.'],
 ['ride','↗','Bersepeda','Menjaga kesehatan, menikmati perjalanan, dan melihat dunia lebih luas.'],
];
$projects=[
 ['portal','Portal Ujian PaDay','Platform ujian online untuk kebutuhan asesmen pendidikan.','portfolio.php'],
 ['finance','FinTrack Paday','Aplikasi pencatatan keuangan pribadi yang sederhana dan praktis.','portfolio.php'],
 ['flow','PaDayFlow','Manajemen tugas, kebiasaan, dan aktivitas harian.','portfolio.php'],
];
?><!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($title)?></title><meta name="description" content="<?=e($desc)?>">
<link rel="canonical" href="<?=e(site_base())?>/"><meta property="og:type" content="website"><meta property="og:title" content="<?=e($title)?>"><meta property="og:description" content="<?=e($desc)?>">
<meta name="theme-color" content="#f4f5ef"><link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="<?=$css?>?v=<?=@filemtime(__DIR__.'/../'.$css)?>">
</head><body class="px-home">
<aside class="px-sidebar">
 <a class="px-side-brand" href="/" aria-label="PADAY.ID beranda"><span class="px-avatar">P<span>.</span></span><b>PADAY.ID</b><small>Ruang Karya & Catatan</small></a>
 <nav aria-label="Navigasi utama"><a class="active" href="#top"><span>⌂</span>Beranda</a><a href="#about"><span>◉</span>Tentang Saya</a><a href="#projects"><span>▦</span>Karya / Proyek</a><a href="blog.php"><span>▤</span>Catatan</a><a href="#interests"><span>↗</span>Minat & Aktivitas</a><a href="#contact"><span>✉</span>Kontak</a></nav>
 <div class="px-side-bottom"><span>PERSONAL SPACE</span><div class="px-social-mini">
 <?php foreach(['instagram'=>'IG','youtube'=>'YT'] as $key=>$label):$value=trim((string)($s[$key]??''));if($value!==''&&preg_match('~^https?://~i',$value)):?><a href="<?=e($value)?>" target="_blank" rel="noopener"><?=$label?></a><?php endif;endforeach;?>
 </div><small>© <?=date('Y')?> PADAY.ID</small></div>
 <div class="px-side-landscape" aria-hidden="true"><span></span><i></i><b></b></div>
</aside>
<div class="px-shell">
<header class="px-topbar"><a class="px-mobile-brand" href="/">P<span>.</span> PADAY.ID</a><span class="px-breadcrumb">PERSONAL WORKSPACE <i>/</i> BERANDA</span><a class="px-top-contact" href="#contact">Mari terhubung <span>↗</span></a></header>
<main id="top" class="px-main">
<section class="px-hero">
 <div class="px-hero-copy"><div class="px-overline"><span></span> SELAMAT DATANG DI PADAY.ID</div>
 <p class="px-hero-brand">PADAY<span>.</span>ID</p>
 <h1>Ruang karya,<br>belajar, dan<br><em>berkembang bersama.</em></h1>
 <p class="px-intro">Tempat saya mencatat ide, membangun proyek digital, berbagi pembelajaran Matematika, dan merekam perjalanan sederhana dalam hidup.</p>
 <div class="px-actions"><a class="px-button" href="portfolio.php">↗ &nbsp; Jelajahi karya</a><a class="px-secondary" href="blog.php">▤ &nbsp; Baca catatan</a></div>
 <div class="px-hero-tags"><span>GURU MATEMATIKA</span><span>PEMBELAJAR</span><span>TECH ENTHUSIAST</span></div>
 </div>
 <div class="px-hero-art"><div class="px-art-label"><span>MY CREATIVE CORNER</span><span>01 — 04</span></div><div class="px-art-scene"><?php readfile(__DIR__.'/pixel_room.svg'); ?><div class="px-art-note">MAKE<br>THINGS<br>MATTER<span>✳</span></div></div><div class="px-art-caption"><span>IDEAS · LEARNING · EVERYDAY LIFE</span><span>✳</span></div></div>
 <aside class="px-profile-card"><div class="px-profile-avatar">P<span>.</span></div><b>Dani Yayang Abdullah</b><span class="px-role">Guru Matematika</span><div class="px-profile-rule"></div><small>PERSONAL INTERESTS</small><p>Matematika · Literasi<br>Teknologi · Bersepeda</p><a href="#about">Tentang saya ↗</a></aside>
</section>
<section class="px-interest-strip" id="interests"><div class="px-strip-title"><span>01 /</span><b>Minat & aktivitas</b></div>
<?php foreach($interests as $item):?><article class="px-strip-item px-<?=$item[0]?>"><span class="px-strip-icon"><?=e($item[1])?></span><div><b><?=e($item[2])?></b><small><?=e($item[3])?></small></div></article><?php endforeach;?>
</section>
<section class="px-work-area">
 <div class="px-about-panel" id="about"><div class="px-section-label">02 / PROFIL SINGKAT</div><h2>Belajar hal baru,<br><em>membagikan manfaat.</em></h2><p>Saya seorang guru Matematika yang menikmati proses belajar, membaca, dan membuat sesuatu. Melalui PADAY.ID, saya mengumpulkan catatan, karya digital, serta hal-hal yang saya pelajari dan kerjakan.</p><a class="px-outline-link" href="about.php">Kenali lebih dekat <span>→</span></a><div class="px-about-stamp">CURIOUS<br>BY NATURE</div></div>
 <div class="px-project-panel" id="projects"><div class="px-project-heading"><div><div class="px-section-label">03 / SELECTED WORKS</div><h2>Karya & proyek</h2></div><a href="portfolio.php">Lihat semua <span>↗</span></a></div>
 <div class="px-project-grid"><?php foreach($projects as $project):?><a class="px-project-card px-project-<?=e($project[0])?>" href="<?=e($project[3])?>"><div class="px-project-art"><span class="px-window-dots"><i></i><i></i><i></i></span><span class="px-project-symbol"><?= $project[0]==='portal'?'▣':($project[0]==='finance'?'▥':'▦') ?></span><span class="px-project-art-label"><?= $project[0]==='portal'?'ASSESSMENT':($project[0]==='finance'?'PERSONAL FINANCE':'DAILY PRODUCTIVITY') ?></span></div><div class="px-project-info"><b><?=e($project[1])?></b><p><?=e($project[2])?></p><span>Jelajahi proyek ↗</span></div></a><?php endforeach;?></div>
 </div>
</section>
<section class="px-quote"><div class="px-quote-art"><?php readfile(__DIR__.'/pixel_room.svg'); ?></div><div><span class="px-section-label">A PERSONAL REMINDER</span><p>Belajar, berkarya,<br>berbagi, dan <em>terus bertumbuh.</em></p></div></section>
<section class="px-contact" id="contact"><div><div class="px-section-label">04 / LET'S CONNECT</div><h2>Punya ide atau<br>ingin <em>berdiskusi?</em></h2><p>Terbuka untuk berbagi cerita seputar pendidikan, Matematika, teknologi, buku, dan perjalanan.</p></div><div class="px-contact-links">
<?php if($wa!==''):?><a href="https://wa.me/<?=e($wa)?>" target="_blank" rel="noopener">WhatsApp <span>↗</span></a><?php endif;?>
<?php foreach(['email'=>'Email','instagram'=>'Instagram','youtube'=>'YouTube'] as $key=>$label):$value=trim((string)($s[$key]??''));$href=$key==='email'?'mailto:'.$value:$value;if($value===''||!preg_match('~^(https?://|mailto:)~i',$href))continue;?><a href="<?=e($href)?>" target="_blank" rel="noopener"><?=$label?> <span>↗</span></a><?php endforeach;?>
</div></section>
</main>
<footer class="px-footer"><a href="/" class="px-mobile-brand">P<span>.</span> PADAY.ID</a><span>RUANG KARYA & CATATAN · © <?=date('Y')?> PADAY.ID</span><a href="#top">Kembali ke atas ↑</a></footer>
</div>
<nav class="px-mobile-nav" aria-label="Navigasi cepat"><a class="active" href="#top"><span>⌂</span>Beranda</a><a href="#about"><span>◉</span>Profil</a><a href="#projects"><span>▦</span>Karya</a><a href="blog.php"><span>▤</span>Catatan</a><a href="#contact"><span>✉</span>Kontak</a></nav>
</body></html>