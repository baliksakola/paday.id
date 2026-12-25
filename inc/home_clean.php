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
  return '<svg class="hc-roadbike pd-roadbike" viewBox="0 0 300 182" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
    .'<g class="hc-tyres">'.$wheel(62).$wheel(238).'</g>'
    .'<g class="hc-frame" stroke-width="5"><path d="M62 122H138L118 60H209L138 124M62 122L120 66M209 56L219 82M219 82Q226 108 238 122"/></g>'
    .'<path d="M118 60L113 45M97 43q16-4 33 1M209 56L207 45H229q17 1 15 16-2 12-17 10" stroke-width="4"/>'
    .'<circle cx="138" cy="124" r="17"/><circle cx="138" cy="124" r="4"/><circle cx="62" cy="122" r="10"/>'
    .'<path d="M62 112L138 107M62 132L138 141" stroke-width="1.6" stroke-dasharray="3 3"/>'
    .'<g class="hc-crank"><path d="M138 124L156 146M148 147h17M138 124L120 102M111 102h17"/></g>'
    .'<path class="hc-road-line" d="M4 178H296" stroke-width="2.5"/></svg>';
}

function hc_portal(array $d): void {
  global $pdo;
  extract($d);
  $src=$heroPhotoUrl!==''?$heroPhotoUrl:($hasPhoto?$photoUrl:'');
  $file=$heroPhoto!==''?$heroPhoto:$photo;
  // Owner-provided cycling portrait is the visual fallback when no CMS hero photo is configured.
  if($src==='')$src='assets/img/cycling/ride-portrait-tunnel.webp';
  if($src!==''&&$file!==''&&is_file(__DIR__.'/../'.$file))$src.='?v='.filemtime(__DIR__.'/../'.$file);
  $services=[
    [home_text($s,'home_service1_label') ?: '01 / DIGITAL EXPERIENCE',home_text($s,'home_service1_title'),home_text($s,'home_service1_desc'),'layanan.php'],
    [home_text($s,'home_service2_label') ?: '02 / SYSTEMS',home_text($s,'home_service2_title'),home_text($s,'home_service2_desc'),'layanan.php'],
    [home_text($s,'home_service3_label') ?: '03 / DIGITAL GOODS',home_text($s,'home_service3_title'),home_text($s,'home_service3_desc'),'katalog.php']
  ];
  $products=$pdo->query("SELECT p.*, (SELECT pi.file FROM product_images pi WHERE pi.product_id=p.id ORDER BY pi.sort,pi.id LIMIT 1) AS home_image FROM products p WHERE p.visible=1 ORDER BY p.featured DESC,p.sort,p.id DESC LIMIT 3")->fetchAll();
  $works=$pdo->query('SELECT id,title,url,image,sort FROM links ORDER BY sort,id LIMIT 4')->fetchAll();
  $posts=$pdo->query('SELECT id,slug,title,excerpt,image,created_at FROM posts WHERE published=1 AND deleted_at IS NULL ORDER BY created_at DESC,id DESC LIMIT 3')->fetchAll();
  $about=trim((string)($s['about']??''));
  $heroTitle=home_text($s,'home_hero_title');
  $heroAccent=home_text($s,'home_hero_accent');
  $heroLead=home_text($s,'home_hero_lead');
  $heroSupport=home_text($s,'home_hero_support');
  // Replace only the previous stock copy; retain any text customized by the site owner.
  if($heroTitle==='Ide bagus.')$heroTitle='Hidup terus bergerak.';
  if($heroAccent==='Dibuat jadi nyata.')$heroAccent='Cerita ikut tumbuh.';
  if(str_starts_with($heroLead,'Saya {owner} — guru matematika yang senang membangun website'))$heroLead='Saya {owner} — senang bersepeda, bercerita, membangun website, dan mengubah ide menjadi sesuatu yang bisa digunakan.';
  if(str_starts_with($heroSupport,'Dari kebutuhan sekolah sampai kebutuhan bisnis'))$heroSupport='Paday adalah ruang personal untuk menyimpan cerita perjalanan, berbagi proses kreatif, memamerkan proyek, dan menawarkan produk digital yang berguna.';
  $waUrl=$wa?'https://wa.me/'.$wa.'?text='.rawurlencode('Halo, saya ingin berdiskusi tentang proyek digital bersama Paday.id.'):'layanan.php';
  ?>
  <div class="pd-home">
    <section class="pd-hero" aria-labelledby="pd-hero-title">
      <div class="pd-wrap pd-hero-grid">
        <div class="pd-hero-copy">
          <p class="pd-eyebrow"><span class="pd-live-dot"></span><?=e(home_text($s,'home_hero_kicker') ?: 'INDEPENDENT CREATIVE STUDIO · INDONESIA')?></p>
          <h1 id="pd-hero-title"><?=e($heroTitle)?><br><em><?=e($heroAccent)?></em></h1>
          <p class="pd-hero-lead"><?=e($heroLead)?></p>
          <p class="pd-hero-support"><?=e($heroSupport)?></p>
          <div class="pd-actions"><a class="pd-btn pd-btn-primary" href="<?=e((string)($s['home_hero_cta_primary_url']??'layanan.php'))?>"><?=e(home_text($s,'home_hero_cta_primary'))?> <span>↗</span></a><a class="pd-btn pd-btn-quiet" href="<?=e((string)($s['home_hero_cta_secondary_url']??'#cerita'))?>">Kenali ceritanya <span>↓</span></a></div>
          <div class="pd-hero-meta"><span><?=e(home_text($s,'home_hero_meta_left'))?></span><span><?=e(home_text($s,'home_hero_meta_right'))?></span></div>
        </div>
        <div class="pd-hero-visual">
          <div class="pd-visual-orbit" aria-hidden="true"></div>
          <div class="pd-portrait-frame">
            <?php if($src!==''):?><img class="pd-portrait" src="<?=e($src)?>" alt="<?=e($owner)?>" fetchpriority="high" decoding="async"><?php else:?><div class="pd-portrait-fallback"><span><?=e(mb_strtoupper(mb_substr($owner,0,1)))?></span><small>ON THE MOVE</small></div><?php endif;?>
            <div class="pd-photo-label"><b><?=e($owner)?></b><span>CREATOR · CYCLIST · CURIOUS MIND</span></div>
          </div>
          <div class="pd-sticker pd-sticker-top">RIDE / CREATE / REPEAT</div>
          <div class="pd-sticker pd-sticker-bottom"><span>↗</span> Ideas in motion</div>
          <div class="pd-wheel-mark" aria-hidden="true"><?=hc_wheel('pd-wheel-svg')?></div>
        </div>
      </div>
      <div class="pd-marquee" aria-label="Bidang yang dikerjakan"><div><span>WEB & DIGITAL EXPERIENCE</span><i>✳</i><span>PERSONAL PROJECTS</span><i>✳</i><span>CYCLING STORIES</span><i>✳</i><span>DIGITAL PRODUCTS</span><i>✳</i><span>WEB & DIGITAL EXPERIENCE</span><i>✳</i><span>PERSONAL PROJECTS</span><i>✳</i><span>CYCLING STORIES</span><i>✳</i><span>DIGITAL PRODUCTS</span></div></div>
    </section>

    <section class="pd-story pd-section" id="profil">
      <div class="pd-wrap pd-story-grid">
        <div><p class="pd-kicker"><?=e(home_text($s,'home_about_kicker'))?></p><h2><?=nl2br(e(home_text($s,'home_about_title')))?></h2></div>
        <div class="pd-story-copy"><p><?=e($about!==''?$about:'Saya suka membuat sesuatu yang berguna, belajar hal baru, dan menikmati perjalanan dengan sepeda. Paday adalah ruang personal untuk berbagi cerita, proses kreatif, proyek digital, serta hal-hal menarik yang saya temui di sepanjang jalan.')?></p><a class="pd-underlink" href="blog.php">Baca catatan & cerita <span>↗</span></a></div>
        <div class="pd-ride-note"><span class="pd-ride-number">02</span><div><b>TAKE THE LONG WAY</b><p>Pelan-pelan, tetap bergerak. Dari jalanan sampai ruang digital, setiap perjalanan selalu punya cerita.</p></div><?=hc_roadbike()?></div>
      </div>
    </section>

    <section class="pd-cycling pd-section" id="gowes" aria-labelledby="pd-cycling-title">
      <div class="pd-wrap">
        <div class="pd-cycling-heading">
          <div><p class="pd-kicker">FIELD NOTES / ON TWO WHEELS</p><h2 id="pd-cycling-title">Tidak semua perjalanan<br><em>harus buru-buru sampai.</em></h2></div>
          <p>Sepeda membawa saya melihat jalan dengan cara berbeda. Ada jeda untuk memperhatikan sekitar, bertemu hal baru, dan pulang dengan cerita yang layak disimpan.</p>
        </div>
        <div class="pd-cycling-gallery">
          <figure class="pd-cycling-feature"><img src="assets/img/cycling/ride-hillside.webp" alt="Pemilik Paday beristirahat bersama sepeda di perjalanan dengan latar perbukitan" loading="lazy" decoding="async"><figcaption><span>01 / THE RIDE</span><b>Berhenti sebentar, menikmati perjalanan.</b></figcaption></figure>
          <figure class="pd-cycling-detail"><img src="assets/img/cycling/bike-detail-hillside.webp" alt="Detail sepeda hitam di tengah perjalanan" loading="lazy" decoding="async"><figcaption><span>02 / THE MACHINE</span><b>Teman perjalanan, satu kayuhan demi kayuhan.</b></figcaption></figure>
          <figure class="pd-cycling-wide"><img src="assets/img/cycling/bike-blue-gate.webp" alt="Sepeda hitam bersandar di depan pintu biru" loading="lazy" decoding="async"><figcaption><span>03 / EVERYDAY CYCLING</span><b>Setiap tempat bisa menjadi bagian dari cerita.</b></figcaption></figure>
        </div>
        <p class="pd-cycling-footnote">RIDE / NOTICE / REMEMBER — CATATAN PERJALANAN PADAY</p>
      </div>
    </section>

    <section class="pd-services pd-section" id="layanan">
      <div class="pd-wrap"><div class="pd-section-head"><div><p class="pd-kicker"><?=e(home_text($s,'home_services_kicker'))?></p><h2><?=nl2br(e(home_text($s,'home_services_title')))?></h2></div><p><?=e(home_text($s,'home_services_subtitle'))?></p></div>
        <div class="pd-service-grid"><?php foreach($services as $sv):?><a class="pd-service-card" href="<?=e($sv[3])?>"><span class="pd-service-no"><?=e($sv[0])?></span><div><h3><?=e($sv[1])?></h3><p><?=e($sv[2])?></p></div><span class="pd-service-arrow">↗</span></a><?php endforeach;?></div>
      </div>
    </section>

    <?php if($works):?><section class="pd-works pd-section" id="portfolio"><div class="pd-wrap"><div class="pd-section-head"><div><p class="pd-kicker"><?=e(home_text($s,'home_portfolio_kicker'))?></p><h2><?=nl2br(e(home_text($s,'home_portfolio_title')))?></h2></div><a class="pd-underlink" href="portfolio.php">Semua proyek <span>↗</span></a></div><div class="pd-work-grid"><?php foreach($works as $i=>$w):$wi=trim((string)$w['image']);$wu=trim((string)$w['url']);?><a class="pd-work-card" href="<?=e($wu)?>" target="_blank" rel="noopener"><div class="pd-work-image"><?php if($wi&&is_file(__DIR__.'/../'.$wi)):?><img src="<?=e($wi)?>" alt="<?=e($w['title'])?>" loading="lazy" decoding="async"><?php else:?><span class="pd-work-placeholder">PADAY / <?=sprintf('%02d',$i+1)?></span><?php endif;?></div><div class="pd-work-caption"><span>PROJECT / <?=sprintf('%02d',$i+1)?></span><b><?=e($w['title'])?></b><i>↗</i></div></a><?php endforeach;?></div></div></section><?php endif;?>

    <?php if($products):?><section class="pd-products pd-section" id="produk"><div class="pd-wrap"><div class="pd-section-head"><div><p class="pd-kicker"><?=e(home_text($s,'home_featured_kicker'))?></p><h2><?=nl2br(e(home_text($s,'home_featured_title')))?></h2></div><a class="pd-underlink" href="katalog.php">Jelajahi katalog <span>↗</span></a></div><div class="pd-product-grid"><?php foreach($products as $p):$img=trim((string)($p['home_image']??''));if($img&&!is_file(__DIR__.'/../'.$img))$img='';product_card($p,$img,$wa,false,false);endforeach;?></div></div></section><?php endif;?>

    <?php if($posts):?><section class="pd-journal pd-section" id="jurnal"><div class="pd-wrap"><div class="pd-section-head"><div><p class="pd-kicker"><?=e(home_text($s,'home_blog_kicker'))?></p><h2><?=nl2br(e(home_text($s,'home_blog_title')))?></h2></div><a class="pd-underlink" href="blog.php">Semua tulisan <span>↗</span></a></div><div class="pd-journal-grid"><?php foreach($posts as $post):$postUrl='tulisan.php?s='.rawurlencode((string)$post['slug']);?><article class="pd-journal-card"><a href="<?=e($postUrl)?>" class="pd-journal-image"><?php if($post['image']&&is_file(__DIR__.'/../'.$post['image'])):?><img src="<?=e($post['image'])?>" alt="<?=e($post['title'])?>" loading="lazy" decoding="async"><?php else:?><span>FIELD<br>NOTES</span><?php endif;?></a><div class="pd-journal-copy"><small><?=date('d M Y',(int)$post['created_at'])?> · JOURNAL</small><h3><a href="<?=e($postUrl)?>"><?=e($post['title'])?></a></h3><p><?=e($post['excerpt'])?></p><a class="pd-underlink" href="<?=e($postUrl)?>">Baca cerita <span>↗</span></a></div></article><?php endforeach;?></div></div></section><?php endif;?>

    <section class="pd-contact pd-section" id="kontak"><div class="pd-wrap pd-contact-panel"><div><p class="pd-kicker"><?=e(home_text($s,'home_contact_kicker'))?></p><h2><?=e(home_text($s,'home_contact_title'))?><br><em><?=e(home_text($s,'home_contact_accent'))?></em></h2><p><?=e(home_text($s,'home_contact_copy'))?></p></div><div class="pd-contact-actions"><a class="pd-btn pd-btn-light" href="<?=e($waUrl)?>" target="<?= $wa?'_blank':'_self' ?>" rel="noopener"><?=e(home_text($s,'home_contact_button'))?> <span>↗</span></a><a href="katalog.php"><?=e(home_text($s,'home_contact_catalog'))?> →</a></div></div></section>
  </div>
  <?php
}
