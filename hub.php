<?php
require __DIR__ . '/app/bootstrap.php';
$s = $_GET['s'] ?? 'tentang';
$titles = ['tentang' => 'Tentang', 'karya' => 'Karya', 'tulisan' => 'Tulisan', 'perjalanan' => 'Perjalanan', 'portal' => 'Portal', 'musik' => 'Musik'];
if (!isset($titles[$s])) { http_response_code(404); $s = 'tentang'; }
track_page_view('/hub/' . $s);
$defaults = ['projects_heading' => 'Hal yang pernah saya bangun.', 'writing_heading' => 'Catatan, ide, dan pemikiran.', 'music_heading' => 'Soundtrack hari ini.', 'timeline_heading' => 'Perjalanan yang membentuk saya.', 'portal_heading' => 'Temukan saya di internet.', 'about_heading' => 'Cerita di balik PADAY.'];
$jsonList = fn($k) => (is_array($d = json_decode(setting($k, '[]'), true)) ? $d : []);
$name = setting('profile_name', 'PADAY');
$bio = setting('profile_bio', '');
$sub = ['tentang' => setting('about_heading', $defaults['about_heading']), 'karya' => setting('projects_heading', $defaults['projects_heading']), 'tulisan' => setting('writing_heading', $defaults['writing_heading']), 'perjalanan' => setting('timeline_heading', $defaults['timeline_heading']), 'portal' => setting('portal_heading', $defaults['portal_heading']), 'musik' => setting('music_heading', $defaults['music_heading'])][$s];
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="description" content="<?=e($sub)?>"><title><?=e($titles[$s])?> — PADAY.ID</title><?=theme_head()?><link rel="stylesheet" href="<?=url('assets/style.css')?>"><link rel="stylesheet" href="<?=url('assets/site.css')?>"></head><body id="top">
<header class="top"><div class="wrap nav"><a class="brand" href="<?=url()?>">PADAY<span>.ID</span></a><?=site_tools()?><a class="admin-link" href="<?=url()?>">← BERANDA</a></div></header>
<main class="hub wrap">
 <p class="hub-kick">★ <?=e(mb_strtoupper($name))?> / <?=e(mb_strtoupper($titles[$s]))?></p>
 <h1 class="hub-title"><?=e(mb_strtoupper($titles[$s]))?></h1>
 <p class="hub-sub"><?=e($sub)?></p>
<?php if ($s === 'tentang'): $skills = $jsonList('skill_items'); ?>
 <div class="hub-about"><p class="hub-bio"><?=nl2br(e($bio))?></p><div class="chips"><span>Math Teacher</span><span>Cycling</span><span>HipHop</span><span>Lifelong Learner</span></div></div>
 <?php if ($skills): ?><h2 class="hub-h2">Skill</h2><div class="skills-grid"><?php foreach ($skills as $k): $lv = max(0, min(100, (int)($k['level'] ?? 0))); ?><article class="skill-card panel"><div class="skill-meta"><b><?=e($k['name'] ?? '')?></b><small><?=e($k['group'] ?? '')?></small></div><div class="skill-track"><span style="width:<?=$lv?>%"></span></div></article><?php endforeach ?></div><?php endif ?>
<?php elseif ($s === 'karya'): $rows = db()->query("SELECT * FROM projects WHERE status='published' ORDER BY sort_order,created_at DESC")->fetchAll(); ?>
 <div class="cards"><?php foreach ($rows as $p): ?><article class="panel project"><?php if ($p['image']): ?><img src="<?=url($p['image'])?>" alt="<?=e($p['title'])?>" loading="lazy"><?php else: ?><div class="project-art">PROJECT</div><?php endif ?><div><small><?=e($p['category'])?></small><h3><a href="<?=url('project.php?id=' . (int)$p['id'])?>"><?=e($p['title'])?></a></h3><p><?=e(excerpt($p['description']))?></p><?php if ($p['project_url']): ?><a class="read" href="<?=e($p['project_url'])?>" target="_blank" rel="noopener">BUKA PROJEK ↗</a><?php endif ?></div></article><?php endforeach ?><?php if (!$rows): ?><p class="empty">Projek akan ditampilkan di sini.</p><?php endif ?></div>
<?php elseif ($s === 'tulisan'): $rows = db()->query("SELECT * FROM posts WHERE status='published' ORDER BY published_at DESC,id DESC")->fetchAll(); ?>
 <div class="cards"><?php foreach ($rows as $p): ?><article class="panel writing"><small><?=e(date('d M Y', strtotime($p['published_at'] ?: $p['created_at'])))?> · <?=e($p['category'])?></small><h3><?=e($p['title'])?></h3><p><?=e(excerpt($p['content']))?></p><a class="read" href="<?=url('article.php?slug=' . rawurlencode($p['slug']))?>">BACA CATATAN ↗</a></article><?php endforeach ?><?php if (!$rows): ?><p class="empty">Tulisan akan segera hadir.</p><?php endif ?></div>
<?php elseif ($s === 'perjalanan'): $rows = $jsonList('timeline_items'); ?>
 <div class="timeline-list"><?php foreach ($rows as $i): ?><article class="timeline-card panel"><div class="timeline-date"><?=e($i['date'] ?? '')?></div><div><small><?=e($i['type'] ?? 'MILESTONE')?></small><h3><?=e($i['title'] ?? '')?></h3><p><?=e($i['description'] ?? '')?></p></div></article><?php endforeach ?><?php if (!$rows): ?><p class="empty">Perjalanan akan segera ditulis.</p><?php endif ?></div>
<?php elseif ($s === 'portal'): $rows = db()->query("SELECT * FROM portal_links WHERE is_active=1 ORDER BY sort_order,id")->fetchAll(); ?>
 <div class="cards"><?php foreach ($rows as $l): ?><a class="panel portal" href="<?=e($l['url'])?>" target="_blank" rel="noopener"><b><?=e($l['icon'] ?: '↗')?> <?=e($l['title'])?></b><small><?=e($l['description'])?></small><strong>↗</strong></a><?php endforeach ?><?php if (!$rows): ?><p class="empty">Portal link akan segera hadir.</p><?php endif ?></div>
<?php else: $mu = setting('music_url', ''); $ok = filter_var($mu, FILTER_VALIDATE_URL) && in_array(parse_url($mu, PHP_URL_SCHEME), ['http', 'https'], true); ?>
 <div class="music panel"><div><b><?=e(setting('music_title', 'HIPHOP MODE: ON'))?></b><small><?=e(setting('music_caption', 'Good beats • Good thoughts • Good day'))?></small></div><?php if ($ok): ?><a class="read" href="<?=e($mu)?>" target="_blank" rel="noopener noreferrer">BUKA PLAYLIST ↗</a><?php endif ?></div>
<?php endif ?>
 <nav class="hub-more" aria-label="Bagian lain"><?php foreach ($titles as $k => $v): if ($k === $s) continue; ?><a href="<?=url('hub.php?s=' . $k)?>"><?=e($v)?> →</a><?php endforeach ?></nav>
</main>
<?=site_footer()?><script src="<?=url('assets/app.js')?>"></script></body></html>
