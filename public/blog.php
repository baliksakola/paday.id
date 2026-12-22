<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
$articles = rows("SELECT a.title,a.slug,a.excerpt,a.published_at,c.name AS category_name FROM articles a LEFT JOIN article_categories c ON c.id=a.category_id WHERE a.status IN ('published','scheduled') AND a.published_at IS NOT NULL AND a.published_at <= NOW() ORDER BY a.published_at DESC, a.id DESC");
site_header('Blog & Materi Matematika','blog.php');
?>
<section class="page-hero"><p class="eyebrow">03 / LAMPU — CATATAN & ILMU</p><h1>Belajar, mencatat, <em>berbagi.</em></h1><p>Materi matematika, latihan soal, pembahasan, dan catatan seputar pendidikan serta teknologi.</p></section>
<?php if ($articles): ?><div class="article-list"><?php foreach ($articles as $article): ?><a class="article-item" href="<?= e(page_url('article.php?slug='.rawurlencode($article['slug']))) ?>"><div><span class="article-category"><?= e($article['category_name'] ?: 'CATATAN') ?></span><h2><?= e($article['title']) ?></h2><p><?= e($article['excerpt']) ?></p></div><span class="article-date"><?= e($article['published_at'] ? date('d M Y', strtotime($article['published_at'])) : 'ARTIKEL') ?> ↗</span></a><?php endforeach; ?></div><?php else: ?><div class="empty-state">Belum ada artikel yang dipublikasikan. Artikel dan materi yang berstatus draft tidak ditampilkan kepada pengunjung.</div><?php endif; ?>
<?php site_footer(); ?>
