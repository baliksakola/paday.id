<?php
require 'config.php'; require 'layout.php';
$s=settings($pdo);
$st=$pdo->prepare('SELECT * FROM posts WHERE slug=? AND published=1');$st->execute([preg_replace('/[^a-z0-9\-]/','',strtolower((string)($_GET['s']??'')))]);$p=$st->fetch();
if(!$p){header('Location: blog.php');exit;}
$im=$p['image']&&is_file(__DIR__.'/'.$p['image'])?$p['image']:null;$sb=site_base();
$ld=['@context'=>'https://schema.org','@type'=>'BlogPosting','headline'=>$p['title'],'datePublished'=>date('c',(int)$p['created_at']),'author'=>['@type'=>'Person','name'=>$s['owner']??$s['site_name']],'description'=>post_excerpt($p),'mainEntityOfPage'=>$sb.'/tulisan.php?s='.$p['slug']];
if($im)$ld['image']=$sb.'/'.$im;
$more=$pdo->prepare('SELECT slug,title FROM posts WHERE published=1 AND deleted_at IS NULL AND id<>? ORDER BY created_at DESC LIMIT 3');$more->execute([$p['id']]);$more=$more->fetchAll();
$seoTitle=trim((string)($p['meta_title']??''))?:($p['title'].' | '.$s['site_name']);
$seoDesc=trim((string)($p['meta_description']??''))?:post_excerpt($p);
page_head($s,$seoTitle,$seoDesc,false,'blog',['image'=>$im,'jsonld'=>$ld,'type'=>'article']);
?>
<section class="sec"><div class="wrap doc"><a class="back" href="blog.php">← Semua tulisan</a><p class="kw">Tulisan</p>
<h1 class="display" style="font-size:clamp(2rem,3.4vw + 1rem,3.2rem);line-height:1.1"><?=e($p['title'])?></h1>
<p class="muted" style="margin-top:.8rem"><?=date('j',(int)$p['created_at']).' '.[1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'][(int)date('n',(int)$p['created_at'])].date(' Y',(int)$p['created_at'])?> · <?=e($s['owner']??'')?></p>
<?php if($im):?><img src="<?=e($im)?>" alt="" style="margin-top:1.4rem;border-radius:var(--tr);width:100%;max-height:420px;object-fit:cover" decoding="async"><?php endif;?>
<div class="prose"><?=render_text($p['body'],$s)?></div>
<?php if($more):?><div style="margin-top:2.4rem;padding-top:1.4rem;border-top:1px solid var(--line)"><p class="kw">Tulisan lain</p><div class="legal" style="flex-direction:column;gap:.5rem"><?php foreach($more as $m):?><a href="tulisan.php?s=<?=e($m['slug'])?>" style="color:var(--accent);font-weight:600"><?=e($m['title'])?></a><?php endforeach;?></div></div><?php endif;?>
</div></section>
<?php page_foot($s);
