<?php
require 'config.php'; require 'layout.php';
$s=settings($pdo);
$k=preg_replace('/[^a-f0-9]/','',strtolower($_GET['k']??''));
$st=$pdo->prepare('SELECT o.*,p.digital_file,p.digital_name FROM orders o LEFT JOIN products p ON p.id=o.product_id WHERE o.view_key=?');$st->execute([$k]);$o=$st->fetch();
if($o&&$o['status']==='baru'&&!empty($o['mt_url'])){mt_reconcile($pdo,$s,$o);$st->execute([$k]);$o=$st->fetch();}
page_head($s,'Pesanan | '.$s['site_name'],'',false,'katalog',['noindex'=>true]);
$wa=preg_replace('/\D/','',$s['whatsapp']??'');
?>
<section class="sec"><div class="wrap">
<?php if(!$o):?><p class="kw">Pesanan</p><h1 class="display" style="font-size:2.2rem">Pesanan tidak ditemukan</h1><p class="lead">Periksa kembali tautan Anda, atau hubungi kami lewat WhatsApp.</p>
<?php if($wa):?><p style="margin-top:1.4rem"><a class="btn" href="https://wa.me/<?=e($wa)?>" target="_blank" rel="noopener">WhatsApp</a></p><?php endif;?>
<?php else:
  $paid=in_array($o['status'],['dibayar','selesai'],true);
  $digital=$o['digital_file']&&is_file(__DIR__.'/'.$o['digital_file']);
  $valid=$paid&&$digital&&(!$o['expires_at']||$o['expires_at']>time())&&(int)$o['downloads']<(int)$o['max_downloads'];
  $lab=['baru'=>'Menunggu pembayaran','dibayar'=>'Pembayaran diterima','selesai'=>'Selesai','batal'=>'Dibatalkan'];
  $msg='Halo, saya sudah melakukan pembayaran untuk pesanan '.$o['code'].' ('.$o['product_name'].') a.n. '.$o['buyer_name'].'. Total '.rp($o['price']).'.';?>
<p class="kw">RINGKASAN PESANAN · <?=e($o['code'])?></p>
<h1 class="display" style="font-size:clamp(1.9rem,3vw + 1rem,3rem);line-height:1.1"><?=e($o['product_name'])?></h1>
<p class="status-meta"><span class="badge b-<?=e($o['status'])?>"><?=e($lab[$o['status']]??$o['status'])?></span> <span class="muted">Dipesan oleh <?=e($o['buyer_name'])?> · <?=date('d/m/Y H:i',(int)$o['created_at'])?></span></p>
<div class="order-reference-tools"><span><small>KODE PESANAN</small><b><?=e($o['code'])?></b></span><button type="button" class="btn ghost" data-copy-order-link>Salin tautan status</button><span class="copy-order-feedback" data-copy-feedback role="status" aria-live="polite"></span></div>
<p class="order-link-warning">Tautan ini digunakan untuk melihat detail pesanan dan akses produk. Simpan secara pribadi dan jangan bagikan kepada orang lain.</p>
<?php if($o['status']!=='batal'):$stage=$paid?3:1;?>
<div class="order-progress" aria-label="Progres pesanan">
 <div class="order-progress-step is-done"><i>✓</i><span>Pesanan dibuat</span></div>
 <div class="order-progress-line <?=$stage>=2?'is-done':''?>"></div>
 <div class="order-progress-step <?=$stage>=2?'is-done':'is-current'?>"><i><?=$stage>=2?'✓':'2'?></i><span>Pembayaran</span></div>
 <div class="order-progress-line <?=$stage>=3?'is-done':''?>"></div>
 <div class="order-progress-step <?=$stage>=3?'is-done':'is-pending'?>"><i><?=$stage>=3?'✓':'3'?></i><span><?=!empty($o['digital_file'])?'Akses produk':'Proses pesanan'?></span></div>
</div>
<?php endif;?>
<div class="order" style="margin-top:1.6rem">
  <div class="formbox status-summary"><p class="checkout-kicker">RINGKASAN BIAYA</p><h3>Ringkasan pesanan</h3><p class="status-total"><span>Total pesanan</span><b><?=$o['price']?rp($o['price']):'Gratis'?></b></p>
  <?php if((int)$o['discount']>0):?><p class="muted" style="margin-top:.5rem;font-size:.9rem">Diskon <?=e($o['coupon_code'])?>: −<?=rp($o['discount'])?></p><?php endif;?>
  <p class="muted" style="margin-top:1rem;font-size:.92rem">Simpan halaman ini. Anda bisa kembali kapan saja untuk melihat status<?=$o['digital_file']?' dan mengunduh produk':''?>.</p></div>
  <div class="formbox">
  <?php if($o['status']==='baru'):?>
    <?php if(mt_cfg($s)['on']&&(int)$o['price']>0):?><h3>Bayar online</h3>
    <p class="muted" style="margin-top:.4rem;font-size:.92rem">QRIS, e-wallet, virtual account, dan kartu. Status berubah otomatis setelah pembayaran berhasil.<?=$o['mt_status']==='pending'?' Pembayaran Anda sedang menunggu penyelesaian.':''?></p>
    <p style="margin-top:.9rem"><a class="btn" href="bayar.php?k=<?=e($o['view_key'])?>">Bayar online</a></p>
    <p class="kw" style="margin-top:1.6rem">Atau transfer manual</p>
    <?php else:?><h3>Langkah berikutnya: transfer</h3><?php endif;?>
    <?php if(trim((string)($s['bank_info']??''))!==''):?><div class="payinfo" style="margin-top:.8rem"><?=e($s['bank_info'])?></div><?php else:?><p class="muted" style="margin-top:.8rem">Petunjuk pembayaran akan dikirim lewat WhatsApp.</p><?php endif;?>
    <?php $qr=$s['qris']??'';if($qr&&is_file(__DIR__.'/'.$qr)):?><p style="margin-top:1rem"><img class="qris" src="<?=e($qr)?>" alt="QRIS"></p><?php endif;?>
    <?php if(trim((string)($s['pay_note']??''))!==''):?><p class="muted" style="margin-top:.8rem"><?=nl2br(e($s['pay_note']))?></p><?php endif;?>
    <p style="margin-top:1.2rem"><?php if($wa):?><a class="btn" href="https://wa.me/<?=e($wa)?>?text=<?=e(rawurlencode($msg))?>" target="_blank" rel="noopener">Konfirmasi via WhatsApp</a><?php endif;?></p>
  <?php elseif($o['status']==='batal'):?>
    <h3>Pesanan dibatalkan</h3><p class="muted" style="margin-top:.6rem">Hubungi kami lewat WhatsApp jika ini keliru.</p>
    <?php if($wa):?><p style="margin-top:1.2rem"><a class="btn" href="https://wa.me/<?=e($wa)?>?text=<?=e(rawurlencode('Halo, saya perlu bantuan terkait pesanan '.$o['code']))?>" target="_blank" rel="noopener">Hubungi bantuan</a></p><?php endif;?>
  <?php else:?>
    <h3>Terima kasih, pembayaran sudah diterima</h3>
    <?php if((int)$o['price']>0):?><p style="margin-top:.7rem"><a class="link" target="_blank" href="nota.php?k=<?=e($o['view_key'])?>" rel="noopener">Lihat / cetak nota</a></p><?php endif;?>
    <?php if($digital):?>
      <?php if($valid):?><p class="muted" style="margin-top:.6rem">File: <b><?=e($o['digital_name'])?></b><br>Sisa unduhan: <?=(int)$o['max_downloads']-(int)$o['downloads']?> kali<?=$o['expires_at']?' · berlaku sampai '.date('d/m/Y H:i',(int)$o['expires_at']):''?></p>
        <p style="margin-top:1.2rem"><a class="btn" href="unduh.php?k=<?=e($o['view_key'])?>">Unduh Sekarang</a></p>
      <?php else:?><p class="muted" style="margin-top:.6rem">Akses unduhan sudah habis atau kedaluwarsa. Hubungi kami lewat WhatsApp untuk memperpanjang.</p>
        <?php if($wa):?><p style="margin-top:1.2rem"><a class="btn" href="https://wa.me/<?=e($wa)?>?text=<?=e(rawurlencode('Halo, mohon perpanjang akses unduhan pesanan '.$o['code']))?>" target="_blank" rel="noopener">Minta Perpanjangan</a></p><?php endif;?><?php endif;?>
    <?php else:?><p class="muted" style="margin-top:.6rem">Pesanan sedang kami proses. Kami akan menghubungi Anda lewat WhatsApp.</p><?php endif;?>
  <?php endif;?>
  <div class="order-help-links"><a href="faq.php">Baca FAQ</a><a href="layanan.php">Lihat layanan lainnya</a><?php if($wa):?><a href="https://wa.me/<?=e($wa)?>?text=<?=e(rawurlencode('Halo, saya membutuhkan bantuan untuk pesanan '.$o['code'].'.'))?>" target="_blank" rel="noopener">Bantuan WhatsApp ↗</a><?php endif;?></div>
  </div>
</div>
<?php endif;?>
</div></section>
<script>(function(){var b=document.querySelector('[data-copy-order-link]'),out=document.querySelector('[data-copy-feedback]');if(!b||!out)return;function fallback(){var t=document.createElement('textarea');t.value=window.location.href;t.setAttribute('readonly','');t.style.position='absolute';t.style.left='-9999px';document.body.appendChild(t);t.select();var ok=false;try{ok=document.execCommand('copy');}catch(e){}document.body.removeChild(t);return ok;}b.addEventListener('click',function(){var done=function(ok){out.textContent=ok?'Tautan berhasil disalin.':'Tidak dapat menyalin otomatis. Salin URL dari bilah alamat browser.';};if(navigator.clipboard&&window.isSecureContext){navigator.clipboard.writeText(window.location.href).then(function(){done(true);}).catch(function(){done(fallback());});}else{done(fallback());}});})();</script>
<?php page_foot($s);
