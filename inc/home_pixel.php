<?php
// Beranda "perjalanan bersepeda". Variabel disiapkan oleh index.php. Tanpa penjualan.
$css = 'assets/pixel/home.css';
$js = 'assets/pixel/home.js';
$name = owner_name($s);
$title = $name . ' — ' . $c['role'] . ' | PADAY.ID';
$desc = $name . ', ' . $c['role'] . '. ' . $c['tags'] . '.';
$tags = array_filter(array_map('trim', explode(',', $c['tags'])));
$photo = (string) ($s['photo'] ?? '');
$photo = str_starts_with($photo, 'uploads/') && !str_contains($photo, '..') && is_file(__DIR__ . '/../' . $photo) ? $photo : '';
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
  <nav aria-label="Utama"><a href="portfolio.php">Karya</a><a href="blog.php">Catatan</a><a href="classroom.php">Kelas</a><a href="garage.php">Garasi</a></nav>
</header>
<nav class="route" aria-label="Pos perjalanan">
<?php foreach ($stops as $id => $label): ?><a href="#<?= $id ?>"><span><?= $label ?></span></a><?php endforeach; ?>
</nav>
<main>
<section class="stop" id="mulai">
  <div class="panel hero">
    <div class="who">
<?php if ($photo !== ''): ?>      <img class="avatar" src="<?= e($photo) ?>" alt="Foto <?= e($name) ?>">
<?php else: ?>      <svg class="avatar" viewBox="0 0 16 16" shape-rendering="crispEdges" role="img" aria-label="Avatar piksel memakai headphone"><path fill="#ffd866" d="M0 0h16v16H0z"/><path fill="#397cff" d="M3 12h10v4H3z"/><path fill="#f2c09a" d="M4 4h8v7H4zM6 11h4v1H6z"/><path fill="#14102b" d="M4 3h8v2H4zM5 2h6v1H5zM6 7h1v1H6zM9 7h1v1H9zM7 9h2v1H7z"/><path fill="#ff7aa2" d="M2 6h2v4H2zM12 6h2v4h-2zM3 3h1v3H3zM12 3h1v3h-1zM4 1h8v1H4z"/></svg>
<?php endif; ?>
      <div><p class="kicker"><?= e($c['greet']) ?></p><h1><?= e($name) ?></h1><p class="role"><?= e($c['role']) ?></p></div>
    </div>
    <ul class="tags"><?php foreach ($tags as $tag): ?><li><?= e($tag) ?></li><?php endforeach; ?></ul>
    <p><?= e($c['intro']) ?></p>
<?php if ($c['now'] !== ''): ?>    <p class="now"><b>Sekarang:</b> <?= e($c['now']) ?></p>
<?php endif; ?>
    <a class="btn main" href="#angka">Kenalan sambil mengayuh ↓</a>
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
<?php foreach (contact_links($s) as $label => $href): ?>      <a class="btn" href="<?= e($href) ?>" target="_blank" rel="noopener"><?= $label ?></a>
<?php endforeach; ?>
      <a class="btn main" href="#mulai">↑ Ulangi</a>
    </p>
    <footer><span>© <?= date('Y') ?> <?= e($name) ?></span></footer>
  </div>
</section>
</main>
<?php require_once __DIR__ . '/tabbar.php'; pd_tabbar('beranda'); ?>
<script src="<?= $js ?>?v=<?= @filemtime(__DIR__ . '/../' . $js) ?>" defer></script>
</body>
</html>
