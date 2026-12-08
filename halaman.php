<?php
require 'config.php'; require 'layout.php';
$s=settings($pdo);
$st=$pdo->prepare('SELECT * FROM pages WHERE slug=?');$st->execute([preg_replace('/[^a-z]/','',$_GET['s']??'')]);$pg=$st->fetch();
if(!$pg){header('Location: /');exit;}
page_head($s,$pg['title'].' | '.$s['site_name'],mb_substr(trim(preg_replace('/\s+/',' ',strip_tags(render_text($pg['body'],$s)))),0,160),false,'');
?>
<section class="sec"><div class="wrap doc"><a class="back" href="/">&larr; Beranda</a><p class="kw">Informasi</p>
<h1 class="display" style="font-size:clamp(2rem,3vw + 1rem,3rem);line-height:1.1"><?=e($pg['title'])?></h1>
<div class="prose"><?=render_text($pg['body'],$s)?></div></div></section>
<?php page_foot($s);
