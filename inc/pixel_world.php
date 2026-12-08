<?php
// PADAY.ID — Interactive Pixel World homepage prototype.
$title = 'PADAY.ID — Pixel World';
$desc = 'Jelajahi dunia personal PADAY: pendidikan, literasi, teknologi, dan bersepeda.';
// Read-only content feeds from the existing CMS tables; no schema changes.
$pwPosts = [];
$pwProjects = [];
try {
 $pwPosts = $pdo->query("SELECT title,slug,excerpt,created_at,image FROM posts WHERE published=1 AND deleted_at IS NULL ORDER BY created_at DESC,id DESC LIMIT 4")->fetchAll();
} catch (Throwable $e) { error_log('Pixel World posts: '.$e->getMessage()); }
try {
 $pwProjects = $pdo->query("SELECT title,url,image FROM links ORDER BY sort,id LIMIT 4")->fetchAll();
} catch (Throwable $e) { error_log('Pixel World projects: '.$e->getMessage()); }
$rooms = [
 ['id'=>'room','name'=>'Pixel Room','sub'=>'Personal Space','x'=>0,'y'=>0,'href'=>'#profile','detail'=>'Ruang utama untuk mengenal PADAY.'],
 ['id'=>'library','name'=>'Pixel Library','sub'=>'Reading Space','x'=>1,'y'=>0,'href'=>'#pw-library-content','detail'=>'Tulisan, catatan, dan bacaan.'],
 ['id'=>'classroom','name'=>'Pixel Classroom','sub'=>'Education Space','x'=>2,'y'=>0,'href'=>'classroom.php','detail'=>'Matematika dan dunia pendidikan.'],
 ['id'=>'lab','name'=>'Pixel Laboratory','sub'=>'Technology Space','x'=>3,'y'=>0,'href'=>'#pw-lab-content','detail'=>'Eksperimen teknologi dan proyek digital.'],
 ['id'=>'garage','name'=>'Pixel Garage','sub'=>'Cycling Space','x'=>4,'y'=>0,'href'=>'garage.php','detail'=>'Sepeda, perjalanan, dan hobi.' ],
];
?><!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title><?=e($title)?></title><meta name="description" content="<?=e($desc)?>">
<link rel="canonical" href="<?=e(site_base())?>/"><meta property="og:type" content="website"><meta property="og:title" content="<?=e($title)?>"><meta property="og:description" content="<?=e($desc)?>">
<meta name="theme-color" content="#202b45"><link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="assets/pixel/world.css?v=8">
</head><body class="pw-body">
<header class="pw-top"><a class="pw-brand" href="/" aria-label="PADAY.ID">P<span>.</span> PADAY.ID</a><div class="pw-location"><span class="pw-live"></span> PERSONAL DIGITAL WORLD <b>/</b> <span id="pw-current-room">PIXEL ROOM</span></div><div class="pw-top-actions"><a href="blog.php">CATATAN</a><a href="portfolio.php">PORTOFOLIO</a><a href="#contact">KONTAK</a></div></header>
<main class="pw-layout">
<section class="pw-game-wrap" aria-label="Dunia interaktif PADAY">
 <div class="pw-game-head"><div><span class="pw-eyebrow">WELCOME TO MY WORLD</span><h1>Explore <em>PADAY.</em></h1></div><div class="pw-controls-hint"><span>W A S D</span> / <span>↑ ↓ ← →</span> MOVE <i>·</i> <span>E</span> INTERACT</div></div>
 <div class="pw-stage" id="pw-stage"><canvas id="pw-world" width="960" height="600" aria-label="Dunia pixel PADAY. Gunakan tombol panah atau WASD untuk bergerak.">Dunia interaktif PADAY. Gunakan direktori ruangan di bawah untuk membuka konten.</canvas>
  <div class="pw-stage-label"><span>AREA 01</span><b id="pw-stage-name">PIXEL ROOM</b><span id="pw-coordinate">X: 08 / Y: 08</span></div>
  <noscript><p class="pw-noscript">JavaScript tidak aktif. Gunakan direktori ruangan di bawah atau tautan menu untuk membuka konten PADAY.</p></noscript>
  <div class="pw-toast" id="pw-toast" aria-live="polite">Jelajahi ruangan. Dekati pintu di bagian bawah untuk berpindah.</div>
  <div class="pw-mobile-controls" aria-label="Kontrol karakter"><div class="pw-pad"><button data-dir="up" aria-label="Atas">▲</button><div><button data-dir="left" aria-label="Kiri">◀</button><button data-dir="down" aria-label="Bawah">▼</button><button data-dir="right" aria-label="Kanan">▶</button></div></div><button class="pw-interact" id="pw-interact">INTERACT</button></div>
 </div>
 <div class="pw-room-nav" id="pw-room-nav"><?php foreach($rooms as $r):?><button type="button" data-room="<?=e($r['id'])?>" class="<?=$r['id']==='room'?'active':''?>"><span><?=e($r['name'])?></span><small><?=e($r['sub'])?></small></button><?php endforeach;?></div>
 <p class="pw-hint">Dekati objek atau pintu, lalu tekan <kbd>E</kbd> atau tombol INTERACT. Anda juga bisa memilih ruangan dari daftar di bawah area.</p>
</section>
<aside class="pw-info">
 <div class="pw-card pw-profile" id="profile"><div class="pw-avatar" aria-hidden="true">P<span>.</span></div><span class="pw-eyebrow">THE PERSON BEHIND PADAY</span><h2>Dani Yayang Abdullah</h2><p>Guru Matematika · Pembaca · Penggemar teknologi · Pesepeda</p><div class="pw-rule"></div><p class="pw-muted">Ruang personal untuk belajar, berkarya, mencoba hal baru, dan membagikan prosesnya.</p></div>
 <div class="pw-card"><span class="pw-eyebrow">ROOM DIRECTORY</span><div class="pw-directory"><?php foreach($rooms as $r):?><a href="<?=e($r['href'])?>" data-room-link="<?=e($r['id'])?>"><span><?=e($r['name'])?></span><b>↗</b><small><?=e($r['detail'])?></small></a><?php endforeach;?></div></div>
 <div class="pw-card pw-feed" id="classroom"><span class="pw-eyebrow">PIXEL CLASSROOM / EDUCATION</span><h3>Matematika &amp; pembelajaran</h3><p class="pw-feed-empty">Ruang untuk gagasan pembelajaran, latihan matematika, media ajar, dan catatan kegiatan pendidikan.</p><a class="pw-feed-all" href="blog.php">Jelajahi catatan pendidikan ↗</a></div>
 <div class="pw-card pw-feed" id="garage"><span class="pw-eyebrow">PIXEL GARAGE / CYCLING</span><h3>Bersepeda &amp; eksplorasi</h3><p class="pw-feed-empty">Catatan perjalanan, pengalaman bersepeda, perawatan, dan eksplorasi perlengkapan.</p><a class="pw-feed-all" href="blog.php">Jelajahi catatan terkait ↗</a></div>
 <div class="pw-card pw-feed" id="pw-library-content"><span class="pw-eyebrow">PIXEL LIBRARY / LATEST NOTES</span><h3>Catatan terbaru</h3>
 <?php if($pwPosts): foreach($pwPosts as $post): ?><a class="pw-feed-item" href="tulisan.php?s=<?=rawurlencode((string)$post['slug'])?>"><span><?=e($post['title'])?></span><small><?=e(trim((string)$post['excerpt']) ?: date('j M Y',(int)$post['created_at']))?></small></a><?php endforeach; ?>
 <?php else: ?><p class="pw-feed-empty">Belum ada tulisan yang dipublikasikan.</p><?php endif; ?>
 <a class="pw-feed-all" href="blog.php">Buka semua catatan ↗</a></div>
 <div class="pw-card pw-feed" id="pw-lab-content"><span class="pw-eyebrow">PIXEL LAB / SELECTED WORKS</span><h3>Proyek digital</h3>
 <?php if($pwProjects): foreach($pwProjects as $project): ?><a class="pw-feed-item" href="<?=e((string)$project['url'])?>" target="_blank" rel="noopener noreferrer"><span><?=e($project['title'])?></span><small><?=e((string)(parse_url((string)$project['url'],PHP_URL_HOST) ?: 'Buka proyek'))?></small></a><?php endforeach; ?>
 <?php else: ?><p class="pw-feed-empty">Portofolio belum ditambahkan melalui admin.</p><?php endif; ?>
 <a class="pw-feed-all" href="portfolio.php">Buka semua portofolio ↗</a></div>
 <div class="pw-card pw-links" id="contact"><span class="pw-eyebrow">QUICK ACCESS</span><a href="blog.php">Baca catatan <b>↗</b></a><a href="portfolio.php">Lihat proyek <b>↗</b></a><a href="katalog.php">Produk digital <b>↗</b></a></div>
</aside>
</main>
<footer class="pw-footer"><span>PADAY.ID · PERSONAL DIGITAL HUB</span><span>© <?=date('Y')?> · BUILT TO EXPLORE</span></footer>
<div class="pw-modal" id="pw-modal" hidden><div class="pw-modal-backdrop" data-close></div><section class="pw-modal-box" role="dialog" aria-modal="true" aria-labelledby="pw-modal-title"><button class="pw-modal-close" id="pw-modal-close" data-close aria-label="Tutup">×</button><span class="pw-eyebrow" id="pw-modal-kicker">INTERACTION</span><h2 id="pw-modal-title">Objek</h2><p id="pw-modal-copy"></p><a id="pw-modal-link" href="#">Buka konten ↗</a></section></div>
<script src="assets/pixel/world.js?v=8" defer></script>
</body></html>