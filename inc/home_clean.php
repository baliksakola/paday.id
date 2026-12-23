<?php
/* Beranda portal bertema sepeda: kenalan singkat dan tautan ke halaman lain. */

function hc_bike(string $class=''): string {
  return '<svg class="'.$class.'" viewBox="0 0 120 72" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
    .'<circle cx="24" cy="50" r="19"/><circle cx="96" cy="50" r="19"/>'
    .'<path d="M24 50 46 24h34L58 50H24M46 24l12 26M80 24l16 26M80 24l-4-12h10M39 16h14M46 24l-2-8"/>'
    .'<circle cx="58" cy="50" r="5"/></svg>';
}

function hc_portal(array $d): void { extract($d);
  $src=$heroPhotoUrl!==''?$heroPhotoUrl:($hasPhoto?$photoUrl:'');
  $file=$heroPhoto!==''?$heroPhoto:$photo;
  if($src!==''&&$file!==''&&is_file(__DIR__.'/../'.$file))$src.='?v='.filemtime(__DIR__.'/../'.$file);
  $stops=[
    ['katalog.php','Produk digital','Template dan administrasi guru',false],
    ['layanan.php','Jasa & layanan','Website dan sistem',false],
    ['portfolio.php','Portfolio','Karya yang pernah dibuat',false]
  ];
  if($hasBlog)$stops[]=['blog.php','Blog','Tulisan terbaru',false];
  foreach(array_slice($links,0,4) as $l)$stops[]=[$l['url'],$l['title'],(string)parse_url($l['url'],PHP_URL_HOST),true];
  if($wa)$stops[]=['https://wa.me/'.$wa,'Hubungi saya','Garis finis: ngobrol lewat WhatsApp',true]; ?>
<section class="hc"><div class="hc-inner">
  <header class="hc-intro">
    <div class="hc-wheel">
      <div class="hc-spokes" aria-hidden="true"></div>
      <div class="hc-photo"><?php if($src!==''):?><img src="<?=e($src)?>" alt="Foto <?=e($owner)?>" fetchpriority="high" decoding="async"><?php else:?><?=hc_bike('hc-photo-bike')?><?php endif;?></div>
    </div>
    <div>
      <p class="hc-hello">Halo, saya</p>
      <h1><?=e($owner)?></h1>
      <p class="hc-role"><span>Guru Matematika</span><span>Pembuat Web</span><span>Pesepeda</span></p>
      <p class="hc-lead"><?=e($tagline)?></p>
    </div>
  </header>
  <p class="hc-start"><b>START</b> Pilih pemberhentian Anda</p>
  <nav class="hc-road" aria-label="Halaman" data-road>
    <svg class="hc-path" data-path aria-hidden="true"><path class="hc-asphalt"/><path class="hc-lane"/></svg>
    <span class="hc-rider" data-rider aria-hidden="true"><?=hc_bike()?></span>
    <ol><?php foreach($stops as $i=>[$url,$title,$desc,$external]): $finish=$wa&&$i===count($stops)-1; ?>
      <li><span class="hc-dot<?=$finish?' is-finish':''?>" data-dot aria-hidden="true"><?=$finish?'':$i+1?></span>
        <a class="hc-stop" href="<?=e($url)?>"<?=$external?' target="_blank" rel="noopener"':''?>><b><?=e($title)?></b><small><?=e($desc)?></small></a></li>
    <?php endforeach;?></ol>
  </nav>
  <?=social_links($s)?>
  <p class="hc-legal">© <?=date('Y')?> <?=e($s['site_name']??'')?><?php foreach($pages as $g):?> · <a href="halaman.php?s=<?=e($g['slug'])?>"><?=e($g['title'])?></a><?php endforeach;?></p>
</div></section>
<script src="assets/js/home-route.js?v=<?=@filemtime(__DIR__.'/../assets/js/home-route.js')?>" defer></script>
<?php }
