<?php
/* Beranda ringkas bertema sepeda. Teks, foto, produk, dan karya tetap diatur dari admin. */

function hc_bike(string $class=''): string {
  return '<svg class="'.$class.'" viewBox="0 0 120 72" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
    .'<circle cx="24" cy="50" r="19"/><circle cx="96" cy="50" r="19"/>'
    .'<path d="M24 50 46 24h34L58 50H24M46 24l12 26M80 24l16 26M80 24l-4-12h10M39 16h14M46 24l-2-8"/>'
    .'<circle cx="58" cy="50" r="5"/></svg>';
}

function hc_route(): void { ?>
<div class="hc-route" aria-hidden="true"><div class="wrap"><i></i><?=hc_bike('hc-route-bike')?><i></i></div></div>
<?php }

function hc_head(string $kicker,string $title,string $link='',string $label=''): void { ?>
<div class="hc-head"><div><p class="hc-kicker"><?=e($kicker)?></p><h2><?=e($title)?></h2></div>
<?php if($link!==''):?><a class="hc-more" href="<?=e($link)?>"><?=e($label)?> →</a><?php endif;?></div>
<?php }

function hc_hero($d){ extract($d);
  $src=$heroPhotoUrl!==''?$heroPhotoUrl:($hasPhoto?$photoUrl:'');
  $file=$heroPhoto!==''?$heroPhoto:$photo;
  if($src!==''&&$file!==''&&is_file(__DIR__.'/../'.$file))$src.='?v='.filemtime(__DIR__.'/../'.$file); ?>
<section class="hc-hero" id="beranda"><div class="wrap hc-hero-grid">
  <div>
    <p class="hc-kicker"><?=e($owner)?> · Guru, pembuat web, pesepeda</p>
    <h1><?=e(home_text($s,'home_hero_title'))?> <em><?=e(home_text($s,'home_hero_accent'))?></em></h1>
    <p class="hc-lead"><?=nl2br(e(home_text($s,'home_hero_lead')))?></p>
    <div class="hc-actions">
      <a class="hc-btn hc-btn-main" href="<?=e($s['home_hero_cta_primary_url']??'#layanan')?>"><?=e(home_text($s,'home_hero_cta_primary'))?></a>
      <a class="hc-btn" href="<?=e($s['home_hero_cta_secondary_url']??'portfolio.php')?>"><?=e(home_text($s,'home_hero_cta_secondary'))?></a>
    </div>
  </div>
  <div class="hc-wheel">
    <div class="hc-photo"><?php if($src!==''):?><img src="<?=e($src)?>" alt="Foto <?=e($owner)?>" fetchpriority="high" decoding="async"><?php else:?><?=hc_bike('hc-photo-bike')?><?php endif;?></div>
  </div>
</div></section>
<?php hc_route(); }

function hc_products($d){ extract($d);
  if(!$homeProducts)return; ?>
<section class="hc-section" id="jelajahi-produk"><div class="wrap">
  <?php hc_head('Produk digital',home_text($s,'home_featured_title'),'katalog.php','Semua produk');?>
  <div class="hc-grid hc-grid-4"><?php foreach(array_slice($homeProducts,0,4) as $p): $img=$homeProductImages[$p['id']]??''; ?>
    <a class="hc-card hc-product" href="produk.php?id=<?=(int)$p['id']?>">
      <span class="hc-thumb"><?php if($img):?><img src="<?=e($img)?>" alt="" loading="lazy" decoding="async"><?php else:?><?=hc_bike('hc-thumb-bike')?><?php endif;?></span>
      <b><?=e($p['name'])?></b>
      <span class="hc-price"><?=(int)$p['price']===0?'Gratis':e(rp($p['price']))?></span>
    </a><?php endforeach;?></div>
</div></section>
<?php }

function hc_services($d){ extract($d); ?>
<section class="hc-section" id="layanan"><div class="wrap">
  <?php hc_head('Layanan',home_text($s,'home_services_title'),'layanan.php','Detail layanan');?>
  <div class="hc-grid hc-grid-3"><?php for($i=1;$i<=3;$i++):?>
    <article class="hc-card"><h3><?=e(home_text($s,'home_service'.$i.'_title'))?></h3><p><?=nl2br(e(home_text($s,'home_service'.$i.'_desc')))?></p></article>
  <?php endfor;?></div>
</div></section>
<?php }

function hc_works($d){ extract($d);
  if(!$links)return; ?>
<section class="hc-section" id="portfolio"><div class="wrap">
  <?php hc_head('Karya',home_text($s,'home_portfolio_title'),'portfolio.php','Semua karya');?>
  <div class="hc-grid hc-grid-3"><?php foreach(array_slice($links,0,3) as $l): $img=$l['image']??''; ?>
    <a class="hc-card hc-product" href="<?=e($l['url'])?>" target="_blank" rel="noopener">
      <span class="hc-thumb"><?php if($img&&is_file(__DIR__.'/../'.$img)):?><img src="<?=e($img)?>" alt="" loading="lazy" decoding="async"><?php else:?><?=hc_bike('hc-thumb-bike')?><?php endif;?></span>
      <b><?=e($l['title'])?></b><span class="hc-price"><?=e((string)parse_url($l['url'],PHP_URL_HOST))?></span>
    </a><?php endforeach;?></div>
</div></section>
<?php }

function hc_about($d){ extract($d);
  $about=trim((string)($s['about']??'')); hc_route(); ?>
<section class="hc-section" id="profil"><div class="wrap"><div class="hc-ride">
  <?=hc_bike('hc-ride-bike')?>
  <div>
    <p class="hc-kicker">Di luar layar</p>
    <h2><?=e(home_text($s,'home_fact3_title'))?></h2>
    <p><?=nl2br(e(home_text($s,'home_fact3_desc')))?></p>
    <?php if($about!==''):?><p class="hc-about"><?=nl2br(e($about))?></p><?php endif;?>
  </div>
</div></div></section>
<?php }

function hc_contact($d){ extract($d); ?>
<section class="hc-section hc-contact" id="kontak"><div class="wrap">
  <h2><?=e(home_text($s,'home_contact_title'))?> <em><?=e(home_text($s,'home_contact_accent'))?></em></h2>
  <p><?=e(home_text($s,'home_contact_copy'))?></p>
  <div class="hc-actions">
    <?php if($wa):?><a class="hc-btn hc-btn-main" href="https://wa.me/<?=e($wa)?>?text=<?=rawurlencode('Halo, saya ingin konsultasi kebutuhan website atau produk digital.')?>">Chat WhatsApp</a>
    <?php else:?><a class="hc-btn hc-btn-main" href="mailto:<?=e($s['email']??'')?>">Hubungi saya</a><?php endif;?>
    <a class="hc-btn" href="katalog.php"><?=e(home_text($s,'home_contact_catalog'))?></a>
  </div>
</div></section>
<?php }
