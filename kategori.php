<?php
require 'config.php'; require 'layout.php';
$s=settings($pdo);
$st=$pdo->prepare('SELECT * FROM categories WHERE slug=?');$st->execute([$_GET['s']??'']);
$cat=$st->fetch();
if(!$cat){header('Location: /');exit;}
$ps=$pdo->prepare('SELECT * FROM products WHERE category_id=? AND visible=1 ORDER BY sort,id');$ps->execute([$cat['id']]);
$items=$ps->fetchAll();
$first=[];foreach($pdo->query('SELECT product_id,file FROM product_images ORDER BY sort,id') as $x){if(!isset($first[$x['product_id']])&&is_file(__DIR__.'/'.$x['file']))$first[$x['product_id']]=$x['file'];}
$wa=preg_replace('/\D/','',$s['whatsapp']??'');
$catUrl=site_base().'/kategori.php?s='.rawurlencode((string)$cat['slug']);
$catLd=['@context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>[
 ['@type'=>'ListItem','position'=>1,'name'=>'Beranda','item'=>site_base().'/'],
 ['@type'=>'ListItem','position'=>2,'name'=>'Katalog Produk','item'=>site_base().'/katalog.php'],
 ['@type'=>'ListItem','position'=>3,'name'=>$cat['name'],'item'=>$catUrl]
]];
page_head($s,$cat['name'].' | '.$s['site_name'],$cat['description'],false,'katalog',['jsonld'=>$catLd]);
?>
<section class="sec"><div class="wrap">
<a class="back" href="katalog.php">← Kembali ke katalog</a>
<p class="kw">Himpunan</p>
<div class="page-head"><span class="ico-wrap big"><?=icon_svg($cat['icon']??'box')?></span><div><h1 class="display" style="font-size:clamp(2rem,3vw + 1rem,3.2rem)"><?=e($cat['name'])?></h1><p class="muted" style="margin-top:.4rem;font:italic 1.05rem var(--math)">n(<?=e($cat['name'])?>) = <?=count($items)?></p></div></div>
<p class="lead"><?=e($cat['description'])?></p>
<div class="prob-grid" style="margin-top:2.2rem">
<?php foreach($items as $p)product_card($p,$first[$p['id']]??null,$wa);?></div>
<?php if(!$items):?><p class="muted" style="margin-top:2rem;font:italic 1.1rem var(--math)">Himpunan kosong (∅) — belum ada produk di kategori ini.</p><?php endif;?>
</div></section>
<?php page_foot($s);
