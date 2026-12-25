<?php
require 'config.php'; require 'layout.php';
$s=settings($pdo);
$cats=$pdo->query('SELECT * FROM categories ORDER BY sort,id')->fetchAll();
$products=$pdo->query('SELECT * FROM products WHERE visible=1 ORDER BY category_id,sort,id')->fetchAll();
$grouped=[];foreach($products as $p)$grouped[(int)($p['category_id']??0)][]=$p;
$first=[];foreach($pdo->query('SELECT product_id,file FROM product_images ORDER BY sort,id') as $x)if(!isset($first[$x['product_id']])&&is_file(__DIR__.'/'.$x['file']))$first[$x['product_id']]=$x['file'];
$wa=preg_replace('/\D/','',$s['whatsapp']??'');
$serviceCount=count($products);$categoryCount=count(array_filter($cats,fn($c)=>!empty($grouped[(int)$c['id']])));
page_head($s,'Jasa & Produk Layanan | '.$s['site_name'],'Layanan kreatif digital, website, aplikasi, sistem, dan produk digital dari Paday.',false,'layanan');
?>
<main class="pd50-page pd50-services">
  <section class="pd50-hero">
    <div class="pd50-wrap">
      <a class="pd50-back" href="/">← Kembali ke beranda</a>
      <div class="pd50-hero-grid">
        <div>
          <p class="pd50-kicker">PADAY® / CREATIVE DIGITAL STUDIO</p>
          <h1>Ide baik.<br><em>Eksekusi nyata.</em></h1>
          <p class="pd50-intro">Saya membantu mengubah kebutuhan dan gagasan menjadi pengalaman digital yang berguna—mulai dari website personal, website bisnis, sampai aplikasi dan sistem sesuai kebutuhan.</p>
          <div class="pd50-actions"><a class="pd50-button pd50-button-dark" href="#daftar-layanan">Jelajahi layanan <span>↘</span></a><?php if($wa):?><a class="pd50-text-link" href="https://wa.me/<?=$wa?>?text=Halo%20Paday,%20saya%20ingin%20berdiskusi%20tentang%20layanan%20digital." target="_blank" rel="noopener">Diskusikan kebutuhan ↗</a><?php endif;?></div>
        </div>
        <aside class="pd50-hero-note"><span class="pd50-note-mark">✳</span><p class="pd50-kicker">HOW I WORK</p><p class="pd50-note-title">Dibuat dengan rasa ingin tahu, ketelitian, dan pengalaman nyata.</p><div class="pd50-note-bottom"><span>DESIGN</span><span>DEVELOPMENT</span><span>DELIVERY</span></div></aside>
      </div>
      <div class="pd50-stats"><div><b><?=number_format($serviceCount,0,',','.')?></b><span>produk & layanan aktif</span></div><div><b><?=number_format($categoryCount,0,',','.')?></b><span>kategori layanan</span></div><div><b>01—∞</b><span>ide untuk dikembangkan</span></div></div>
    </div>
  </section>
  <section class="pd50-service-intro" id="daftar-layanan"><div class="pd50-wrap"><div class="pd50-section-head"><div><p class="pd50-kicker">WHAT I CAN HELP WITH</p><h2>Pilih titik<br>mulainya.</h2></div><p>Setiap kebutuhan punya konteks yang berbeda. Lihat detail layanan, fitur, harga, serta opsi demo atau preview sebelum menentukan langkah berikutnya.</p></div>
    <?php if($cats):?><nav class="pd50-category-nav" aria-label="Pilih kategori layanan"><?php foreach($cats as $c):if(empty($grouped[(int)$c['id']]))continue;?><a href="#kategori-<?=$c['id']?>"><?=e($c['name'])?><span>↘</span></a><?php endforeach;?></nav><?php endif;?>
  </div></section>
  <section class="pd50-service-list"><div class="pd50-wrap">
    <?php foreach($cats as $idx=>$c):$items=$grouped[(int)$c['id']]??[];if(!$items)continue;?>
      <section id="kategori-<?=$c['id']?>" class="pd50-category-block"><div class="pd50-category-heading"><span class="pd50-index"><?=str_pad((string)($idx+1),2,'0',STR_PAD_LEFT)?></span><div><p class="pd50-kicker">SERVICE CATEGORY</p><h2><?=e($c['name'])?></h2><?php if(trim((string)$c['description'])!==''):?><p><?=e($c['description'])?></p><?php endif;?></div><span class="pd50-count"><?=count($items)?> ITEM<?=count($items)>1?'S':''?></span></div><div class="prob-grid pd50-product-grid"><?php foreach($items as $p)product_card($p,$first[$p['id']]??null,$wa,true);?></div></section>
    <?php endforeach;?>
    <?php $uncategorized=$grouped[0]??[];if($uncategorized):?><section class="pd50-category-block"><div class="pd50-category-heading"><span class="pd50-index">+</span><div><p class="pd50-kicker">MORE TO EXPLORE</p><h2>Layanan lainnya</h2></div><span class="pd50-count"><?=count($uncategorized)?> ITEMS</span></div><div class="prob-grid pd50-product-grid"><?php foreach($uncategorized as $p)product_card($p,$first[$p['id']]??null,$wa,true);?></div></section><?php endif;?>
    <?php if(!$products):?><div class="pd50-empty"><span>✳</span><h2>Ruang untuk ide berikutnya.</h2><p>Produk dan layanan akan ditampilkan di sini setelah diterbitkan melalui dashboard admin.</p></div><?php endif;?>
  </div></section>
  <section class="pd50-bottom-cta"><div class="pd50-wrap pd50-cta-inner"><div><p class="pd50-kicker">HAVE A PROJECT IN MIND?</p><h2>Belum yakin harus mulai dari mana?</h2><p>Ceritakan kebutuhan Anda. Kita petakan solusi yang paling masuk akal, tanpa harus langsung memutuskan semuanya.</p></div><?php if($wa):?><a class="pd50-button pd50-button-lime" href="https://wa.me/<?=$wa?>?text=Halo%20Paday,%20saya%20ingin%20konsultasi%20tentang%20proyek%20digital." target="_blank" rel="noopener">Mulai percakapan ↗</a><?php endif;?></div></section>
</main>
<?php page_foot($s);
