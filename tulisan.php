<?php
require __DIR__.'/config.php'; require __DIR__.'/inc/layout.php';
$st=$pdo->prepare('SELECT * FROM posts WHERE slug=? AND published=1 AND deleted_at IS NULL');
$st->execute([preg_replace('/[^a-z0-9\-]/','',strtolower((string)($_GET['s']??'')))]);
$p=$st->fetch();
if(!$p){header('Location: blog.php');exit;}
$s=settings($pdo);
page_head($s,$p['title'].' | PADAY.ID',post_excerpt($p),'blog');
?>
<article class="doc"><a href="blog.php">← Semua catatan</a><h1><?=e($p['title'])?></h1><p class="muted"><?=tanggal($p['created_at'])?> · <?=e(owner_name($s))?></p>
<?php if($img=local_image($p['image'])):?><img src="<?=e($img)?>" alt=""><?php endif;?>
<?=render_text($p['body'])?></article>
<?php page_foot($s);
