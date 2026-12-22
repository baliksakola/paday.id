<?php
require 'config.php';
header('Content-Type: application/json; charset=utf-8');
$_SESSION['kq']=($_SESSION['kq']??0)+1;
if($_SESSION['kq']>40){echo json_encode(['ok'=>false,'msg'=>'Terlalu banyak percobaan. Coba lagi nanti.']);exit;}
$st=$pdo->prepare('SELECT id,price FROM products WHERE id=? AND visible=1');$st->execute([(int)($_GET['id']??0)]);$p=$st->fetch();
if(!$p){echo json_encode(['ok'=>false,'msg'=>'Produk tidak ditemukan.']);exit;}
[$ok,$d,$msg]=coupon_apply($pdo,$_GET['c']??'',(int)$p['price'],$p['id']);
$final=max(0,(int)$p['price']-$d);
echo json_encode(['ok'=>$ok,'msg'=>$msg,'discount'=>$d,'final'=>$final,'total_text'=>$final?rp($final):'Gratis'],JSON_UNESCAPED_UNICODE);
