<?php
function price_html($p){
  $pr=(int)$p['price'];$old=(int)($p['old_price']??0);$h='<span class="answer"><span class="pre">Harga =</span> ';
  if($pr===0)$h.='<b>Gratis</b>';
  else{if($old>$pr)$h.='<s>'.rp($old).'</s> ';$h.='<b>'.rp($pr).'</b>';if($old>$pr)$h.=' <em class="disc">-'.round(($old-$pr)/$old*100).'%</em>';}
  return $h.'</span>';}
function product_card($p,$img,$wa,$catalog=false,$homeDiscovery=false){$d='produk.php?id='.(int)$p['id'];$tag=trim((string)($p['badge']??''));$search=mb_strtolower(trim((string)$p['name'].' '.(string)($p['description']??'')));?>
<div class="prob" data-reveal<?=$catalog?' data-catalog-item data-search="'.e($search).'" data-price="'.(int)$p['price'].'" data-name="'.e(mb_strtolower((string)$p['name'])).'" data-category="'.(int)($p['category_id']??0).'"':''?><?=$homeDiscovery?' data-home-product-item data-search="'.e($search).'" data-category="'.(int)($p['category_id']??0).'" data-product-id="'.(int)$p['id'].'" data-product-name="'.e($p['name']).'" data-product-description="'.e(trim(strip_tags((string)($p['description']??'')))).'" data-product-price="'.(int)$p['price'].'" data-product-old-price="'.(int)($p['old_price']??0).'" data-product-category="'.(int)($p['category_id']??0).'" data-product-category-name="'.e((string)($p['category_name']??'Lainnya')).'" data-product-image="'.e((string)$img).'" data-product-badge="'.e($tag).'" data-product-url="'.e($d).'"':''?>>
<a class="thumb" href="<?=$d?>"><?php if($img):?><img src="<?=e($img)?>" alt="<?=e($p['name'])?>" loading="lazy" decoding="async"><?php else:?><span class="ph"><?=icon_svg('code')?></span><?php endif;?><?php if($tag):?><span class="tag"><?=e($tag)?></span><?php endif;?></a>
<h3><a href="<?=$d?>" style="text-decoration:none"><?=e($p['name'])?></a></h3><p><?=nl2br(e($p['description']))?></p>
<a class="link" style="align-self:flex-start" href="<?=$d?>">Lihat detail →</a>
<?=price_html($p)?>
<div class="btns"><?php if($homeDiscovery):?><button class="btn home-quick-view-trigger" type="button" data-home-quick-view>Pratinjau cepat <span aria-hidden="true">⌕</span></button><div class="home-product-actions"><button type="button" class="home-product-action" data-home-wishlist-toggle aria-pressed="false" aria-label="Simpan ke favorit" title="Simpan ke favorit"><span aria-hidden="true">♡</span><span class="home-product-action-label">Favorit</span></button><button type="button" class="home-product-action" data-home-compare-toggle aria-pressed="false" aria-label="Bandingkan produk" title="Bandingkan produk"><span aria-hidden="true">⇄</span><span class="home-product-action-label">Bandingkan</span></button><button type="button" class="home-product-action" data-home-share aria-label="Bagikan produk" title="Bagikan produk"><span aria-hidden="true">↗</span><span class="home-product-action-label">Bagikan</span></button></div><?php endif;?><a class="btn" href="<?=$d?>">Informasi produk <span aria-hidden="true">→</span></a></div></div>
<?php }
function nav_items($home,$portal,$blog=false,$faq=false,$testimonials=false){
  $i=[
    ['beranda','Beranda','/','<path d="M3 11l9-8 9 8M5 10v10h14V10"/>',''],
    ['portfolio','Karya','portfolio.php','<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10M7 12h6"/>',''],
    ['kelas','Kelas','classroom.php','<path d="M3 5h18v11H3zM8 20h8M12 16v4"/>',''],
    ['garasi','Garasi','garage.php','<circle cx="6" cy="16" r="4"/><circle cx="18" cy="16" r="4"/><path d="M6 16l4-7h6l2 7M10 9l3 7H6"/>','']
  ];
  if($blog)$i[]=['blog','Catatan','blog.php','<path d="M5 4h14v16H5z"/><path d="M8 8h8M8 12h8M8 16h5"/>',''];
  $i[]=['katalog','Toko','katalog.php','<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',''];
  $i[]=['layanan','Layanan','layanan.php','<path d="M4 5h16v14H4zM8 9h8M8 13h5"/>',''];
  if($faq)$i[]=['faq','FAQ','faq.php','<circle cx="12" cy="12" r="9"/><path d="M9.5 9a2.6 2.6 0 1 1 4.3 2c-1.2 1-1.8 1.4-1.8 3M12 17.5v.1"/>',''];
  if($testimonials)$i[]=['testimoni','Testimoni','testimoni.php','<path d="M4 5h16v11H9l-5 4V5Z"/><path d="M8 9h8M8 12h5"/>',''];
  $i[]=['kontak','Kontak','/#kontak','<path d="M4 5h16v11H9l-5 4V5Z"/>',''];
  return $i;
}
function page_head(array $s,string $title,string $desc='',bool $home=false,string $active='',array $og=[]){
  global $pdo;
  $s+=['home_visual_density'=>'normal','home_visual_surface'=>'soft','home_visual_hero'=>'left','home_visual_cards'=>'rounded','home_visual_accent'=>'theme'];
  $portal=(int)$pdo->query('SELECT COUNT(*) FROM links')->fetchColumn()>0;
  $hasBlog=(int)$pdo->query('SELECT COUNT(*) FROM posts WHERE published=1 AND deleted_at IS NULL')->fetchColumn()>0;
  $hasTestimonials=(int)$pdo->query('SELECT COUNT(*) FROM testimonials')->fetchColumn()>0;
  $act=$active?:($home?'beranda':'');
  if($home){
    $homeHidden=array_map('trim',explode(',',$s['home_hide']??''));
    $aboutVisible=trim((string)($s['about']??''))!==''&&!in_array('about',$homeHidden,true);
    $portfolioVisible=$portal&&!in_array('portal',$homeHidden,true);
    $homeItems=[
      ['beranda',home_text($s,'home_nav_home'),'/#top','<path d="M3 11l9-8 9 8M5 10v10h14V10"/>',''],
      ['layanan',home_text($s,'home_nav_services'),'#layanan','<path d="M4 5h16v14H4zM8 9h8M8 13h5"/>','']
    ];
    if($portfolioVisible)$homeItems[]=['portfolio',home_text($s,'home_nav_portfolio'),'#portfolio','<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10M7 12h6"/>',''];
    if($aboutVisible)$homeItems[]=['profil',home_text($s,'home_nav_about'),'#profil','<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3-7 8-7s8 3 8 7"/>',''];
    $homeItems[]=['katalog',home_text($s,'home_nav_products'),'katalog.php','<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',''];
    $homeItems[]=['kontak',home_text($s,'home_nav_contact'),'#kontak','<path d="M4 5h16v11H9l-5 4V5Z"/>',''];
    $mobileItems=array_values(array_filter($homeItems,fn($x)=>in_array($x[0],['beranda','layanan','portfolio','katalog','kontak'],true)));
    $items=$homeItems;
  }else{
    $hasFaq=(int)$pdo->query('SELECT COUNT(*) FROM faqs')->fetchColumn()>0;
    $items=nav_items($home,$portal,$hasBlog,$hasFaq,$hasTestimonials);
    $mobileItems=array_values(array_filter($items,fn($x)=>in_array($x[0],['beranda','portfolio','kelas','garasi','blog'],true)));
  }
  $GLOBALS['NAV']=['items'=>$items,'mobileItems'=>$mobileItems,'act'=>$act];
  $GLOBALS['IS_HOME']=$home;
  if(empty($og['noindex'])&&empty($og['notrack'])){$sc=basename($_SERVER['SCRIPT_NAME']);$q=isset($_GET['id'])?'?id='.(int)$_GET['id']:(isset($_GET['s'])?'?s='.preg_replace('/[^a-z0-9\-]/','',strtolower((string)$_GET['s'])):'');track($pdo,$sc==='index.php'?'/':$sc.$q);}
  $tk=$s['theme']??'retro';$T=theme_get($tk);$modeDefault=($s['site_mode']??'light')==='dark'?'dark':'light';$modeRev=max(1,(int)($s['site_mode_rev']??1));$shape= in_array(($s['site_shape']??'soft'),['sharp','soft','round'],true)?$s['site_shape']:'soft';$layoutMode=in_array(($s['site_layout']??'editorial'),['editorial','bento','centered'],true)?$s['site_layout']:'editorial';$fv=$s['favicon']??'';$fvok=$fv&&is_file(__DIR__.'/'.$fv);
  $fx=strtolower(pathinfo($fv,PATHINFO_EXTENSION));$ft=['png'=>'image/png','ico'=>'image/x-icon','webp'=>'image/webp','jpg'=>'image/jpeg'][$fx]??'image/png';
  $base=site_base();
  $oi=$og['image']??null;
  if(!$oi||!is_file(__DIR__.'/'.$oi)){$ph=$s['photo']??'';$oi=($ph&&is_file(__DIR__.'/'.$ph))?$ph:(($fvok&&$fx!=='ico')?$fv:null);}
  // Canonical URLs intentionally discard tracking/unknown query parameters.
  // Only public content identifiers that define distinct pages are retained.
  $script=basename((string)($_SERVER['SCRIPT_NAME']??'index.php'));
  $canonicalPath=$home?'/':('/'.ltrim($script,'/'));
  if(!$home && $script==='produk.php' && isset($_GET['id']) && (int)$_GET['id']>0){
    $canonicalPath.='?id='.(int)$_GET['id'];
  }elseif(!$home && in_array($script,['kategori.php','tulisan.php'],true) && isset($_GET['s'])){
    $slug=strtolower((string)$_GET['s']);
    $slug=preg_replace('/[^a-z0-9-]/','',$slug);
    if($slug!=='')$canonicalPath.='?s='.rawurlencode($slug);
  }
  $url=$base.$canonicalPath; ?><!DOCTYPE html>
<html lang="id" data-theme="light" data-theme-preset="<?=e($s['theme']??'retro')?>" data-theme-rev="<?=e($modeRev)?>"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?=e($title)?></title><?php if(!empty($og['base'])):?><base href="<?=e($og['base'])?>"><?php endif;?><meta name="description" content="<?=e($desc)?>">
<?php if(!empty($og['noindex'])):?><meta name="robots" content="noindex,nofollow"><?php endif;?><link rel="canonical" href="<?=e($url)?>">
<?php if(!empty($og['jsonld'])):?><script type="application/ld+json"><?=json_encode($og['jsonld'],JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_HEX_TAG|JSON_HEX_AMP)?></script><?php endif;?>
<meta property="og:site_name" content="<?=e($s['site_name'])?>"><meta property="og:type" content="<?=e($og['type']??'website')?>"><meta property="og:locale" content="id_ID"><meta property="og:title" content="<?=e($title)?>"><meta property="og:description" content="<?=e($desc)?>"><meta property="og:url" content="<?=e($url)?>">
<?php if($oi):?><meta property="og:image" content="<?=e(preg_match('~^https?://~i',(string)$oi)?$oi:$base.'/'.ltrim($oi,'/'))?>"><meta name="twitter:card" content="summary_large_image"><meta name="twitter:image" content="<?=e(preg_match('~^https?://~i',(string)$oi)?$oi:$base.'/'.ltrim($oi,'/'))?>"><?php else:?><meta name="twitter:card" content="summary"><?php endif;?>
<meta name="twitter:title" content="<?=e($title)?>"><meta name="twitter:description" content="<?=e($desc)?>">
<meta name="theme-color" content="<?=e($T[1][0])?>" media="(prefers-color-scheme: light)"><meta name="theme-color" content="<?=e($T[2][0])?>" media="(prefers-color-scheme: dark)">
<?php if($fvok):?><link rel="icon" href="<?=e($fv)?>" type="<?=e($ft)?>"><?php if($fx==='png'):?><link rel="apple-touch-icon" href="<?=e($fv)?>"><?php endif;?>
<?php else:?><link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml"><?php endif;?>
<script>(function(){var r=document.documentElement,base='<?=e($modeDefault)?>',rev=r.dataset.themeRev||'1',mode=base;try{var p=JSON.parse(localStorage.getItem('df-theme-pref')||'null');if(p&&p.rev===rev&&(p.mode==='light'||p.mode==='dark'))mode=p.mode;else localStorage.setItem('df-theme-pref',JSON.stringify({rev:rev,mode:base}));}catch(e){}r.dataset.theme=mode;r.classList.add('js')})();</script>
<link rel="preload" href="assets/fonts/nunito.woff2" as="font" type="font/woff2" crossorigin><?php if($home&&!empty($og['preload_image'])):?><link rel="preload" as="image" href="<?=e($og['preload_image'])?>" fetchpriority="high"><?php endif;?>
<?=theme_font_links($tk,$s)?>
<link rel="stylesheet" href="assets/css/site.css?v=<?=@filemtime(__DIR__.'/assets/css/site.css')?>"><style><?=theme_css($tk,$s)?></style><?php if($home):?><link rel="stylesheet" href="assets/css/paday-home-bundle-phase34.css?v=<?=@filemtime(__DIR__.'/assets/css/paday-home-bundle-phase34.css')?>"><?php else:?><link rel="stylesheet" href="assets/css/paday-ui-phase21.css?v=<?=@filemtime(__DIR__.'/assets/css/paday-ui-phase21.css')?>"><link rel="stylesheet" href="assets/css/paday-responsive-phase33.css?v=<?=@filemtime(__DIR__.'/assets/css/paday-responsive-phase33.css')?>"><?php endif;?><link rel="stylesheet" href="assets/css/paday-experience-phase35.css?v=<?=@filemtime(__DIR__."/assets/css/paday-experience-phase35.css")?>"><link rel="stylesheet" href="assets/css/paday-commerce-experience-phase36.css?v=<?=@filemtime(__DIR__."/assets/css/paday-commerce-experience-phase36.css")?>"><link rel="stylesheet" href="assets/css/paday-conversion-experience-phase43.css?v=<?=@filemtime(__DIR__."/assets/css/paday-conversion-experience-phase43.css")?>"><link rel="stylesheet" href="assets/css/paday-trust-retention-phase44.css?v=<?=@filemtime(__DIR__."/assets/css/paday-trust-retention-phase44.css")?>"><link rel="stylesheet" href="assets/css/paday-light-contact-fix.css?v=<?=@filemtime(__DIR__.'/assets/css/paday-light-contact-fix.css')?>"><link rel="stylesheet" href="assets/css/paday-personal-showcase-phase49.css?v=<?=@filemtime(__DIR__.'/assets/css/paday-personal-showcase-phase49.css')?>"><link rel="stylesheet" href="assets/css/paday-personal-refinement-phase50.css?v=<?=@filemtime(__DIR__.'/assets/css/paday-personal-refinement-phase50.css')?>"><link rel="stylesheet" href="assets/css/paday-fresh-compact-phase51.css?v=<?=@filemtime(__DIR__.'/assets/css/paday-fresh-compact-phase51.css')?>"><link rel="stylesheet" href="assets/css/paday-home-redesign.css?v=<?=@filemtime(__DIR__.'/assets/css/paday-home-redesign.css')?>"><link rel="stylesheet" href="assets/css/paday-unified-theme.css?v=<?=@filemtime(__DIR__."/assets/css/paday-unified-theme.css")?>"></head><body data-page="<?=$home?'home':'sub'?>" data-shape="<?=e($shape)?>" data-layout="<?=e($layoutMode)?>" data-home-density="<?=e(in_array(($s['home_visual_density']??'normal'),['compact','normal','airy'],true)?$s['home_visual_density']:'normal')?>" data-home-surface="<?=e(in_array(($s['home_visual_surface']??'soft'),['plain','soft','contrast'],true)?$s['home_visual_surface']:'soft')?>" data-home-hero="<?=e(in_array(($s['home_visual_hero']??'left'),['left','center'],true)?$s['home_visual_hero']:'left')?>" data-home-cards="<?=e(in_array(($s['home_visual_cards']??'rounded'),['soft','rounded','sharp'],true)?$s['home_visual_cards']:'rounded')?>" data-home-accent="<?=e(in_array(($s['home_visual_accent']??'theme'),['theme','blue','violet','green','orange','rose'],true)?$s['home_visual_accent']:'theme')?>">
<div class="home-scroll-progress" aria-hidden="true"><span data-scroll-progress></span></div><header class="site-header" data-header><div class="wrap bar">
<a class="brand" href="/"><svg class="mark" viewBox="0 0 28 28" width="28" height="28" aria-hidden="true"><path d="M4 3v21h21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" opacity=".5"/><path d="M6 19c3-11 6-11 8-5s5 6 9-6" fill="none" stroke="var(--accent)" stroke-width="2.4" stroke-linecap="round"/><circle cx="14" cy="14" r="2.2" fill="var(--lamp)"/></svg><span>PADAY<span class="px-brand-slash">/</span>ID</span></a>
<nav class="nav" id="site-nav" aria-label="Utama"><?php foreach($GLOBALS['NAV']['items'] as [$id,$lb,$hr,$ic,$gl]):?><a href="<?=$hr?>" data-spy="<?=$id?>" class="<?=$id===$act?'is-active':''?>"<?=$id===$act?' aria-current="true"':''?>><?=e($lb)?></a><?php endforeach;?><i class="nav-ind" aria-hidden="true"></i></nav>
<div class="tools"><?php if($home):?><a class="home-header-cta" href="layanan.php"><?=e(home_text($s,'home_header_cta'))?> <span>↗</span></a><?php endif;?><button class="theme-btn" type="button" data-theme-toggle aria-label="Ganti tema terang/gelap"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path class="i-moon" d="M20 14.5A8 8 0 0 1 9.5 4 8 8 0 1 0 20 14.5Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><g class="i-sun" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></g></svg></button></div>
</div></header><main id="top">
<?php }
function social_links(array $s){
  $ic=['instagram'=>['Instagram','<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".8" fill="currentColor"/>'],
   'youtube'=>['YouTube','<rect x="2.5" y="5" width="19" height="14" rx="4"/><path d="M10 9.5v5l4.5-2.5-4.5-2.5Z" fill="currentColor"/>'],
   'tiktok'=>['TikTok','<path d="M14 3v11.5a3.5 3.5 0 1 1-3.5-3.5M14 3c.3 2.4 2 4 4.5 4.2"/>'],
   'facebook'=>['Facebook','<path d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8.5c0-.3.2-.5.5-.5Z"/>'],
   'email'=>['Email','<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>']];
  $o='';foreach($ic as $k=>[$lb,$p]){$v=trim($s[$k]??'');if($v==='')continue;$h=$k==='email'?'mailto:'.$v:$v;
    $o.='<a href="'.e($h).'"'.($k==='email'?'':' target="_blank" rel="noopener"').' aria-label="'.e($lb).'" title="'.e($lb).'"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$p.'</svg></a>';}
  return $o?'<div class="social">'.$o.'</div>':'';}
function page_foot(array $s){ $N=$GLOBALS['NAV']; $home=!empty($GLOBALS['IS_HOME']); ?>
</main>
<?php $lg=$GLOBALS['pdo']->query('SELECT slug,title FROM pages ORDER BY sort,slug')->fetchAll();?>
<?php if($home):?>
<footer class="site-footer fresh-footer"><div class="wrap">
  <div class="fresh-footer-grid">
    <div class="fresh-footer-brand"><a class="fresh-footer-logo" href="/"><span class="fresh-footer-mark"><?=e(strtoupper(substr((string)($s['site_name']??'D'),0,1)))?></span><b>PADAY.ID</b><small>● ONLINE</small></a><p><?=e($s['tagline']??'Website, administrasi guru, dan produk digital untuk pendidikan.')?></p><?php $footerWa=preg_replace('/\D/','',$s['whatsapp']??'');if($footerWa):?><a class="fresh-footer-wa" href="https://wa.me/<?=e($footerWa)?>">↗ +<?=e($footerWa)?></a><?php endif;?><?=social_links($s)?></div>
    <div class="fresh-footer-links"><p class="fresh-footer-label">// <?=e(home_text($s,'home_footer_browse'))?></p><a href="/"><?=e(home_text($s,'home_footer_home'))?></a><a href="katalog.php"><?=e(home_text($s,'home_footer_products'))?></a><a href="portfolio.php">Portfolio</a><a href="layanan.php"><?=e(home_text($s,'home_footer_services'))?></a><?php if((int)$GLOBALS['pdo']->query('SELECT COUNT(*) FROM posts WHERE published=1 AND deleted_at IS NULL')->fetchColumn()>0):?><a href="blog.php"><?=e(home_text($s,'home_footer_blog'))?></a><?php endif;?><?php if((int)$GLOBALS['pdo']->query('SELECT COUNT(*) FROM faqs')->fetchColumn()>0):?><a href="faq.php">FAQ</a><?php endif;?><?php if((int)$GLOBALS['pdo']->query('SELECT COUNT(*) FROM testimonials')->fetchColumn()>0):?><a href="testimoni.php">Testimoni</a><?php endif;?></div>
    <div class="fresh-footer-links"><p class="fresh-footer-label">// <?=e(home_text($s,'home_footer_info'))?></p><?php foreach($lg as $g):?><a href="halaman.php?s=<?=e($g['slug'])?>"><?=e($g['title'])?></a><?php endforeach;?></div>
  </div>
  <div class="fresh-footer-bottom"><span>© <?=date('Y')?> <?=e($s['owner']??$s['site_name'])?>. <?=e(home_text($s,'home_footer_copyright'))?></span><span><?=e(home_text($s,'home_footer_signature'))?> <b>∎</b></span></div>
</div></footer>
<?php else:?>
<footer class="site-footer"><div class="wrap"><span>© <?=date('Y')?> <?=e($s['site_name'])?> · Semua hak dilindungi</span><?=social_links($s)?><span class="qe" title="Q.E.D.">∎</span><span class="legal"><?php foreach($lg as $g):?><a href="halaman.php?s=<?=e($g['slug'])?>"><?=e($g['title'])?></a><?php endforeach;?></span></div></footer>
<?php endif;?>
<?php if($home):?><?php $homeWa=preg_replace('/\D/','',$s['whatsapp']??'');if($homeWa):$homeWaMessage='Halo, saya mengunjungi PADAY.ID dan ingin konsultasi mengenai layanan atau produk digital.';?><a class="home-wa-float" data-home-wa-float href="https://wa.me/<?=e($homeWa)?>?text=<?=e(rawurlencode($homeWaMessage))?>" target="_blank" rel="noopener" aria-label="Konsultasi melalui WhatsApp"><span class="home-wa-icon" aria-hidden="true">✆</span><span><b>Konsultasi</b><small>Chat via WhatsApp</small></span><span class="home-wa-arrow" aria-hidden="true">↗</span></a><?php endif;?><button class="home-back-top" type="button" data-back-top aria-label="Kembali ke atas" title="Kembali ke atas">↑</button><?php endif;?>
<nav class="tabbar" aria-label="Navigasi cepat"><?php foreach(($N['mobileItems']??$N['items']) as [$id,$lb,$hr,$ic]):?><a href="<?=$hr?>" data-spy="<?=$id?>" class="<?=$id===$N['act']?'is-active':''?>"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?=$ic?></svg><span><?=e($lb)?></span></a><?php endforeach;?></nav>
<?php if($home):?><script src="assets/js/paday-home-promo-phase27.js?v=<?=@filemtime(__DIR__.'/assets/js/paday-home-promo-phase27.js')?>" defer></script><?php endif;?><script src="assets/js/site.js?v=<?=@filemtime(__DIR__.'/assets/js/site.js')?>" defer></script></body></html>
<?php }
