<?php
/* Beranda kartu: kenalan singkat dan tautan ke halaman lain. */

function hc_bike(string $class=''): string {
  return '<svg class="'.$class.'" viewBox="0 0 120 72" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
    .'<circle cx="24" cy="50" r="19"/><circle cx="96" cy="50" r="19"/>'
    .'<path d="M24 50 46 24h34L58 50H24M46 24l12 26M80 24l16 26M80 24l-4-12h10M39 16h14M46 24l-2-8"/>'
    .'<circle cx="58" cy="50" r="5"/></svg>';
}

function hc_icon(string $k): string {
  static $i=[
    'bag'=>'<path d="M5 8h14l-1 12H6L5 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
    'code'=>'<path d="M9 7l-5 5 5 5M15 7l5 5-5 5"/>',
    'work'=>'<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5h6v2M3 13h18"/>',
    'pen'=>'<path d="M4 20l1-4L16 5l3 3L8 19l-4 1Z"/>',
    'link'=>'<path d="M7 17 17 7M9 7h8v8"/>',
    'chat'=>'<path d="M4 5h16v11H9l-5 4V5Z"/>'
  ];
  return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$i[$k].'</svg>';
}

/* Ciri khas: roda sepeda dengan ban, pelek, jari-jari menyilang, dan poros. */
function hc_wheel(string $class): string {
  $spokes='';
  for($i=0;$i<28;$i++){
    $a=deg2rad($i*360/28); $b=$a+deg2rad($i%2?52:-52);
    $spokes.=sprintf('M%.1F %.1FL%.1F %.1F',100+9*cos($a),100+9*sin($a),100+84*cos($b),100+84*sin($b));
  }
  return '<svg class="'.$class.'" viewBox="0 0 200 200" fill="none" stroke="currentColor" aria-hidden="true">'
    .'<circle cx="100" cy="100" r="94" stroke-width="7"/><circle cx="100" cy="100" r="84" stroke-width="2"/>'
    .'<path d="'.$spokes.'" stroke-width=".8"/><circle cx="100" cy="100" r="10" stroke-width="3"/><circle cx="100" cy="100" r="3" fill="currentColor"/></svg>';
}

/* Sepeda balap utuh: roda berjari-jari, rangka, stang lengkung, gir, dan rantai. */
function hc_roadbike(): string {
  $wheel=function(int $x): string {
    $d='';
    for($i=0;$i<20;$i++){ $a=deg2rad($i*18); $b=$a+deg2rad($i%2?48:-48);
      $d.=sprintf('M%.1F %.1FL%.1F %.1F',$x+6*cos($a),122+6*sin($a),$x+47*cos($b),122+47*sin($b)); }
    return '<g class="hc-spin"><circle cx="'.$x.'" cy="122" r="53" stroke-width="5"/><circle cx="'.$x.'" cy="122" r="46" stroke-width="1.2"/><path d="'.$d.'" stroke-width=".7"/><circle cx="'.$x.'" cy="122" r="5"/></g>';
  };
  return '<svg class="hc-roadbike" viewBox="0 0 300 182" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
    .'<g class="hc-tyres">'.$wheel(62).$wheel(238).'</g>'
    .'<g class="hc-frame" stroke-width="5"><path d="M62 122H138L118 60H209L138 124M62 122L120 66M209 56L219 82M219 82Q226 108 238 122"/></g>'
    .'<path d="M118 60L113 45M97 43q16-4 33 1M209 56L207 45H229q17 1 15 16-2 12-17 10" stroke-width="4"/>'
    .'<circle cx="138" cy="124" r="17"/><circle cx="138" cy="124" r="4"/><circle cx="62" cy="122" r="10"/>'
    .'<path d="M62 112L138 107M62 132L138 141" stroke-width="1.6" stroke-dasharray="3 3"/>'
    .'<g class="hc-crank"><path d="M138 124L156 146M148 147h17M138 124L120 102M111 102h17"/></g>'
    .'<path class="hc-road-line" d="M4 178H296" stroke-width="2.5"/></svg>';
}

function hc_portal(array $d): void { extract($d);
  $src=$heroPhotoUrl!==''?$heroPhotoUrl:($hasPhoto?$photoUrl:'');
  $file=$heroPhoto!==''?$heroPhoto:$photo;
  if($src!==''&&$file!==''&&is_file(__DIR__.'/../'.$file))$src.='?v='.filemtime(__DIR__.'/../'.$file);
  $cards=[
    ['katalog.php','Produk digital','Template & perangkat guru','bag',false],
    ['layanan.php','Jasa & layanan','Website dan sistem','code',false],
    ['portfolio.php','Portfolio','Karya yang pernah dibuat','work',false]
  ];
  if($hasBlog)$cards[]=['blog.php','Blog','Tulisan terbaru','pen',false];
  foreach(array_slice($links,0,4) as $l)$cards[]=[$l['url'],$l['title'],(string)parse_url($l['url'],PHP_URL_HOST),'link',true];
  if($wa)$cards[]=['https://wa.me/'.$wa,'Hubungi saya','Chat WhatsApp','chat',true]; ?>
<section class="hc"><div class="hc-inner">
  <div class="hc-board">
    <header class="hc-me">
      <div class="hc-id">
      <div class="hc-photo"><?php if($src!==''):?><img src="<?=e($src)?>" alt="Foto <?=e($owner)?>" fetchpriority="high" decoding="async"><?php else:?><span class="hc-initial"><?=e(mb_strtoupper(mb_substr($owner,0,1)))?></span><?php endif;?></div>
      <div>
      <h1><?=e($owner)?></h1>
      <p class="hc-role">Guru Matematika · Pembuat Web</p>
      </div>
      </div>
      <p class="hc-lead"><?=e($tagline)?></p>
      <div class="hc-hobby"><?=hc_roadbike()?><span>Penyuka sepeda</span></div>
    </header>
    <nav class="hc-cards" aria-label="Halaman">
      <?php foreach($cards as $n=>[$url,$title,$desc,$icon,$external]):?>
      <a class="hc-card" style="--n:<?=$n?>" href="<?=e($url)?>"<?=$external?' target="_blank" rel="noopener"':''?>><i><?=hc_icon($icon)?></i><?=hc_wheel('hc-minwheel')?><span><b><?=e($title)?></b><small><?=e($desc)?></small></span></a>
      <?php endforeach;?>
    </nav>
  </div>
  <?=social_links($s)?>
  <p class="hc-legal">© <?=date('Y')?> <?=e($s['site_name']??'')?><?php foreach($pages as $g):?> · <a href="halaman.php?s=<?=e($g['slug'])?>"><?=e($g['title'])?></a><?php endforeach;?></p>
</div></section>
<?php }
