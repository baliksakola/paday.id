<?php
require_once __DIR__ . '/content.php';
require_once __DIR__ . '/tabbar.php';

function asset(string $path): string { return $path . '?v=' . @filemtime(__DIR__ . '/../' . $path); }

function page_head(array $s, string $title, string $desc = '', string $active = '', bool $index = true): void {
    $GLOBALS['PD_ACTIVE'] = $active;
    $menu = ['beranda' => ['Beranda', '/'], 'portfolio' => ['Karya', 'portfolio.php'], 'blog' => ['Catatan', 'blog.php'], 'kelas' => ['Kelas', 'classroom.php'], 'garasi' => ['Garasi', 'garage.php']];
    ?><!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<?php if (!$index): ?><meta name="robots" content="noindex,nofollow"><?php endif; ?>
<meta name="theme-color" content="#14102b">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="/<?= asset('assets/pd.css') ?>">
<link rel="stylesheet" href="/<?= asset('assets/css/pd-tabbar.css') ?>">
</head>
<body>
<header class="top"><a class="logo" href="/">PADAY.ID</a>
<nav aria-label="Utama"><?php foreach ($menu as $id => [$label, $href]): ?><a href="/<?= ltrim($href, '/') ?>"<?= $id === $active ? ' class="on" aria-current="page"' : '' ?>><?= $label ?></a><?php endforeach; ?></nav></header>
<main class="wrap">
<?php }

function page_foot(array $s): void { ?>
</main>
<footer class="wrap"><p>© <?= date('Y') ?> <?= e(owner_name($s)) ?></p>
<p><?php foreach (contact_links($s) as $label => $href): ?><a href="<?= e($href) ?>" rel="noopener"><?= $label ?></a> <?php endforeach; ?></p></footer>
<?php pd_tabbar((string) ($GLOBALS['PD_ACTIVE'] ?? '')); ?>
</body>
</html>
<?php }

function post_cards(array $posts, string $empty): void {
    if (!$posts) { echo '<p class="empty">' . e($empty) . '</p>'; return; }
    echo '<div class="grid">';
    foreach ($posts as $p) {
        $img = local_image($p['image']);
        echo '<a class="card" href="tulisan.php?s=' . rawurlencode($p['slug']) . '">' . ($img ? '<img src="' . e($img) . '" alt="" loading="lazy">' : '')
           . '<small>' . tanggal($p['created_at']) . '</small><b>' . e($p['title']) . '</b><span>' . e(post_excerpt($p)) . '</span></a>';
    }
    echo '</div>';
}
function room_page(PDO $pdo, string $room, string $active, string $title, string $intro): void {
    $s = settings($pdo);
    page_head($s, $title . ' | PADAY.ID', $intro, $active);
    echo '<h1>' . e($title) . '</h1><p class="lead">' . e($intro) . '</p>';
    post_cards(posts_list($pdo, $room), 'Belum ada catatan di sini. Nanti ya, pelan-pelan.');
    page_foot($s);
}
