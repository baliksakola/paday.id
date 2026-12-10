<?php
require __DIR__ . '/app/bootstrap.php';
track_page_view('/');
$projects=db()->query("SELECT * FROM projects WHERE status='published' ORDER BY sort_order,created_at DESC LIMIT 6")->fetchAll();
$posts=db()->query("SELECT * FROM posts WHERE status='published' ORDER BY published_at DESC,id DESC LIMIT 3")->fetchAll();
$links=db()->query("SELECT * FROM portal_links WHERE is_active=1 ORDER BY sort_order,id")->fetchAll();
$customPages=db()->query("SELECT title,slug FROM pages WHERE status='published' ORDER BY title LIMIT 8")->fetchAll();
$timelineItems=json_decode(setting('timeline_items','[]'),true);if(!is_array($timelineItems))$timelineItems=[];
$skillItems=json_decode(setting('skill_items','[]'),true);if(!is_array($skillItems))$skillItems=[];
$profile=['name'=>setting('profile_name','PADAY'),'tagline'=>setting('profile_tagline','Guru Matematika • Penyuka Sepeda • Penikmat Hiphop'),'bio'=>setting('profile_bio','Saya percaya angka punya cerita, perjalanan punya pelajaran, dan musik selalu punya beat untuk menemani keduanya.'),'photo'=>setting('profile_photo','')];
$homeOrder=json_decode(setting('homepage_order','["about","portal","projects","writing","music"]'),true);if(!is_array($homeOrder))$homeOrder=['about','portal','projects','writing','music'];
$defaults=['hero_kicker'=>'PERSONAL UNIVERSE / PLAYER 01','hero_title'=>'THINK. RIDE. CREATE.','hero_cta_primary'=>'KENALI SAYA','hero_cta_secondary'=>'JELAJAHI KARYA','about_heading'=>'Cerita di balik PADAY.','portal_heading'=>'Temukan saya di internet.','projects_heading'=>'Hal yang pernah saya bangun.','writing_heading'=>'Catatan, ide, dan pemikiran.','music_heading'=>'Soundtrack hari ini.','timeline_heading'=>'Perjalanan yang membentuk saya.','skills_heading'=>'Tools di dalam skill tree saya.','footer_note'=>'BUILT WITH PIXELS & PURPOSE.'];
function visible_section(string $key):bool{return setting('show_'.$key,'1')==='1';}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="<?=e(setting('theme_bg','#11131d'))?>"><meta name="description" content="<?=e(setting('site_description','PADAY.ID — Guru Matematika, penyuka sepeda, dan penikmat HipHop.'))?>"><title><?=e(setting('site_title','PADAY.ID — Think. Ride. Create.'))?></title><?=theme_head()?><link rel="stylesheet" href="<?=url('assets/style.css')?>"></head><body id="top">
<header class="top"><div class="wrap nav"><a class="brand" href="<?=url()?>">PADAY<span>.ID</span></a><?=site_tools()?><a class="admin-link" href="<?=url('admin/login.php')?>">ADMIN ↗</a></div></header>
<?php
$sorted=$skillItems;usort($sorted,fn($a,$b)=>(int)($b['level']??0)<=>(int)($a['level']??0));$topSkills=array_slice($sorted,0,3);
$lv=$skillItems?max(1,(int)round(array_sum(array_map(fn($s)=>(int)($s['level']??0),$skillItems))/count($skillItems)/10)):1;
$musicUrl=setting("music_url","");$musicOk=filter_var($musicUrl,FILTER_VALIDATE_URL)&&in_array(parse_url($musicUrl,PHP_URL_SCHEME),["http","https"],true);
$menu=[];
if(visible_section('projects'))$menu[]=['projects','▣','KARYA','','karya'];
if(visible_section('writing'))$menu[]=['writing','✎','TULISAN','','tulisan'];
if(visible_section('timeline')&&$timelineItems)$menu[]=['timeline','◷','PERJALANAN','','perjalanan'];
if(visible_section('portal'))$menu[]=['portal','↗','PORTAL','','portal'];
if(visible_section('music'))$menu[]=['music','♫','MUSIK','','musik'];
?>
<?php $nm=trim($profile['name']);$sp=strpos($nm,' ');$n1=$sp===false?$nm:substr($nm,0,$sp);$n2=$sp===false?'':trim(substr($nm,$sp+1));
$stk=array_values(array_filter([['GOWES',setting('status_km','')],['LAGI BACA',setting('status_book','')],['SEDANG',setting('status_now','')]],fn($x)=>trim((string)$x[1])!==''));?>
<main class="poster">
 <section class="pz wrap">
  <div class="pz-main">
   <p class="pz-kick"><span class="status-dot"></span>PLAYER 01 · ONLINE · LV <?=$lv?></p>
   <h1 class="pz-name"><span><?=e(mb_strtoupper($n1))?></span><?php if($n2!==''):?><em><?=e(mb_strtoupper($n2))?></em><?php endif?></h1>
   <p class="pz-tag"><?=e(str_replace(['•','·'],'×',$profile['tagline']))?></p>
   <?php $hook=setting('profile_hook','');if($hook!==''):?><p class="pz-hook">“<?=e($hook)?>”</p><?php endif?>
  </div>
  <nav class="pz-menu" aria-label="Menu"><a href="<?=url('hub.php?s=tentang')?>"><span>TENTANG</span></a><?php foreach($menu as $m):?><a href="<?=url('hub.php?s='.$m[4])?>"><span><?=e($m[2])?></span></a><?php endforeach?><?php $shop=setting('shop_url','');if(filter_var($shop,FILTER_VALIDATE_URL)):?><a href="<?=e($shop)?>" target="_blank" rel="noopener"><span>TOKO</span></a><?php endif?><a href="<?=url('contact.php')?>"><span>KONTAK</span></a><?php foreach($customPages as $cp):?><a href="<?=url('page.php?slug='.rawurlencode($cp['slug']))?>"><span><?=e(mb_strtoupper(mb_substr($cp['title'],0,12)))?></span></a><?php endforeach?></nav>
  <div class="pz-stickers" aria-label="Status"><?php foreach(array_slice($stk,0,3) as $q=>$x):?><div class="stk s<?=$q+1?>"><b><?=e($x[0])?></b><span><?=e(mb_substr($x[1],0,26))?></span></div><?php endforeach?><?php if(!$stk):?><div class="stk s1"><b>∑</b><span>GURU MTK</span></div><div class="stk s2"><b>GOWES</b><span>tiap pagi</span></div><?php endif?></div>
  <?php if($profile['photo']):?><img class="pz-photo" src="<?=url($profile['photo'])?>" alt="Foto <?=e($profile['name'])?>"><?php endif?>
 </section>
 <div class="pz-strip"><div class="pz-run"><span>★ NOW PLAYING: <?=e(mb_strtoupper(setting('music_title','HIPHOP MODE: ON')))?> ★ MATH × BIKE × BEAT ★ PADAY.ID ★ THINK. RIDE. CREATE. </span><span>★ NOW PLAYING: <?=e(mb_strtoupper(setting('music_title','HIPHOP MODE: ON')))?> ★ MATH × BIKE × BEAT ★ PADAY.ID ★ THINK. RIDE. CREATE. </span></div></div>
</main>

<?php if(visible_section('projects')):?><?php endif?>
<?php if(visible_section('writing')):?><?php endif?>
<?php if(visible_section('timeline')&&$timelineItems):?><?php endif?>
<?php if(visible_section('portal')):?><?php endif?>
<?php if(visible_section('music')):?><?php endif?>
<?=site_footer()?><script src="<?=url('assets/app.js')?>"></script></body></html>
