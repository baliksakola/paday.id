<?php
require 'config.php'; require 'layout.php';
$s=settings($pdo);
$ps=$pdo->query('SELECT * FROM posts WHERE published=1 AND deleted_at IS NULL ORDER BY created_at DESC,id DESC')->fetchAll();
$blogLd=['@context'=>'https://schema.org','@type'=>'CollectionPage','name'=>'Blog | '.$s['site_name'],'url'=>site_base().'/blog.php','description'=>'Catatan dan tulisan dari '.$s['owner'].'.'];
page_head($s,'Blog | '.$s['site_name'],'Catatan dan tulisan dari '.$s['owner'].'.',false,'blog',['jsonld'=>$blogLd]);
?>
<section class="sec"><div class="wrap"><a class="back" href="/">← Beranda</a><p class="kw">Blog</p>
<h1 class="display" style="font-size:clamp(2rem,3vw + 1rem,3.2rem)">Catatan &amp; tulisan</h1>
<p class="lead">Tips, pengalaman, dan catatan seputar mengajar, administrasi, dan membuat website.</p>
<div class="prob-grid" style="margin-top:2rem">
<?php foreach($ps as $p):$d='tulisan.php?s='.rawurlencode($p['slug']);$im=$p['image']&&is_file(__DIR__.'/'.$p['image'])?$p['image']:'';?>
<article class="prob" data-reveal><?php if($im):?><a class="thumb" href="<?=$d?>"><img src="<?=e($im)?>" alt="" loading="lazy" decoding="async"></a><?php endif;?>
<span class="muted" style="font-size:.82rem"><?=date('j',(int)$p['created_at']).' '.[1=>'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'][(int)date('n',(int)$p['created_at'])].date(' Y',(int)$p['created_at'])?></span>
<h3><a href="<?=$d?>" style="text-decoration:none"><?=e($p['title'])?></a></h3><p><?=e(post_excerpt($p))?></p><a class="link" style="align-self:flex-start" href="<?=$d?>">Baca selengkapnya →</a></article>
<?php endforeach;?></div>
<?php if(!$ps):?><p class="muted" style="margin-top:2rem">Belum ada tulisan.</p><?php endif;?>
</div></section>
<?php page_foot($s);
