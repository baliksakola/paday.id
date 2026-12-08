<?php
require 'config.php'; require 'layout.php';
$s=settings($pdo);
$k=preg_replace('/[^a-f0-9]/','',strtolower($_GET['k']??''));
$st=$pdo->prepare('SELECT * FROM orders WHERE view_key=?');$st->execute([$k]);$o=$st->fetch();
if(!$o||$o['status']!=='baru'||(int)$o['price']<=0){header('Location: status.php?k='.$k);exit;}
[$ok,$res]=mt_create($pdo,$s,$o);
if($ok){header('Location: '.$res);exit;}
page_head($s,'Pembayaran online | '.$s['site_name'],'',false,'katalog',['noindex'=>true]);
?>
<section class="sec"><div class="wrap"><p class="kw">Pembayaran online</p><h1 class="display" style="font-size:2.2rem">Belum bisa dibuka</h1>
<p class="lead"><?=e($res)?></p><p class="lead">Silakan gunakan transfer manual di halaman pesanan, atau hubungi kami lewat WhatsApp.</p>
<p style="margin-top:1.4rem"><a class="btn" href="status.php?k=<?=e($o['view_key'])?>">Kembali ke pesanan</a></p></div></section>
<?php page_foot($s);
