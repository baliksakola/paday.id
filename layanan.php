<?php
require 'config.php'; require 'layout.php';
$s=settings($pdo);
$cats=$pdo->query('SELECT * FROM categories ORDER BY sort,id')->fetchAll();
$products=$pdo->query('SELECT * FROM products WHERE visible=1 ORDER BY category_id,sort,id')->fetchAll();
$grouped=[];foreach($products as $p)$grouped[(int)($p['category_id']??0)][]=$p;
$first=[];foreach($pdo->query('SELECT product_id,file FROM product_images ORDER BY sort,id') as $x)if(!isset($first[$x['product_id']])&&is_file(__DIR__.'/'.$x['file']))$first[$x['product_id']]=$x['file'];
$wa=preg_replace('/\D/','',$s['whatsapp']??'');
page_head($s,'Jasa & Produk Layanan | '.$s['site_name'],'Pilih layanan digital, lihat informasi lengkap, lalu tentukan langkah berikutnya.',false,'layanan');
?>
<section class="sec"><div class="wrap">
  <a class="back" href="/#layanan">← Kembali ke bagian layanan</a>
  <div class="sec-head"><p class="kw">DIGITAL SERVICES / PRODUCT LIST</p><h1 class="display" style="font-size:clamp(2.6rem,6vw,4.6rem)">Jasa &amp; Produk Layanan</h1><p class="lead">Pilih kebutuhan yang paling sesuai. Setiap layanan memiliki halaman informasi berisi ruang lingkup, harga, fitur, dan opsi demo atau preview sebelum Anda memesan.</p></div>
  <?php if($cats):?><nav class="catalog-jump" aria-label="Kategori layanan" style="display:flex;flex-wrap:wrap;gap:.55rem;margin:1.5rem 0 2.5rem"><?php foreach($cats as $c):if(empty($grouped[(int)$c['id']]))continue;?><a class="btn ghost" style="min-height:40px;padding:.45rem .9rem" href="#kategori-<?=$c['id']?>"><?=e($c['name'])?></a><?php endforeach;?></nav><?php endif;?>
  <?php foreach($cats as $c):$items=$grouped[(int)$c['id']]??[];if(!$items)continue;?>
    <section id="kategori-<?=$c['id']?>" class="catalog-category" style="padding-top:1rem;margin-top:1.5rem">
      <div class="sec-head"><p class="kw">KATEGORI / <?=e($c['name'])?></p><h2 class="h2"><?=e($c['name'])?></h2><?php if(trim((string)$c['description'])!==''):?><p><?=e($c['description'])?></p><?php endif;?></div>
      <div class="prob-grid"><?php foreach($items as $p)product_card($p,$first[$p['id']]??null,$wa);?></div>
    </section>
  <?php endforeach;?>
  <?php $uncategorized=$grouped[0]??[];if($uncategorized):?><section class="catalog-category" style="padding-top:1rem;margin-top:1.5rem"><div class="sec-head"><p class="kw">LAINNYA</p><h2 class="h2">Layanan lainnya</h2></div><div class="prob-grid"><?php foreach($uncategorized as $p)product_card($p,$first[$p['id']]??null,$wa);?></div></section><?php endif;?>
  <?php if(!$products):?><div class="card" style="margin-top:2rem;padding:2rem"><h2>Belum ada layanan yang diterbitkan</h2><p class="muted" style="margin-top:.5rem">Layanan akan muncul setelah produk ditambahkan dan diaktifkan dari dashboard admin.</p></div><?php endif;?>
</div></section>
<?php page_foot($s);
