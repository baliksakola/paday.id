<?php
require 'config.php'; require 'inc/site_look.php';
$s=settings($pdo);
$k=preg_replace('/[^a-f0-9]/','',strtolower($_GET['k']??''));
$st=$pdo->prepare('SELECT * FROM orders WHERE view_key=?');$st->execute([$k]);$o=$st->fetch();
if(!$o||!in_array($o['status'],['dibayar','selesai'],true)||(int)$o['price']<=0){header('Location: status.php?k='.$k);exit;}
$bln=['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
$ts=(int)($o['paid_at']?:$o['created_at']);$tgl=date('j',$ts).' '.$bln[(int)date('n',$ts)-1].' '.date('Y',$ts);
?><!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow"><title>Nota <?=e($o['code'])?> | <?=e($s['site_name'])?></title>
<style>
:root{--ink:#1a2233;--mut:#5b6479;--line:#d9dde4;--acc:<?=e(look_accent(look_settings($s)))?>}
*{box-sizing:border-box}body{margin:0;background:#eef0f3;color:var(--ink);font:15px/1.6 system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif}
.bar{max-width:760px;margin:1rem auto 0;padding:0 1rem;display:flex;gap:.6rem;justify-content:flex-end}
.bar a,.bar button{font:600 14px system-ui;padding:.55rem 1rem;border-radius:10px;border:1px solid var(--acc);background:var(--acc);color:#fff;text-decoration:none;cursor:pointer}.bar a{background:#fff;color:var(--acc)}
.nota{max-width:760px;margin:1rem auto 2rem;background:#fff;padding:2.2rem;border-radius:14px;box-shadow:0 10px 30px -18px rgba(0,0,0,.3)}
.hd{display:flex;justify-content:space-between;gap:1rem;border-bottom:3px solid var(--acc);padding-bottom:1rem;margin-bottom:1.4rem}
.hd h1{margin:0;font-size:1.4rem}.hd small{color:var(--mut)}.ttl{text-align:right}.ttl b{display:block;font-size:1.1rem;letter-spacing:.08em;color:var(--acc)}
table{width:100%;border-collapse:collapse}td{padding:.55rem 0;vertical-align:top;border-bottom:1px solid var(--line)}td:first-child{width:34%;color:var(--mut)}
.tot{margin:1.4rem 0;padding:1rem 1.2rem;border:2px solid var(--acc);border-radius:12px;display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap}.tot b{font-size:1.5rem;color:var(--acc)}
.lunas{display:inline-block;border:2px solid #15803d;color:#15803d;font-weight:800;letter-spacing:.12em;padding:.2rem .9rem;border-radius:8px;transform:rotate(-4deg)}
.sg{display:flex;justify-content:space-between;align-items:flex-end;margin-top:2rem;gap:1rem}.sg div{text-align:center;min-width:200px}.sg .ln{height:70px}.foot{margin-top:1.6rem;font-size:12px;color:var(--mut)}
@media print{body{background:#fff}.bar{display:none}.nota{box-shadow:none;margin:0;max-width:none;padding:0}}
</style></head><body>
<div class="bar"><a href="status.php?k=<?=e($o['view_key'])?>">Kembali</a><button onclick="window.print()">Cetak / Simpan PDF</button></div>
<main class="nota">
 <div class="hd"><div><h1><?=e($s['site_name'])?></h1><small><?=e($s['owner']??'')?><?=!empty($s['whatsapp'])?' · WhatsApp +'.e($s['whatsapp']):''?><?=!empty($s['email'])?' · '.e($s['email']):''?></small></div>
 <div class="ttl"><b>BUKTI PEMBAYARAN</b><small>No. <?=e($o['code'])?></small></div></div>
 <table>
  <tr><td>Tanggal pembayaran</td><td><?=e($tgl)?></td></tr>
  <tr><td>Diterima dari</td><td><b><?=e($o['buyer_name'])?></b><?=$o['institution']?'<br>'.e($o['institution']):''?></td></tr>
  <tr><td>Untuk pembayaran</td><td><?=e($o['product_name'])?></td></tr>
  <?php if((int)$o['discount']>0):?><tr><td>Diskon</td><td><?=e($o['coupon_code'])?> (−<?=e(rp($o['discount']))?>)</td></tr><?php endif;?>
  <tr><td>Terbilang</td><td><i><?=e(ucfirst(terbilang($o['price'])))?> rupiah</i></td></tr>
 </table>
 <div class="tot"><span>Jumlah dibayar<br><b><?=e(rp($o['price']))?></b></span><span class="lunas">LUNAS</span></div>
 <div class="sg"><span class="muted"></span><div>Penerima,<div class="ln"></div><b><?=e($s['owner']??$s['site_name'])?></b></div></div>
 <p class="foot">Dokumen ini dihasilkan otomatis dari situs <?=e($s['site_name'])?> pada <?=date('d/m/Y H:i')?>.</p>
</main></body></html>
