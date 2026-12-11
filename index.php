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
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="<?=e(setting('theme_bg','#11131d'))?>"><meta name="description" content="<?=e(setting('site_description','PADAY.ID — Guru Matematika, penyuka sepeda, dan penikmat HipHop.'))?>"><title><?=e(setting('site_title','PADAY.ID — Think. Ride. Create.'))?></title><?=theme_head()?><link rel="stylesheet" href="<?=url('assets/style.css')?>"><link rel="stylesheet" href="<?=url('assets/ride.css')?>"></head><body id="top">
<header class="top"><div class="wrap nav"><a class="brand" href="<?=url()?>">PADAY<span>.ID</span></a><div class="ride-tools"><a class="tool-btn room-link" href="<?=url('kamar.php')?>">KAMAR 3D</a><button type="button" class="tool-btn ride-music-toggle" id="rideMusicToggle" aria-pressed="false" title="Putar musik pixel gowes" aria-label="Putar musik pixel gowes">♫</button><?=site_tools()?></div></div></header>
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
<?php
$cp=[['tentang','TENTANG','Cerita di balik PADAY.']];
foreach($menu as $m){$d=['projects'=>'Hal yang pernah saya bangun.','writing'=>'Catatan, ide, dan pemikiran.','timeline'=>'Perjalanan yang membentuk saya.','portal'=>'Temukan saya di internet.','music'=>'Soundtrack hari ini.'][$m[0]]??'';$cp[]=[$m[4],$m[2],$d];}
$cp[]=['kontak','KONTAK','Ayo ngobrol, kirim pesan.'];
$STEP=820;$TRACK=(count($cp)-1)*$STEP+300;
$hook=setting('profile_hook','');$km=setting('status_km','');
$nm=trim($profile['name']);$sp=strpos($nm,' ');$n1=$sp===false?$nm:substr($nm,0,$sp);$n2=$sp===false?'':trim(substr($nm,$sp+1));
?>
<main class="ride" id="ride" style="--track:<?=$TRACK?>px" data-step="<?=$STEP?>" data-count="<?=count($cp)?>">
 <div class="ride-stage">
  <div class="sky" id="sky"></div><div class="sun" id="sun"></div><div class="moon" id="moon"></div><div class="rstars" id="rstars"></div>
  <div class="cloudl" id="clouds"><i></i><i></i><i></i></div>
  <div class="layer far" id="lFar"></div><div class="layer mid" id="lMid"></div><div class="layer trees" id="lTrees"></div>
  <div class="world" id="world">
   <?php foreach($cp as $n=>$c):$href=$c[0]==='kontak'?url('contact.php'):url('hub.php?s='.$c[0]);?>
   <div class="board" data-i="<?=$n?>" style="--bi:<?=$n*$STEP+180?>"><div class="b-km">KM <?=str_pad((string)round(($n/(count($cp)-1))*42),2,'0',STR_PAD_LEFT)?></div><div class="b-title"><?=e($c[1])?></div><div class="b-desc"><?=e($c[2])?></div><a class="b-go" href="<?=e($href)?>">MASUK →</a><i class="b-pole"></i></div>
   <?php endforeach?>
  </div>
  <div class="road" id="road"></div>
  <svg class="bike" id="bike" viewBox="0 0 220 150" aria-hidden="true">
   <g id="wRear"><circle cx="40" cy="112" r="35" class="tire"/><g class="spokes"><line x1="40" y1="77" x2="40" y2="147"/><line x1="5" y1="112" x2="75" y2="112"/><line x1="15.3" y1="87.3" x2="64.7" y2="136.7"/><line x1="15.3" y1="136.7" x2="64.7" y2="87.3"/></g></g>
   <g id="wFront"><circle cx="172" cy="112" r="35" class="tire"/><g class="spokes"><line x1="172" y1="77" x2="172" y2="147"/><line x1="137" y1="112" x2="207" y2="112"/><line x1="147.3" y1="87.3" x2="196.7" y2="136.7"/><line x1="147.3" y1="136.7" x2="196.7" y2="87.3"/></g></g>
   <g class="frame"><path d="M40 112 L96 106 L84 66 Z M84 66 L146 70 L96 106 M146 70 L142 98 L96 106 M146 70 L172 112"/><path d="M146 70 L150 62 L162 62 M80 66 L92 66"/></g>
   <line id="legB" class="leg back" x1="0" y1="0" x2="0" y2="0"/><line id="legB2" class="leg back" x1="0" y1="0" x2="0" y2="0"/>
   <g class="rider"><path class="torso" d="M82 60 L116 34"/><path class="arm" d="M114 36 L150 62"/><circle class="head" cx="124" cy="22" r="10"/><path class="cap" d="M114 19 A11 11 0 0 1 135 17 L141 20 L133 22 Z"/></g>
   <line id="legF" class="leg" x1="0" y1="0" x2="0" y2="0"/><line id="legF2" class="leg" x1="0" y1="0" x2="0" y2="0"/>
   <g id="crank"><line id="crankL" class="crank" x1="96" y1="106" x2="96" y2="106"/></g>
  </svg>
  <div class="fg" id="lFg"></div>
  <div class="dusk" id="dusk"></div>
  <div class="hud">
   <p class="h-kick"><span class="status-dot"></span>PLAYER 01 · LV <?=$lv?> · LAGI GOWES</p>
   <h1 class="h-name"><span><?=e(mb_strtoupper($n1))?></span><?php if($n2!==''):?><em><?=e(mb_strtoupper($n2))?></em><?php endif?></h1>
   <p class="h-tag"><?=e(str_replace(['•','·'],'×',$profile['tagline']))?></p>
   <?php if($hook!==''):?><p class="h-hook">“<?=e($hook)?>”</p><?php endif?>
  </div>
  <div class="gauges" aria-hidden="true"><div><small>KECEPATAN</small><b id="gSpd">0</b><i>km/j</i></div><div><small>JARAK</small><b id="gKm">0.0</b><i>km</i></div><div><small>KAYUHAN</small><b id="gCad">0</b><i>rpm</i></div><?php if($km!==''):?><div class="g-week"><small>MINGGU INI</small><b><?=e($km)?></b></div><?php endif?></div>
  <div class="hint" id="hint">SCROLL / GESER UNTUK MENGAYUH<span>↓</span></div>
  <nav class="rnav" aria-label="Rute"><div class="rtrack"><i id="rbar"></i><span id="rdot">🚲</span></div><div class="rchips"><?php foreach($cp as $n=>$c):?><button type="button" data-jump="<?=$n?>"><?=e($c[1])?></button><?php endforeach?></div></nav>
 </div>
 <noscript><nav class="ride-nojs"><?php foreach($cp as $c):?><a href="<?=e($c[0]==='kontak'?url('contact.php'):url('hub.php?s='.$c[0]))?>"><?=e($c[1])?></a><?php endforeach?></nav></noscript>
</main>

<?php if(visible_section('projects')):?><?php endif?>
<?php if(visible_section('writing')):?><?php endif?>
<?php if(visible_section('timeline')&&$timelineItems):?><?php endif?>
<?php if(visible_section('portal')):?><?php endif?>
<?php if(visible_section('music')):?><?php endif?>
<script src="<?=url('assets/app.js')?>"></script><script src="<?=url('assets/ride.js')?>"></script></body></html>
