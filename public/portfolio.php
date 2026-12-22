<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
$projects = rows("SELECT title, slug, summary, description, project_url, repository_url, status, featured, published_at FROM projects WHERE status='published' ORDER BY featured DESC, sort_order ASC, published_at DESC");
site_header('Portofolio','portfolio.php');
?>
<section class="page-hero"><p class="eyebrow">02 / RANGKA — KARYA</p><h1>Yang pernah <em>dirakit.</em></h1><p>Proyek digital, aplikasi, website, dan eksperimen yang dikembangkan untuk kebutuhan pendidikan maupun penggunaan personal.</p></section>
<?php if ($projects): ?><div class="content-grid"><?php foreach ($projects as $project): ?><article class="content-card project-card"><small><?= !empty($project['featured']) ? 'PROYEK PILIHAN' : 'PROYEK' ?></small><h2><?= e($project['title']) ?></h2><p><?= e($project['summary']) ?></p><div class="card-meta"><?php if ($project['project_url']): ?><a href="<?= e($project['project_url']) ?>" target="_blank" rel="noopener noreferrer">LIHAT PROYEK ↗</a><?php endif; ?><?php if ($project['repository_url']): ?><a href="<?= e($project['repository_url']) ?>" target="_blank" rel="noopener noreferrer">SOURCE CODE ↗</a><?php endif; ?></div></article><?php endforeach; ?></div><?php else: ?><div class="empty-state">Belum ada proyek yang dipublikasikan. Proyek dapat ditambahkan dan diatur status publikasinya melalui panel admin pada tahap berikutnya.</div><?php endif; ?>
<?php site_footer(); ?>
