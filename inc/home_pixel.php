<?php
// PADAY.ID — personal homepage, no sales or product promotion.
$css = 'assets/pixel/home.css';
$title = 'PADAY.ID — Personal Space';
$desc = 'Ruang personal tentang pendidikan, membaca, teknologi, dan bersepeda.';
$interests = [
 ['01','Matematika','Mengajar dan menemukan cara sederhana untuk menjelaskan hal yang rumit.','∑','math'],
 ['02','Membaca','Mencari sudut pandang baru melalui buku, catatan, dan cerita.','▤','read'],
 ['03','Teknologi','Mengeksplorasi web, perangkat lunak, dan ide yang bisa diwujudkan.','⌘','tech'],
 ['04','Bersepeda','Menikmati perjalanan, menjaga ritme, dan memberi ruang untuk berpikir.','↗','ride'],
];
?><!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($title)?></title><meta name="description" content="<?=e($desc)?>">
<link rel="canonical" href="<?=e(site_base())?>/"><meta property="og:type" content="website"><meta property="og:title" content="<?=e($title)?>"><meta property="og:description" content="<?=e($desc)?>">
<meta name="theme-color" content="#f6f7f3"><link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="<?=$css?>?v=<?=@filemtime(__DIR__.'/../'.$css)?>">
</head><body>
<header class="px-header"><a class="px-brand" href="/" aria-label="PADAY.ID"><span class="px-brand-mark">P</span><span>PADAY<span class="px-slash">.</span>ID</span></a>
<nav aria-label="Navigasi utama"><a href="#about">Tentang</a><a href="#interests">Minat</a><a href="portfolio.php">Karya</a><a href="blog.php">Catatan</a><a class="px-nav-cta" href="#contact">Hubungi saya <span>↗</span></a></nav></header>
<main class="px-main" id="top">
<section class="px-hero">
 <div class="px-hero-copy"><p class="px-kicker"><span></span> GURU · PEMBACA · TECH ENTHUSIAST · RIDER</p>
 <h1>Ruang untuk<br><em>belajar,</em> berkarya<br>dan bertumbuh.</h1>
 <p class="px-intro">Saya guru Matematika yang senang membaca, mengeksplorasi teknologi, dan sesekali mencari perspektif baru lewat perjalanan bersepeda.</p>
 <div class="px-actions"><a class="px-button" href="#about">Kenali saya <span>↓</span></a><a class="px-secondary" href="portfolio.php">Lihat karya <span>↗</span></a></div>
 <div class="px-hero-meta"><span><i></i> BASED IN INDONESIA</span><span>PERSONAL WEBSITE / 2026</span></div></div>
 <div class="px-visual"><div class="px-visual-top"><span>MY LITTLE CORNER</span><span>NO. 001</span></div><div class="px-room"><?php readfile(__DIR__.'/pixel_room.svg'); ?><span class="px-room-sticker">STAY<br>CURIOUS<span>✳</span></span></div><div class="px-visual-bottom"><span>IDEAS LIVE HERE</span><span>✳ &nbsp; READ · MAKE · RIDE</span></div></div>
</section>
<section class="px-about" id="about"><div class="px-label"><span>01</span> / TENTANG SAYA</div><div class="px-about-copy"><h2>Selalu ada hal baru<br>untuk <em>dipelajari.</em></h2><p>Saya menikmati proses memahami sesuatu, membagikan pengetahuan, dan mencoba hal baru. Di sekolah, saya bertemu banyak pertanyaan. Di luar kelas, saya menemukannya lewat buku, teknologi, dan jalan yang saya lalui.</p></div><div class="px-about-mark">P<span>.</span></div></section>
<section class="px-interests" id="interests"><div class="px-section-head"><div><div class="px-label"><span>02</span> / DI LUAR RUTINITAS</div><h2>Hal yang membuat<br><em>saya terus penasaran.</em></h2></div><p>Empat hal yang sering mengisi waktu dan pikiran.</p></div><div class="px-interest-grid">
<?php foreach($interests as $item):?><article class="px-interest px-<?=e($item[4])?>"><div class="px-interest-head"><span><?=$item[0]?> / INTEREST</span><b><?=e($item[3])?></b></div><h3><?=e($item[1])?></h3><p><?=e($item[2])?></p><span class="px-interest-arrow">↗</span></article><?php endforeach;?>
</div></section>
<section class="px-quote"><span class="px-quote-symbol">“</span><p>Pelan bukan berarti berhenti. <em>Terus bergerak, tetap ingin tahu.</em></p><span class="px-quote-caption">A NOTE TO MYSELF</span></section>
<section class="px-explore"><div class="px-label"><span>03</span> / JELAJAHI</div><a href="portfolio.php"><span class="px-explore-no">01</span><span><b>Karya & eksperimen</b><small>Proyek digital, ide, dan hal yang sedang saya bangun.</small></span><i>↗</i></a><a href="blog.php"><span class="px-explore-no">02</span><span><b>Catatan & bacaan</b><small>Pikiran, pembelajaran, dan cerita yang ingin dibagikan.</small></span><i>↗</i></a></section>
<section class="px-contact" id="contact"><div><div class="px-label"><span>04</span> / TERHUBUNG</div><h2>Obrolan baik<br>selalu <em>dimulai.</em></h2><p>Terbuka untuk berbagi ide tentang pendidikan, matematika, teknologi, buku, atau sepeda.</p></div><div class="px-contact-links">
<?php if($wa!==''):?><a href="https://wa.me/<?=e($wa)?>" target="_blank" rel="noopener">WhatsApp <span>↗</span></a><?php endif;?>
<?php foreach(['email'=>'Email','instagram'=>'Instagram','youtube'=>'YouTube'] as $key=>$label):$value=trim((string)($s[$key]??''));$href=$key==='email'?'mailto:'.$value:$value;if($value===''||!preg_match('~^(https?://|mailto:)~i',$href))continue;?><a href="<?=e($href)?>" target="_blank" rel="noopener"><?=$label?> <span>↗</span></a><?php endforeach;?>
</div></section></main>
<footer class="px-footer"><a class="px-brand" href="/"><span class="px-brand-mark">P</span><span>PADAY<span class="px-slash">.</span>ID</span></a><span>PERSONAL SPACE · © <?=date('Y')?> PADAY.ID</span><a href="#top">Kembali ke atas ↑</a></footer></body></html>