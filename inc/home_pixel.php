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
<header class="top">
  <a class="logo" href="/">PADAY.ID</a>
  <nav aria-label="Utama"><a href="portfolio.php">Karya</a><a href="blog.php">Catatan</a><a href="classroom.php">Kelas</a><a href="garage.php">Garasi</a></nav>
</header>
<main>
<div class="intro">
  <h1><?= e($name) ?></h1>
  <p class="role"><?= e($c['role']) ?></p>
  <ul class="tags"><?php foreach ($tags as $tag): ?><li><?= e($tag) ?></li><?php endforeach; ?></ul>
</div>
<div class="room">
  <div class="areas" role="group" aria-label="Pilih tempat" hidden><button type="button" data-go="kamar" aria-pressed="true">Kamar</button><button type="button" data-go="kelas" aria-pressed="false">Kelas</button><button type="button" data-go="teras" aria-pressed="false">Teras</button><span id="found" aria-live="polite"></span></div>
<div class="pan"><?php require_once __DIR__ . '/room.php'; echo room_svg() . class_svg() . porch_svg(); ?></div>
  <button type="button" class="zoom" hidden>Lihat semuanya</button>
  <p class="hint">Ketuk benda untuk kenalan. Ketuk lampu untuk mode hening.</p>
</div>

<dialog id="d-saya" style="--c:#ffd866">
  <div class="who">
<?php if ($photo !== ''): ?>    <img class="avatar" src="<?= e($photo) ?>" alt="Foto <?= e($name) ?>">
<?php endif; ?>
    <div><p class="kicker"><?= e($c['greet']) ?></p><h2><?= e($name) ?></h2></div>
  </div>
  <p><?= e($c['intro']) ?></p>
<?php if ($c['now'] !== ''): ?>  <p class="now"><b>Sekarang:</b> <?= e($c['now']) ?></p>
<?php endif; ?>
  <button type="button" class="btn" data-close>Tutup</button>
</dialog>
<dialog id="d-papan" style="--c:#7ee787">
  <h2>Matematika</h2>
  <p><?= e($c['math_text']) ?></p>
  <form class="quiz" id="quiz">
    <label for="answer" id="question">…</label>
    <input id="answer" inputmode="numeric" autocomplete="off" size="5">
    <button class="btn">Jawab</button>
    <p id="result" aria-live="polite"></p>
    <p id="streak"></p>
  </form>
  <a class="btn main" href="classroom.php">Masuk kelas →</a>
  <button type="button" class="btn" data-close>Tutup</button>
</dialog>
<dialog id="d-mengajar" style="--c:#7ee787">
  <h2>Mengajar</h2>
  <p><?= e($c['teach_text']) ?></p>
  <a class="btn main" href="classroom.php">Baca catatan kelas →</a>
  <button type="button" class="btn" data-close>Tutup</button>
</dialog>
<dialog id="d-radio" style="--c:#ff7aa2">
  <h2>Hip-hop</h2>
  <p><?= e($c['beat_text']) ?></p>
  <div class="pads">
    <button type="button" data-pad="kick">Kick</button><button type="button" data-pad="snare">Snare</button>
    <button type="button" data-pad="hat">Hat</button><button type="button" data-pad="bass">Bass</button>
  </div>
  <button type="button" class="btn main" id="loop" aria-pressed="false">▶ Putar beat</button>
  <button type="button" class="btn" data-close>Tutup</button>
</dialog>
<dialog id="d-rak" style="--c:#ffd866">
  <h2>Buku</h2>
  <p><?= e($c['read_text']) ?></p>
<?php if ($books): ?>  <ul class="shelf"><?php foreach ($books as $book): ?><li><?= e($book) ?></li><?php endforeach; ?></ul>
<?php endif; ?>
  <a class="btn main" href="blog.php">Baca catatan →</a>
  <button type="button" class="btn" data-close>Tutup</button>
</dialog>
<dialog id="d-sepeda" style="--c:#8be9fd">
  <h2>Sepeda</h2>
  <p><?= e($c['bike_text']) ?></p>
  <a class="btn main" href="garage.php">Buka garasi →</a>
  <button type="button" class="btn" data-close>Tutup</button>
</dialog>
<dialog id="d-komputer" style="--c:#b49cff">
  <h2>Karya</h2>
  <p>Aplikasi, website, dan eksperimen yang saya buat.</p>
  <a class="btn main" href="portfolio.php">Lihat karya →</a>
  <button type="button" class="btn" data-close>Tutup</button>
</dialog>
<dialog id="d-pintu" style="--c:#b49cff">
  <h2>Sapa saya</h2>
  <p><?= e($c['quiet_text']) ?></p>
  <p class="links"><?php foreach (contact_links($s) as $label => $href): ?><a class="btn main" href="<?= e($href) ?>" target="_blank" rel="noopener"><?= $label ?></a><?php endforeach; ?></p>
  <button type="button" class="btn" data-close>Tutup</button>
</dialog>
</main>
<?php require_once __DIR__ . '/tabbar.php'; pd_tabbar('beranda'); ?>
<script src="<?= $js ?>?v=<?= @filemtime(__DIR__ . '/../' . $js) ?>" defer></script>
</body>
</html>
