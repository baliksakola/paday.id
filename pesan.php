<?php
require 'config.php'; require 'layout.php';
$s=settings($pdo);
$pid=(int)($_GET['id']??$_POST['id']??0);
$st=$pdo->prepare('SELECT p.*,c.name cname FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.id=? AND p.visible=1');$st->execute([$pid]);$p=$st->fetch();
if(!$p){header('Location: /');exit;}
$_SESSION['t']=$_SESSION['t']??bin2hex(random_bytes(16));
$err='';$v=['name'=>'','wa'=>'','email'=>'','note'=>'','inst'=>'','need'=>'','deadline'=>'','ref'=>'','coupon'=>''];
if($_SERVER['REQUEST_METHOD']==='POST'){
  foreach(['name','wa','email','note','inst','need','deadline','ref','coupon'] as $fk)$v[$fk]=trim($_POST[$fk]??'');
  $wa=preg_replace('/\D/','',$v['wa']);
  if(strpos($wa,'0')===0)$wa='62'.substr($wa,1);elseif(strpos($wa,'8')===0)$wa='62'.$wa;
  $ip=$_SERVER['REMOTE_ADDR']??'';
  if(!hash_equals($_SESSION['t'],$_POST['t']??''))$err='Sesi berakhir. Muat ulang halaman lalu coba lagi.';
  elseif(!empty($_POST['website']))$err='Permintaan ditolak.';
  elseif(mb_strlen($v['name'])<2||mb_strlen($v['name'])>80)$err='Nama harus 2–80 karakter.';
  elseif(!preg_match('/^\d{9,15}$/',$wa))$err='Nomor WhatsApp tidak valid.';
  elseif($v['email']!==''&&!filter_var($v['email'],FILTER_VALIDATE_EMAIL))$err='Format email tidak valid.';
  elseif(mb_strlen($v['note'])>500)$err='Catatan maksimal 500 karakter.';
  elseif(mb_strlen($v['inst'])>150||mb_strlen($v['deadline'])>100||mb_strlen($v['ref'])>300)$err='Salah satu isian terlalu panjang.';
  elseif($p['ask_brief']&&(mb_strlen($v['need'])<10||mb_strlen($v['need'])>1000))$err='Jelaskan kebutuhan Anda (10–1000 karakter).';
  else{
    $c=$pdo->prepare('SELECT COUNT(*) FROM orders WHERE ip=? AND created_at>?');$c->execute([$ip,time()-3600]);
    if((int)$c->fetchColumn()>=5){$err='Terlalu banyak pesanan dari alamat ini. Coba lagi nanti atau hubungi lewat WhatsApp.';}
    else{
      [$okc,$disc,$cmsg,$cp]=coupon_apply($pdo,$v['coupon'],(int)$p['price'],$p['id']);
      if(!$okc)$err=$cmsg;
      else{
        // Keep coupon quota and order creation in one transaction.
        $pdo->beginTransaction();
        if($cp&&!coupon_take($pdo,$cp['id'])){
          $pdo->rollBack();
          $err='Kuota kode diskon sudah habis.';
        }else{
          $al='ABCDEFGHJKLMNPQRSTUVWXYZ23456789';$ok=false;
          for($i=0;$i<6&&!$ok;$i++){
            $code='PD'.date('ymd').'-';for($j=0;$j<5;$j++)$code.=$al[random_int(0,31)];
            $key=bin2hex(random_bytes(16));
            $brief=$p['ask_brief']?trim('Kebutuhan: '.$v['need'].($v['deadline']!==""?"\\nTenggat: ".$v['deadline']:'').($v['ref']!==""?"\\nReferensi: ".$v['ref']:'')):'';
            $final=max(0,(int)$p['price']-$disc);$free=$final===0;$days=max(1,min(365,(int)($s['dl_days']??7)));$mx=max(1,min(50,(int)($s['dl_max']??5)));
            try{
              $pdo->prepare('INSERT INTO orders(code,view_key,product_id,product_name,price,buyer_name,buyer_wa,buyer_email,note,status,created_at,ip,paid_at,expires_at,max_downloads,institution,brief,coupon_code,discount) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
                ->execute([$code,$key,$p['id'],$p['name'],$final,$v['name'],$wa,$v['email'],$v['note'],$free?'dibayar':'baru',time(),$ip,$free?time():null,$free?time()+$days*86400:null,$free?$mx:0,$v['inst'],$brief,$cp?$cp['code']:'',$disc]);
              $ok=true;
            }catch(PDOException $x){}
          }
          if($ok){
            $pdo->commit();
            header('Location: status.php?k='.$key);header('Connection: close');header('Content-Length: 0');ignore_user_abort(true);
            if(function_exists('fastcgi_finish_request'))fastcgi_finish_request();elseif(function_exists('litespeed_finish_request'))litespeed_finish_request();else flush();
            tg_notify($s,"🛒 Pesanan baru ".$code."\\nProduk: ".$p['name']."\\nHarga: ".($final?rp($final):'Gratis').($cp?' (kode '.$cp['code'].')':'')."\\nPembeli: ".$v['name']." (+".$wa.")".($v['inst']!==''?"\\nInstansi: ".$v['inst']:'').($brief!==''?"\\n".$brief:'').($v['note']!==''?"\\nCatatan: ".$v['note']:'')."\\nKelola: ".site_base()."/admin.php?p=orders&q=".urlencode($code));
            if($v['email']!==''){$lnk=site_base().'/status.php?k='.$key;
              $hh='<p>Halo '.e($v['name']).',</p><p>Pesanan <b>'.e($code).'</b> untuk <b>'.e($p['name']).'</b> sudah kami terima'.($final?' (total '.e(rp($final)).').</p><p>Silakan selesaikan pembayaran lewat halaman pesanan Anda.':'.</p><p>Produk Anda sudah bisa diunduh.').'</p>';
              send_mail($s,$v['email'],'Pesanan diterima · '.$code,mail_wrap($s,'Pesanan diterima',$hh,$lnk,$final?'Lihat cara pembayaran':'Buka halaman pesanan'));}
            exit;
          }
          if($pdo->inTransaction())$pdo->rollBack();
          $err='Pesanan gagal dibuat. Silakan coba lagi.';
        }
      }
      }
    }
  }
page_head($s,'Pesan '.$p['name'].' | '.$s['site_name'],'',false,'katalog',['noindex'=>true]);
?>
<section class="sec"><div class="wrap">
<a class="back" href="produk.php?id=<?=(int)$p['id']?>">← Kembali ke produk</a>
<p class="kw">Checkout aman · PADAY.ID</p>
<h1 class="display checkout-title" style="font-size:clamp(1.9rem,3vw + 1rem,3rem);line-height:1.1">Selesaikan pesanan Anda</h1>
<p class="lead checkout-intro">Lengkapi data pemesan untuk melanjutkan pembelian <b><?=e($p['name'])?></b>. Periksa kembali nomor WhatsApp agar informasi pesanan dapat dikirim dengan benar.</p>
<div class="checkout-steps" aria-label="Tahapan pemesanan">
  <span class="is-current"><i>1</i> Data pemesan</span><span><i>2</i> Pembayaran</span><span><i>3</i> Produk / proses</span>
</div>
<div class="order checkout-layout">
  <aside class="formbox checkout-summary"><p class="checkout-kicker">RINGKASAN PESANAN</p><h3><?=e($p['name'])?></h3><p class="muted checkout-product-description"><?=nl2br(e($p['description']))?></p>
    <div class="checkout-summary-price"><span>Harga produk</span><?=price_html($p)?></div>
    <div class="checkout-includes"><b>Setelah pesanan dibuat</b><ol class="stp"><li>Anda menerima halaman status pesanan.</li><?php if((int)$p['price']>0):?><li>Pilih pembayaran online atau transfer manual sesuai petunjuk.</li><?php endif;?><li><?=!empty($p['digital_file'])?'Akses unduhan tersedia setelah pembayaran diterima.':'Tim PADAY.ID akan menghubungi Anda untuk proses selanjutnya.'?></li></ol></div>
    <p class="checkout-security"><span aria-hidden="true">✓</span> Data digunakan untuk memproses pesanan dan komunikasi terkait pembelian.</p>
  </aside>
  <form method="post" class="formbox checkout-form" aria-label="Formulir data pemesan"><input type="hidden" name="t" value="<?=e($_SESSION['t'])?>"><input type="hidden" name="id" value="<?=(int)$p['id']?>">
    <?php if($err):?><p class="err" role="alert"><?=e($err)?></p><?php endif;?>
    <p class="checkout-form-heading">Informasi pemesan</p>
    <label class="fld"><span>Nama lengkap <b aria-hidden="true">*</b></span><input name="name" value="<?=e($v['name'])?>" required minlength="2" maxlength="80" autocomplete="name" placeholder="Nama sesuai identitas"></label>
    <label class="fld"><span>Nomor WhatsApp <b aria-hidden="true">*</b></span><input type="tel" name="wa" value="<?=e($v['wa'])?>" required inputmode="tel" minlength="9" maxlength="18" placeholder="08xxxxxxxxxx" autocomplete="tel" aria-describedby="wa-help"><small id="wa-help" class="field-help">Gunakan nomor aktif, misalnya 081234567890.</small></label>
    <label class="fld"><span>Email <small>(opsional)</small></span><input type="email" name="email" value="<?=e($v['email'])?>" maxlength="190" autocomplete="email" placeholder="nama@email.com"></label>
    <label class="fld"><span>Catatan <small>(opsional)</small></span><textarea name="note" rows="3" maxlength="500" placeholder="Tambahkan informasi yang perlu kami ketahui"><?=e($v['note'])?></textarea><small class="field-help">Maksimal 500 karakter.</small></label>
    <?php if((int)$p['price']>0):?><label class="fld"><span>Kode diskon <small>(opsional)</small></span><span class="cpn"><input name="coupon" id="coupon" value="<?=e($v['coupon'])?>" maxlength="40" autocomplete="off" style="text-transform:uppercase"><button type="button" class="btn ghost" id="cpbtn">Terapkan</button></span><small id="cpmsg" aria-live="polite"></small></label><?php endif;?>
    <label class="fld"><span>Nama sekolah / instansi <small>(opsional, untuk nota)</small></span><input name="inst" value="<?=e($v['inst'])?>" maxlength="150" autocomplete="organization" placeholder="Nama sekolah atau instansi"></label>
    <?php if($p['ask_brief']):?>
    <label class="fld"><span>Kebutuhan Anda</span><textarea name="need" rows="4" required minlength="10" maxlength="1000" placeholder="Jenis situs/aplikasi, fitur yang dibutuhkan, dan tujuannya"><?=e($v['need'])?></textarea></label>
    <label class="fld"><span>Tenggat yang diinginkan <small>(opsional)</small></span><input name="deadline" value="<?=e($v['deadline'])?>" maxlength="100"></label>
    <label class="fld"><span>Tautan referensi <small>(opsional)</small></span><input name="ref" value="<?=e($v['ref'])?>" maxlength="300" placeholder="https://…"></label>
    <?php endif;?>
    <div class="hp" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>
    <p class="hint" style="margin-top:1rem;font-size:.82rem;color:var(--muted)">Dengan melanjutkan, Anda menyetujui <a class="link" target="_blank" href="halaman.php?s=syarat" rel="noopener">Syarat &amp; Ketentuan</a> dan <a class="link" target="_blank" href="halaman.php?s=privasi" rel="noopener">Kebijakan Privasi</a>.</p>
    <p class="checkout-submit-wrap"><button class="btn checkout-submit" type="submit"><?=(int)$p['price']===0?'Dapatkan Produk':'Lanjutkan Pesanan'?> <span aria-hidden="true">→</span></button></p>
    <p class="checkout-submit-note">Tidak ada pembayaran yang diproses pada langkah ini. Anda akan diarahkan ke halaman pesanan setelah data berhasil dikirim.</p>
  </form>
</div></div></section>
<script>(function(){
 var b=document.getElementById('cpbtn'),i=document.getElementById('coupon'),m=document.getElementById('cpmsg');
 if(b&&i&&m){b.addEventListener('click',function(){
  var code=i.value.trim();if(!code){m.textContent='Masukkan kode diskon terlebih dahulu.';return;}
  b.disabled=true;b.textContent='Memeriksa…';m.textContent='Memeriksa kode diskon…';
  fetch('kupon.php?id=<?=(int)$p['id']?>&c='+encodeURIComponent(code),{headers:{'Accept':'application/json'}})
   .then(function(r){if(!r.ok)throw new Error('Request failed');return r.json();})
   .then(function(j){m.dataset.state=j.ok?'success':'error';m.textContent=j.msg+(j.ok&&j.total_text?' Total setelah diskon: '+j.total_text+'.':'');})
   .catch(function(){m.dataset.state='error';m.textContent='Kode belum dapat diperiksa. Coba kembali.';})
   .finally(function(){b.disabled=false;b.textContent='Terapkan';});
 });}
 var form=document.querySelector('.checkout-form'),submit=form&&form.querySelector('.checkout-submit');
 if(form&&submit){form.addEventListener('submit',function(){
  if(!form.checkValidity())return;
  submit.disabled=true;submit.setAttribute('aria-disabled','true');submit.textContent='Mengirim pesanan…';form.setAttribute('aria-busy','true');
 });}
})();</script>
<?php page_foot($s);
