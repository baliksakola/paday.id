<?php
/* Beranda portal bertema sepeda: kenalan singkat dan tautan ke halaman lain. */

function hc_bike(string $class=''): string {
  return '<svg class="'.$class.'" viewBox="0 0 120 72" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
    .'<circle cx="24" cy="50" r="19"/><circle cx="96" cy="50" r="19"/>'
    .'<path d="M24 50 46 24h34L58 50H24M46 24l12 26M80 24l16 26M80 24l-4-12h10M39 16h14M46 24l-2-8"/>'
    .'<circle cx="58" cy="50" r="5"/></svg>';
}

/* Pesepeda: roda berputar dan kaki mengayuh selama melaju (dijalankan oleh home-route.js). */
function hc_cyclist(): string {
  $wheel=function(int $x): string {
    return '<circle cx="'.$x.'" cy="76" r="20"/><g stroke-width="1.5"><path d="M'.($x-18).' 76h36M'.$x.' 58v36M'.($x-13).' 63l26 26M'.($x+13).' 63l-26 26"/>'
      .'<animateTransform attributeName="transform" type="rotate" from="0 '.$x.' 76" to="360 '.$x.' 76" dur=".7s" repeatCount="indefinite"/></g>';
  };
  $leg=function(array $f,string $extra): string {
    $f[]=$f[0];
    return '<path d="'.$f[0].'" '.$extra.'><animate attributeName="d" values="'.implode(';',$f).'" dur=".7s" repeatCount="indefinite"/></path>';
  };
  $a=['M46 42L68 48L58 68','M46 42L72 56L66 76','M46 42L66 62L58 84','M46 42L60 56L50 76'];
  $b=[$a[2],$a[3],$a[0],$a[1]];
  return '<svg viewBox="0 0 120 100" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
    .$leg($b,'opacity=".4" stroke-width="5"')
    .$wheel(24).$wheel(96)
    .'<path d="M24 76L46 52H80L58 76H24M46 52L58 76M80 52L96 76M80 52L76 40h10M46 52v-7M40 45h12"/><circle cx="58" cy="76" r="5"/>'
    .'<path d="M46 40L66 24L82 40" stroke-width="7"/>'.$leg($a,'stroke-width="5.5"')
    .'<circle cx="74" cy="14" r="7" fill="currentColor"/><path class="hc-helmet" d="M65 12q8-13 19-1l-4 1q-7-4-15 0z"/></svg>';
}

function hc_portal(array $d): void { extract($d);
  $src=$heroPhotoUrl!==''?$heroPhotoUrl:($hasPhoto?$photoUrl:'');
  $file=$heroPhoto!==''?$heroPhoto:$photo;
  if($src!==''&&$file!==''&&is_file(__DIR__.'/../'.$file))$src.='?v='.filemtime(__DIR__.'/../'.$file);
  $stops=[
    ['katalog.php','Produk digital','Template & perangkat guru',false],
    ['layanan.php','Jasa & layanan','Website dan sistem',false],
    ['portfolio.php','Portfolio','Karya yang pernah dibuat',false]
  ];
  if($hasBlog)$stops[]=['blog.php','Blog','Tulisan terbaru',false];
  foreach(array_slice($links,0,4) as $l)$stops[]=[$l['url'],$l['title'],(string)parse_url($l['url'],PHP_URL_HOST),true];
  if($wa)$stops[]=['https://wa.me/'.$wa,'Hubungi saya','Finis: chat WhatsApp',true]; ?>
<section class="hc"><div class="hc-jersey" aria-hidden="true"></div><div class="hc-inner">
  <header class="hc-intro">
    <div class="hc-wheel">
      <div class="hc-gear" aria-hidden="true"></div>
      <div class="hc-spokes" aria-hidden="true"></div>
      <div class="hc-photo"><?php if($src!==''):?><img src="<?=e($src)?>" alt="Foto <?=e($owner)?>" fetchpriority="high" decoding="async"><?php else:?><?=hc_bike('hc-photo-bike')?><?php endif;?></div>
    </div>
    <div>
      <p class="hc-hello">Halo, saya</p>
      <h1><?=e($owner)?></h1>
      <p class="hc-role"><span>Guru Matematika</span><span>Pembuat Web</span><span>Pesepeda</span></p>
      <p class="hc-lead"><?=e($tagline)?></p>
      <svg class="hc-climb" viewBox="0 0 320 60" preserveAspectRatio="none" aria-hidden="true"><path class="hc-hill" d="M0 60L0 46L40 38L68 44L118 16L142 30L196 6L232 34L262 26L320 50L320 60Z"/><path class="hc-ridge" d="M0 46L40 38L68 44L118 16L142 30L196 6L232 34L262 26L320 50"/></svg>
    </div>
  </header>
  <p class="hc-start"><b>START</b> Ayo gowes, pilih tujuan</p>
  <nav class="hc-road" aria-label="Halaman" data-road>
    <svg class="hc-path" data-path aria-hidden="true"><path class="hc-asphalt"/><path class="hc-lane"/></svg>
    <span class="hc-rider" data-rider aria-hidden="true"><?=hc_cyclist()?></span>
    <ol><?php foreach($stops as $i=>[$url,$title,$desc,$external]): $finish=$wa&&$i===count($stops)-1; ?>
      <li><span class="hc-dot<?=$finish?' is-finish':''?>" data-dot aria-hidden="true"><?=$finish?'':'<em>KM</em>'.($i+1)?></span>
        <a class="hc-stop" href="<?=e($url)?>"<?=$external?' target="_blank" rel="noopener"':''?>><b><?=e($title)?></b><small><?=e($desc)?></small></a></li>
    <?php endforeach;?></ol>
  </nav>
  <?=social_links($s)?>
  <p class="hc-legal">© <?=date('Y')?> <?=e($s['site_name']??'')?><?php foreach($pages as $g):?> · <a href="halaman.php?s=<?=e($g['slug'])?>"><?=e($g['title'])?></a><?php endforeach;?></p>
</div></section>
<script src="assets/js/home-route.js?v=<?=@filemtime(__DIR__.'/../assets/js/home-route.js')?>" defer></script>
<?php }
