<?php
/* Beranda portal bertema sepeda: kenalan singkat dan tautan ke halaman lain. */

function hc_bike(string $class=''): string {
  return '<svg class="'.$class.'" viewBox="0 0 120 72" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
    .'<circle cx="24" cy="50" r="19"/><circle cx="96" cy="50" r="19"/>'
    .'<path d="M24 50 46 24h34L58 50H24M46 24l12 26M80 24l16 26M80 24l-4-12h10M39 16h14M46 24l-2-8"/>'
    .'<circle cx="58" cy="50" r="5"/></svg>';
}

function hc_link(string $url,string $title,string $desc,bool $external=false): void { ?>
<a class="hc-link" href="<?=e($url)?>"<?=$external?' target="_blank" rel="noopener"':''?>><span><b><?=e($title)?></b><small><?=e($desc)?></small></span><i aria-hidden="true"><?=$external?'↗':'→'?></i></a>
<?php }

function hc_portal(array $d): void { extract($d);
  $src=$heroPhotoUrl!==''?$heroPhotoUrl:($hasPhoto?$photoUrl:'');
  $file=$heroPhoto!==''?$heroPhoto:$photo;
  if($src!==''&&$file!==''&&is_file(__DIR__.'/../'.$file))$src.='?v='.filemtime(__DIR__.'/../'.$file); ?>
<section class="hc"><div class="hc-inner">
  <div class="hc-wheel">
    <div class="hc-photo"><?php if($src!==''):?><img src="<?=e($src)?>" alt="Foto <?=e($owner)?>" fetchpriority="high" decoding="async"><?php else:?><?=hc_bike('hc-photo-bike')?><?php endif;?></div>
  </div>
  <h1><?=e($owner)?></h1>
  <p class="hc-role">Guru Matematika · Pembuat Web · Pesepeda</p>
  <p class="hc-lead"><?=e($tagline)?></p>
  <div class="hc-route" aria-hidden="true"><i></i><?=hc_bike('hc-route-bike')?><i></i></div>
  <nav class="hc-links" aria-label="Halaman">
    <?php
    hc_link('katalog.php','Produk digital','Template dan administrasi guru');
    hc_link('layanan.php','Jasa & layanan','Website dan sistem');
    hc_link('portfolio.php','Portfolio','Karya yang pernah dibuat');
    if($hasBlog)hc_link('blog.php','Blog','Tulisan terbaru');
    foreach(array_slice($links,0,4) as $l)hc_link($l['url'],$l['title'],(string)parse_url($l['url'],PHP_URL_HOST),true);
    if($wa)hc_link('https://wa.me/'.$wa,'Hubungi saya','Chat lewat WhatsApp',true);
    ?>
  </nav>
  <?=social_links($s)?>
  <p class="hc-legal">© <?=date('Y')?> <?=e($s['site_name']??'')?><?php foreach($pages as $g):?> · <a href="halaman.php?s=<?=e($g['slug'])?>"><?=e($g['title'])?></a><?php endforeach;?></p>
</div></section>
<?php }
