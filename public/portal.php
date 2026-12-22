<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
$links = rows('SELECT title, description, url, icon, link_group, open_new_tab FROM portal_links WHERE is_visible=1 ORDER BY link_group, sort_order, title');
$groups = [];
foreach ($links as $link) $groups[$link['link_group']][] = $link;
site_header('Portal Aplikasi','portal.php');
?>
<section class="page-hero"><p class="eyebrow">04 / RODA — PINTU DIGITAL</p><h1>Satu tempat, banyak <em>tujuan.</em></h1><p>Kumpulan aplikasi, tools, portal pendidikan, dan tautan yang digunakan atau dikembangkan.</p></section>
<?php if ($groups): ?><div class="portal-groups"><?php foreach ($groups as $group=>$items): ?><section class="portal-group"><h2><?= e($group) ?></h2><div class="portal-grid"><?php foreach ($items as $item): ?><a class="portal-card" href="<?= e($item['url']) ?>" <?= $item['open_new_tab'] ? 'target="_blank" rel="noopener noreferrer"' : '' ?>><span class="portal-icon"><?= e($item['icon'] ?: '↗') ?></span><h3><?= e($item['title']) ?></h3><p><?= e($item['description']) ?></p></a><?php endforeach; ?></div></section><?php endforeach; ?></div><?php else: ?><div class="empty-state">Belum ada tautan yang ditampilkan. Daftar aplikasi dapat dikelola melalui panel admin.</div><?php endif; ?>
<?php site_footer(); ?>
