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
<?php
// Gambar piksel tiap benda.
$art = static function (string $box, string $inner): string {
    return '<svg viewBox="0 0 ' . $box . '" shape-rendering="crispEdges" aria-hidden="true">' . $inner . '</svg>';
};
$r = static fn(int $x, int $y, int $w, int $h, string $c): string => "<rect x='$x' y='$y' width='$w' height='$h' fill='$c'/>";
$board = $r(0,0,40,28,'#8a5a3a') . $r(2,2,36,22,'#1f5c45') . $r(0,25,40,3,'#6b4a3a') . $r(30,25,5,1,'#fff')
    . "<text x='5' y='11' fill='#e8fff0' font-size='7' font-family='monospace'>a²+b²</text><text x='9' y='20' fill='#ffd866' font-size='7' font-family='monospace'>=c²</text>";
$window = $r(0,0,32,28,'#6b4a3a') . "<rect class='sky' x='2' y='2' width='28' height='24'/>" . "<rect class='orb' x='21' y='5' width='5' height='5'/>"
    . $r(2,21,28,5,'#2f8f5b') . $r(15,2,2,24,'#6b4a3a') . $r(2,13,28,2,'#6b4a3a');
$shelf = $r(0,0,32,40,'#6b4a3a');
$colors = ['#ff7aa2', '#8be9fd', '#ffd866', '#7ee787', '#b49cff'];
for ($row = 0; $row < 3; $row++) {
    $shelf .= $r(2, 2 + $row * 13, 28, 10, '#3a2a22');
    for ($i = 0; $i < 7; $i++) $shelf .= $r(3 + $i * 4, 3 + $row * 13 + ($i * 5 + $row) % 3, 3, 9 - ($i * 5 + $row) % 3, $colors[($i + $row * 2) % 5]);
}
$me = $r(9,2,14,3,'#ff7aa2') . $r(8,4,16,5,'#14102b') . $r(10,7,12,11,'#f2c09a') . $r(6,9,4,8,'#ff7aa2') . $r(22,9,4,8,'#ff7aa2')
    . $r(12,11,2,2,'#14102b') . $r(18,11,2,2,'#14102b') . $r(14,15,4,1,'#14102b') . $r(8,18,16,14,'#397cff') . $r(5,21,3,10,'#397cff') . $r(24,21,3,10,'#397cff')
    . $r(8,26,16,10,'#fff') . $r(15,26,2,10,'#c9c1ee') . $r(5,29,3,3,'#f2c09a') . $r(24,29,3,3,'#f2c09a') . $r(8,34,7,6,'#25316b') . $r(17,34,7,6,'#25316b');
$pc = $r(4,2,28,20,'#14102b') . $r(6,4,24,16,'#2b2455') . $r(9,7,10,2,'#7ee787') . $r(12,11,13,2,'#8be9fd') . $r(9,15,7,2,'#ff7aa2') . $r(15,22,6,4,'#4a4180')
    . $r(0,26,36,4,'#8a5a3a') . $r(3,30,3,10,'#6b4a3a') . $r(30,30,3,10,'#6b4a3a');
$radio = $r(8,2,24,3,'#4a4180') . $r(8,4,3,5,'#4a4180') . $r(29,4,3,5,'#4a4180') . $r(1,8,38,20,'#3a3360') . $r(4,12,11,11,'#ff7aa2') . $r(25,12,11,11,'#ff7aa2')
    . $r(8,16,3,3,'#14102b') . $r(29,16,3,3,'#14102b') . $r(17,12,6,4,'#8be9fd') . $r(17,19,2,2,'#ffd866') . $r(21,19,2,2,'#7ee787');
$wheel = static fn(int $x): string => "<circle cx='$x' cy='20' r='8' fill='none' stroke='#14102b' stroke-width='3'/><rect x='" . ($x - 1) . "' y='19' width='2' height='2' fill='#fff'/>";
$bike = $wheel(10) . $wheel(34) . "<path d='M10 20L17 10H30L34 20M10 20H22L17 10M22 20L30 10' fill='none' stroke='#8be9fd' stroke-width='2'/>" . $r(14,7,7,2,'#14102b') . $r(28,5,2,5,'#8be9fd') . $r(28,4,6,2,'#14102b');
$door = $r(0,0,26,40,'#6b4a3a') . $r(2,2,22,38,'#a8704a') . $r(5,6,16,12,'#8a5a3a') . $r(5,23,16,12,'#8a5a3a') . $r(19,20,3,3,'#ffd866');

$things = [
    'papan' => ['Matematika', $art('40 28', $board)],
    'jendela' => null,
    'rak' => ['Buku', $art('32 40', $shelf)],
    'saya' => ['Saya', $art('32 40', $me)],
    'komputer' => ['Karya', $art('36 40', $pc)],
    'radio' => ['Hip-hop', $art('40 28', $radio)],
    'sepeda' => ['Sepeda', $art('44 30', $bike)],
    'pintu' => ['Sapa', $art('26 40', $door)],
];
?>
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
  <p class="hint">Ketuk benda di kamar</p>
<?php foreach ($things as $id => $thing): if ($thing === null): ?>
  <div class="thing jendela"><?= $art('32 28', $window) ?></div>
<?php else: ?>
  <button type="button" class="thing <?= $id ?>" data-open="d-<?= $id ?>"><?= $thing[1] ?><span><?= $thing[0] ?></span></button>
<?php endif; endforeach; ?>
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
  </form>
  <a class="btn main" href="classroom.php">Masuk kelas →</a>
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
