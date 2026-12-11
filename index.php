<?php
require __DIR__ . '/app/bootstrap.php';
track_page_view('/');
$name=setting('profile_name','PADAY');
$roomData=[
'tentang'=>['name'=>'Tentang','text'=>setting('profile_bio','Guru matematika, pesepeda, penikmat hiphop.'),'url'=>url('hub.php?s=tentang')],
'karya'=>['name'=>'Karya','text'=>setting('projects_heading','Proyek yang pernah saya bangun.'),'url'=>url('hub.php?s=karya')],
'tulisan'=>['name'=>'Tulisan','text'=>setting('writing_heading','Catatan, ide, dan pemikiran.'),'url'=>url('hub.php?s=tulisan')],
'perjalanan'=>['name'=>'Perjalanan','text'=>setting('timeline_heading','Cerita gowes dan pengalaman.'),'url'=>url('hub.php?s=perjalanan')],
'portal'=>['name'=>'Portal','text'=>setting('portal_heading','Semua tautan media sosial.'),'url'=>url('hub.php?s=portal')],
'musik'=>['name'=>'Musik','text'=>setting('music_title','Soundtrack hari ini.'),'url'=>url('hub.php?s=musik')],
'kontak'=>['name'=>'Kontak','text'=>'Kirim pesan atau sekadar menyapa.','url'=>url('contact.php')]
];
foreach(['karya'=>'projects','tulisan'=>'writing','perjalanan'=>'timeline','portal'=>'portal','musik'=>'music'] as $id=>$key){if(setting('show_'.$key,'1')!=='1')unset($roomData[$id]);}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"><meta name="theme-color" content="#14213d"><meta name="description" content="<?=e('Jelajahi ruang personal '.$name.' di PADAY.ID.')?>"><title><?=e(setting('site_title','PADAY.ID — Think. Ride. Create.'))?></title><link rel="stylesheet" href="<?=url('assets/room.css')?>"></head><body>
<header class="room-head"><div><a class="room-brand" href="<?=url()?>">PADAY<span>.ID</span></a><p>RUANG PERSONAL · INTERACTIVE 3D</p></div></header>
<div class="room-tip" id="roomTip">KETUK BENDA UNTUK MENJELAJAH</div><div class="room-intro"><b><?=e(mb_strtoupper($name))?></b><span><?=e(setting('profile_tagline','Guru Matematika • Penyuka Sepeda • Penikmat Hiphop'))?></span></div><div id="pins" class="room-pins" aria-hidden="false"></div><div id="roomFallback" class="room-fallback" hidden>Browser ini belum mendukung WebGL. Gunakan menu di bawah untuk membuka bagian website.</div>
<div id="card" class="room-card" hidden></div><button id="menuBtn" class="room-menu" type="button" aria-expanded="false" aria-controls="nav"><span>MENU</span><i></i></button><nav id="nav" class="room-nav" aria-label="Jelajahi ruangan"></nav>
<script type="application/json" id="roomData"><?=json_encode($roomData,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)?></script>
<script src="https://cdn.jsdelivr.net/npm/three@0.128.0/build/three.min.js"></script><script src="<?=url('assets/room.js')?>"></script></body></html>