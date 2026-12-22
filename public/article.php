<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
require_once dirname(__DIR__) . '/app/core/Content.php';
$slug = trim((string)($_GET['slug'] ?? ''));
$article = $slug !== '' ? row("SELECT a.*, c.name AS category_name FROM articles a LEFT JOIN article_categories c ON c.id=a.category_id WHERE a.slug=? AND a.status IN ('published','scheduled') AND a.published_at IS NOT NULL AND a.published_at <= NOW() LIMIT 1", [$slug]) : null;
http_response_code($article ? 200 : 404);
site_header($article['title'] ?? 'Artikel tidak ditemukan','blog.php');
?>
<div class="breadcrumb"><a href="blog.php">BLOG & MATERI</a><span>/</span><span><?= e($article['category_name'] ?? '404') ?></span></div>
<?php if (!$article): ?><section class="page-hero"><h1>Artikel tidak <em>ditemukan.</em></h1><p>Artikel mungkin belum dipublikasikan atau alamatnya tidak sesuai.</p><p><a class="text-link" href="blog.php">← Kembali ke blog</a></p></section>
<?php else: ?>
<article><?php if (!empty($article['cover_media_id'])): ?><img class="article-cover" src="<?= e(page_url('media.php?id='.(int)$article['cover_media_id'])) ?>" alt="<?= e($article['title']) ?>"><?php endif; ?><header class="page-hero"><p class="eyebrow"><?= e(strtoupper($article['category_name'] ?? 'CATATAN')) ?> · <?= e($article['published_at'] ? date('d M Y', strtotime($article['published_at'])) : '') ?></p><h1><?= e($article['title']) ?></h1><p><?= e($article['excerpt']) ?></p></header>
<div class="article-body"><?php
echo Content::sanitizeArticleHtml((string)($article['body_html'] ?? ''));
?></div>
<?php if (!empty($article['math_source'])): ?><section class="content-card math-card" style="margin-top:30px"><small>RUMUS MATEMATIKA</small><div class="math-render">\[<?= e($article['math_source']) ?>\]</div></section><?php endif; ?>
</article><?php endif; ?>
<?php if ($article && !empty($article['math_source'])): ?><script>window.MathJax={tex:{inlineMath:[['\\(','\\)']],displayMath:[['\\[','\\]']]},options:{skipHtmlTags:['script','noscript','style','textarea','pre','code']}};</script><script defer src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-chtml.js"></script><?php endif; ?>
<?php site_footer(); ?>
