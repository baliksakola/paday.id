<?php
// Beranda "perjalanan bersepeda". Variabel disiapkan oleh index.php. Tanpa penjualan.
$css = 'assets/pixel/home.css';
$js = 'assets/pixel/home.js';
$title = 'PADAY.ID — Guru Matematika, hip-hop, sepeda, buku, dan pixel art';
$desc = 'Ruang pribadi PADAY: guru Matematika yang menyukai hip-hop, bersepeda, membaca, dan pixel art.';
$books = array_values(array_filter(array_map('trim', preg_split('/\R/', $c['books']))));
$stops = ['mulai' => 'Mulai', 'angka' => 'Angka', 'beat' => 'Beat', 'kayuh' => 'Kayuh', 'buku' => 'Buku', 'rumah' => 'Rumah'];
?><!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<link rel="canonical" href="<?= e(site_base()) ?>/">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta name="theme-color" content="#14102b">
<link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="<?= $css ?>?v=<?= @filemtime(__DIR__ . '/../' . $css) ?>">
<link rel="stylesheet" href="assets/css/pd-tabbar.css?v=<?= @filemtime(__DIR__ . '/../assets/css/pd-tabbar.css') ?>">
</head>
<body>
<canvas id="world" aria-hidden="true"></canvas>
<header class="top">
  <a class="logo" href="/">PADAY.ID</a>
  <nav aria-label="Utama"><a href="portfolio.php">Karya</a><a href="classroom.php">Kelas</a><a href="garage.php">Garasi</a><a href="blog.php">Catatan</a><a href="#rumah">Sapa</a></nav>
</header>
<nav class="route" aria-label="Pos perjalanan">
<?php foreach ($stops as $id => $label): ?><a href="#<?= $id ?>"><span><?= $label ?></span></a><?php endforeach; ?>
</nav>
<main>
<section class="stop" id="mulai">
  <div class="panel hero">
    <p class="kicker"><?= e($c['greet']) ?></p>
    <h1><?= e($c['title']) ?></h1>
    <p><?= e($c['intro']) ?></p>
<?php if ($c['now'] !== ''): ?>    <p class="now"><b>Sekarang:</b> <?= e($c['now']) ?></p>
<?php endif; ?>
    <a class="btn main" href="#angka">Mulai mengayuh ↓</a>
  </div>
</section>

<section class="stop" id="angka">
  <div class="panel" style="--c:#7ee787">
    <p class="kicker">Pos 1 · Guru Matematika</p>
    <h2>Angka</h2>
    <p><?= e($c['math_text']) ?></p>
    <form class="quiz js" id="quiz">
      <label for="answer" id="question">…</label>
      <input id="answer" inputmode="numeric" autocomplete="off" size="5">
      <button class="btn">Jawab</button>
      <p id="result" aria-live="polite"></p>
    </form>
    <a class="btn" href="classroom.php">Masuk kelas →</a>
  </div>
</section>

<section class="stop" id="beat">
  <div class="panel" style="--c:#ff7aa2">
    <p class="kicker">Pos 2 · Hip-hop</p>
    <h2>Beat</h2>
    <p><?= e($c['beat_text']) ?></p>
    <div class="pads js">
      <button type="button" data-pad="kick">Kick<kbd>A</kbd></button>
      <button type="button" data-pad="snare">Snare<kbd>S</kbd></button>
      <button type="button" data-pad="hat">Hat<kbd>D</kbd></button>
      <button type="button" data-pad="bass">Bass<kbd>F</kbd></button>
    </div>
    <button type="button" class="btn js" id="loop" aria-pressed="false">▶ Putar beat</button>
  </div>
</section>

<section class="stop" id="kayuh">
  <div class="panel" style="--c:#8be9fd">
    <p class="kicker">Pos 3 · Bersepeda</p>
    <h2>Kayuh</h2>
    <p><?= e($c['bike_text']) ?></p>
    <p class="meter js"><b id="distance">0,0</b> km piksel ditempuh di halaman ini</p>
    <a class="btn" href="garage.php">Buka garasi →</a>
  </div>
</section>

<section class="stop" id="buku">
  <div class="panel" style="--c:#ffd866">
    <p class="kicker">Pos 4 · Membaca</p>
    <h2>Buku</h2>
    <p><?= e($c['read_text']) ?></p>
<?php if ($books): ?>    <ul class="shelf"><?php foreach ($books as $book): ?><li><?= e($book) ?></li><?php endforeach; ?></ul>
<?php endif; ?>
    <a class="btn" href="blog.php">Baca catatan →</a>
  </div>
</section>

<section class="stop" id="rumah">
  <div class="panel" style="--c:#b49cff">
    <p class="kicker">Pos terakhir · Mode introvert</p>
    <h2 id="kontak">Rumah</h2>
    <p><?= e($c['quiet_text']) ?></p>
    <p class="links">
<?php if ($wa !== ''): ?>      <a class="btn main" href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener">WhatsApp</a>
<?php endif; ?>
<?php foreach (['email' => 'Email', 'instagram' => 'Instagram', 'youtube' => 'YouTube'] as $key => $label):
    $value = trim((string) ($s[$key] ?? ''));
    $href = $key === 'email' ? 'mailto:' . $value : $value;
    if ($value === '' || !preg_match('~^(https?://|mailto:)~i', $href)) continue; ?>
      <a class="btn" href="<?= e($href) ?>" rel="noopener"><?= $label ?></a>
<?php endforeach; ?>
      <a class="btn" href="#mulai">↑ Ulangi</a>
    </p>
    <footer><?php foreach ($pages as $page): ?><a href="halaman.php?s=<?= e($page['slug']) ?>"><?= e($page['title']) ?></a> <?php endforeach; ?><span>© <?= date('Y') ?> PADAY.ID</span></footer>
  </div>
</section>
</main>
<?php require_once __DIR__ . '/tabbar.php'; pd_tabbar('beranda'); ?>
<script src="<?= $js ?>?v=<?= @filemtime(__DIR__ . '/../' . $js) ?>" defer></script>
</body>
</html>
