<?php
require __DIR__ . '/app/bootstrap.php';
track_page_view('/');
$name = setting('profile_name', 'Dayang');
$bio = setting('profile_bio', 'Guru matematika yang senang membangun website, mencoba teknologi, bersepeda, dan menyalurkan kreativitas lewat musik.');
$tagline = setting('profile_tagline', 'Guru Matematika • Web Developer • Cyclist • HipHop Listener');
$photo = setting('photo', '');
$showProjects = setting('show_projects', '1') === '1';
$showWriting = setting('show_writing', '1') === '1';
$showTimeline = setting('show_timeline', '1') === '1';
$showPortal = setting('show_portal', '1') === '1';
$showMusic = setting('show_music', '1') === '1';
$projects = $showProjects ? db()->query("SELECT * FROM projects WHERE status='published' ORDER BY sort_order,created_at DESC LIMIT 3")->fetchAll() : [];
$posts = $showWriting ? db()->query("SELECT * FROM posts WHERE status='published' ORDER BY published_at DESC,id DESC LIMIT 4")->fetchAll() : [];
$projectCount = (int)db()->query("SELECT COUNT(*) FROM projects WHERE status='published'")->fetchColumn();
$postCount = (int)db()->query("SELECT COUNT(*) FROM posts WHERE status='published'")->fetchColumn();
$timeline = json_decode(setting('timeline_items', '[]'), true);
$timelineCount = is_array($timeline) ? count($timeline) : 0;
$musicUrl = setting('music_url', '');
$musicOk = filter_var($musicUrl, FILTER_VALIDATE_URL) && in_array(parse_url($musicUrl, PHP_URL_SCHEME), ['http','https'], true);
?><!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#f7f5ef">
<meta name="description" content="<?=e(excerpt($bio,155))?>">
<meta property="og:title" content="<?=e(setting('site_title','PADAY.ID — Think. Ride. Create.'))?>">
<meta property="og:description" content="<?=e(excerpt($bio,155))?>">
<title><?=e(setting('site_title','PADAY.ID — Think. Ride. Create.'))?></title>
<?=theme_head()?>
<link rel="stylesheet" href="<?=url('assets/flat.css')?>">
</head>
<body id="top">
<header class="flat-top">
 <div class="flat-wrap flat-nav">
  <a class="flat-brand" href="<?=url()?>">PADAY<span>.ID</span><small>THINK · RIDE · CREATE</small></a>
  <nav class="flat-links" id="flatLinks" aria-label="Navigasi utama">
   <a class="active" href="<?=url()?>">Beranda</a>
   <a href="<?=url('hub.php?s=tentang')?>">Tentang</a>
   <?php if($showProjects): ?><a href="<?=url('hub.php?s=karya')?>">Karya</a><?php endif ?>
   <?php if($showWriting): ?><a href="<?=url('hub.php?s=tulisan')?>">Tulisan</a><?php endif ?>
   <?php if($showTimeline): ?><a href="<?=url('hub.php?s=perjalanan')?>">Perjalanan</a><?php endif ?>
   <?php if($showPortal): ?><a href="<?=url('hub.php?s=portal')?>">Portal</a><?php endif ?>
   <a href="<?=url('contact.php')?>">Kontak</a>
  </nav>
  <div class="flat-tools"><?=site_tools()?></div>
  <button class="flat-menu" id="flatMenu" type="button" aria-label="Buka navigasi" aria-expanded="false">☰</button>
 </div>
</header>
<main>
 <section class="flat-wrap flat-hero">
  <div class="flat-hero-copy">
   <span class="flat-kicker">PADAY.ID / PEDAL-POWERED PERSONAL JOURNAL</span>
   <h1>Hidup di antara<br><em>pedal</em> dan pixel.</h1>
   <p class="flat-lead"><?=e(setting('home_hero_support', 'Guru matematika di hari kerja. Perakit ide digital kapan saja. Penjelajah jalanan setiap ada kesempatan.'))?></p>
   <div class="flat-identity-line"><span>TEACH THE MIND</span><span>BUILD THE WEB</span><span>RIDE THE ROAD</span></div>
   <div class="flat-actions">
    <a class="flat-btn" href="<?=url('hub.php?s=karya')?>">Jelajahi karya <span>↗</span></a>
    <a class="flat-btn secondary" href="<?=url('hub.php?s=tentang')?>">Kenali saya</a>
   </div>
  </div>
  <div class="flat-hero-art flat-hero-bike-art" aria-label="Sepeda hybrid Element FRC 50 CRZ">
   <span class="flat-hero-index">RIDE LOG / 001 — MY DAILY ESCAPE</span>
   <div class="hero-road-grid" aria-hidden="true"></div>
   <div class="hero-route-line" aria-hidden="true"></div>
   <div class="hero-bike-number">01<span> / TWO WHEELS</span></div>
   <svg class="hero-bike-drawing" viewBox="0 0 760 410" role="img" aria-label="Ilustrasi sepeda hybrid">
    <defs><linearGradient id="bikeFrame" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#f5a16b"/><stop offset="1" stop-color="#e45e36"/></linearGradient></defs>
    <g fill="none" stroke="#193b35" stroke-width="8" opacity=".82"><circle cx="155" cy="280" r="112"/><circle cx="615" cy="280" r="112"/></g>
    <g fill="none" stroke="#8eaa98" stroke-width="2" opacity=".8"><circle cx="155" cy="280" r="103"/><circle cx="615" cy="280" r="103"/><path d="M155 168V392M43 280H267M615 168V392M503 280H727"/></g>
    <g fill="none" stroke="url(#bikeFrame)" stroke-width="15" stroke-linecap="round" stroke-linejoin="round"><path d="M155 280L330 280L270 115Z"/><path d="M270 115L450 115L330 280"/><path d="M450 115L615 280"/></g>
    <g fill="none" stroke="#193b35" stroke-width="12" stroke-linecap="round" stroke-linejoin="round"><path d="M235 93H302M450 115L492 75H531M492 75L522 63"/><path d="M314 280H349M330 280L362 310M330 280L301 309"/><path d="M450 115L438 92"/></g>
    <circle cx="330" cy="280" r="18" fill="#f2eee2" stroke="#193b35" stroke-width="9"/>
    <circle cx="330" cy="280" r="5" fill="#ed7541"/>
    <path d="M155 280L330 280" stroke="#193b35" stroke-width="3" stroke-dasharray="5 8" opacity=".7"/>
   </svg>
   <div class="hero-bike-spec"><small>MY CURRENT RIDE</small><b>ELEMENT FRC 50 CRZ</b><span>HYBRID · 700C · 1×8</span></div>
   <div class="hero-rider-card">
    <div class="hero-rider-avatar"><?php if($photo): ?><img src="<?=url($photo)?>" alt="Foto <?=e($name)?>"><?php else: ?>D.<?php endif ?></div>
    <div><b><?=e($name)?></b><span>TEACHER · BUILDER · CYCLIST</span></div>
   </div>
   <span class="hero-bike-stamp">FIND YOUR OWN ROUTE ↗</span>
  </div>
 </section>

 <div class="flat-wrap flat-stats" aria-label="Ringkasan konten">
  <div class="flat-stat"><b><?=number_format($projectCount)?></b><span>Proyek dipublikasikan</span></div>
  <div class="flat-stat"><b><?=number_format($postCount)?></b><span>Catatan & artikel</span></div>
  <div class="flat-stat"><b><?=number_format($timelineCount)?></b><span>Jejak perjalanan</span></div>
 </div>

 <section class="flat-wrap flat-categories" aria-label="Jelajahi PADAY.ID">
  <a class="flat-category cat-a" href="<?=url('hub.php?s=karya')?>"><span class="cat-icon">⌘</span><b>Aplikasi & Karya</b><small>Produk digital dan eksperimen</small></a>
  <a class="flat-category cat-b" href="<?=url('hub.php?s=musik')?>"><span class="cat-icon">♫</span><b>Musik</b><small>Hip-hop, beat, dan inspirasi</small></a>
  <a class="flat-category cat-c" href="<?=url('hub.php?s=perjalanan')?>"><span class="cat-icon">↗</span><b>Perjalanan</b><small>Cerita, pengalaman, dan gowes</small></a>
  <a class="flat-category cat-d" href="<?=url('hub.php?s=tulisan')?>"><span class="cat-icon">✎</span><b>Tulisan</b><small>Catatan dan pemikiran</small></a>
  <a class="flat-category cat-e" href="<?=url('hub.php?s=portal')?>"><span class="cat-icon">◎</span><b>Temukan Saya</b><small>Portal dan media sosial</small></a>
  <a class="flat-category cat-bike" href="<?=url('hub.php?s=perjalanan')?>"><span class="cat-icon">🚲</span><b>Gowes & Sepeda</b><small>Ride stories, routes, and bike life</small></a>
 </section>

 <section class="flat-wrap flat-bike flat-reveal" id="cycling">
  <div class="flat-bike-copy">
   <span class="flat-eyebrow">RIDE · EXPLORE · REPEAT</span>
   <h2>Hidup lebih jauh<br>dengan <em>dua roda.</em></h2>
   <p>Bukan sekadar hobi. Gowes adalah cara menikmati perjalanan, menjaga ritme, dan menemukan sudut pandang baru.</p>
   <div class="flat-bike-tags"><span>HYBRID BIKE</span><span>WEEKEND RIDE</span><span>DAILY PEDAL</span></div>
   <div class="bike-spec-strip"><div><small>FRAME</small><b>ELEMENT FRC 50 CRZ</b></div><div><small>WHEEL</small><b>700 × 35C</b></div><div><small>DRIVETRAIN</small><b>SHIMANO 1 × 8</b></div></div>
   <a class="flat-bike-link" href="<?=url('hub.php?s=perjalanan')?>">Jelajahi cerita perjalanan <b>↗</b></a>
  </div>
  <div class="flat-bike-visual" aria-label="Ilustrasi sepeda hybrid">
   <div class="flat-bike-orbit"></div>
   <svg class="flat-bike-svg" viewBox="0 0 560 270" role="img" aria-label="Ilustrasi sepeda">
    <circle cx="135" cy="185" r="67" fill="none" stroke="#dbe7df" stroke-width="8"/><circle cx="425" cy="185" r="67" fill="none" stroke="#dbe7df" stroke-width="8"/>
    <path d="M135 185 L235 185 L190 92 Z M190 92 L290 92 L235 185 M290 92 L425 185 M290 92 L325 65" fill="none" stroke="#f0783c" stroke-width="9" stroke-linecap="round" stroke-linejoin="round"/>
    <path d="M165 77 L211 77 M310 65 L346 65 M325 65 L338 51" fill="none" stroke="#14213d" stroke-width="8" stroke-linecap="round"/>
    <path d="M220 185 L249 185 M235 185 L258 209 M235 185 L211 209" fill="none" stroke="#14213d" stroke-width="7" stroke-linecap="round"/>
    <path d="M290 92 L278 78" fill="none" stroke="#14213d" stroke-width="7" stroke-linecap="round"/>
    <circle cx="235" cy="185" r="13" fill="#14213d"/><circle cx="235" cy="185" r="5" fill="#f6b36b"/>
   </svg>
   <div class="flat-bike-caption"><b>MY RIDE</b><span>ELEMENT FRC 50 CRZ</span></div>
   <span class="flat-bike-stamp">PEDAL YOUR OWN WAY</span>
  </div>
 </section>

 <?php if($showProjects): ?>
 <section class="flat-wrap flat-section flat-reveal" id="projects">
  <div class="flat-section-head"><div><span class="flat-eyebrow">SELECTED WORKS / 01</span><h2><?=e(setting('projects_heading','Proyek yang sedang dan pernah saya bangun.'))?></h2><p>Beberapa karya dan eksperimen digital.</p></div><a class="flat-more" href="<?=url('hub.php?s=karya')?>">Semua proyek ↗</a></div>
  <div class="flat-grid">
   <?php foreach($projects as $p): ?>
   <article class="flat-card">
    <div class="flat-card-media"><?php if($p['image']): ?><img src="<?=url($p['image'])?>" alt="<?=e($p['title'])?>" loading="lazy"><?php else: ?><span class="flat-card-placeholder">▦</span><?php endif ?></div>
    <div class="flat-card-body"><span class="flat-card-meta"><?=e($p['category'])?></span><h3><a href="<?=url('project.php?id='.(int)$p['id'])?>"><?=e($p['title'])?></a></h3><p><?=e(excerpt($p['description'],125))?></p><a class="flat-read" href="<?=url('project.php?id='.(int)$p['id'])?>">LIHAT DETAIL ↗</a></div>
   </article>
   <?php endforeach ?>
   <?php if(!$projects): ?><div class="flat-empty">Proyek yang dipublikasikan akan tampil di bagian ini.</div><?php endif ?>
  </div>
 </section>
 <?php endif ?>

 <?php if($showWriting): ?>
 <section class="flat-wrap flat-section flat-reveal" id="writing">
  <div class="flat-section-head"><div><span class="flat-eyebrow">LATEST NOTES / 02</span><h2><?=e(setting('writing_heading','Catatan terbaru'))?></h2><p>Ide, proses belajar, dan hal-hal yang ingin dibagikan.</p></div><a class="flat-more" href="<?=url('hub.php?s=tulisan')?>">Semua tulisan ↗</a></div>
  <div class="flat-notes">
   <?php foreach($posts as $post): ?>
   <a class="flat-note" href="<?=url('article.php?slug='.rawurlencode($post['slug']))?>">
    <span class="flat-note-icon">✎</span><span><small><?=e(date('d M Y',strtotime($post['published_at'] ?: $post['created_at'])))?> · <?=e($post['category'])?></small><b><?=e($post['title'])?></b><p><?=e(excerpt($post['content'],115))?></p></span>
   </a>
   <?php endforeach ?>
   <?php if(!$posts): ?><div class="flat-empty">Catatan terbaru akan tampil di bagian ini.</div><?php endif ?>
  </div>
 </section>
 <?php endif ?>

 <section class="flat-wrap flat-about flat-reveal">
  <div><span class="flat-eyebrow" style="color:#83d7c6">ABOUT THIS SPACE</span><h2><?=e(setting('home_contact_title','Dibuat dari rasa ingin tahu.'))?></h2><p><?=e($bio)?></p></div>
  <a class="flat-btn" href="<?=url('contact.php')?>"><?=e(setting('home_contact_button','Hubungi saya'))?> ↗</a>
 </section>

 <?php if($showMusic && $musicOk): ?>
 <section class="flat-wrap flat-section flat-reveal">
  <div class="flat-section-head"><div><span class="flat-eyebrow">NOW PLAYING / 03</span><h2><?=e(setting('music_title','Music corner'))?></h2><p><?=e(setting('music_caption','Good beats · Good thoughts · Good day'))?></p></div><a class="flat-more" href="<?=url('hub.php?s=musik')?>">Music corner ↗</a></div>
  <a class="flat-btn secondary" href="<?=e($musicUrl)?>" target="_blank" rel="noopener noreferrer">Buka playlist eksternal ↗</a>
 </section>
 <?php endif ?>
</main>
<footer class="flat-footer"><div class="flat-wrap flat-footer-row"><p>© <?=date('Y')?> <?=e($name)?> · <?=e(setting('footer_note','Think. Ride. Create.'))?></p><nav class="flat-footer-nav"><a href="<?=url('hub.php?s=tentang')?>">Tentang</a><a href="<?=url('hub.php?s=karya')?>">Karya</a><a href="<?=url('hub.php?s=tulisan')?>">Tulisan</a><a href="<?=url('hub.php?s=portal')?>">Portal</a><a href="<?=url('contact.php')?>">Kontak</a><a href="#top">Kembali ke atas ↑</a></nav></div></footer>
<script src="<?=url('assets/app.js')?>"></script>
<script>
(()=>{const menu=document.getElementById('flatMenu'),links=document.getElementById('flatLinks');if(menu&&links){menu.addEventListener('click',()=>{const open=links.classList.toggle('open');menu.setAttribute('aria-expanded',open?'true':'false');menu.textContent=open?'×':'☰'});links.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{links.classList.remove('open');menu.setAttribute('aria-expanded','false');menu.textContent='☰'}))}
const items=document.querySelectorAll('.flat-reveal');if('IntersectionObserver'in window&&!matchMedia('(prefers-reduced-motion: reduce)').matches){const io=new IntersectionObserver(entries=>entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('visible');io.unobserve(entry.target)}}),{threshold:.08});items.forEach(item=>io.observe(item))}else items.forEach(item=>item.classList.add('visible'));
})();
</script>
</body></html>