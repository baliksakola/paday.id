<?php
// PADAY.ID — Interactive Pixel World homepage prototype.
$title = 'PADAY.ID — Pixel World';
$desc = 'Jelajahi dunia personal PADAY: pendidikan, literasi, teknologi, dan bersepeda.';
$rooms = [
 ['id'=>'room','name'=>'Pixel Room','sub'=>'Personal Space','x'=>0,'y'=>0,'href'=>'#profile','detail'=>'Ruang utama untuk mengenal PADAY.'],
 ['id'=>'library','name'=>'Pixel Library','sub'=>'Reading Space','x'=>1,'y'=>0,'href'=>'blog.php','detail'=>'Tulisan, catatan, dan bacaan.'],
 ['id'=>'classroom','name'=>'Pixel Classroom','sub'=>'Education Space','x'=>2,'y'=>0,'href'=>'#classroom','detail'=>'Matematika dan dunia pendidikan.'],
 ['id'=>'lab','name'=>'Pixel Laboratory','sub'=>'Technology Space','x'=>3,'y'=>0,'href'=>'portfolio.php','detail'=>'Eksperimen teknologi dan proyek digital.'],
 ['id'=>'garage','name'=>'Pixel Garage','sub'=>'Cycling Space','x'=>4,'y'=>0,'href'=>'#garage','detail'=>'Sepeda, perjalanan, dan hobi.' ],
];
?><!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title><?=e($title)?></title><meta name="description" content="<?=e($desc)?>">
<link rel="canonical" href="<?=e(site_base())?>/"><meta property="og:type" content="website"><meta property="og:title" content="<?=e($title)?>"><meta property="og:description" content="<?=e($desc)?>">
<meta name="theme-color" content="#202b45"><link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="assets/pixel/world.css?v=4">
</head><body class="pw-body">
<header class="pw-top"><a class="pw-brand" href="/" aria-label="PADAY.ID">P<span>.</span> PADAY.ID</a><div class="pw-location"><span class="pw-live"></span> PERSONAL DIGITAL WORLD <b>/</b> <span id="pw-current-room">PIXEL ROOM</span></div><div class="pw-top-actions"><a href="blog.php">CATATAN</a><a href="portfolio.php">PORTOFOLIO</a><a href="#contact">KONTAK</a></div></header>
<main class="pw-layout">
<section class="pw-game-wrap" aria-label="Dunia interaktif PADAY">
 <div class="pw-game-head"><div><span class="pw-eyebrow">WELCOME TO MY WORLD</span><h1>Explore <em>PADAY.</em></h1></div><div class="pw-controls-hint"><span>W A S D</span> / <span>↑ ↓ ← →</span> MOVE <i>·</i> <span>E</span> INTERACT</div></div>
 <div class="pw-stage" id="pw-stage"><canvas id="pw-world" width="960" height="600" aria-label="Dunia pixel PADAY. Gunakan tombol panah atau WASD untuk bergerak."></canvas>
  <div class="pw-stage-label"><span>AREA 01</span><b id="pw-stage-name">PIXEL ROOM</b><span id="pw-coordinate">X: 08 / Y: 08</span></div>
  <div class="pw-toast" id="pw-toast" aria-live="polite">Jelajahi ruangan. Dekati pintu di bagian bawah untuk berpindah.</div>
  <div class="pw-mobile-controls" aria-label="Kontrol karakter"><div class="pw-pad"><button data-dir="up" aria-label="Atas">▲</button><div><button data-dir="left" aria-label="Kiri">◀</button><button data-dir="down" aria-label="Bawah">▼</button><button data-dir="right" aria-label="Kanan">▶</button></div></div><button class="pw-interact" id="pw-interact">INTERACT</button></div>
 </div>
 <div class="pw-room-nav" id="pw-room-nav"><?php foreach($rooms as $r):?><button type="button" data-room="<?=e($r['id'])?>" class="<?=$r['id']==='room'?'active':''?>"><span><?=e($r['name'])?></span><small><?=e($r['sub'])?></small></button><?php endforeach;?></div>
 <p class="pw-hint">Dekati objek atau pintu, lalu tekan <kbd>E</kbd> atau tombol INTERACT. Anda juga bisa memilih ruangan dari daftar di bawah area.</p>
</section>
<aside class="pw-info">
 <div class="pw-card pw-profile" id="profile"><div class="pw-avatar" aria-hidden="true">P<span>.</span></div><span class="pw-eyebrow">THE PERSON BEHIND PADAY</span><h2>Dani Yayang Abdullah</h2><p>Guru Matematika · Pembaca · Penggemar teknologi · Pesepeda</p><div class="pw-rule"></div><p class="pw-muted">Ruang personal untuk belajar, berkarya, mencoba hal baru, dan membagikan prosesnya.</p></div>
 <div class="pw-card"><span class="pw-eyebrow">ROOM DIRECTORY</span><div class="pw-directory"><?php foreach($rooms as $r):?><a href="<?=e($r['href'])?>" data-room-link="<?=e($r['id'])?>"><span><?=e($r['name'])?></span><b>↗</b><small><?=e($r['detail'])?></small></a><?php endforeach;?></div></div>
 <div class="pw-card pw-links" id="contact"><span class="pw-eyebrow">QUICK ACCESS</span><a href="blog.php">Baca catatan <b>↗</b></a><a href="portfolio.php">Lihat proyek <b>↗</b></a><a href="katalog.php">Produk digital <b>↗</b></a></div>
</aside>
</main>
<footer class="pw-footer"><span>PADAY.ID · PERSONAL DIGITAL HUB</span><span>© <?=date('Y')?> · BUILT TO EXPLORE</span></footer>
<div class="pw-modal" id="pw-modal" hidden><div class="pw-modal-backdrop" data-close></div><section class="pw-modal-box" role="dialog" aria-modal="true" aria-labelledby="pw-modal-title"><button class="pw-modal-close" id="pw-modal-close" data-close aria-label="Tutup">×</button><span class="pw-eyebrow" id="pw-modal-kicker">INTERACTION</span><h2 id="pw-modal-title">Objek</h2><p id="pw-modal-copy"></p><a id="pw-modal-link" href="#">Buka konten ↗</a></section></div>
<script src="assets/pixel/world.js?v=4" defer></script>
</body></html>