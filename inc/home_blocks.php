<?php
/* Bagian beranda (pita warna) yang bisa diurutkan & disembunyikan dari admin */
function band_class(){static $n=3;$c='c'.((($n-1)%6)+1);$n++;return $c;}
function shape($t,$k,$css){return '<i class="sh '.$t.'" style="--k:var(--p'.$k.');'.$css.'" aria-hidden="true"></i>';}
function hhead($kw,$title,$sub='',$right=''){?>
<div class="hhead" data-reveal><div><p class="kw"><?=e($kw)?></p><h2 class="h2"><?=e($title)?></h2><?php if($sub!==''):?><p class="muted"><?=e($sub)?></p><?php endif;?></div><?=$right?></div>
<?php }
function blk_services($d){extract($d);$serviceUrl='layanan.php';?>
<section class="creative-section creative-services" id="layanan"><div class="wrap">
  <div class="creative-section-heading"><div><p class="creative-kicker"><?=e(home_text($s,'home_services_kicker'))?></p><h2><?=e(home_text($s,'home_services_title'))?></h2></div><p class="creative-section-intro"><?=e(home_text($s,'home_services_subtitle'))?></p></div>
  <div class="creative-services-grid">
    <article class="creative-service service-blue" data-reveal><span class="creative-service-no">01</span><div class="creative-service-icon">&lt;/&gt;</div><h3><?=e(home_text($s,'home_service1_title'))?></h3><p><?=nl2br(e(home_text($s,'home_service1_desc')))?></p><a href="<?=e($serviceUrl)?>" class="creative-text-link"><?=e(home_text($s,'home_service1_link'))?> <b>↗</b></a></article>
    <article class="creative-service service-yellow" data-reveal><span class="creative-service-no">02</span><div class="creative-service-icon">▦</div><h3><?=e(home_text($s,'home_service2_title'))?></h3><p><?=nl2br(e(home_text($s,'home_service2_desc')))?></p><a href="<?=e($serviceUrl)?>" class="creative-text-link"><?=e(home_text($s,'home_service2_link'))?> <b>↗</b></a></article>
    <article class="creative-service service-pink" data-reveal><span class="creative-service-no">03</span><div class="creative-service-icon">✳</div><h3><?=e(home_text($s,'home_service3_title'))?></h3><p><?=nl2br(e(home_text($s,'home_service3_desc')))?></p><a href="<?=e($serviceUrl)?>" class="creative-text-link"><?=e(home_text($s,'home_service3_link'))?> <b>↗</b></a></article>
  </div>
</div></section>
<?php }
function blk_discover($d){extract($d);if(empty($homeProducts))return;?>
<section class="home-discovery" id="jelajahi-produk" aria-labelledby="home-discovery-title"><div class="wrap">
  <div class="home-discovery-head"><div><p class="creative-kicker">JELAJAHI PADAY.ID</p><h2 id="home-discovery-title"><?=e(home_text($s,'home_discovery_title'))?></h2><p class="home-discovery-sub"><?=e(home_text($s,'home_discovery_subtitle'))?></p></div><a class="home-discovery-all" href="katalog.php">Lihat semua produk <span aria-hidden="true">↗</span></a></div>
  <div class="home-discovery-tools" role="search"><label class="home-discovery-search"><span class="sr-only">Cari produk</span><span aria-hidden="true">⌕</span><input type="search" data-home-product-search placeholder="Cari template, aplikasi, administrasi..." autocomplete="off" aria-controls="home-discovery-grid"></label><div class="home-discovery-tools-meta"><span class="home-discovery-count" data-home-product-count aria-live="polite"><?=count($homeProducts)?> produk ditampilkan</span><button type="button" class="home-wishlist-filter" data-home-wishlist-filter aria-pressed="false"><span aria-hidden="true">♡</span> Favorit saya <b data-home-wishlist-count>0</b></button></div></div>
  <?php if(!empty($homeProductCategories)):?><div class="home-discovery-filters" role="group" aria-label="Filter kategori produk"><button type="button" class="home-discovery-filter is-active" data-home-category="all" aria-pressed="true">Semua</button><?php foreach($homeProductCategories as $c):?><button type="button" class="home-discovery-filter" data-home-category="<?= (int)$c['id']?>" aria-pressed="false"><?=e($c['name'])?></button><?php endforeach;?></div><?php endif;?>
  <div class="home-discovery-grid" id="home-discovery-grid" data-home-product-grid><?php foreach($homeProducts as $p):$pi=$homeProductImages[$p['id']]??null;product_card($p,$pi,$wa,true,true);endforeach;?></div>
  <p class="home-discovery-empty" data-home-product-empty hidden>Tidak ada produk yang cocok. Coba kata kunci atau kategori lain.</p>
  <div class="home-personal-shelves">
    <section class="home-personal-shelf" data-home-recent-section hidden aria-labelledby="home-recent-title"><div class="home-personal-heading"><div><p class="creative-kicker">LANJUTKAN JELAJAHI</p><h3 id="home-recent-title">Baru kamu lihat</h3></div><button type="button" data-home-recent-clear>Hapus riwayat</button></div><div class="home-mini-grid" data-home-recent-list></div></section>
    <section class="home-personal-shelf" data-home-recommend-section hidden aria-labelledby="home-recommend-title"><div class="home-personal-heading"><div><p class="creative-kicker">DIPILIH BERDASARKAN MINAT</p><h3 id="home-recommend-title">Mungkin kamu juga suka</h3><p>Produk lain dari kategori yang terakhir kamu jelajahi.</p></div></div><div class="home-mini-grid" data-home-recommend-list></div></section>
  </div>
  <dialog class="home-quick-dialog" data-home-quick-dialog aria-labelledby="home-quick-title">
    <div class="home-quick-panel">
      <button type="button" class="home-quick-close" data-home-quick-close aria-label="Tutup pratinjau">×</button>
      <div class="home-quick-main">
        <div class="home-quick-media"><img data-home-quick-image alt="" hidden><div class="home-quick-placeholder" data-home-quick-placeholder aria-hidden="true">PADAY.ID</div></div>
        <div class="home-quick-info">
          <p class="creative-kicker" data-home-quick-category>PRODUK DIGITAL</p>
          <span class="home-quick-badge" data-home-quick-badge hidden></span>
          <h3 id="home-quick-title" data-home-quick-name></h3>
          <p data-home-quick-description></p>
          <div class="home-quick-price" data-home-quick-price></div>
          <a class="creative-btn creative-btn-primary" data-home-quick-link href="katalog.php">Lihat detail produk <span>↗</span></a>
        </div>
      </div>
      <div class="home-quick-related" data-home-quick-related-wrap hidden><h4>Produk lain dalam kategori ini</h4><div data-home-quick-related></div></div>
    </div>
  </dialog>
  <div class="home-compare-bar" data-home-compare-bar hidden><span><b data-home-compare-count>0</b> produk dipilih untuk dibandingkan</span><div><button type="button" data-home-compare-clear>Hapus pilihan</button><button type="button" class="is-primary" data-home-compare-open>Bandingkan sekarang</button></div></div>
  <dialog class="home-compare-dialog" data-home-compare-dialog aria-labelledby="home-compare-title"><div class="home-compare-panel"><button type="button" class="home-quick-close" data-home-compare-close aria-label="Tutup perbandingan">×</button><p class="creative-kicker">PADAY.ID / PERBANDINGAN</p><h3 id="home-compare-title">Bandingkan produk</h3><div class="home-compare-content" data-home-compare-content></div></div></dialog>
  <div class="home-action-toast" data-home-action-toast role="status" aria-live="polite"></div>
</div></section>
<?php }

function blk_featured($d){extract($d);if(!$feat)return;?>
<section class="band retro-featured" id="produk-pilihan"><div class="wrap"><?php hhead(home_text($s,'home_featured_kicker'),home_text($s,'home_featured_title'),home_text($s,'home_featured_subtitle'));?>
<div class="home-carousel-shell" data-home-carousel>
  <div class="pgrid fresh-product-grid home-product-track" data-carousel-track tabindex="0" aria-label="Produk pilihan">
    <?php foreach($feat as $p):$pi=$fimg[$p['id']]??null;product_card($p,$pi,$wa);endforeach;?>
  </div>
  <?php if(count($feat)>2):?><div class="home-carousel-controls"><span class="home-carousel-hint">Geser untuk melihat produk lainnya</span><div><button type="button" data-carousel-prev aria-label="Produk sebelumnya">←</button><button type="button" data-carousel-next aria-label="Produk berikutnya">→</button></div></div><?php endif;?>
</div></div></section>
<?php }
function blk_portal($d){extract($d);if(!$links)return;$featuredLinks=array_slice($links,0,3);?>
<section class="creative-section creative-portfolio" id="portfolio"><div class="wrap">
  <div class="creative-section-heading"><div><p class="creative-kicker"><?=e(home_text($s,'home_portfolio_kicker'))?></p><h2><?=e(home_text($s,'home_portfolio_title'))?></h2></div><p class="creative-section-intro"><?=e(home_text($s,'home_portfolio_subtitle'))?></p></div>
  <div class="creative-work-grid"><?php foreach($featuredLinks as $i=>$l):$im=$l['image']??'';?>
    <a class="creative-work work-<?=($i+1)?>" data-reveal href="<?=e($l['url'])?>" target="_blank" rel="noopener">
      <div class="creative-work-image"><?php if($im&&is_file(__DIR__.'/../'.$im)):?><img src="<?=e($im)?>" alt="Tampilan <?=e($l['title'])?>" loading="lazy" decoding="async"><?php else:?><div class="creative-work-placeholder"><span><?=['01','02','03'][$i]?></span><b>&lt;/&gt;</b></div><?php endif;?></div>
      <div class="creative-work-meta"><span class="creative-work-index">SELECTED WORK / 0<?=($i+1)?></span><b><?=e($l['title'])?></b><span><?=e((string)parse_url($l['url'],PHP_URL_HOST))?> <i>↗</i></span></div>
    </a><?php endforeach;?></div>
  <?php if(count($links)>3):?><div class="creative-section-more"><a class="creative-text-link" href="portfolio.php">Lihat semua karya <b>↗</b></a></div><?php endif;?>
</div></section>
<?php }
function blk_steps($d){extract($d);if(!$steps)return;?>
<section class="band <?=band_class()?>" id="cara"><?=shape('q',6,'width:56px;height:56px;right:7%;top:100px;animation-delay:-1s')?><div class="wrap"><?php hhead(home_text($s,'home_steps_kicker'),home_text($s,'home_steps_title'),home_text($s,'home_steps_subtitle'));?>
<div class="stepgrid"><?php foreach($steps as $n=>[$t,$dd,$ic]):?><div class="step" data-reveal style="--c:var(--p<?=($n*2)%6+1?>)"><span class="num"><?=$n+1?></span><h3><?=e($t)?></h3><p><?=e($dd)?></p></div><?php endforeach;?></div></div></section>
<?php }
function blk_about($d){extract($d);$about=trim((string)($s['about']??''));if($about==='')return;?>
<section class="creative-section creative-about" id="profil"><div class="wrap creative-about-layout">
  <div class="creative-about-intro" data-reveal><p class="creative-kicker"><?=e(home_text($s,'home_about_kicker'))?></p><h2><?=e(home_text($s,'home_about_title'))?></h2><p class="creative-about-copy"><?=nl2br(e($about))?></p><div class="creative-about-signature"><span><?=e($s['site_name']??'DAYANG FRESH')?></span><i></i><small><?=e($s['owner']??$s['site_name'])?></small></div></div>
  <div class="creative-about-list"><?php for($fi=1;$fi<=4;$fi++):?><article class="creative-about-item" data-reveal><span class="creative-about-number">0<?=$fi?></span><div><small><?=e(home_text($s,'home_fact'.$fi.'_label'))?></small><b><?=e(home_text($s,'home_fact'.$fi.'_title'))?></b><p><?=e(home_text($s,'home_fact'.$fi.'_desc'))?></p></div><span class="creative-about-symbol"><?=['∑','&lt;/&gt;','↗','♫'][$fi-1]?></span></article><?php endfor;?></div>
</div></section>
<?php }

function blk_quote($d){extract($d);if(!$tests)return;?>
<section class="band fresh-testimonial-band" id="testimoni"><div class="wrap"><?php hhead(home_text($s,'home_testimonials_kicker'),home_text($s,'home_testimonials_title'),home_text($s,'home_testimonials_subtitle'));?>
<div class="home-carousel-shell" data-home-carousel>
<div class="fresh-testimonial-grid home-testimonial-track" data-carousel-track tabindex="0" aria-label="Testimoni pelanggan"><?php foreach($tests as $n=>$t):?><article class="fresh-testimonial" data-reveal><span class="fresh-quote-mark">//</span><blockquote><?=nl2br(e($t['body']))?></blockquote><div class="fresh-quote-author"><span><?=e(strtoupper(substr(trim((string)$t['name']),0,1)?:'P'))?></span><div><b><?=e($t['name'])?></b><?php if(trim((string)$t['role'])!==''):?><small><?=e($t['role'])?></small><?php endif;?></div></div></article><?php endforeach;?></div>
<?php if(count($tests)>2):?><div class="home-carousel-controls"><span class="home-carousel-hint">Geser untuk membaca testimoni lainnya</span><div><button type="button" data-carousel-prev aria-label="Testimoni sebelumnya">←</button><button type="button" data-carousel-next aria-label="Testimoni berikutnya">→</button></div></div><?php endif;?>
</div></div></section>
<?php }
function blk_faq($d){extract($d);if(!$faqs)return;?>
<section class="band <?=band_class()?>" id="faq"><div class="wrap"><?php hhead(home_text($s,'home_faq_kicker'),home_text($s,'home_faq_title'),home_text($s,'home_faq_subtitle'));?>
<div class="t-faq" data-reveal><div class="faq"><?php foreach($faqs as $f):?><details><summary><?=e($f['q'])?></summary><p><?=nl2br(e($f['ans']))?></p></details><?php endforeach;?></div></div></div></section>
<?php }
function blk_blog($d){extract($d);if(!$posts)return;?>
<section class="band <?=band_class()?>" id="catatan"><div class="wrap"><?php hhead(home_text($s,'home_blog_kicker'),home_text($s,'home_blog_title'),'','<a class="link" href="blog.php">'.e(home_text($s,'home_blog_view_all')).' →</a>');?>
<div class="pgrid"><?php foreach($posts as $p):$im=$p['image']&&is_file(__DIR__.'/../'.$p['image'])?$p['image']:'';?>
<article class="prob mini" data-reveal><a class="thumb" href="tulisan.php?s=<?=e($p['slug'])?>" tabindex="-1" aria-hidden="true"><?php if($im):?><img src="<?=e($im)?>" alt="" loading="lazy" decoding="async"><?php else:?><span class="ph"><?=icon_svg('pencil')?></span><?php endif;?></a>
<span class="muted" style="font-size:.85rem"><?=date('j M Y',(int)$p['created_at'])?></span><h3><a href="tulisan.php?s=<?=e($p['slug'])?>"><?=e($p['title'])?></a></h3><p><?=e(post_excerpt($p,130))?></p></article><?php endforeach;?></div></div></section>
<?php }

function blk_etalase($d){extract($d);?>
<section class="band retro-categories" id="produk"><div class="wrap"><?php hhead(home_text($s,'home_categories_kicker'),home_text($s,'home_categories_title'),home_text($s,'home_categories_subtitle'));?>
<div class="cgrid"><?php foreach($cats as $i=>$c):$m=$by[$c['id']]??[];?>
<a class="cat" data-reveal style="--c:var(--p<?=$i%6+1?>)" href="kategori.php?s=<?=e($c['slug'])?>">
  <div class="top"><span class="ico-wrap"><?=icon_svg($c['icon']??'box')?></span><span class="nn"><?=count($m)?> item</span></div>
  <div><h3><?=e($c['name'])?></h3><p><?=e($c['description'])?></p></div>
  <?php if($m):?><div class="chips"><?php foreach(array_slice($m,0,3) as $mn):?><span><?=e($mn)?></span><?php endforeach;?><?=count($m)>3?'<span>…</span>':''?></div><?php endif;?>
  <span class="go">Buka kategori <span>→</span></span>
</a><?php endforeach;?></div></div></section>
<?php }
function blk_kontak($d){extract($d);?>
<section class="band final" id="kontak"><div class="wrap"><div class="fresh-contact-panel" data-reveal>
  <p class="kw">// <?=e(home_text($s,'home_contact_kicker'))?></p>
  <p class="statement"><?=e(home_text($s,'home_contact_title'))?> <em><?=e(home_text($s,'home_contact_accent'))?></em></p>
  <p class="fresh-contact-copy"><?=e(home_text($s,'home_contact_copy'))?></p>
  <div class="cta"><?php if($wa):?><a class="btn" href="https://wa.me/<?=e($wa)?>?text=<?=urlencode('Halo, saya ingin konsultasi kebutuhan website atau produk digital.')?>"><?=e(home_text($s,'home_contact_button'))?> +<?=e($wa)?></a><?php else:?><a class="btn" href="mailto:<?=e($s['email']??'')?>">Hubungi saya</a><?php endif;?><a class="fresh-contact-secondary" href="katalog.php"><?=e(home_text($s,'home_contact_catalog'))?> ↗</a></div>
</div></div></section>
<?php }


function blk_home_promo($d){extract($d);
  if(empty($s['home_promo_on']))return;
  $title=trim((string)($s['home_promo_title']??''));if($title==='')return;
  $copy=trim((string)($s['home_promo_text']??''));$cta=trim((string)($s['home_promo_cta']??'Lihat penawaran'))?:'Lihat penawaran';
  $url=trim((string)($s['home_promo_url']??'katalog.php'))?:'katalog.php';
  if(preg_match('~^[a-z][a-z0-9+.-]*:|^//~i',$url)&&!preg_match('~^https://~i',$url))$url='katalog.php';
  $endRaw=trim((string)($s['home_promo_end']??''));$endDate=null;
  if($endRaw!==''){$dt=DateTime::createFromFormat('!Y-m-d\TH:i',$endRaw,new DateTimeZone('Asia/Jakarta'));if($dt)$endDate=$dt;}
  if($endDate&&$endDate->getTimestamp()<=time())return;
  $endIso=$endDate?$endDate->format(DateTime::ATOM):'';
  ?>
  <section class="home-promo-wrap" aria-label="Promosi PADAY.ID"><div class="wrap"><div class="home-promo-banner" data-reveal data-home-promo-banner>
    <div class="home-promo-copy"><span class="home-promo-label"><i></i> PENAWARAN PADAY.ID</span><h2><?=e($title)?></h2><?php if($copy!==''):?><p><?=nl2br(e($copy))?></p><?php endif;?><a class="home-promo-cta" href="<?=e($url)?>"><?=e($cta)?> <span aria-hidden="true">↗</span></a></div>
    <div class="home-promo-side"><?php if($endIso!==''):?><div class="home-promo-countdown" data-home-promo-countdown data-end="<?=e($endIso)?>"><span class="home-promo-countdown-title">PROMO BERAKHIR DALAM</span><div class="home-promo-time"><span><b data-promo-days>00</b><small>Hari</small></span><i>:</i><span><b data-promo-hours>00</b><small>Jam</small></span><i>:</i><span><b data-promo-minutes>00</b><small>Menit</small></span><i>:</i><span><b data-promo-seconds>00</b><small>Detik</small></span></div></div><?php else:?><div class="home-promo-mark" aria-hidden="true">P<span>✳</span></div><?php endif;?></div>
  </div></div></section>
  <?php
}
function blk_conversion_products($d){extract($d);
  $groups=[
    ['id'=>'home-offers','kicker'=>'PILIHAN UNGGULAN','title'=>home_text($s,'home_offer_title'),'items'=>$homeOfferProducts??[]],
    ['id'=>'home-free','kicker'=>'MULAI TANPA BIAYA','title'=>home_text($s,'home_free_title'),'items'=>$homeFreeProducts??[]]
  ];
  foreach($groups as $group){if(empty($group['items']))continue;?>
  <section class="home-conversion-shelf" id="<?=e($group['id'])?>"><div class="wrap">
    <div class="home-personal-heading"><div><p class="creative-kicker"><?=e($group['kicker'])?></p><h2><?=e($group['title'])?></h2></div><a href="katalog.php" class="home-discovery-all">Lihat katalog <span aria-hidden="true">↗</span></a></div>
    <div class="home-conversion-grid"><?php foreach($group['items'] as $p):$pi=$homeProductImages[$p['id']]??null;product_card($p,$pi,$wa,false,true);endforeach;?></div>
  </div></section>
  <?php }
}

function blk_smart_products($d){extract($d);
  $groups=[
    ['id'=>'home-newest','kicker'=>'BARU DITAMBAHKAN','title'=>home_text($s,'home_smart_new_title'),'items'=>$homeNewestProducts??[]],
    ['id'=>'home-popular','kicker'=>'BERDASARKAN PESANAN LUNAS','title'=>home_text($s,'home_smart_popular_title'),'items'=>$homePopularProducts??[]]
  ];
  foreach($groups as $group){if(empty($group['items']))continue;?>
  <section class="home-smart-products" id="<?=e($group['id'])?>"><div class="wrap">
    <div class="home-personal-heading"><div><p class="creative-kicker"><?=e($group['kicker'])?></p><h2><?=e($group['title'])?></h2></div><a href="katalog.php" class="home-discovery-all">Jelajahi katalog <span aria-hidden="true">↗</span></a></div>
    <div class="home-smart-grid"><?php foreach($group['items'] as $p):$pi=$homeProductImages[$p['id']]??null;product_card($p,$pi,$wa,false,true);endforeach;?></div>
  </div></section>
  <?php }
}


function blk_hero($d){extract($d);?>
<section class="creative-hero" id="beranda">
  <div class="creative-hero-decor decor-orbit" aria-hidden="true"></div>
  <div class="creative-hero-decor decor-star" aria-hidden="true">✳</div>
  <div class="creative-hero-decor decor-cross" aria-hidden="true">+</div>
  <div class="wrap creative-hero-layout">
    <div class="creative-hero-copy">
      <p class="creative-eyebrow"><span></span><?=e(home_text($s,'home_hero_kicker'))?></p>
      <h1><?=e(home_text($s,'home_hero_title'))?> <em><?=e(home_text($s,'home_hero_accent'))?></em></h1>
      <p class="creative-hero-lead"><?=nl2br(e(home_text($s,'home_hero_lead')))?></p>
      <p class="creative-hero-support"><?=nl2br(e(home_text($s,'home_hero_support')))?></p>
      <div class="creative-hero-actions">
        <a class="creative-btn creative-btn-primary" href="<?=e($s['home_hero_cta_primary_url']??'#layanan')?>"><?=e(home_text($s,'home_hero_cta_primary'))?> <span>↗</span></a>
        <a class="creative-btn creative-btn-secondary" href="<?=e($s['home_hero_cta_secondary_url']??'portfolio.php')?>"><?=e(home_text($s,'home_hero_cta_secondary'))?> <span>↘</span></a>
      </div>
      <div class="creative-hero-meta"><span><?=e(home_text($s,'home_hero_meta_left'))?></span><span><?=e(home_text($s,'home_hero_meta_right'))?></span></div>
    </div>
    <div class="creative-portrait-stage" aria-label="Foto profil <?=e($owner)?>">
      <div class="creative-portrait-backdrop"></div>
      <div class="creative-portrait-frame">
        <?php if(!empty($heroPhotoUrl)||$hasPhoto):$heroSrc=!empty($heroPhotoUrl)?$heroPhotoUrl:$photoUrl;$heroFilePath=!empty($heroPhoto)?__DIR__.'/../'.$heroPhoto:($photo!==''?__DIR__.'/../'.$photo:'');?><img src="<?=e($heroSrc)?><?=str_contains($heroSrc,'?')?'&':'?'?>v=<?=e((string)($heroFilePath!==''&&is_file($heroFilePath)?@filemtime($heroFilePath):time()))?>" alt="Foto profil <?=e($owner)?>" class="creative-portrait" fetchpriority="high" decoding="async" onerror="this.hidden=true;this.nextElementSibling.hidden=false"><div class="creative-portrait-fallback" hidden><strong><?=e(mb_strtoupper(mb_substr($owner,0,1)))?></strong></div>
        <?php else:?><div class="creative-portrait-placeholder"><strong><?=e(mb_strtoupper(mb_substr($owner,0,1)))?></strong><span>FOTO PROFIL</span></div><?php endif;?>
        <span class="creative-portrait-caption"><?=e(home_text($s,'home_showcase_caption'))?></span>
      </div>
      <div class="creative-sticker sticker-top"><?=e(home_text($s,'home_hero_float_label1'))?></div>
      <div class="creative-sticker sticker-bottom"><span class="sticker-icon">✳</span><span><?=e(home_text($s,'home_hero_float_label2'))?></span></div>
      <div class="creative-portrait-index">DF / 001</div>
    </div>
  </div>
  <div class="creative-hero-bottom"><div class="wrap"><span>WEB DEVELOPER</span><i>✳</i><span>MATHEMATICS TEACHER</span><i>✳</i><span>CYCLING ENTHUSIAST</span><i>✳</i><span>MUSIC LOVER</span></div></div>
</section>
<?php }
