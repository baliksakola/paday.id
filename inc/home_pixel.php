<?php
// Tampilan beranda "kamar piksel". Variabel disiapkan oleh index.php.
$css = 'assets/pixel/home.css';
$js = 'assets/pixel/home.js';
$title = 'PADAY.ID — Guru Matematika, hip-hop, sepeda, buku, dan pixel art';
$desc = 'Ruang pribadi PADAY: guru Matematika yang menyukai hip-hop, bersepeda, membaca, dan pixel art.';
$hobbies = [
    ['matematika', 'π', 'Guru Matematika', 'Sehari-hari bergaul dengan angka. Menurut saya, soal yang rumit lebih ramah kalau dipecah pelan-pelan.', '#7ee787'],
    ['hiphop', '♪', 'Hip-hop', 'Beat yang pas jadi teman bekerja. Soal rima, pola, dan hitungan ketukan, ternyata dekat juga dengan Matematika.', '#ff7aa2'],
    ['sepeda', '⚙', 'Bersepeda', 'Mengayuh sendirian adalah cara saya mengisi ulang tenaga dan merapikan isi kepala.', '#8be9fd'],
    ['membaca', '▤', 'Membaca', 'Obrolan paling tenang yang saya kenal: satu buku, satu sudut, tanpa terburu-buru.', '#ffd866'],
];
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
<meta name="theme-color" content="#1a1636">
<link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="<?= $css ?>?v=<?= @filemtime(__DIR__ . '/../' . $css) ?>">
</head>
<body>
<header class="top">
  <a class="logo" href="/">PADAY.ID</a>
  <nav aria-label="Utama">
    <a href="#saya">Saya</a>
    <a href="portfolio.php">Karya</a>
    <a href="katalog.php">Toko</a>
    <a href="blog.php">Catatan</a>
    <a href="#kontak">Kontak</a>
  </nav>
</header>
<main>
<section class="hero">
  <p class="bubble">halo... pelan-pelan saja</p>
  <h1>Guru Matematika<br>yang hidup di <em>dunia piksel</em></h1>
  <p class="lead">Introvert. Suka hip-hop, bersepeda, dan membaca. Ini kamar kecil saya di internet.</p>
  <div class="stage"><?php readfile(__DIR__ . '/pixel_room.svg'); ?></div>
  <p class="tip">Ketuk papan tulis, rak buku, boombox, atau sepeda.</p>
</section>

<section id="saya">
  <h2>Tentang pemilik kamar</h2>
  <div class="cards">
<?php foreach ($hobbies as [$id, $icon, $name, $text, $color]): ?>
    <article class="card" id="<?= $id ?>" style="--c:<?= $color ?>">
      <span class="icon" aria-hidden="true"><?= $icon ?></span>
      <h3><?= $name ?></h3>
      <p><?= $text ?></p>
<?php if ($id === 'hiphop'): ?>
      <button type="button" class="btn" id="beat" aria-pressed="false" hidden>▶ Putar beat</button>
      <div class="eq" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
<?php endif; ?>
    </article>
<?php endforeach; ?>
  </div>
  <div class="quiet">
    <h3>Mode introvert: aktif</h3>
    <p>Tidak banyak bicara, lebih senang berkarya. Kalau ingin menyapa, pesan tertulis selalu diterima dengan senang hati.</p>
  </div>
</section>

<div class="road" aria-hidden="true">
  <svg class="rider" viewBox="0 0 24 20" shape-rendering="crispEdges">
    <path fill="#f2c09a" d="M12 2h4v4h-4z"/><path fill="#ff7aa2" d="M11 0h6v2h-6z"/><path fill="#397cff" d="M9 6h6v5H9zM15 8h4v2h-4z"/><path fill="#25316b" d="M9 11h3v5H9z"/>
    <g fill="none" stroke="#8be9fd" stroke-width="1.5"><circle cx="5" cy="15" r="4"/><circle cx="19" cy="15" r="4"/><path d="M5 15l4-5h9l1 5M5 15h7l-3-5"/></g>
  </svg>
</div>

<?php if ($products): ?>
<section>
  <h2>Dari meja kerja</h2>
  <div class="cards">
<?php foreach ($products as $p): ?>
    <a class="card" href="produk.php?id=<?= (int) $p['id'] ?>" style="--c:#b49cff">
      <h3><?= e($p['name']) ?></h3>
      <p><?= e(mb_strimwidth(trim(strip_tags((string) ($p['description'] ?? ''))), 0, 90, '…')) ?></p>
      <b class="price"><?= (int) $p['price'] > 0 ? e(rp($p['price'])) : 'Gratis' ?></b>
    </a>
<?php endforeach; ?>
  </div>
  <a class="btn" href="katalog.php">Lihat semua</a>
</section>
<?php endif; ?>

<section id="kontak" class="contact">
  <h2>Kirim pesan</h2>
  <p>Mau bertanya soal Matematika, karya, atau sekadar tukar judul buku dan lagu?</p>
<?php if ($wa !== ''): ?><a class="btn main" href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener">WhatsApp</a><?php endif; ?>
<?php foreach (['email' => 'Email', 'instagram' => 'Instagram', 'youtube' => 'YouTube'] as $key => $label):
    $value = trim((string) ($s[$key] ?? ''));
    $href = $key === 'email' ? 'mailto:' . $value : $value;
    if ($value === '' || !preg_match('~^(https?://|mailto:)~i', $href)) continue; ?>
  <a class="btn" href="<?= e($href) ?>" rel="noopener"><?= $label ?></a>
<?php endforeach; ?>
</section>
</main>
<footer>
<?php foreach ($pages as $page): ?><a href="halaman.php?s=<?= e($page['slug']) ?>"><?= e($page['title']) ?></a> <?php endforeach; ?>
  <p>© <?= date('Y') ?> PADAY.ID</p>
</footer>
<script src="<?= $js ?>?v=<?= @filemtime(__DIR__ . '/../' . $js) ?>" defer></script>
</body>
</html>
