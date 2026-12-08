<?php
require __DIR__.'/config.php';
header('Content-Type: application/xml; charset=utf-8');
$urls=['/','/portfolio.php','/blog.php','/classroom.php','/garage.php'];
foreach(posts_list($pdo,'',500) as $p)$urls[]='/tulisan.php?s='.rawurlencode($p['slug']);
echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
foreach($urls as $u)echo '<url><loc>'.htmlspecialchars(site_base().$u,ENT_XML1).'</loc></url>';
echo '</urlset>';
