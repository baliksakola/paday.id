<?php if(!defined('ADM'))exit;
function pg_head($title,$sub='',$acts=''){echo '<div class="ph"><div><h1>'.e($title).'</h1>'.($sub?'<p>'.e($sub).'</p>':'').'</div>'.($acts?'<div class="acts">'.$acts.'</div>':'').'</div>';}

function pg_dashboard($pdo,$S){
  $now=time();$m0=strtotime(date('Y-m-01'));$from7=date('Y-m-d',strtotime('-6 days'));$from30=date('Y-m-d',strtotime('-29 days'));
  $dayNames=['Sun'=>'Min','Mon'=>'Sen','Tue'=>'Sel','Wed'=>'Rab','Thu'=>'Kam','Fri'=>'Jum','Sat'=>'Sab'];
  $monthNames=[1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
  $todayLabel=date('d').' '.$monthNames[(int)date('n')].' '.date('Y');
  $baru=(int)val($pdo,"SELECT COUNT(*) FROM orders WHERE status='baru'");
  $bln=(int)val($pdo,"SELECT COUNT(*) FROM orders WHERE created_at>=?",[$m0]);
  $stale=(int)val($pdo,"SELECT COUNT(*) FROM orders WHERE status='baru' AND price>0 AND created_at<?",[$now-86400]);
  $revm=(int)val($pdo,"SELECT COALESCE(SUM(price),0) FROM orders WHERE status IN ('dibayar','selesai') AND paid_at>=?",[$m0]);
  $revt=(int)val($pdo,"SELECT COALESCE(SUM(price),0) FROM orders WHERE status IN ('dibayar','selesai')");
  $paidm=(int)val($pdo,"SELECT COUNT(*) FROM orders WHERE status IN ('dibayar','selesai') AND paid_at>=?",[$m0]);
  $pv=(int)val($pdo,'SELECT COUNT(*) FROM products WHERE visible=1');$pt=(int)val($pdo,'SELECT COUNT(*) FROM products');
  $vis30=(int)val($pdo,'SELECT COALESCE(SUM(hits),0) FROM visits WHERE day>=?',[$from30]);
  $vst=$pdo->prepare('SELECT day,SUM(hits) FROM visits WHERE day>=? GROUP BY day');$vst->execute([$from7]);$vmap=$vst->fetchAll(PDO::FETCH_KEY_PAIR);
  $vseries=[];for($i=6;$i>=0;$i--){$d=date('Y-m-d',strtotime("-$i days"));$vseries[$d]=(int)($vmap[$d]??0);}
  $vmax=max(1,max($vseries));$vsum=array_sum($vseries);
  $topProducts=$pdo->prepare("SELECT product_name,COUNT(*) orders_count,COALESCE(SUM(price),0) revenue FROM orders WHERE status IN ('dibayar','selesai') AND paid_at>=? GROUP BY product_name ORDER BY orders_count DESC,revenue DESC LIMIT 5");
  $topProducts->execute([$m0]);$topProducts=$topProducts->fetchAll();
  $ph=$S['photo']??'';
  $chk=[[$ph&&is_file($ph),'Foto profil diunggah','admin.php?p=settings&tab=tampilan'],
   [!empty($S['whatsapp']),'Nomor WhatsApp diisi','admin.php?p=settings&tab=kontak'],
   [trim($S['bank_info']??'')!==''||!empty($S['qris']),'Rekening atau QRIS pembayaran diisi','admin.php?p=settings&tab=pembayaran'],
   [!empty($S['favicon']),'Favicon diunggah','admin.php?p=settings&tab=tampilan'],
   [$pv>0,'Minimal satu produk tampil di situs','admin.php?p=products'],
   [(int)val($pdo,'SELECT COUNT(*) FROM product_images')>0,'Minimal satu produk punya gambar','admin.php?p=products'],
   [!empty($S['instagram'])||!empty($S['youtube'])||!empty($S['tiktok'])||!empty($S['facebook'])||!empty($S['email']),'Media sosial atau email diisi','admin.php?p=settings&tab=kontak'],
   [(int)val($pdo,'SELECT COUNT(*) FROM links')>0,'Minimal satu tautan portal proyek','admin.php?p=links'],
   [(int)val($pdo,'SELECT COUNT(*) FROM products WHERE featured=1')>0,'Pilih produk unggulan untuk beranda','admin.php?p=products'],
   [(int)val($pdo,'SELECT COUNT(*) FROM testimonials')>0,'Tambahkan testimoni','admin.php?p=content&tab=testimoni'],
   [!empty($S['tg_token'])&&!empty($S['tg_chat']),'Aktifkan notifikasi Telegram untuk pesanan baru','admin.php?p=settings&tab=notifikasi']];
  $done=count(array_filter($chk,fn($c)=>$c[0]));
  $rec=$pdo->query('SELECT * FROM orders ORDER BY id DESC LIMIT 6')->fetchAll();
  pg_head('Ringkasan','Pantau aktivitas PADAY.ID, pesanan, dan performa produk.','<a class="btn sm" href="admin.php?p=product&id=0">'.aicon('plus').' Produk baru</a><a class="btn ghost sm" target="_blank" href="/" rel="noopener">'.aicon('eye').' Lihat situs</a>');?>
 <section class="dash-welcome">
  <div><span class="dash-eyebrow">PANEL KONTROL PADAY.ID</span><h2>Selamat datang, <?=e($S['owner']??'Admin')?>.</h2><p>Ringkasan operasional website Anda hari ini.</p></div>
  <div class="dash-date"><?=e($todayLabel)?></div>
 </section>
 <div class="cards dash-stats">
  <a class="card stat" href="admin.php?p=orders&st=baru"><span>Pesanan perlu diproses</span><b><?=$baru?></b><small><?=$baru?'Periksa pesanan yang masuk':'Tidak ada pesanan baru'?></small></a>
  <a class="card stat" href="admin.php?p=orders&st=baru"><span>Belum dibayar &gt;24 jam</span><b><?=$stale?></b><small><?=$stale?'Perlu tindak lanjut':'Tidak ada yang tertunda'?></small></a>
  <div class="card stat"><span>Pendapatan bulan ini</span><b><?=rp($revm)?></b><small><?=$paidm?> pesanan telah dibayar</small></div>
  <a class="card stat" href="admin.php?p=stats"><span>Kunjungan 30 hari</span><b><?=number_format($vis30,0,',','.')?></b><small>Lihat statistik pengunjung</small></a>
  <a class="card stat" href="admin.php?p=products"><span>Produk aktif</span><b><?=$pv?></b><small>dari <?=$pt?> produk tersimpan</small></a>
 </div>
 <a class="dash-alert" href="admin.php?p=notifications"><span class="dash-alert-icon"><?=aicon('bell')?></span><span><b>Buka Pusat Notifikasi.</b><small>Periksa pesanan terbaru, pembayaran, pesanan tertunda, kupon, dan aktivitas follow-up.</small></span><strong>Lihat →</strong></a>\n <?php if($baru):?><a class="dash-alert" href="admin.php?p=orders&st=baru"><span class="dash-alert-icon"><?=aicon('bag')?></span><span><b>Ada <?=$baru?> pesanan yang menunggu pemeriksaan.</b><small>Buka daftar pesanan untuk memeriksa pembayaran dan detail pelanggan.</small></span><strong>Periksa →</strong></a><?php endif;?>
 <div class="g2 dash-main-grid" style="margin-top:1rem;align-items:start">
  <section class="card dash-chart-card"><div class="dash-section-head"><div><h2>Aktivitas pengunjung</h2><p class="hint">Jumlah pembukaan halaman selama 7 hari terakhir.</p></div><a class="link" href="admin.php?p=stats">Detail statistik →</a></div>
   <div class="dash-bars" role="img" aria-label="Grafik kunjungan tujuh hari terakhir">
    <?php foreach($vseries as $d=>$h):?><div class="dash-bar-col"><span class="dash-bar-value"><?=$h?></span><i style="height:<?=max(3,round($h/$vmax*100))?>%"></i><small><?=e($dayNames[date('D',strtotime($d))]??date('D',strtotime($d)))?></small></div><?php endforeach;?>
   </div><div class="dash-chart-foot"><b><?=number_format($vsum,0,',','.')?> kunjungan</b><span>7 hari terakhir</span></div>
  </section>
  <section class="card dash-top-products"><div class="dash-section-head"><div><h2>Produk dengan pesanan terbanyak</h2><p class="hint">Berdasarkan pesanan dibayar bulan ini.</p></div><a class="link" href="admin.php?p=orders">Pesanan →</a></div>
   <?php if(!$topProducts):?><p class="hint dash-empty">Belum ada pesanan dibayar pada bulan ini.</p><?php else:foreach($topProducts as $n=>$tp):?><div class="dash-product-row"><span class="dash-rank"><?=($n+1)?></span><div class="grow"><b><?=e($tp['product_name'])?></b><small><?=number_format((int)$tp['orders_count'],0,',','.')?> pesanan</small></div><strong><?=rp((int)$tp['revenue'])?></strong></div><?php endforeach;endif;?>
  </section>
 </div>
 <div class="g2 dash-lower-grid" style="margin-top:1rem;align-items:start">
  <section class="card"><div class="dash-section-head"><h2>Pesanan terbaru</h2><a class="link" href="admin.php?p=orders">Lihat semua →</a></div>
   <?php if(!$rec):?><p class="hint">Belum ada pesanan.</p><?php endif;?>
   <?php foreach($rec as $o):?><a class="row-item" href="admin.php?p=orders&q=<?=urlencode($o['code'])?>"><div class="grow"><b><?=e($o['buyer_name'])?></b><div class="hint"><?=e($o['product_name'])?> · <?=rp($o['price'])?></div><small class="hint"><?=fdt($o['created_at'])?></small></div><span class="badge b-<?=e($o['status'])?>"><?=e(ucfirst($o['status']))?></span></a><?php endforeach;?>
  </section>
  <section class="card"><div class="dash-section-head"><h2>Kelengkapan situs</h2><span class="chip"><?=$done?>/<?=count($chk)?></span></div>
   <div class="prog"><i style="width:<?=round($done/count($chk)*100)?>%"></i></div>
   <ul class="chk"><?php foreach($chk as [$ok,$lb,$ln]):?><li class="<?=$ok?'ok':''?>"><span><?=aicon($ok?'check':'x')?></span><?=$ok?e($lb):'<a href="'.e($ln).'">'.e($lb).'</a>'?></li><?php endforeach;?></ul>
  </section>
 </div>
 <p class="dash-footnote">Pendapatan dihitung dari pesanan berstatus Dibayar atau Selesai. Kunjungan adalah jumlah pembukaan halaman, bukan jumlah pengunjung unik.</p>
<?php }

function pg_orders($pdo,$S){
  $sts=['baru'=>'Baru','dibayar'=>'Dibayar','selesai'=>'Selesai','batal'=>'Batal'];
  $st=$_GET['st']??'';$q=trim($_GET['q']??'');
  $cnt=$pdo->query('SELECT status,COUNT(*) FROM orders GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);
  $w=[];$a=[];
  if(isset($sts[$st])){$w[]='status=?';$a[]=$st;}
  if($q!==''){$w[]='(code LIKE ? OR buyer_name LIKE ? OR buyer_wa LIKE ? OR product_name LIKE ?)';$l='%'.$q.'%';array_push($a,$l,$l,$l,$l);}
  $s=$pdo->prepare('SELECT * FROM orders'.($w?' WHERE '.implode(' AND ',$w):'').' ORDER BY id DESC LIMIT 200');$s->execute($a);$rows=$s->fetchAll();
  $base=base_url();
  pg_head('Pesanan','Konfirmasi pembayaran, kirim tautan unduhan, dan catat pesanan.','<form method="post" style="display:inline">'.t().'<button class="btn ghost sm" name="a" value="export">Ekspor CSV</button></form>');?>
<div class="tabs"><a class="<?=$st===''?'on':''?>" href="admin.php?p=orders">Semua (<?=array_sum($cnt)?>)</a><?php foreach($sts as $k=>$l):?><a class="<?=$st===$k?'on':''?>" href="admin.php?p=orders&st=<?=$k?>"><?=$l?> (<?=(int)($cnt[$k]??0)?>)</a><?php endforeach;?></div>
<form method="get" class="search"><input type="hidden" name="p" value="orders"><?php if($st):?><input type="hidden" name="st" value="<?=e($st)?>"><?php endif;?><input name="q" value="<?=e($q)?>" placeholder="Cari kode, nama, nomor WhatsApp, atau produk…"><button class="btn sm">Cari</button></form>
<?php if(!$rows):?><div class="card"><p class="hint">Tidak ada pesanan<?=$q!==''?' yang cocok':''?>.</p></div><?php endif;?>
<?php foreach($rows as $o):$paid=in_array($o['status'],['dibayar','selesai'],true);$link=$base.'/status.php?k='.$o['view_key'];
 $wam='Halo '.$o['buyer_name'].', pembayaran pesanan '.$o['code'].' ('.$o['product_name'].') sudah kami terima. Terima kasih! Detail pesanan dan unduhan: '.$link;?>
<form method="post" class="card ord"><?=t()?><input type="hidden" name="id" value="<?=(int)$o['id']?>">
 <details<?=$o['status']==='baru'?' open':''?>><summary><span class="grow"><b><?=e($o['code'])?></b> · <?=e($o['product_name'])?> · <?=rp($o['price'])?><br><span class="hint"><?=e($o['buyer_name'])?> · <?=fdt($o['created_at'])?></span></span><?php if($o['status']==='baru'&&(int)$o['price']>0&&time()-(int)$o['created_at']>86400):?><span class="chip">&gt;24 jam</span><?php endif;?><?=$o['pay_method']==='midtrans'?'<span class="chip">Online</span>':''?><span class="badge b-<?=e($o['status'])?>"><?=e($sts[$o['status']]??$o['status'])?></span></summary>
 <p style="margin-top:.8rem">WhatsApp <a class="link" href="https://wa.me/<?=e($o['buyer_wa'])?>" target="_blank" rel="noopener">+<?=e($o['buyer_wa'])?></a><?=$o['buyer_email']?' · '.e($o['buyer_email']):''?></p>
 <?php if((int)$o['discount']>0):?><p class="hint" style="margin-top:.3rem">Kode diskon <b><?=e($o['coupon_code'])?></b>: −<?=rp($o['discount'])?></p><?php endif;?>
 <?php if($o['mt_status']!==''):?><p class="hint" style="margin-top:.3rem">Status Midtrans: <?=e($o['mt_status'])?></p><?php endif;?>
 <?php if(trim((string)$o['institution'])!==''):?><p class="hint" style="margin-top:.3rem">Instansi: <?=e($o['institution'])?></p><?php endif;?>
 <?php if(trim((string)$o['brief'])!==''):?><div class="briefbox"><b>Kebutuhan pemesan</b><br><?=nl2br(e($o['brief']))?></div><?php endif;?>
 <?php if(trim((string)$o['note'])!==''):?><p class="hint" style="margin-top:.3rem">Catatan pembeli: <?=e($o['note'])?></p><?php endif;?>
 <div class="g2"><div class="f"><label>Status</label><select name="status"><?php foreach($sts as $k=>$l):?><option value="<?=$k?>"<?=$o['status']===$k?' selected':''?>><?=$l?></option><?php endforeach;?></select><span class="hint">Mengubah ke Dibayar mengaktifkan unduhan untuk produk digital.</span></div>
 <div class="f"><label>Catatan admin</label><input name="admin_note" value="<?=e($o['admin_note'])?>"></div></div>
 <?php if($paid&&$o['expires_at']):?><p class="hint" style="margin-top:.6rem">Unduhan: <?=(int)$o['downloads']?>/<?=(int)$o['max_downloads']?> · berlaku sampai <?=fdt($o['expires_at'])?></p><?php endif;?>
 <div class="acts" style="margin-top:.9rem"><button class="btn sm" name="a" value="osave">Simpan</button>
 <?php if($paid):?><button class="btn ghost sm" name="a" value="oext">Perpanjang akses</button><a class="btn ghost sm" target="_blank" rel="noopener" href="https://wa.me/<?=e($o['buyer_wa'])?>?text=<?=urlencode($wam)?>">Kirim tautan via WhatsApp</a><?php endif;?>
 <?php if($o['status']==='baru'&&(int)$o['price']>0):?><a class="btn ghost sm" target="_blank" rel="noopener" href="https://wa.me/<?=e($o['buyer_wa'])?>?text=<?=urlencode('Halo '.$o['buyer_name'].', kami mengingatkan pesanan '.$o['code'].' ('.$o['product_name'].') senilai '.rp($o['price']).'. Detail dan cara pembayaran: '.$link)?>">Ingatkan via WhatsApp</a><?php endif;?><a class="btn ghost sm" target="_blank" href="<?=e($link)?>" rel="noopener">Halaman pembeli</a><?php if($paid&&(int)$o['price']>0):?><a class="btn ghost sm" target="_blank" href="nota.php?k=<?=e($o['view_key'])?>" rel="noopener">Lihat nota</a><?php endif;?>
 <button class="btn danger sm" name="a" value="odel" onclick="return confirm('Hapus pesanan ini?')">Hapus</button></div></details></form>
<?php endforeach;
}

function pg_products($pdo,$S){
  $q=trim($_GET['q']??'');$cf=(int)($_GET['c']??0);
  $cs=$pdo->query('SELECT * FROM categories ORDER BY sort,id')->fetchAll();
  $w=[];$a=[];
  if($q!==''){$w[]='p.name LIKE ?';$a[]='%'.$q.'%';}
  if($cf){$w[]='p.category_id=?';$a[]=$cf;}
  $s=$pdo->prepare('SELECT p.*,c.name cname FROM products p LEFT JOIN categories c ON c.id=p.category_id'.($w?' WHERE '.implode(' AND ',$w):'').' ORDER BY p.category_id,p.sort,p.id');$s->execute($a);$rows=$s->fetchAll();
  $first=[];foreach($pdo->query('SELECT product_id,file FROM product_images ORDER BY sort,id') as $x)if(!isset($first[$x['product_id']])&&is_file($x['file']))$first[$x['product_id']]=$x['file'];
  pg_head('Produk',count($rows).' produk','<a class="btn sm" href="admin.php?p=product&id=0">'.aicon('plus').' Produk baru</a>');?>
<form method="get" class="search"><input type="hidden" name="p" value="products"><input name="q" value="<?=e($q)?>" placeholder="Cari nama produk…"><select name="c"><option value="0">Semua kategori</option><?php foreach($cs as $c):?><option value="<?=$c['id']?>"<?=$cf===(int)$c['id']?' selected':''?>><?=e($c['name'])?></option><?php endforeach;?></select><button class="btn sm">Cari</button></form>
<div class="card list">
<?php if(!$rows):?><p class="hint">Belum ada produk. <a class="link" href="admin.php?p=product&id=0">Tambah produk pertama</a>.</p><?php endif;?>
<?php foreach($rows as $r):?><div class="row-item<?=$r['visible']?'':' dim'?>">
 <?php if(isset($first[$r['id']])):?><img class="pth" src="<?=e($first[$r['id']])?>" alt="" loading="lazy"><?php else:?><span class="pth"></span><?php endif;?>
 <div class="grow"><a href="admin.php?p=product&id=<?=(int)$r['id']?>"><b><?=e($r['name'])?></b></a>
  <div class="hint"><?=e($r['cname']??'Tanpa kategori')?> · <?=rp($r['price'])?><?php if(!$r['visible']):?> · <span class="chip">Disembunyikan</span><?php endif;?><?php if($r['digital_file']):?> · <span class="chip">Digital</span><?php endif;?></div></div>
 <form method="post" class="acts"><?=t()?><input type="hidden" name="id" value="<?=(int)$r['id']?>">
  <a class="btn ghost sm" href="admin.php?p=product&id=<?=(int)$r['id']?>">Ubah</a>
  <button class="btn ghost sm" name="a" value="ptoggle"><?=$r['visible']?'Sembunyikan':'Tampilkan'?></button>
  <button class="btn ghost sm" name="a" value="pdup">Duplikat</button>
  <button class="btn danger sm" name="a" value="pdel" onclick="return confirm('Hapus produk ini beserta gambar dan filenya?')">Hapus</button></form></div>
<?php endforeach;?></div>
<?php }

function pg_product($pdo,$S){
  $id=(int)($_GET['id']??0);
  $blank=['id'=>0,'category_id'=>0,'name'=>'','description'=>'','price'=>0,'sort'=>0,'demo_url'=>'','preview_file'=>'','long_desc'=>'','file_format'=>'','features'=>'','digital_file'=>'','digital_name'=>'','visible'=>1,'featured'=>0,'badge'=>'','old_price'=>0,'ask_brief'=>0];
  $r=$blank;
  if($id){$s=$pdo->prepare('SELECT * FROM products WHERE id=?');$s->execute([$id]);$r=$s->fetch();if(!$r)go('admin.php?p=products');}
  $cs=$pdo->query('SELECT * FROM categories ORDER BY sort,id')->fetchAll();
  $im=[];if($id){$s=$pdo->prepare('SELECT * FROM product_images WHERE product_id=? ORDER BY sort,id');$s->execute([$id]);$im=$s->fetchAll();}
  pg_head($id?'Ubah produk':'Produk baru',$id?$r['name']:'Lengkapi data produk, lalu simpan.',$id?'<a class="btn ghost sm" target="_blank" href="produk.php?id='.$id.'" rel="noopener">'.aicon('eye').' Lihat di situs</a>':'');?>
<?php if(!$cs):?><div class="flash err">Buat kategori dulu di menu Kategori sebelum menambah produk.</div><?php endif;?>
<form method="post" enctype="multipart/form-data" class="stack"><?=t()?><input type="hidden" name="a" value="psave"><input type="hidden" name="id" value="<?=$id?>">
<section class="card"><h2>Informasi dasar</h2>
 <div class="f"><label>Nama produk</label><input name="name" value="<?=e($r['name'])?>" required maxlength="150"></div>
 <div class="g3"><div class="f"><label>Kategori</label><select name="category_id" required><?php foreach($cs as $c):?><option value="<?=$c['id']?>"<?=$c['id']==$r['category_id']?' selected':''?>><?=e($c['name'])?></option><?php endforeach;?></select></div>
 <div class="f"><label>Harga (Rp)</label><input type="number" name="price" min="0" value="<?=e($r['price'])?>"><span class="hint">Isi 0 untuk produk gratis. Pembeli langsung mendapat unduhan.</span></div>
 <div class="f"><label>Urutan</label><input type="number" name="sort" value="<?=e($r['sort'])?>"><span class="hint">Angka kecil tampil lebih dulu.</span></div></div>
 <div class="g3"><div class="f"><label>Label</label><select name="badge"><?php foreach(['','Baru','Terlaris','Gratis','Diskon'] as $b):?><option value="<?=e($b)?>"<?=$r['badge']===$b?' selected':''?>><?=$b===''?'Tanpa label':e($b)?></option><?php endforeach;?></select></div>
 <div class="f"><label>Harga coret (opsional)</label><input type="number" name="old_price" min="0" value="<?=e($r['old_price'])?>"><span class="hint">Harga sebelum diskon; harus lebih besar dari harga jual.</span></div>
 <div class="f"><label class="chkline"><input type="checkbox" name="featured" value="1"<?=$r['featured']?' checked':''?>> Unggulan di beranda</label><label class="chkline"><input type="checkbox" name="visible" value="1"<?=$r['visible']?' checked':''?>> Tampilkan di situs</label><label class="chkline"><input type="checkbox" name="ask_brief" value="1"<?=$r['ask_brief']?' checked':''?>> Tanyakan kebutuhan pemesan (jasa)</label></div></div></section>
<section class="card"><h2>Deskripsi</h2>
 <div class="f"><label>Deskripsi singkat</label><textarea name="description" rows="2"><?=e($r['description'])?></textarea><span class="hint">Tampil di kartu produk dan hasil pencarian.</span></div>
 <div class="f"><label>Uraian lengkap</label><textarea name="long_desc" rows="6"><?=e($r['long_desc'])?></textarea><span class="hint">Tampil di halaman detail.</span></div>
 <div class="g2"><div class="f"><label>Isi paket</label><textarea name="features" rows="5" placeholder="Satu butir per baris"><?=e($r['features'])?></textarea></div>
 <div class="f"><label>Format file</label><input name="file_format" value="<?=e($r['file_format'])?>" placeholder="Word (.docx), PDF"><span class="hint">Pisahkan dengan koma.</span></div></div></section>
<section class="card"><h2>SEO &amp; pratinjau Google</h2><p class="hint">Kosongkan untuk menggunakan nama dan deskripsi produk otomatis.</p>
 <div class="f"><label>SEO title</label><input name="meta_title" maxlength="200" value="<?=e($r['meta_title']??'')?>" placeholder="Judul produk untuk mesin pencari"><span class="hint">Disarankan sekitar 50–60 karakter.</span></div>
 <div class="f"><label>Meta description</label><textarea name="meta_description" rows="3" maxlength="320" placeholder="Deskripsi produk untuk hasil pencarian"><?=e($r['meta_description']??'')?></textarea><span class="hint">Disarankan sekitar 140–160 karakter.</span></div>
</section>
<section class="card"><h2>Demo, preview, dan file</h2>
 <div class="f"><label>Tautan demo</label><input name="demo_url" value="<?=e($r['demo_url'])?>" placeholder="https://…"><span class="hint">Untuk produk website. Kosongkan jika tidak ada.</span></div>
 <div class="g2"><div class="f"><label>File preview</label><input type="file" name="preview" accept=".pdf,image/*"><span class="hint">PDF atau gambar, maks. 8 MB.<?php if($r['preview_file']):?> Saat ini: <a class="link" target="_blank" href="<?=e($r['preview_file'])?>" rel="noopener">lihat</a>.<?php endif;?></span></div>
 <div class="f"><label>File produk digital</label><input type="file" name="digital"><span class="hint">Dikirim setelah pembayaran. Batas server: <?=e(ini_get('upload_max_filesize'))?>.</span>
  <?php if($r['digital_name']):?><label class="chkline"><input type="checkbox" name="del_digital" value="1"> Hapus file saat ini (<?=e($r['digital_name'])?>)</label><?php endif;?></div></div></section>
<section class="card"><h2>Galeri gambar</h2>
 <?php if($im):?><div class="imgs"><?php foreach($im as $n=>$x):?><label><img src="<?=e($x['file'])?>" alt=""><span><?=$n===0?'Sampul':'Gambar '.($n+1)?></span><span class="chkline"><input type="checkbox" name="del_img[]" value="<?=(int)$x['id']?>"> hapus</span></label><?php endforeach;?></div><?php endif;?>
 <div class="f"><label>Tambah gambar</label><input type="file" name="images[]" accept="image/*" multiple><span class="hint">Maks. 8 gambar, 8 MB per gambar, otomatis dikecilkan. Gambar pertama jadi sampul.</span></div></section>
<div class="savebar"><a class="btn ghost sm" href="admin.php?p=products">Batal</a><button class="btn">Simpan produk</button></div>
</form>
<?php }

function pg_categories($pdo,$S){
  $cs=$pdo->query('SELECT c.*,(SELECT COUNT(*) FROM products p WHERE p.category_id=c.id) n FROM categories c ORDER BY sort,id')->fetchAll();
  pg_head('Kategori','Kategori tampil sebagai kartu di beranda.');
  foreach(array_merge([['id'=>'','name'=>'','description'=>'','sort'=>count($cs)+1,'icon'=>'box','n'=>0]],$cs) as $r):?>
<form method="post" class="card" style="margin-bottom:1rem"><?=t()?><input type="hidden" name="id" value="<?=e($r['id'])?>">
 <h2><?=$r['id']?'<span class="ico-mini">'.icon_svg($r['icon']).'</span> '.e($r['name']).' <span class="chip">'.(int)$r['n'].' produk</span>':'Kategori baru'?></h2>
 <div class="g2"><div class="f"><label>Nama</label><input name="name" value="<?=e($r['name'])?>" required></div><div class="f"><label>Deskripsi singkat</label><input name="description" value="<?=e($r['description'])?>"></div></div>
 <div class="g2"><div class="f"><label>Ikon</label><select name="icon"><?php foreach(icons() as $k=>$v):?><option value="<?=e($k)?>"<?=$k===($r['icon']??'box')?' selected':''?>><?=e($v[0])?></option><?php endforeach;?></select></div><div class="f"><label>Urutan</label><input type="number" name="sort" value="<?=e($r['sort'])?>"></div></div>
 <div class="acts" style="margin-top:.9rem"><button class="btn sm" name="a" value="csave"><?=$r['id']?'Simpan':'Tambah kategori'?></button>
 <?php if($r['id']&&!$r['n']):?><button class="btn danger sm" name="a" value="cdel" onclick="return confirm('Hapus kategori ini?')">Hapus</button><?php elseif($r['id']):?><span class="hint">Kosongkan produknya dulu untuk menghapus.</span><?php endif;?></div></form>
<?php endforeach;
}

function pg_links($pdo,$S){
  $ls=$pdo->query('SELECT * FROM links ORDER BY sort,id')->fetchAll();
  pg_head('Portfolio','Kelola karya dan tautan proyek yang ditampilkan di website.','<a class="btn sm" href="#portfolio-new">'.aicon('plus').' Tambah portfolio</a>');?>
  <section class="card portfolio-help"><b>Pengelolaan portfolio</b><p class="hint">Gunakan judul yang jelas, tautan yang dapat dibuka publik, dan tangkapan layar yang mewakili hasil proyek. Urutan angka kecil akan tampil lebih dahulu.</p></section>
  <div class="portfolio-toolbar"><div><b><?=count($ls)?> proyek tersimpan</b><span class="hint">Cari berdasarkan judul atau alamat proyek.</span></div><input type="search" id="portfolio-search" placeholder="Cari portfolio…" aria-label="Cari portfolio"></div>
  <div class="portfolio-admin-grid" id="portfolio-grid">
  <?php foreach($ls as $r):?>
   <article class="card portfolio-admin-card" data-search="<?=e(strtolower($r['title'].' '.$r['url']))?>">
    <div class="portfolio-admin-image"><?php if($r['image']&&is_file($r['image'])):?><img src="<?=e($r['image'])?>" loading="lazy" alt="<?=e($r['title'])?>"><?php else:?><span><?=aicon('layout')?> Belum ada gambar</span><?php endif;?></div>
    <div class="portfolio-admin-body"><div class="portfolio-admin-title"><b><?=e($r['title'])?></b><span class="chip">Urutan <?= (int)$r['sort']?></span></div>
     <a class="link portfolio-url" href="<?=e($r['url'])?>" target="_blank" rel="noopener"><?=e($r['url'])?></a>
     <div class="acts"><a class="btn ghost sm" href="#portfolio-<?= (int)$r['id']?>">Kelola</a><a class="btn ghost sm" href="<?=e($r['url'])?>" target="_blank" rel="noopener">Buka proyek</a></div>
    </div>
   </article>
  <?php endforeach;?>
  <?php if(!$ls):?><div class="card media-empty"><span class="ico-mini"><?=aicon('layout')?></span><h2>Belum ada portfolio</h2><p class="hint">Tambahkan proyek pertama di formulir bawah.</p></div><?php endif;?>
  </div>
  <div class="portfolio-no-results" id="portfolio-no-results" hidden><p class="hint">Tidak ada portfolio yang cocok.</p></div>
  <h2 class="portfolio-form-heading" id="portfolio-new">Tambah portfolio</h2>
  <?php foreach(array_merge([['id'=>'','title'=>'','url'=>'','sort'=>count($ls)+1,'image'=>'']],$ls) as $r):?>
  <form method="post" enctype="multipart/form-data" class="card portfolio-edit-form" id="<?= $r['id']?'portfolio-'.(int)$r['id']:'portfolio-new'?>"><?=t()?><input type="hidden" name="id" value="<?=e($r['id'])?>">
   <div class="portfolio-form-top"><h3><?=$r['id']?e($r['title']):'Portfolio baru'?></h3><?php if($r['id']):?><span class="chip">ID #<?= (int)$r['id']?></span><?php endif;?></div>
   <div class="g3"><div class="f"><label>Judul proyek</label><input name="title" value="<?=e($r['title'])?>" required maxlength="150" placeholder="Contoh: Website Sekolah"></div>
    <div class="f"><label>Alamat proyek (URL)</label><input type="url" name="url" value="<?=e($r['url'])?>" placeholder="https://…" required></div>
    <div class="f"><label>Urutan tampil</label><input type="number" name="sort" value="<?=e($r['sort'])?>"><span class="hint">Angka kecil tampil lebih dahulu.</span></div></div>
   <div class="f"><label>Tangkapan layar / gambar sampul</label><?php if($r['image']&&is_file($r['image'])):?><img class="portfolio-edit-preview" src="<?=e($r['image'])?>" alt="Gambar <?=e($r['title'])?>"><label class="chkline"><input type="checkbox" name="del_image" value="1"> Hapus gambar saat ini</label><?php endif;?>
    <input type="file" name="image" accept="image/jpeg,image/png,image/webp"><span class="hint">JPG, PNG, WebP. Maksimal 8 MB. Disarankan rasio 16:10.</span></div>
   <div class="acts"><button class="btn sm" name="a" value="lsave"><?=$r['id']?'Simpan perubahan':'Tambah portfolio'?></button><?php if($r['id']):?><button class="btn danger sm" name="a" value="ldel" onclick="return confirm('Hapus portfolio ini?')">Hapus</button><?php endif;?></div>
  </form><?php endforeach;?>
  <script>(function(){var q=document.getElementById('portfolio-search'),g=document.getElementById('portfolio-grid'),empty=document.getElementById('portfolio-no-results');if(q&&g){var cards=g.querySelectorAll('.portfolio-admin-card');q.addEventListener('input',function(){var n=0,v=q.value.toLowerCase();cards.forEach(function(c){var ok=c.dataset.search.indexOf(v)!==-1;c.hidden=!ok;if(ok)n++;});if(empty)empty.hidden=n!==0;});}})();</script>
<?php }

function pg_content($pdo,$S){
  $tab=$_GET['tab']??'langkah';$tabs=['langkah'=>'Cara pesan','faq'=>'FAQ','testimoni'=>'Testimoni','halaman'=>'Halaman legal'];if(!isset($tabs[$tab]))$tab='langkah';
  pg_head('Konten beranda','Atur cara pesan, pertanyaan umum, dan testimoni.');?>
<div class="tabs"><?php foreach($tabs as $k=>$l):?><a class="<?=$tab===$k?'on':''?>" href="admin.php?p=content&tab=<?=$k?>"><?=$l?></a><?php endforeach;?></div>
<?php if($tab==='langkah'):?>
<form method="post" class="stack"><?=t()?><input type="hidden" name="a" value="steps">
<?php for($i=1;$i<=3;$i++):?><section class="card"><h2>Langkah <?=$i?></h2><div class="f"><label>Judul</label><input name="step<?=$i?>_t" value="<?=e($S["step{$i}_t"]??'')?>"></div><div class="f"><label>Penjelasan</label><textarea name="step<?=$i?>_d" rows="2"><?=e($S["step{$i}_d"]??'')?></textarea></div></section><?php endfor;?>
<p class="hint">Kosongkan judul untuk menyembunyikan satu langkah. Kosongkan semua untuk menyembunyikan bagian ini.</p>
<div class="savebar"><button class="btn">Simpan</button></div></form>
<?php elseif($tab==='halaman'): $rows=$pdo->query('SELECT * FROM pages ORDER BY sort,slug')->fetchAll();?>
<div class="flash" style="background:var(--surface);border-color:var(--line);font-weight:500">Teks awal adalah templat umum. Baca dan sesuaikan dengan kebijakan Bapak sendiri; ini bukan nasihat hukum. Gunakan <b>{situs}</b>, <b>{pemilik}</b>, <b>{whatsapp}</b>, dan <b>{email}</b> sebagai isian otomatis. Awali baris dengan <b>##</b> untuk judul bagian dan <b>-</b> untuk butir daftar.</div>
<?php foreach($rows as $r):?><form method="post" class="card" style="margin-bottom:1rem"><?=t()?><input type="hidden" name="slug" value="<?=e($r['slug'])?>"><h2><?=e($r['title'])?> <a class="link" style="font-size:.85rem" target="_blank" href="halaman.php?s=<?=e($r['slug'])?>" rel="noopener">lihat</a></h2>
 <div class="f"><label>Judul</label><input name="title" value="<?=e($r['title'])?>" required></div><div class="f"><label>Isi</label><textarea name="body" rows="14" required><?=e($r['body'])?></textarea></div>
 <p style="margin-top:.9rem"><button class="btn sm" name="a" value="pgsave">Simpan halaman</button></p></form><?php endforeach;?>
<?php elseif($tab==='faq'): $rows=$pdo->query('SELECT * FROM faqs ORDER BY sort,id')->fetchAll();
 foreach(array_merge([['id'=>'','q'=>'','ans'=>'','sort'=>count($rows)+1]],$rows) as $r):?>
<form method="post" class="card" style="margin-bottom:1rem"><?=t()?><input type="hidden" name="id" value="<?=e($r['id'])?>"><h2><?=$r['id']?e($r['q']):'Pertanyaan baru'?></h2>
 <div class="f"><label>Pertanyaan</label><input name="q" value="<?=e($r['q'])?>" required></div><div class="f"><label>Jawaban</label><textarea name="ans" rows="3" required><?=e($r['ans'])?></textarea></div>
 <div class="f" style="max-width:160px"><label>Urutan</label><input type="number" name="sort" value="<?=e($r['sort'])?>"></div>
 <div class="acts" style="margin-top:.9rem"><button class="btn sm" name="a" value="fsave"><?=$r['id']?'Simpan':'Tambah FAQ'?></button><?php if($r['id']):?><button class="btn danger sm" name="a" value="fdel" onclick="return confirm('Hapus FAQ ini?')">Hapus</button><?php endif;?></div></form>
<?php endforeach; else: $rows=$pdo->query('SELECT * FROM testimonials ORDER BY sort,id')->fetchAll();?>
<p class="hint" style="margin-bottom:1rem">Hanya tambahkan testimoni asli dari pembeli. Bagian ini muncul di beranda setelah ada minimal satu testimoni.</p>
<?php foreach(array_merge([['id'=>'','name'=>'','role'=>'','body'=>'','sort'=>count($rows)+1]],$rows) as $r):?>
<form method="post" class="card" style="margin-bottom:1rem"><?=t()?><input type="hidden" name="id" value="<?=e($r['id'])?>"><h2><?=$r['id']?e($r['name']):'Testimoni baru'?></h2>
 <div class="g2"><div class="f"><label>Nama</label><input name="name" value="<?=e($r['name'])?>" required></div><div class="f"><label>Jabatan / asal sekolah</label><input name="role" value="<?=e($r['role'])?>" placeholder="Guru Matematika, SMK …"></div></div>
 <div class="f"><label>Isi testimoni</label><textarea name="body" rows="3" required><?=e($r['body'])?></textarea></div>
 <div class="f" style="max-width:160px"><label>Urutan</label><input type="number" name="sort" value="<?=e($r['sort'])?>"></div>
 <div class="acts" style="margin-top:.9rem"><button class="btn sm" name="a" value="tsave"><?=$r['id']?'Simpan':'Tambah testimoni'?></button><?php if($r['id']):?><button class="btn danger sm" name="a" value="tdel" onclick="return confirm('Hapus testimoni ini?')">Hapus</button><?php endif;?></div></form>
<?php endforeach; endif;
}

function pg_settings($pdo,$S){
  $tab=$_GET['tab']??'umum';$tabs=['umum'=>'Umum','teks'=>'Teks beranda','promosi'=>'Promosi beranda','tampilan'=>'Tampilan','kontak'=>'Kontak & sosial','pembayaran'=>'Pembayaran','midtrans'=>'Midtrans','email'=>'Email','notifikasi'=>'Notifikasi'];
  if(!isset($tabs[$tab]))$tab='umum';
  pg_head('Pengaturan','Atur identitas, tampilan, kontak, dan pembayaran.','<a class="btn ghost sm" target="_blank" href="/" rel="noopener">'.aicon('eye').' Pratinjau situs</a>');?>
<div class="tabs"><?php foreach($tabs as $k=>$l):?><a class="<?=$tab===$k?'on':''?>" href="admin.php?p=settings&tab=<?=$k?>"><?=$l?></a><?php endforeach;?></div>
<?php if($tab==='umum'):?>
<form method="post" class="stack"><?=t()?><input type="hidden" name="a" value="settings"><section class="card"><h2>Identitas situs</h2>
 <div class="g2"><div class="f"><label>Nama situs / brand</label><input name="site_name" value="<?=e($S['site_name']??'')?>" required></div><div class="f"><label>Nama pemilik</label><input name="owner" value="<?=e($S['owner']??'')?>"></div></div>
 <div class="f"><label>Tagline</label><input name="tagline" value="<?=e($S['tagline']??'')?>" maxlength="160"><span class="hint">Satu kalimat di bawah nama situs. Tampil juga saat tautan dibagikan.</span></div>
 <div class="f"><label>Tentang saya</label><textarea name="about" rows="5"><?=e($S['about']??'')?></textarea></div></section>
<div class="savebar"><button class="btn">Simpan</button></div></form>
<?php elseif($tab==='teks'):
  $copyDefaults=home_copy_defaults();
  $renderCopyField=function($key,$label,$rows=1)use($S,$copyDefaults){
    $value=(string)($S[$key]??($copyDefaults[$key]??''));
    $html='<div class="f"><label>'.e($label).'</label>';
    if($rows>1)$html.='<textarea name="'.e($key).'" rows="'.(int)$rows.'" maxlength="4000">'.e($value).'</textarea>';
    else $html.='<input name="'.e($key).'" value="'.e($value).'" maxlength="500">';
    return $html.'</div>';
  };
  $groups=[
    'Hero / bagian pembuka'=>[
      ['home_hero_kicker','Label kecil di atas judul'],['home_hero_title','Judul utama baris pertama'],['home_hero_accent','Judul utama baris kedua / aksen'],
      ['home_hero_lead','Paragraf pengantar',3],['home_hero_support','Paragraf penjelas',3],['home_hero_cta_primary','Tombol utama'],['home_hero_cta_secondary','Tombol kedua'],
      ['home_hero_meta_left','Teks kecil kiri bawah'],['home_hero_meta_right','Teks kecil kanan bawah']
    ],
    'Elemen visual hero'=>[
      ['home_showcase_caption','Teks pada pita foto profil'],['home_hero_float_label1','Stiker foto — bagian atas'],['home_hero_float_label2','Stiker foto — bagian bawah'],
      ['home_hero_meta_left','Teks kecil kiri bawah hero'],['home_hero_meta_right','Teks kecil kanan bawah hero'],['home_header_cta','Teks tombol header']
    ],
    'Jasa / layanan'=>[
      ['home_services_kicker','Label bagian layanan'],['home_services_title','Judul bagian layanan'],['home_services_subtitle','Deskripsi bagian layanan',2],
      ['home_service1_label','Layanan 1 — label'],['home_service1_title','Layanan 1 — judul'],['home_service1_desc','Layanan 1 — deskripsi',3],['home_service1_link','Layanan 1 — teks tautan'],
      ['home_service2_label','Layanan 2 — label'],['home_service2_title','Layanan 2 — judul'],['home_service2_desc','Layanan 2 — deskripsi',3],['home_service2_link','Layanan 2 — teks tautan'],
      ['home_service3_label','Layanan 3 — label'],['home_service3_title','Layanan 3 — judul'],['home_service3_desc','Layanan 3 — deskripsi',3],['home_service3_link','Layanan 3 — teks tautan']
    ],
    'Halaman katalog'=>[
      ['home_categories_kicker','Label halaman katalog'],['home_categories_title','Judul halaman katalog'],['home_categories_subtitle','Deskripsi halaman katalog',2]
    ],
    'Portfolio dan tentang saya'=>[
      ['home_portfolio_kicker','Label portfolio'],['home_portfolio_title','Judul portfolio'],['home_portfolio_subtitle','Deskripsi portfolio',2],
      ['home_steps_kicker','Label cara pesan'],['home_steps_title','Judul cara pesan'],['home_steps_subtitle','Deskripsi cara pesan',2],
      ['home_testimonials_kicker','Label testimoni'],['home_testimonials_title','Judul testimoni'],['home_testimonials_subtitle','Deskripsi testimoni',2],
      ['home_blog_kicker','Label artikel'],['home_blog_title','Judul artikel'],['home_blog_view_all','Tautan lihat semua artikel'],
      ['home_about_kicker','Label bagian tentang'],['home_about_title','Judul bagian tentang'],
      ['home_fact1_label','Fakta 1 — label'],['home_fact1_title','Fakta 1 — judul'],['home_fact1_desc','Fakta 1 — deskripsi',2],
      ['home_fact2_label','Fakta 2 — label'],['home_fact2_title','Fakta 2 — judul'],['home_fact2_desc','Fakta 2 — deskripsi',2],
      ['home_fact3_label','Fakta 3 — label'],['home_fact3_title','Fakta 3 — judul'],['home_fact3_desc','Fakta 3 — deskripsi',2],
      ['home_fact4_label','Fakta 4 — label'],['home_fact4_title','Fakta 4 — judul'],['home_fact4_desc','Fakta 4 — deskripsi',2]
    ],
    'FAQ dan kontak'=>[
      ['home_faq_kicker','Label FAQ'],['home_faq_title','Judul FAQ'],['home_faq_subtitle','Deskripsi FAQ',2],
      ['home_contact_kicker','Label kontak'],['home_contact_title','Judul kontak'],['home_contact_accent','Teks aksen kontak'],['home_contact_copy','Deskripsi kontak',3],
      ['home_contact_button','Teks tombol WhatsApp'],['home_contact_catalog','Teks tautan katalog']
    ],
    'Navigasi dan footer'=>[
      ['home_nav_home','Menu Beranda'],['home_nav_services','Menu Layanan'],['home_nav_products','Menu Produk'],['home_nav_portfolio','Menu Portfolio'],['home_nav_about','Menu Tentang'],['home_nav_contact','Menu Kontak'],
      ['home_footer_browse','Judul kolom Jelajahi'],['home_footer_info','Judul kolom Informasi'],['home_footer_signature','Teks tanda tangan footer'],
      ['home_footer_home','Link footer Beranda'],['home_footer_products','Link footer Produk'],['home_footer_services','Link footer Layanan'],['home_footer_blog','Link footer Blog'],['home_footer_copyright','Teks hak cipta']
    ]
  ];
?>
<form method="post" class="stack"><?=t()?><input type="hidden" name="a" value="settings">
<section class="card"><h2>Editor teks halaman depan</h2><p class="hint">Ubah teks yang tampil pada halaman depan tanpa mengedit kode. Perubahan disimpan sebagai pengaturan situs. Gunakan <code>{owner}</code> untuk menyisipkan nama pemilik dan <code>{site_name}</code> untuk nama situs di paragraf hero.</p><p class="hint">FAQ pertanyaan dan jawabannya diedit di <a href="admin.php?p=content&tab=faq">Konten → FAQ</a>. Produk, kategori, portfolio, dan artikel tetap dikelola dari menu masing-masing; teks katalog, FAQ, blog, dan testimoni dipakai pada halaman tersendiri.</p></section>
<?php $groupIndex=0;foreach($groups as $groupTitle=>$fields):?><details class="card copy-group" <?=$groupIndex++===0?'open':''?>><summary><b><?=e($groupTitle)?></b><span class="hint">Klik untuk membuka atau menutup bagian ini</span></summary><div class="g2"><?php foreach($fields as $field):?><?=$renderCopyField($field[0],$field[1],$field[2]??1)?><?php endforeach;?></div></details><?php endforeach;?>
<div class="savebar"><button class="btn">Simpan teks beranda</button></div></form>
<?php elseif($tab==='promosi'):?>
<form method="post" class="stack"><?=t()?><input type="hidden" name="a" value="settings">
<section class="card"><h2>Banner promosi beranda</h2>
 <p class="hint">Banner tampil tepat di bawah bagian hero. Gunakan untuk promo aktif, peluncuran produk, atau pengumuman penawaran. Banner otomatis tidak ditampilkan setelah waktu akhir terlewati.</p>
 <input type="hidden" name="home_promo_on" value="0"><label class="chkline"><input type="checkbox" name="home_promo_on" value="1"<?=!empty($S['home_promo_on'])?' checked':''?>> Aktifkan banner promosi</label>
 <div class="f"><label>Judul promosi</label><input name="home_promo_title" maxlength="160" value="<?=e($S['home_promo_title']??'Penawaran spesial PADAY.ID')?>" placeholder="Contoh: Promo spesial bulan ini"></div>
 <div class="f"><label>Deskripsi singkat</label><textarea name="home_promo_text" rows="3" maxlength="600" placeholder="Jelaskan manfaat atau ketentuan promo."><?=e($S['home_promo_text']??'Temukan produk digital pilihan dengan penawaran khusus.')?></textarea></div>
 <div class="g2"><div class="f"><label>Teks tombol CTA</label><input name="home_promo_cta" maxlength="60" value="<?=e($S['home_promo_cta']??'Lihat penawaran')?>"></div>
 <div class="f"><label>Tautan tombol</label><input name="home_promo_url" maxlength="500" value="<?=e($S['home_promo_url']??'katalog.php')?>" placeholder="katalog.php atau https://..."><span class="hint">Gunakan alamat relatif situs atau URL HTTPS.</span></div></div>
 <div class="f"><label>Waktu akhir promo (WIB, opsional)</label><input type="datetime-local" name="home_promo_end" value="<?=e($S['home_promo_end']??'')?>"><span class="hint">Jika diisi, countdown tampil otomatis. Setelah waktunya lewat, banner disembunyikan walaupun status aktif masih dicentang.</span></div>
 <p class="hint">Pengelolaan produk unggulan dilakukan dari menu Produk dengan mengaktifkan status <b>Unggulan</b>. Produk gratis otomatis masuk ke bagian Produk Gratis jika harga produk diatur menjadi Rp0.</p>
</section><div class="savebar"><button class="btn">Simpan promosi beranda</button></div></form>
<?php elseif($tab==='tampilan'):?>
<form method="post" enctype="multipart/form-data" class="stack"><?=t()?><input type="hidden" name="a" value="settings">
<section class="card"><h2>Tema warna</h2><p class="hint"><?=count(themes())?> pilihan tema dengan karakter visual berbeda. Tema berlaku pada seluruh halaman publik, termasuk beranda, katalog, detail produk, dan artikel. Tombol mode terang/gelap tetap dapat digunakan terpisah.</p>
 <?php $themeNotes=['pelangi'=>'Ceria, penuh warna','permen'=>'Pastel dan playful','tropis'=>'Segar, natural','samudra'=>'Biru profesional','senja'=>'Hangat dan ekspresif','ungu'=>'Kreatif dan modern','hutan'=>'Hijau organik','mawar'=>'Lembut dan elegan','mentari'=>'Hangat dan optimistis','laut'=>'Aqua dan sejuk','lavender'=>'Pastel ungu','mono'=>'Minimal monokrom','retro'=>'Digital klasik','midnight'=>'Navy premium','cyberpunk'=>'Neon futuristik','kopi'=>'Earthy dan editorial','terracotta'=>'Artisan dan natural','sakura'=>'Pink lembut','arctic'=>'Icy dan clean','emerald'=>'Hijau mewah','graphite'=>'Minimal tajam','sunset'=>'Oranye senja','ocean'=>'Deep teal modern']; ?>
 <div class="themes"><?php $ct=$S['theme']??'retro';foreach(themes() as $tk=>$tv):?><label><input type="radio" name="theme" value="<?=e($tk)?>"<?=$tk===$ct?' checked':''?>><span class="sw" data-bg="<?=e($tv[1][0])?>" data-surface="<?=e($tv[1][1])?>" data-accent="<?=e($tv[1][3])?>" data-soft="<?=e($tv[1][4])?>" data-dark-bg="<?=e($tv[2][0])?>" data-dark-surface="<?=e($tv[2][1])?>" data-dark-accent="<?=e($tv[2][4])?>" data-dark-soft="<?=e($tv[2][5])?>"><span class="dots"><i style="background:<?=e($tv[1][3])?>"></i><i style="background:<?=e($tv[1][6])?>"></i><i style="background:<?=e($tv[1][7])?>"></i><i style="background:<?=e($tv[1][8])?>"></i><i style="background:<?=e($tv[1][9])?>"></i></span><b><?=e($tv[0])?></b><small><?=e($themeNotes[$tk]??"Palet warna dengan karakter tersendiri")?></small></span></label><?php endforeach;?></div></section>
<section class="card"><h2>Pengaturan tampilan frontend</h2><p class="hint">Semua opsi di bawah diterapkan ke halaman publik setelah tombol Simpan tampilan ditekan. Pengaturan ini memengaruhi beranda, katalog, detail produk, artikel, dan halaman informasi.</p>
 <div class="g2">
  <div class="f"><label>Mode default website</label><select name="site_mode"><option value="light"<?=($S['site_mode']??'light')==='light'?' selected':''?>>Terang</option><option value="dark"<?=($S['site_mode']??'light')==='dark'?' selected':''?>>Gelap</option></select><span class="hint">Ini menjadi mode awal untuk pengunjung. Setelah disimpan, preferensi mode lama di browser disegarkan; pengunjung tetap dapat mengganti mode melalui tombol di header.</span></div>
  <div class="f"><label>Warna aksen utama (opsional)</label><input type="text" name="theme_accent" value="<?=e($S['theme_accent']??'')?>" placeholder="Kosongkan untuk memakai warna palet" pattern="^#[0-9a-fA-F]{6}$"><span class="hint">Format HEX, contoh #2855D9. Kosongkan untuk mengikuti palet di atas.</span></div>
  <div class="f"><label>Jenis font</label><select name="site_font"><?php $fontOpts=['manrope'=>'Manrope — modern & tegas','inter'=>'Inter — netral & profesional','outfit'=>'Outfit — geometris','space-grotesk'=>'Space Grotesk — karakter digital','nunito'=>'Nunito — ramah dan bulat','system'=>'System UI — mengikuti perangkat'];$sf=$S['site_font']??'manrope';foreach($fontOpts as $fk=>$fl):?><option value="<?=e($fk)?>"<?=$sf===$fk?' selected':''?>><?=e($fl)?></option><?php endforeach;?></select></div>
  <div class="f"><label>Ukuran dasar font</label><select name="site_font_size"><?php $fs=(string)($S['site_font_size']??'20');foreach(['16'=>'16 px — ringkas','17'=>'17 px — standar','18'=>'18 px — nyaman','19'=>'19 px — besar','20'=>'20 px — sangat besar (default)','21'=>'21 px — ekstra besar','22'=>'22 px — maksimum'] as $fv=>$fl):?><option value="<?=$fv?>"<?=$fs===$fv?' selected':''?>><?=e($fl)?></option><?php endforeach;?></select><span class="hint">Ukuran ini menjadi dasar skala teks seluruh halaman. Default 20 px agar isi lebih mudah dibaca.</span></div>
  <div class="f"><label>Bentuk tombol dan kartu</label><select name="site_shape"><?php $sh=$S['site_shape']??'soft';?><option value="sharp"<?=$sh==='sharp'?' selected':''?>>Tegas / sudut kotak</option><option value="soft"<?=$sh==='soft'?' selected':''?>>Sedikit membulat</option><option value="round"<?=$sh==='round'?' selected':''?>>Membulat / pill</option></select></div>
  <div class="f"><label>Lebar konten</label><select name="site_content_width"><?php $cw=$S['site_content_width']??'wide';?><option value="compact"<?=$cw==='compact'?' selected':''?>>Compact — 1040 px</option><option value="standard"<?=$cw==='standard'?' selected':''?>>Standard — 1160 px</option><option value="wide"<?=$cw==='wide'?' selected':''?>>Wide — 1280 px</option></select></div>
  <div class="f"><label>Tata letak beranda</label><select name="site_layout"><?php $sl=$S['site_layout']??'editorial';?><option value="editorial"<?=$sl==='editorial'?' selected':''?>>Editorial — seimbang dan terstruktur</option><option value="bento"<?=$sl==='bento'?' selected':''?>>Bento — grid modular</option><option value="centered"<?=$sl==='centered'?' selected':''?>>Centered — fokus di tengah</option></select></div>
 </div>
 <div class="theme-live-preview" data-style-preview><div><small>LIVE PREVIEW</small><h3>Ide digital, disusun dengan rapi.</h3><p>Contoh ukuran teks dan bentuk komponen dari pengaturan di atas.</p><a>Contoh tombol <b>↗</b></a></div><span class="preview-sticker">DAYANG<br>FRESH</span></div>
</section>
<section class="card"><h2>Foto & ikon</h2><div class="g2">
 <div class="f"><label>Foto profil</label><?php $ph=$S['photo']??'';if($ph&&is_file(__DIR__.'/../'.$ph)):?><img class="prevph" src="<?=e($ph)?>?v=<?=@filemtime(__DIR__.'/../'.$ph)?>" alt="Foto profil saat ini"><p class="hint">Foto aktif sebagai visual utama pada Hero halaman depan.</p><label class="chkline"><input type="checkbox" name="photo_reset" value="1"> Hapus foto profil</label><?php else:?><div class="hint">Belum ada foto profil. Setelah diunggah dan disimpan, foto akan tampil sebagai fokus visual utama pada Hero halaman depan.</div><?php endif;?><input type="file" name="photo" accept="image/jpeg,image/png,image/webp"><span class="hint">JPG, PNG, atau WebP, maksimal 8 MB. Klik Simpan tampilan setelah memilih foto.</span></div>
 <div class="f"><label>Favicon</label><?php $fv=$S['favicon']??'';if($fv&&is_file($fv)):?><img class="prevfav" src="<?=e($fv)?>" alt="Favicon"><label class="chkline"><input type="checkbox" name="favicon_reset" value="1"> Pakai favicon bawaan</label><?php endif;?><input type="file" name="favicon" accept=".png,.ico,.webp,.jpg,.jpeg"><span class="hint">PNG persegi 256×256 paling disarankan. Maks. 512 KB.</span></div></div></section>
<div class="savebar"><button class="btn">Simpan tampilan</button></div></form>
<form method="post" class="card" style="margin-top:1rem"><?=t()?><input type="hidden" name="a" value="optimize"><h2>Kecilkan gambar yang sudah ada</h2><p class="hint">Mengompres foto profil, galeri, dan preview supaya situs lebih ringan di HP.</p><p style="margin-top:.8rem"><button class="btn ghost sm">Kecilkan sekarang</button></p></form>
<script>
(function(){
 var form=document.querySelector('form input[name="a"][value="settings"]')?.closest('form');
 var box=document.querySelector('[data-style-preview]');if(!form||!box)return;
 var font=form.querySelector('[name="site_font"]'),size=form.querySelector('[name="site_font_size"]'),shape=form.querySelector('[name="site_shape"]'),accent=form.querySelector('[name="theme_accent"]'),mode=form.querySelector('[name="site_mode"]'),layout=form.querySelector('[name="site_layout"]'),width=form.querySelector('[name="site_content_width"]');
 var stacks={manrope:'Manrope, sans-serif',inter:'Inter, sans-serif',outfit:'Outfit, sans-serif','space-grotesk':'Space Grotesk, sans-serif',nunito:'Nunito, sans-serif',system:'system-ui, sans-serif'};
 function paint(){
  if(font)box.style.fontFamily=stacks[font.value]||'system-ui,sans-serif';
  if(size)box.style.fontSize=(Number(size.value)||20)+'px';
  var r=shape&&shape.value==='sharp'?'4px':(shape&&shape.value==='round'?'24px':'12px');box.style.setProperty('--preview-radius',r);
  var selected=form.querySelector('input[name="theme"]:checked'),sw=selected&&selected.parentElement.querySelector('.sw'),dark=mode&&mode.value==='dark';
  if(selected)box.dataset.preset=selected.value;if(sw){box.style.setProperty('--preview-bg',dark?(sw.dataset.darkBg||'#131925'):(sw.dataset.bg||'#f7f3e8'));box.style.setProperty('--preview-surface',dark?(sw.dataset.darkSurface||'#1b2332'):(sw.dataset.surface||'#fff'));box.style.setProperty('--preview-text',dark?'#F4F2EC':'#202432');box.style.setProperty('--preview-muted',dark?'#A2AAB8':'#70798A');box.style.setProperty('--accent',dark?(sw.dataset.darkAccent||'#7fa5ff'):(sw.dataset.accent||'#2855d9'));box.style.setProperty('--soft',dark?(sw.dataset.darkSoft||'#263b60'):(sw.dataset.soft||'#e7ecfc'));box.dataset.mode=dark?'dark':'light';}
  if(accent&&/^#[0-9a-f]{6}$/i.test(accent.value.trim()))box.style.setProperty('--accent',accent.value.trim());
  if(layout)box.dataset.layout=layout.value;
  if(width){var widths={compact:'1040px',standard:'1160px',wide:'1280px'};box.style.maxWidth=widths[width.value]||'1280px';box.style.width='100%';}
 }
 [font,size,shape,accent,mode,layout,width].filter(Boolean).forEach(function(el){el.addEventListener('input',paint);el.addEventListener('change',paint)});
 form.querySelectorAll('input[name="theme"]').forEach(function(el){el.addEventListener('change',paint)});paint();
})();
</script>
<?php elseif($tab==='kontak'):?>
<form method="post" class="stack"><?=t()?><input type="hidden" name="a" value="settings">
<section class="card"><h2>Kontak</h2><div class="g2"><div class="f"><label>Nomor WhatsApp</label><input name="whatsapp" value="<?=e($S['whatsapp']??'')?>" inputmode="tel" placeholder="08xxxxxxxxxx"><span class="hint">Boleh diawali 0 atau 62. Dipakai untuk semua tombol WhatsApp.</span></div>
 <div class="f"><label>Email</label><input type="email" name="email" value="<?=e($S['email']??'')?>" placeholder="nama@domain.com"></div></div></section>
<section class="card"><h2>Media sosial</h2><p class="hint">Isi tautan lengkap. Yang kosong tidak ditampilkan.</p>
 <div class="g2"><div class="f"><label>Instagram</label><input name="instagram" value="<?=e($S['instagram']??'')?>" placeholder="https://instagram.com/…"></div><div class="f"><label>YouTube</label><input name="youtube" value="<?=e($S['youtube']??'')?>" placeholder="https://youtube.com/@…"></div>
 <div class="f"><label>TikTok</label><input name="tiktok" value="<?=e($S['tiktok']??'')?>" placeholder="https://tiktok.com/@…"></div><div class="f"><label>Facebook</label><input name="facebook" value="<?=e($S['facebook']??'')?>" placeholder="https://facebook.com/…"></div></div></section>
<div class="savebar"><button class="btn">Simpan kontak</button></div></form>
<?php elseif($tab==='midtrans'): $mt=mt_cfg($S);?>
<form method="post" class="stack"><?=t()?><input type="hidden" name="a" value="settings">
<section class="card"><h2>Bayar online dengan Midtrans <span class="chip"><?=$mt['on']?'Aktif':'Belum aktif'?></span></h2>
 <p class="hint">Pembeli bisa membayar dengan QRIS, e-wallet, virtual account, dan kartu. Status pesanan berubah otomatis, lalu unduhan dan nota langsung aktif. Biaya per transaksi dipotong oleh Midtrans; cek halaman harga mereka.</p>
 <ol class="hint steps-help"><li>Daftar di <b>midtrans.com</b>, lalu buka <b>Settings → Access Keys</b>. Mulailah dengan lingkungan <b>Sandbox</b> untuk mencoba.</li><li>Salin <b>Server Key</b> ke kolom di bawah, pilih Sandbox, aktifkan, dan Simpan.</li><li>Di Midtrans: <b>Settings → Configuration → Payment Notification URL</b>, isi dengan alamat di bawah.</li><li>Klik <b>Tes kunci</b>, buat pesanan percobaan, dan coba bayar dengan data uji Midtrans.</li><li>Setelah lancar, ganti ke Production dengan Server Key Production.</li></ol>
 <div class="f"><label>Alamat notifikasi pembayaran (isi di dasbor Midtrans)</label><input readonly value="<?=e(site_base().'/midtrans.php')?>" onclick="this.select()"></div>
 <div class="g2"><div class="f"><label>Lingkungan</label><select name="mt_env"><option value="sandbox"<?=($S['mt_env']??'sandbox')==='sandbox'?' selected':''?>>Sandbox (uji coba)</option><option value="production"<?=($S['mt_env']??'')==='production'?' selected':''?>>Production (uang sungguhan)</option></select></div>
 <div class="f"><label>Server Key</label><input type="password" name="mt_key" autocomplete="off" placeholder="<?=!empty($S['mt_key'])?'Tersimpan (kosongkan jika tidak diganti)':'SB-Mid-server-…'?>"></div></div>
 <input type="hidden" name="mt_on" value="0"><label class="chkline"><input type="checkbox" name="mt_on" value="1"<?=!empty($S['mt_on'])?' checked':''?>> Aktifkan pembayaran online</label>
 <?php if(!empty($S['mt_key'])):?><label class="chkline"><input type="checkbox" name="mt_clear" value="1"> Hapus Server Key dan matikan</label><?php endif;?></section>
<div class="savebar"><button class="btn">Simpan</button></div></form>
<?php if(!empty($S['mt_key'])):?><form method="post" class="card" style="margin-top:1rem"><?=t()?><button class="btn ghost sm" name="a" value="mttest">Tes kunci</button></form><?php endif;?>
<?php elseif($tab==='email'):?>
<form method="post" class="stack"><?=t()?><input type="hidden" name="a" value="settings">
<section class="card"><h2>Email otomatis <span class="chip"><?=!empty($S['mail_on'])?'Aktif':'Mati'?></span></h2>
 <p class="hint">Pembeli yang mengisi email menerima pemberitahuan saat pesanan dibuat dan saat pembayaran diterima, lengkap dengan tautan unduhan dan nota. Email dikirim lewat server hosting; agar tidak masuk spam, gunakan alamat pengirim dari domain Bapak sendiri.</p>
 <input type="hidden" name="mail_on" value="0"><label class="chkline"><input type="checkbox" name="mail_on" value="1"<?=!empty($S['mail_on'])?' checked':''?>> Kirim email otomatis ke pembeli</label>
 <div class="f"><label>Alamat pengirim</label><input type="email" name="mail_from" value="<?=e($S['mail_from']??'')?>" placeholder="info@<?=e(preg_replace('/^www\./','',$_SERVER['HTTP_HOST']??'paday.id'))?>"><span class="hint">Idealnya akun email yang benar-benar ada di domain Bapak (dibuat di hPanel → Emails).</span></div></section>
<div class="savebar"><button class="btn">Simpan</button></div></form>
<form method="post" class="card acts" style="margin-top:1rem"><?=t()?><input type="email" name="to" placeholder="Kirim email tes ke…" value="<?=e($S['email']??'')?>" style="max-width:320px"><button class="btn ghost sm" name="a" value="mailtest">Kirim email tes</button></form>
<?php elseif($tab==='notifikasi'): $tg=!empty($S['tg_token'])&&!empty($S['tg_chat']);?>
<form method="post" class="stack"><?=t()?><input type="hidden" name="a" value="settings">
<section class="card"><h2>Notifikasi Telegram <span class="chip"><?=$tg?'Aktif':'Belum aktif'?></span></h2>
 <p class="hint">Dapatkan pesan di HP setiap ada pesanan baru. Gratis, tanpa perlu membuka admin.</p>
 <ol class="hint steps-help"><li>Di Telegram, cari <b>@BotFather</b>, kirim <b>/newbot</b>, lalu ikuti arahannya. Salin <b>token</b> yang diberikan.</li><li>Tempel token di bawah dan klik Simpan.</li><li>Kirim satu pesan (misalnya "halo") ke bot Bapak, lalu klik <b>Cari chat ID</b>.</li><li>Salin angka chat ID ke kolom di bawah, Simpan, lalu klik <b>Kirim pesan tes</b>.</li></ol>
 <div class="g2"><div class="f"><label>Token bot</label><input type="password" name="tg_token" autocomplete="off" placeholder="<?=!empty($S['tg_token'])?'Tersimpan (kosongkan jika tidak diganti)':'123456:ABC…'?>"></div>
 <div class="f"><label>Chat ID</label><input name="tg_chat" value="<?=e($S['tg_chat']??'')?>" placeholder="mis. 123456789"></div></div>
 <?php if(!empty($S['tg_token'])):?><label class="chkline"><input type="checkbox" name="tg_clear" value="1"> Hapus token dan chat ID (matikan notifikasi)</label><?php endif;?></section>
<div class="savebar"><button class="btn">Simpan</button></div></form>
<?php if(!empty($S['tg_token'])):?><form method="post" class="card acts" style="margin-top:1rem"><?=t()?><button class="btn ghost sm" name="a" value="tgfind">Cari chat ID</button><button class="btn ghost sm" name="a" value="tgtest">Kirim pesan tes</button></form><?php endif;?>
<?php elseif($tab==='pembayaran'):?>
<form method="post" enctype="multipart/form-data" class="stack"><?=t()?><input type="hidden" name="a" value="settings">
<section class="card"><h2>Petunjuk pembayaran</h2><p class="hint">Tampil di halaman pesanan setelah pembeli membuat pesanan.</p>
 <div class="f"><label>Rekening atau e-wallet</label><textarea name="bank_info" rows="4" placeholder="BCA 1234567890 a.n. Nama Anda&#10;DANA 0896xxxxxxx"><?=e($S['bank_info']??'')?></textarea></div>
 <div class="g2"><div class="f"><label>Gambar QRIS (opsional)</label><?php $qr=$S['qris']??'';if($qr&&is_file($qr)):?><img class="prevph" style="max-width:120px" src="<?=e($qr)?>" alt="QRIS"><label class="chkline"><input type="checkbox" name="qris_reset" value="1"> Hapus QRIS</label><?php endif;?><input type="file" name="qris" accept="image/*"></div>
 <div class="f"><label>Catatan pembayaran</label><textarea name="pay_note" rows="3" placeholder="Mis. konfirmasi diproses 08.00–21.00 WIB"><?=e($S['pay_note']??'')?></textarea></div></div></section>
<section class="card"><h2>Unduhan produk digital</h2><div class="g2"><div class="f"><label>Masa berlaku (hari)</label><input type="number" name="dl_days" min="1" max="365" value="<?=e($S['dl_days']??7)?>"></div><div class="f"><label>Maksimal unduhan</label><input type="number" name="dl_max" min="1" max="50" value="<?=e($S['dl_max']??5)?>"></div></div></section>
<div class="savebar"><button class="btn">Simpan pembayaran</button></div></form>
<?php endif;
}

function pg_account($pdo,$S){
  $uid=(int)($_SESSION['uid']??$pdo->query('SELECT id FROM admins ORDER BY id LIMIT 1')->fetchColumn());
  $un=val($pdo,'SELECT username FROM admins WHERE id=?',[$uid]);
  pg_head('Akun admin','Ganti username atau password.');?>
<form method="post" class="card" style="max-width:520px"><?=t()?><input type="hidden" name="a" value="acc">
 <div class="f"><label>Username</label><input name="u" value="<?=e($un)?>" required autocomplete="username"></div>
 <div class="f"><label>Password saat ini</label><input type="password" name="cp" required autocomplete="current-password"></div>
 <div class="f"><label>Password baru</label><input type="password" name="np" autocomplete="new-password"><span class="hint">Kosongkan jika tidak ingin mengganti. Minimal 12 karakter.</span></div>
 <div class="f"><label>Ulangi password baru</label><input type="password" name="np2" autocomplete="new-password"></div>
 <p style="margin-top:1rem"><button class="btn">Simpan akun</button></p>
 <p class="hint" style="margin-top:.8rem">Login dikunci 15 menit setelah 5 kali salah dari alamat yang sama.</p></form>
<?php $uid2=(int)($_SESSION['uid']??$pdo->query('SELECT id FROM admins ORDER BY id LIMIT 1')->fetchColumn());$ur=$pdo->prepare('SELECT totp_on FROM admins WHERE id=?');$ur->execute([$uid2]);$tfa=(int)$ur->fetchColumn();
 $bk=$_SESSION['bk_show']??null;unset($_SESSION['bk_show']);$new=$_SESSION['totp_new']??'';?>
<section class="card" style="max-width:520px;margin-top:1rem"><h2>Verifikasi dua langkah <span class="chip"><?=$tfa?'Aktif':'Mati'?></span></h2>
<p class="hint">Tambahan keamanan: selain password, login meminta kode 6 digit dari aplikasi autentikator di HP (Google Authenticator, Microsoft Authenticator, Authy, dan sejenisnya).</p>
<?php if($bk):?><div class="briefbox"><b>Kode cadangan (simpan sekarang, hanya tampil sekali)</b><br>Setiap kode bisa dipakai sekali jika HP hilang.<div style="font:600 1.05rem/2 ui-monospace,monospace;margin-top:.4rem"><?=e(implode('   ',$bk))?></div></div><?php endif;?>
<?php if($tfa):?><form method="post" style="margin-top:.8rem"><?=t()?><div class="f"><label>Password</label><input type="password" name="cp" required></div><div class="f"><label>Kode dari aplikasi</label><input name="code" inputmode="numeric" required></div><p style="margin-top:.9rem"><button class="btn danger sm" name="a" value="tfa_off">Matikan</button></p></form>
<?php elseif($new):?><div style="margin:1rem 0"><div id="qr" style="width:180px;height:180px;background:#fff;padding:8px;border-radius:12px;box-shadow:0 0 0 1px var(--line)"></div>
<p class="hint" style="margin-top:.6rem">Tidak bisa memindai? Masukkan kunci ini secara manual: <b style="font-family:ui-monospace,monospace;letter-spacing:.05em"><?=e(trim(chunk_split($new,4,' ')))?></b></p></div>
<form method="post"><?=t()?><div class="f"><label>Kode 6 digit dari aplikasi</label><input name="code" inputmode="numeric" autocomplete="one-time-code" required></div><p style="margin-top:.9rem"><button class="btn sm" name="a" value="tfa_enable">Aktifkan</button></p></form>
<script src="assets/js/qr.js"></script><script>(function(){var q=qrcode(0,'M');q.addData(<?=json_encode('otpauth://totp/'.rawurlencode(($S['site_name']??'Admin').':admin').'?secret='.$new.'&issuer='.rawurlencode($S['site_name']??'Admin'))?>);q.make();document.getElementById('qr').innerHTML=q.createSvgTag({cellSize:4,margin:0,scalable:true})})();</script>
<?php else:?><form method="post" style="margin-top:.8rem"><?=t()?><button class="btn sm" name="a" value="tfa_start">Aktifkan verifikasi dua langkah</button></form><?php endif;?></section>
<?php }

function pg_backup($pdo,$S){
  pg_head('Cadangan & sistem','Unduh cadangan secara berkala dan cek kondisi server.');
  $gd=function_exists('imagecreatetruecolor');$wp=function_exists('imagewebp');
  $info=[['Versi PHP',PHP_VERSION,true],['Batas unggah file',ini_get('upload_max_filesize').' (total form '.ini_get('post_max_size').')',true],['Pengompres gambar (GD)',$gd?'Aktif'.($wp?', WebP didukung':''):'Tidak aktif',$gd],
   ['Folder uploads bisa ditulis',is_writable('uploads')?'Ya':'Tidak',is_writable('uploads')],['Folder files bisa ditulis',is_writable('files')?'Ya':'Tidak',is_writable('files')],['Versi skema database',(string)($S['schema_v']??'-'),true]];?>
<div class="g2" style="align-items:start">
<section class="card"><h2>Cadangan database</h2><p class="hint">Berisi produk, pesanan, pengaturan, dan akun admin dalam satu file .sql. Simpan di tempat pribadi, jangan dibagikan.</p>
 <form method="post" style="margin-top:.8rem"><?=t()?><button class="btn" name="a" value="backup">Unduh cadangan (.sql)</button></form>
 <p class="hint" style="margin-top:1rem">Cadangkan juga folder <b>uploads</b> dan <b>files</b> lewat File Manager atau fitur backup hPanel, karena gambar dan file digital tidak ikut di file .sql.</p></section>
<section class="card"><h2>Ekspor pesanan</h2><p class="hint">Daftar semua pesanan dalam format CSV, bisa dibuka di Excel untuk laporan.</p>
 <form method="post" style="margin-top:.8rem"><?=t()?><button class="btn ghost" name="a" value="export">Unduh pesanan (.csv)</button></form></section></div>
<section class="card" style="margin-top:1rem"><h2>Informasi sistem</h2><ul class="chk"><?php foreach($info as [$k,$v,$ok]):?><li class="<?=$ok?'ok':''?>"><span><?=aicon($ok?'check':'x')?></span><b><?=e($k)?>:</b>&nbsp;<?=e($v)?></li><?php endforeach;?></ul></section>
<?php }

function pg_coupons($pdo,$S){
  $cs=$pdo->query('SELECT * FROM coupons ORDER BY id DESC')->fetchAll();
  $ps=$pdo->query('SELECT id,name FROM products ORDER BY name')->fetchAll();
  pg_head('Kode diskon','Buat promo untuk sekolah, komunitas, atau pembeli tertentu. Kode dimasukkan pembeli di formulir pesanan.');
  $blank=['id'=>'','code'=>'','type'=>'percent','value'=>10,'min_total'=>0,'max_uses'=>0,'used'=>0,'expires_at'=>null,'product_id'=>0,'active'=>1,'note'=>''];
  foreach(array_merge([$blank],$cs) as $r):?>
<form method="post" class="card" style="margin-bottom:1rem"><?=t()?><input type="hidden" name="id" value="<?=e($r['id'])?>">
 <h2><?=$r['id']?e($r['code']).' <span class="chip">dipakai '.(int)$r['used'].($r['max_uses']?'/'.(int)$r['max_uses']:'').'×</span>'.(!$r['active']?' <span class="chip">nonaktif</span>':'').($r['expires_at']&&$r['expires_at']<time()?' <span class="chip">kedaluwarsa</span>':''):'Kode baru'?></h2>
 <div class="g3"><div class="f"><label>Kode</label><input name="code" value="<?=e($r['code'])?>" required maxlength="40" style="text-transform:uppercase" placeholder="GURU20"></div>
  <div class="f"><label>Jenis</label><select name="type"><option value="percent"<?=$r['type']==='percent'?' selected':''?>>Persen (%)</option><option value="fixed"<?=$r['type']==='fixed'?' selected':''?>>Potongan tetap (Rp)</option></select></div>
  <div class="f"><label>Nilai</label><input type="number" name="value" min="1" value="<?=e($r['value'])?>" required></div></div>
 <div class="g3"><div class="f"><label>Minimal belanja (Rp)</label><input type="number" name="min_total" min="0" value="<?=e($r['min_total'])?>"></div>
  <div class="f"><label>Batas pemakaian</label><input type="number" name="max_uses" min="0" value="<?=e($r['max_uses'])?>"><span class="hint">0 = tanpa batas.</span></div>
  <div class="f"><label>Berlaku sampai</label><input type="date" name="expires" value="<?=$r['expires_at']?date('Y-m-d',(int)$r['expires_at']):''?>"><span class="hint">Kosong = tanpa batas waktu.</span></div></div>
 <div class="g2"><div class="f"><label>Berlaku untuk</label><select name="product_id"><option value="0">Semua produk</option><?php foreach($ps as $pp):?><option value="<?=$pp['id']?>"<?=(int)$r['product_id']===(int)$pp['id']?' selected':''?>><?=e($pp['name'])?></option><?php endforeach;?></select></div>
  <div class="f"><label>Catatan (hanya untuk Bapak)</label><input name="note" value="<?=e($r['note'])?>" placeholder="Mis. promo guru SMK Oktober"></div></div>
 <label class="chkline"><input type="checkbox" name="active" value="1"<?=$r['active']?' checked':''?>> Aktif</label>
 <div class="acts" style="margin-top:.9rem"><button class="btn sm" name="a" value="cpsave"><?=$r['id']?'Simpan':'Buat kode'?></button><?php if($r['id']):?><button class="btn danger sm" name="a" value="cpdel" onclick="return confirm('Hapus kode ini?')">Hapus</button><?php endif;?></div></form>
<?php endforeach;
}


function pg_sales($pdo,$S){
  $defaultFrom=date('Y-m-01');$defaultTo=date('Y-m-d');
  $from=(string)($_GET['from']??$defaultFrom);$to=(string)($_GET['to']??$defaultTo);
  $df=DateTime::createFromFormat('!Y-m-d',$from);$dt=DateTime::createFromFormat('!Y-m-d',$to);
  if(!$df||!$dt||$df->format('Y-m-d')!==$from||$dt->format('Y-m-d')!==$to||$from>$to){$from=$defaultFrom;$to=$defaultTo;}
  $status=(string)($_GET['st']??'');$allowed=['baru'=>'Baru','dibayar'=>'Dibayar','selesai'=>'Selesai','batal'=>'Batal'];
  if(!array_key_exists($status,$allowed))$status='';
  $start=strtotime($from.' 00:00:00');$end=strtotime($to.' 23:59:59');
  $baseWhere='created_at BETWEEN ? AND ?';$args=[$start,$end];
  $countQ=$pdo->prepare("SELECT status,COUNT(*) total FROM orders WHERE $baseWhere GROUP BY status");$countQ->execute($args);$counts=$countQ->fetchAll(PDO::FETCH_KEY_PAIR);
  $orders=(int)array_sum($counts);
  $paidArgs=[strtotime($from.' 00:00:00'),strtotime($to.' 23:59:59')];
  $revenue=(int)val($pdo,"SELECT COALESCE(SUM(price),0) FROM orders WHERE status IN ('dibayar','selesai') AND paid_at BETWEEN ? AND ?",$paidArgs);
  $paidCount=(int)val($pdo,"SELECT COUNT(*) FROM orders WHERE status IN ('dibayar','selesai') AND paid_at BETWEEN ? AND ?",$paidArgs);
  $discount=(int)val($pdo,"SELECT COALESCE(SUM(discount),0) FROM orders WHERE status IN ('dibayar','selesai') AND paid_at BETWEEN ? AND ?",$paidArgs);
  $gross=(int)val($pdo,"SELECT COALESCE(SUM(price+discount),0) FROM orders WHERE status IN ('dibayar','selesai') AND paid_at BETWEEN ? AND ?",$paidArgs);
  $avg=$paidCount?(int)round($revenue/$paidCount):0;
  $methods=$pdo->prepare("SELECT pay_method,COUNT(*) total,COALESCE(SUM(price+discount),0) gross,COALESCE(SUM(discount),0) discount_total,COALESCE(SUM(price),0) revenue FROM orders WHERE status IN ('dibayar','selesai') AND paid_at BETWEEN ? AND ? GROUP BY pay_method ORDER BY revenue DESC");$methods->execute($paidArgs);$methods=$methods->fetchAll();
  $top=$pdo->prepare("SELECT product_name,COUNT(*) total,COALESCE(SUM(price),0) revenue FROM orders WHERE status IN ('dibayar','selesai') AND paid_at BETWEEN ? AND ? GROUP BY product_name ORDER BY revenue DESC,total DESC LIMIT 10");$top->execute($paidArgs);$top=$top->fetchAll();
  $daily=$pdo->prepare("SELECT DATE(FROM_UNIXTIME(paid_at)) day,COUNT(*) total,COALESCE(SUM(price),0) revenue FROM orders WHERE status IN ('dibayar','selesai') AND paid_at BETWEEN ? AND ? GROUP BY DATE(FROM_UNIXTIME(paid_at)) ORDER BY day");$daily->execute($paidArgs);$daily=$daily->fetchAll();
  $w=[$baseWhere];$wa=$args;
  if($status!==''){$w[]='status=?';$wa[]=$status;}
  $recent=$pdo->prepare('SELECT code,created_at,paid_at,product_name,price,discount,buyer_name,status,pay_method FROM orders WHERE '.implode(' AND ',$w).' ORDER BY created_at DESC LIMIT 100');$recent->execute($wa);$recent=$recent->fetchAll();
  pg_head('Laporan Penjualan','Rekap transaksi, omzet yang sudah dibayar, diskon, metode pembayaran, dan produk terlaris.');?>
<section class="card" style="margin-bottom:1rem">
 <form method="get" class="g2" style="align-items:end"><input type="hidden" name="p" value="sales">
  <div class="f"><label>Dari tanggal</label><input type="date" name="from" value="<?=e($from)?>" required></div>
  <div class="f"><label>Sampai tanggal</label><input type="date" name="to" value="<?=e($to)?>" required></div>
  <div class="f"><label>Status pesanan</label><select name="st"><option value="">Semua status</option><?php foreach($allowed as $k=>$v):?><option value="<?=$k?>"<?=$status===$k?' selected':''?>><?=e($v)?></option><?php endforeach;?></select></div>
  <div class="acts"><button class="btn sm">Terapkan filter</button></div>
 </form>
 <form method="post" style="margin-top:.8rem"><?=t()?><input type="hidden" name="from" value="<?=e($from)?>"><input type="hidden" name="to" value="<?=e($to)?>"><input type="hidden" name="status" value="<?=e($status)?>"><button class="btn ghost sm" name="a" value="sales_export">Ekspor laporan CSV</button></form>
</section>
<div class="cards">
 <div class="card stat"><span>Omzet diterima</span><b><?=rp($revenue)?></b><small><?=$paidCount?> transaksi dibayar/selesai menurut tanggal pembayaran</small></div>
 <div class="card stat"><span>Pesanan dibuat</span><b><?=number_format($orders,0,',','.')?></b><small>Semua status dalam periode tanggal pesanan</small></div>
 <div class="card stat"><span>Nilai sebelum diskon</span><b><?=rp($gross)?></b><small>Harga akhir + diskon tercatat</small></div>\n <div class="card stat"><span>Total diskon</span><b><?=rp($discount)?></b><small>Pesanan dibayar/selesai</small></div>
 <div class="card stat"><span>Rata-rata transaksi</span><b><?=rp($avg)?></b><small>Omzet diterima dibagi jumlah transaksi dibayar</small></div>
</div>
<div class="g2" style="margin-top:1rem;align-items:start">
 <section class="card"><h2>Status pesanan</h2><?php foreach($allowed as $k=>$v):?><div class="row-item"><span class="grow"><?=e($v)?></span><b><?=number_format((int)($counts[$k]??0),0,',','.')?></b></div><?php endforeach;?></section>
 <section class="card"><h2>Metode pembayaran</h2><?php if(!$methods):?><p class="hint">Belum ada pembayaran pada periode ini.</p><?php endif;?><?php foreach($methods as $m):?><div class="row-item"><div class="grow"><?=e(ucfirst($m['pay_method']?:'Tidak diketahui'))?><small><?=number_format((int)$m['total'],0,',','.')?> transaksi · sebelum diskon <?=rp((int)$m['gross'])?> · diskon <?=rp((int)$m['discount_total'])?></small></div><b><?=rp((int)$m['revenue'])?></b></div><?php endforeach;?></section>
</div>
<div class="g2" style="margin-top:1rem;align-items:start">
 <section class="card"><h2>Produk terlaris berdasarkan omzet</h2><?php if(!$top):?><p class="hint">Belum ada transaksi dibayar.</p><?php endif;?><?php foreach($top as $r):?><div class="row-item"><div class="grow"><b><?=e($r['product_name'])?></b><small><?=number_format((int)$r['total'],0,',','.')?> transaksi</small></div><b><?=rp((int)$r['revenue'])?></b></div><?php endforeach;?></section>
 <section class="card"><h2>Omzet per tanggal pembayaran</h2><?php if(!$daily):?><p class="hint">Belum ada pembayaran pada periode ini.</p><?php endif;?><?php foreach($daily as $r):?><div class="row-item"><div class="grow"><?=e(date('d-m-Y',strtotime($r['day'])))?><small><?=number_format((int)$r['total'],0,',','.')?> transaksi</small></div><b><?=rp((int)$r['revenue'])?></b></div><?php endforeach;?></section>
</div>
<section class="card" style="margin-top:1rem"><h2>Daftar pesanan dalam periode</h2><p class="hint">Berdasarkan tanggal pesanan. Maksimal 100 transaksi terbaru ditampilkan; ekspor CSV memuat seluruh hasil sesuai filter.</p>
<div style="overflow-x:auto"><table class="table"><thead><tr><th>Kode</th><th>Tanggal</th><th>Produk</th><th>Pembeli</th><th>Status</th><th>Harga</th><th>Diskon</th><th>Metode</th></tr></thead><tbody>
<?php if(!$recent):?><tr><td colspan="8" class="hint">Tidak ada pesanan dalam periode ini.</td></tr><?php endif;?>
<?php foreach($recent as $r):?><tr><td><a class="link" href="admin.php?p=orders&q=<?=urlencode($r['code'])?>"><?=e($r['code'])?></a></td><td><?=e(fdt($r['created_at']))?></td><td><?=e($r['product_name'])?></td><td><?=e($r['buyer_name'])?></td><td><span class="badge b-<?=e($r['status'])?>"><?=e($allowed[$r['status']]??$r['status'])?></span></td><td><?=rp((int)$r['price'])?></td><td><?=rp((int)$r['discount'])?></td><td><?=e($r['pay_method'])?></td></tr><?php endforeach;?>
</tbody></table></div></section>
<p class="hint" style="margin-top:1rem">Catatan perhitungan: omzet memakai nilai `price` pada pesanan berstatus Dibayar atau Selesai dan dikelompokkan menurut `paid_at`. Filter daftar/status pesanan menggunakan `created_at`. Pesanan batal dan belum dibayar tidak dihitung sebagai omzet.</p>
<?php }


function pg_reconcile($pdo,$S){
  $defaultFrom=date('Y-m-01');$defaultTo=date('Y-m-d');
  $from=(string)($_GET['from']??$defaultFrom);$to=(string)($_GET['to']??$defaultTo);
  $df=DateTime::createFromFormat('!Y-m-d',$from);$dt=DateTime::createFromFormat('!Y-m-d',$to);
  if(!$df||!$dt||$df->format('Y-m-d')!==$from||$dt->format('Y-m-d')!==$to||$from>$to){$from=$defaultFrom;$to=$defaultTo;}
  $start=strtotime($from.' 00:00:00');$end=strtotime($to.' 23:59:59');
  $sql="SELECT code,created_at,paid_at,product_name,price,discount,buyer_name,status,pay_method,mt_status,mt_url
    FROM orders WHERE created_at BETWEEN ? AND ?
    AND ((status IN ('dibayar','selesai') AND (paid_at IS NULL OR paid_at=0))
      OR (status='baru' AND paid_at IS NOT NULL AND paid_at>0)
      OR ((pay_method='midtrans' OR mt_url<>'') AND LOWER(mt_status) IN ('settlement','capture') AND status NOT IN ('dibayar','selesai'))
      OR ((pay_method='midtrans' OR mt_url<>'') AND status IN ('dibayar','selesai') AND LOWER(mt_status) IN ('pending','deny','cancel','expire','failure')))
    ORDER BY created_at DESC LIMIT 300";
  $st=$pdo->prepare($sql);$st->execute([$start,$end]);$rows=$st->fetchAll();
  $items=[];
  foreach($rows as $r){$flags=reconciliation_flags($r);if($flags){$r['_flags']=$flags;$items[]=$r;}}
  $count=count($items);
  pg_head('Rekonsiliasi Pembayaran','Pemeriksaan konsistensi status pesanan, waktu pembayaran, dan status transaksi Midtrans. Tidak ada data transaksi yang diubah.');?>
<section class="card" style="margin-bottom:1rem">
 <form method="get" class="g2" style="align-items:end"><input type="hidden" name="p" value="reconcile">
  <div class="f"><label>Dari tanggal pesanan</label><input type="date" name="from" value="<?=e($from)?>" required></div>
  <div class="f"><label>Sampai tanggal pesanan</label><input type="date" name="to" value="<?=e($to)?>" required></div>
  <div class="acts"><button class="btn sm">Periksa periode</button></div>
 </form>
 <form method="post" style="margin-top:.8rem"><?=t()?><input type="hidden" name="from" value="<?=e($from)?>"><input type="hidden" name="to" value="<?=e($to)?>"><button class="btn ghost sm" name="a" value="reconcile_export">Ekspor temuan CSV</button></form>
</section>
<div class="cards">
 <div class="card stat"><span>Temuan perlu diperiksa</span><b><?=$count?></b><small>Maksimal 300 pesanan terbaru ditampilkan</small></div>
 <div class="card stat"><span>Pesanan diperiksa</span><b><?=number_format((int)val($pdo,'SELECT COUNT(*) FROM orders WHERE created_at BETWEEN ? AND ?',[$start,$end]),0,',','.')?></b><small>Seluruh status pada periode pesanan</small></div>
</div>
<section class="card" style="margin-top:1rem">
 <h2>Daftar ketidaksesuaian</h2>
 <?php if(!$items):?><p class="hint">Tidak ditemukan ketidaksesuaian berdasarkan aturan pemeriksaan otomatis pada periode ini.</p><?php endif;?>
 <?php foreach($items as $r):?>
 <div class="row-item" style="align-items:flex-start">
  <div class="grow"><b><a class="link" href="admin.php?p=orders&q=<?=urlencode($r['code'])?>"><?=e($r['code'])?></a> · <?=e($r['product_name'])?></b>
   <small><?=e($r['buyer_name'])?> · <?=e(fdt($r['created_at']))?> · <?=e($r['pay_method'])?> · Midtrans: <?=e($r['mt_status']?:'—')?></small>
   <?php foreach($r['_flags'] as $flag):?><div class="hint" style="margin-top:.25rem">• <?=e($flag)?></div><?php endforeach;?>
  </div>
  <div style="text-align:right"><b><?=rp((int)$r['price'])?></b><small class="hint" style="display:block"><?=e($r['status'])?></small></div>
 </div>
 <?php endforeach;?>
</section>
<section class="card" style="margin-top:1rem">
 <h2>Aturan pemeriksaan</h2>
 <ul class="hint" style="padding-left:1.2rem;line-height:1.8">
  <li>Status Dibayar/Selesai tetapi waktu pembayaran kosong.</li>
  <li>Status Baru tetapi waktu pembayaran sudah terisi.</li>
  <li>Midtrans berstatus settlement/capture, tetapi pesanan belum berstatus Dibayar/Selesai.</li>
  <li>Pesanan berstatus Dibayar/Selesai, tetapi status Midtrans pending/deny/cancel/expire/failure.</li>
 </ul>
 <p class="hint">Temuan adalah indikator untuk pemeriksaan manual, bukan bukti pasti bahwa dana belum masuk atau transaksi gagal. Verifikasi dengan dashboard Midtrans dan mutasi rekening sebelum mengubah status pesanan. Laporan ini tidak menghubungi API Midtrans dan tidak melakukan perubahan data.</p>
</section>
<?php }

function pg_stats($pdo,$S){
  $d0=(int)($_GET['d']??30);$days=in_array($d0,[7,30,90],true)?$d0:30;$from=date('Y-m-d',strtotime('-'.($days-1).' days'));
  $per=$pdo->prepare('SELECT day,SUM(hits) FROM visits WHERE day>=? GROUP BY day');$per->execute([$from]);$map=$per->fetchAll(PDO::FETCH_KEY_PAIR);
  $series=[];for($i=$days-1;$i>=0;$i--){$d=date('Y-m-d',strtotime("-$i days"));$series[$d]=(int)($map[$d]??0);}
  $tot=array_sum($series);$max=max(1,max($series));
  $tp=$pdo->prepare('SELECT path,SUM(hits) h FROM visits WHERE day>=? GROUP BY path ORDER BY h DESC LIMIT 12');$tp->execute([$from]);$top=$tp->fetchAll();
  $srcQ=$pdo->prepare("SELECT source,SUM(hits) hits FROM analytics_daily WHERE day>=? GROUP BY source ORDER BY hits DESC LIMIT 10");$srcQ->execute([$from]);$sources=$srcQ->fetchAll();
  $devQ=$pdo->prepare("SELECT device,SUM(hits) hits FROM analytics_daily WHERE day>=? GROUP BY device ORDER BY hits DESC");$devQ->execute([$from]);$devices=$devQ->fetchAll();
  $tracked=(int)val($pdo,'SELECT COALESCE(SUM(hits),0) FROM analytics_daily WHERE day>=?',[$from]);

  $cl=$pdo->prepare('SELECT label,SUM(hits) h FROM clicks WHERE day>=? GROUP BY label ORDER BY h DESC LIMIT 12');$cl->execute([$from]);$clk=$cl->fetchAll();
  $nm=function($path)use($pdo){
    if($path==='/')return 'Beranda';
    if(preg_match('/^produk\.php\?id=(\d+)$/',$path,$m))return 'Produk: '.(val($pdo,'SELECT name FROM products WHERE id=?',[$m[1]])?:'#'.$m[1]);
    if(preg_match('/^kategori\.php\?s=(.+)$/',$path,$m))return 'Kategori: '.(val($pdo,'SELECT name FROM categories WHERE slug=?',[$m[1]])?:$m[1]);
    if(preg_match('/^tulisan\.php\?s=(.+)$/',$path,$m))return 'Tulisan: '.(val($pdo,'SELECT title FROM posts WHERE slug=?',[$m[1]])?:$m[1]);
    if(preg_match('/^halaman\.php\?s=(.+)$/',$path,$m))return 'Halaman: '.(val($pdo,'SELECT title FROM pages WHERE slug=?',[$m[1]])?:$m[1]);
    if($path==='blog.php')return 'Blog';return $path;};
  $cn=function($l)use($pdo,$nm){if(preg_match('/^WA @ (.+)$/',$l,$m)){$pg=$m[1]==='index.php'||$m[1]===''?'/':$m[1];return 'WhatsApp di '.$nm($pg);}return $l;};
  $ord=(int)val($pdo,'SELECT COUNT(*) FROM orders WHERE created_at>=?',[strtotime($from)]);$paid=(int)val($pdo,"SELECT COUNT(*) FROM orders WHERE status IN ('dibayar','selesai') AND paid_at>=?",[strtotime($from)]);
  $waTotal=array_sum(array_map(fn($r)=>(int)$r['h'],array_filter($clk,fn($r)=>strpos($r['label'],'WA')===0)));
  pg_head('Statistik','Kunjungan halaman dan klik tombol, tanpa menyimpan data pribadi pengunjung.','<div class="tabs" style="margin:0;border:0">'.implode('',array_map(fn($d)=>'<a class="'.($d===$days?'on':'').'" href="admin.php?p=stats&d='.$d.'">'.$d.' hari</a>',[7,30,90])).'</div>');?>
<div class="cards"><div class="card stat"><span>Kunjungan halaman</span><b><?=number_format($tot,0,',','.')?></b><small><?=$days?> hari terakhir</small></div>
 <div class="card stat"><span>Klik tombol WhatsApp</span><b><?=number_format($waTotal,0,',','.')?></b><small>dari 12 label teratas</small></div>
 <div class="card stat"><span>Pesanan dibuat</span><b><?=$ord?></b><small><?=$paid?> sudah dibayar</small></div></div>
<section class="card" style="margin-top:1rem"><h2>Kunjungan per hari</h2>
 <div class="bars"><?php foreach($series as $d=>$h):?><i title="<?=e(date('j M',strtotime($d)).': '.$h)?>" style="height:<?=max(2,round($h/$max*100))?>%"></i><?php endforeach;?></div>
 <p class="hint"><?=e(date('j M',strtotime($from)))?> – <?=e(date('j M'))?> · puncak <?=$max?> kunjungan/hari</p></section>
<div class="g2" style="margin-top:1rem;align-items:start">
 <section class="card"><h2>Sumber trafik</h2><?php if(!$sources):?><p class="hint">Data sumber trafik akan muncul setelah kunjungan tercatat.</p><?php endif;?>
  <?php foreach($sources as $r):?><div class="row-item"><div class="grow"><?=e(ucfirst($r['source']))?></div><b><?=number_format((int)$r['hits'],0,',','.')?></b></div><?php endforeach;?></section>
 <section class="card"><h2>Jenis perangkat</h2><?php if(!$devices):?><p class="hint">Belum ada data perangkat.</p><?php endif;?>
  <?php foreach($devices as $r):?><div class="row-item"><div class="grow"><?=e(ucfirst($r['device']))?></div><b><?=number_format((int)$r['hits'],0,',','.')?></b></div><?php endforeach;?>
  <p class="hint" style="margin-top:.8rem">Data terklasifikasi: <?=number_format($tracked,0,',','.')?> kunjungan.</p></section>
</div>
<div class="g2" style="margin-top:1rem;align-items:start">
 <section class="card"><h2>Halaman terpopuler</h2><?php if(!$top):?><p class="hint">Belum ada data. Angka mulai terkumpul saat pengunjung membuka situs.</p><?php endif;?>
  <?php foreach($top as $r):?><div class="row-item"><div class="grow"><?=e($nm($r['path']))?></div><b><?=number_format((int)$r['h'],0,',','.')?></b></div><?php endforeach;?></section>
 <section class="card"><h2>Klik teratas</h2><?php if(!$clk):?><p class="hint">Belum ada klik tercatat.</p><?php endif;?>
  <?php foreach($clk as $r):?><div class="row-item"><div class="grow"><?=e($cn($r['label']))?></div><b><?=number_format((int)$r['h'],0,',','.')?></b></div><?php endforeach;?></section></div>
<p class="hint" style="margin-top:1rem">Kunjungan dihitung per pembukaan halaman, bukan jumlah orang unik. Sumber trafik dan perangkat disimpan dalam bentuk agregat; alamat IP, identitas pengunjung, dan URL referrer lengkap tidak disimpan. Robot umum dan sesi admin dikecualikan.</p>
<?php }

function pg_home($pdo,$S){
  $labels=[
    'hero'=>['Hero utama','Headline dan pengenalan pertama pengunjung'],
    'promo'=>['Banner promosi','Banner penawaran khusus di beranda'],
    'discover'=>['Jelajahi produk','Pencarian, kategori, dan kartu katalog'],
    'smart'=>['Produk terbaru & populer','Koleksi produk terbaru dan paling diminati'],
    'conversion'=>['Penawaran & produk gratis','Koleksi produk unggulan dan gratis'],
    'services'=>['Jasa & layanan','Tiga layanan digital yang ditawarkan'],
    'portal'=>['Portfolio pilihan','Maksimal tiga karya unggulan ditampilkan'],
    'about'=>['Tentang saya','Profil dan empat bidang minat'],
    'kontak'=>['Kontak','Ajakan konsultasi selalu berada di bagian akhir']
  ];
  $default=array_keys($labels);
  $ord=array_values(array_filter(array_map('trim',explode(',',(string)($S['home_order']??''))),fn($x)=>isset($labels[$x])));
  if(!$ord||!array_intersect($ord,['hero','promo','discover','smart','conversion']))$ord=$default;
  foreach($default as $k)if(!in_array($k,$ord,true))$ord[]=$k;
  $ord=array_values(array_filter($ord,fn($k)=>$k!=='kontak'));$ord[]='kontak';
  $hide=array_filter(array_map('trim',explode(',',(string)($S['home_hide']??''))));
  $textFields=[
    'home_hero_kicker'=>['Label kecil hero',100],
    'home_hero_title'=>['Judul hero',100],
    'home_hero_accent'=>['Teks aksen hero',120],
    'home_hero_lead'=>['Deskripsi utama hero',500],
    'home_hero_support'=>['Deskripsi pendukung hero',500],
    'home_hero_cta_primary'=>['Tombol utama hero',60],
    'home_hero_cta_secondary'=>['Tombol kedua hero',60],
    'home_discovery_title'=>['Judul jelajahi produk',150],
    'home_discovery_subtitle'=>['Deskripsi jelajahi produk',250],
    'home_smart_new_title'=>['Judul produk terbaru',100],
    'home_smart_popular_title'=>['Judul produk populer',100],
    'home_offer_title'=>['Judul penawaran pilihan',100],
    'home_free_title'=>['Judul produk gratis',100]
  ];
  pg_head('Homepage Control Center','Atur susunan, visibilitas, konten utama, banner promosi, dan jumlah produk tanpa mengubah source code.','<a class="btn ghost sm" target="_blank" rel="noopener" href="/">'.aicon('eye').' Lihat beranda</a>');?>
  <?php if(!empty($S['home_draft_active'])):?>
   <section class="card phase32-draft-status">
    <div><b>Draft tersimpan — belum dipublikasikan</b><p class="hint">Perubahan saat ini hanya terlihat melalui pratinjau admin. Pengunjung tetap melihat versi publik sebelumnya.</p></div>
    <div class="phase32-draft-actions"><a class="btn sm" href="<?=e($S['home_preview_url']??'/')?>" target="_blank" rel="noopener">Pratinjau draft</a>
     <form method="post" onsubmit="return confirm('Buang draft beranda? Versi publik tidak akan berubah.')"><?=t()?><input type="hidden" name="a" value="homediscard"><button class="btn ghost sm" type="submit">Buang draft</button></form>
    </div>
   </section>
  <?php else:?>
   <section class="card phase32-draft-status"><div><b>Mode pengeditan</b><p class="hint">Simpan sebagai draft untuk memeriksa perubahan terlebih dahulu, atau publikasikan langsung.</p></div></section>
  <?php endif;?>
  <form method="post" enctype="multipart/form-data" class="stack homepage-control-center"><?=t()?><input type="hidden" name="a" value="homesave">
   <section class="card"><div class="editor-section-head"><div><h2>Susunan dan visibilitas</h2><p class="hint">Seret bagian untuk mengubah urutan. Bagian Kontak selalu ditempatkan paling akhir.</p></div><span class="chip">9 bagian</span></div>
    <div class="homepage-builder-list">
    <?php foreach($ord as $n=>$k):$locked=$k==='kontak';$enabled=!in_array($k,$hide,true);?>
     <div class="row-item builder-row" draggable="<?=$locked?'false':'true'?>" data-home-block="<?=$k?>">
      <span class="drag-grip" aria-hidden="true"><?=$locked?'●':'⠿'?></span>
      <label class="chkline" style="margin:0;flex:1">
       <?php if($locked):?><input type="hidden" name="show_<?=$k?>" value="1"><input type="checkbox" checked disabled><?php else:?><input type="checkbox" name="show_<?=$k?>" value="1"<?=$enabled?' checked':''?>><?php endif;?>
       <span><b><?=e($labels[$k][0])?></b><br><span class="hint"><?=e($labels[$k][1])?></span></span>
      </label>
      <input type="number" name="ord_<?=$k?>" value="<?=$n+1?>" min="1" max="9" style="width:76px" aria-label="Urutan <?=e($labels[$k][0])?>">
     </div>
    <?php endforeach;?>
    </div>
    <p class="hint builder-help">Bagian yang dinonaktifkan tidak ditampilkan kepada pengunjung. Urutan berlaku untuk semua bagian, termasuk hero dan produk.</p>
   </section>

   <section class="card"><h2>Jumlah produk</h2><p class="hint">Batas ditetapkan agar halaman tetap ringan. Perubahan hanya memengaruhi jumlah produk yang dimuat di beranda.</p>
    <div class="g2">
     <div class="f"><label>Produk pada katalog beranda</label><input type="number" name="home_products_count" min="4" max="16" value="<?=e((string)max(4,min(16,(int)($S['home_products_count']??8))))?>"><span class="hint">4–16 produk</span></div>
     <div class="f"><label>Produk per koleksi (terbaru/populer/penawaran/gratis)</label><input type="number" name="home_shelf_count" min="2" max="8" value="<?=e((string)max(2,min(8,(int)($S['home_shelf_count']??4))))?>"><span class="hint">2–8 produk per koleksi</span></div>
    </div>
   </section>

   <section class="card"><div class="editor-section-head"><div><h2>Konten hero dan judul bagian</h2><p class="hint">Edit teks yang tampil pada hero, pencarian produk, dan koleksi produk.</p></div></div>
    <?php foreach($textFields as $key=>[$label,$max]):$val=home_text($S,$key);$multi=in_array($key,['home_hero_lead','home_hero_support','home_discovery_subtitle'],true);?>
     <div class="f"><label><?=e($label)?></label>
      <?php if($multi):?><textarea name="<?=e($key)?>" rows="3" maxlength="<?=$max?>"><?=e($val)?></textarea>
      <?php else:?><input name="<?=e($key)?>" maxlength="<?=$max?>" value="<?=e($val)?>"><?php endif;?>
     </div>
    <?php endforeach;?>
   </section>


   <section class="card phase31-section-editor">
    <div class="editor-section-head"><div><h2>Editor konten per bagian</h2><p class="hint">Edit isi bagian layanan, portfolio, profil, dan kontak dari satu halaman. Kosongkan hanya jika memang ingin menyembunyikan teks tertentu.</p></div><span class="chip">Section Editor</span></div>
    <details open class="phase31-editor-group"><summary>Hero utama — tombol dan gambar</summary>
     <div class="g2">
      <div class="f"><label>Tujuan tombol utama</label><input name="home_hero_cta_primary_url" maxlength="300" value="<?=e($S['home_hero_cta_primary_url']??'#layanan')?>" placeholder="#layanan atau layanan.php"></div>
      <div class="f"><label>Tujuan tombol kedua</label><input name="home_hero_cta_secondary_url" maxlength="300" value="<?=e($S['home_hero_cta_secondary_url']??'portfolio.php')?>" placeholder="portfolio.php"></div>
     </div>
     <div class="f"><label>Gambar hero khusus</label><input type="file" name="home_hero_image" accept="image/jpeg,image/png,image/webp"><span class="hint">JPG, PNG, atau WebP maksimal 8 MB. Gambar ini terpisah dari foto profil di Pengaturan situs.</span></div>
     <?php if(!empty($S['home_hero_image'])):?><div class="phase31-current-image"><img src="<?=e($S['home_hero_image'])?>" alt="Gambar hero saat ini"><label class="chkline"><input type="checkbox" name="home_hero_image_reset" value="1"> Hapus gambar hero khusus</label></div><?php endif;?>
    </details>
    <details class="phase31-editor-group"><summary>Jasa & layanan — tiga kartu</summary>
     <div class="f"><label>Label bagian</label><input name="home_services_kicker" maxlength="100" value="<?=e(home_text($S,'home_services_kicker'))?>"></div>
     <div class="f"><label>Judul bagian</label><input name="home_services_title" maxlength="150" value="<?=e(home_text($S,'home_services_title'))?>"></div>
     <div class="f"><label>Deskripsi bagian</label><textarea name="home_services_subtitle" rows="2" maxlength="300"><?=e(home_text($S,'home_services_subtitle'))?></textarea></div>
     <?php for($si=1;$si<=3;$si++):?><div class="phase31-subeditor"><h4>Layanan <?=$si?></h4>
      <div class="f"><label>Judul</label><input name="home_service<?=$si?>_title" maxlength="120" value="<?=e(home_text($S,'home_service'.$si.'_title'))?>"></div>
      <div class="f"><label>Deskripsi</label><textarea name="home_service<?=$si?>_desc" rows="2" maxlength="400"><?=e(home_text($S,'home_service'.$si.'_desc'))?></textarea></div>
      <div class="f"><label>Teks tautan</label><input name="home_service<?=$si?>_link" maxlength="60" value="<?=e(home_text($S,'home_service'.$si.'_link'))?>"></div>
     </div><?php endfor;?>
    </details>
    <details class="phase31-editor-group"><summary>Portfolio pilihan</summary>
     <div class="f"><label>Label bagian</label><input name="home_portfolio_kicker" maxlength="100" value="<?=e(home_text($S,'home_portfolio_kicker'))?>"></div>
     <div class="f"><label>Judul bagian</label><input name="home_portfolio_title" maxlength="150" value="<?=e(home_text($S,'home_portfolio_title'))?>"></div>
     <div class="f"><label>Deskripsi bagian</label><textarea name="home_portfolio_subtitle" rows="2" maxlength="300"><?=e(home_text($S,'home_portfolio_subtitle'))?></textarea></div>
     <p class="hint">Gambar dan tautan setiap karya tetap dikelola melalui menu Portfolio agar tidak menduplikasi data.</p>
    </details>
    <details class="phase31-editor-group"><summary>Tentang / profil dan empat fakta</summary>
     <div class="f"><label>Label bagian</label><input name="home_about_kicker" maxlength="100" value="<?=e(home_text($S,'home_about_kicker'))?>"></div>
     <div class="f"><label>Judul bagian</label><input name="home_about_title" maxlength="150" value="<?=e(home_text($S,'home_about_title'))?>"></div>
     <div class="f"><label>Isi profil</label><textarea name="about" rows="4" maxlength="3000"><?=e($S['about']??'')?></textarea></div>
     <?php for($fi=1;$fi<=4;$fi++):?><div class="phase31-subeditor"><h4>Fakta <?=$fi?></h4>
      <div class="g2"><div class="f"><label>Label</label><input name="home_fact<?=$fi?>_label" maxlength="80" value="<?=e(home_text($S,'home_fact'.$fi.'_label'))?>"></div><div class="f"><label>Judul</label><input name="home_fact<?=$fi?>_title" maxlength="120" value="<?=e(home_text($S,'home_fact'.$fi.'_title'))?>"></div></div>
      <div class="f"><label>Deskripsi</label><textarea name="home_fact<?=$fi?>_desc" rows="2" maxlength="250"><?=e(home_text($S,'home_fact'.$fi.'_desc'))?></textarea></div>
     </div><?php endfor;?>
    </details>
    <details class="phase31-editor-group"><summary>Kontak / ajakan konsultasi</summary>
     <div class="f"><label>Label kecil</label><input name="home_contact_kicker" maxlength="100" value="<?=e(home_text($S,'home_contact_kicker'))?>"></div>
     <div class="f"><label>Judul utama</label><input name="home_contact_title" maxlength="150" value="<?=e(home_text($S,'home_contact_title'))?>"></div>
     <div class="f"><label>Teks aksen</label><input name="home_contact_accent" maxlength="120" value="<?=e(home_text($S,'home_contact_accent'))?>"></div>
     <div class="f"><label>Deskripsi</label><textarea name="home_contact_copy" rows="3" maxlength="400"><?=e(home_text($S,'home_contact_copy'))?></textarea></div>
     <div class="g2"><div class="f"><label>Teks tombol WhatsApp</label><input name="home_contact_button" maxlength="60" value="<?=e(home_text($S,'home_contact_button'))?>"></div><div class="f"><label>Teks tautan katalog</label><input name="home_contact_catalog" maxlength="60" value="<?=e(home_text($S,'home_contact_catalog'))?>"></div></div>
    </details>
   </section>

   <section class="card phase30-visual-editor">
    <div class="editor-section-head"><div><h2>Gaya visual beranda</h2><p class="hint">Atur karakter tampilan tanpa menulis CSS. Perubahan diterapkan ke halaman beranda dan dapat ditinjau sebelum dipublikasikan.</p></div><span class="chip">Visual Builder</span></div>
    <div class="phase30-visual-grid">
     <div class="f"><label for="home_visual_density">Kerapatan tata letak</label><select id="home_visual_density" name="home_visual_density">
      <option value="compact"<?=($S['home_visual_density']??'normal')==='compact'?' selected':''?>>Ringkas</option>
      <option value="normal"<?=($S['home_visual_density']??'normal')==='normal'?' selected':''?>>Seimbang</option>
      <option value="airy"<?=($S['home_visual_density']??'normal')==='airy'?' selected':''?>>Lapang</option>
     </select></div>
     <div class="f"><label for="home_visual_surface">Latar antarbagian</label><select id="home_visual_surface" name="home_visual_surface">
      <option value="plain"<?=($S['home_visual_surface']??'soft')==='plain'?' selected':''?>>Bersih / polos</option>
      <option value="soft"<?=($S['home_visual_surface']??'soft')==='soft'?' selected':''?>>Lembut</option>
      <option value="contrast"<?=($S['home_visual_surface']??'soft')==='contrast'?' selected':''?>>Kontras</option>
     </select></div>
     <div class="f"><label for="home_visual_hero">Perataan hero</label><select id="home_visual_hero" name="home_visual_hero">
      <option value="left"<?=($S['home_visual_hero']??'left')==='left'?' selected':''?>>Rata kiri</option>
      <option value="center"<?=($S['home_visual_hero']??'left')==='center'?' selected':''?>>Tengah</option>
     </select></div>
     <div class="f"><label for="home_visual_cards">Bentuk sudut kartu</label><select id="home_visual_cards" name="home_visual_cards">
      <option value="soft"<?=($S['home_visual_cards']??'rounded')==='soft'?' selected':''?>>Lembut</option>
      <option value="rounded"<?=($S['home_visual_cards']??'rounded')==='rounded'?' selected':''?>>Membulat</option>
      <option value="sharp"<?=($S['home_visual_cards']??'rounded')==='sharp'?' selected':''?>>Tegas</option>
     </select></div>
     <div class="f"><label for="home_visual_accent">Warna aksen beranda</label><select id="home_visual_accent" name="home_visual_accent">
      <option value="theme"<?=($S['home_visual_accent']??'theme')==='theme'?' selected':''?>>Ikuti tema situs</option>
      <option value="blue"<?=($S['home_visual_accent']??'theme')==='blue'?' selected':''?>>Biru</option>
      <option value="violet"<?=($S['home_visual_accent']??'theme')==='violet'?' selected':''?>>Ungu</option>
      <option value="green"<?=($S['home_visual_accent']??'theme')==='green'?' selected':''?>>Hijau</option>
      <option value="orange"<?=($S['home_visual_accent']??'theme')==='orange'?' selected':''?>>Oranye</option>
      <option value="rose"<?=($S['home_visual_accent']??'theme')==='rose'?' selected':''?>>Merah muda</option>
     </select></div>
    </div>
    <div class="phase30-preview" id="phase30-preview" aria-live="polite">
     <div class="phase30-preview-top"><span class="phase30-preview-dot"></span><span>PRATINJAU GAYA</span><b id="phase30-preview-label">Seimbang · Lembut · Rata kiri</b></div>
     <div class="phase30-preview-content"><div class="phase30-preview-copy"><small>PADAY.ID / DIGITAL SOLUTIONS</small><h3>Solusi digital yang <em>lebih praktis.</em></h3><p>Contoh tampilan untuk melihat kombinasi kerapatan, warna, dan bentuk kartu.</p><span class="phase30-preview-button">Jelajahi layanan ↗</span></div><div class="phase30-preview-card"><span>01 / FEATURED</span><b>Produk digital</b><i>Desain kartu menyesuaikan pilihan</i></div></div>
    </div>
    <p class="hint">Pratinjau ini bersifat simulasi gaya. Untuk memeriksa seluruh halaman dengan konten asli, gunakan tombol “Lihat beranda” di bagian atas.</p>
   </section>

   <section class="card"><div class="editor-section-head"><div><h2>Banner promosi</h2><p class="hint">Atur banner khusus yang muncul sebagai salah satu bagian beranda.</p></div></div>
    <label class="chkline"><input type="checkbox" name="home_promo_on" value="1"<?=!empty($S['home_promo_on'])?' checked':''?>> Aktifkan banner promosi</label>
    <div class="f"><label>Judul banner</label><input name="home_promo_title" maxlength="160" value="<?=e($S['home_promo_title']??'')?>"></div>
    <div class="f"><label>Deskripsi banner</label><textarea name="home_promo_text" rows="3" maxlength="400"><?=e($S['home_promo_text']??'')?></textarea></div>
    <div class="g2">
     <div class="f"><label>Teks tombol</label><input name="home_promo_cta" maxlength="60" value="<?=e($S['home_promo_cta']??'Lihat penawaran')?>"></div>
     <div class="f"><label>Tujuan tombol</label><input name="home_promo_url" maxlength="300" value="<?=e($S['home_promo_url']??'katalog.php')?>" placeholder="katalog.php atau https://..."><span class="hint">Gunakan alamat relatif atau URL HTTPS.</span></div>
    </div>
   </section>
   <div class="savebar phase32-savebar">
    <button class="btn ghost" type="submit" name="home_action" value="draft">Simpan sebagai draft</button>
    <button class="btn" type="submit" name="home_action" value="publish" onclick="return confirm('Publikasikan perubahan beranda sekarang?')">Publikasikan perubahan</button>
   </div>
  </form>
  <script>
  (function(){
    var preview=document.getElementById('phase30-preview');if(!preview)return;
    var fields=['home_visual_density','home_visual_surface','home_visual_hero','home_visual_cards','home_visual_accent'];
    var labels={home_visual_density:{compact:'Ringkas',normal:'Seimbang',airy:'Lapang'},home_visual_surface:{plain:'Polos',soft:'Lembut',contrast:'Kontras'},home_visual_hero:{left:'Rata kiri',center:'Tengah'},home_visual_cards:{soft:'Lembut',rounded:'Membulat',sharp:'Tegas'},home_visual_accent:{theme:'Ikuti tema',blue:'Biru',violet:'Ungu',green:'Hijau',orange:'Oranye',rose:'Merah muda'}};
    function update(){
      var v={};fields.forEach(function(k){var el=document.getElementById(k);v[k]=el?el.value:'';});
      preview.dataset.density=v.home_visual_density;preview.dataset.surface=v.home_visual_surface;preview.dataset.hero=v.home_visual_hero;preview.dataset.cards=v.home_visual_cards;preview.dataset.accent=v.home_visual_accent;
      document.getElementById('phase30-preview-label').textContent=[labels.home_visual_density[v.home_visual_density],labels.home_visual_surface[v.home_visual_surface],labels.home_visual_hero[v.home_visual_hero],labels.home_visual_accent[v.home_visual_accent]].join(' · ');
    }
    fields.forEach(function(k){var el=document.getElementById(k);if(el)el.addEventListener('change',update);});update();
  })();
  (function(){
    var list=document.querySelector('.homepage-builder-list');if(!list)return;
    var drag=null;
    list.querySelectorAll('.builder-row[draggable="true"]').forEach(function(row){
      row.addEventListener('dragstart',function(e){drag=row;row.classList.add('dragging');e.dataTransfer.effectAllowed='move';});
      row.addEventListener('dragend',function(){if(drag)drag.classList.remove('dragging');drag=null;sync();});
      row.addEventListener('dragover',function(e){e.preventDefault();if(!drag||drag===row||row.dataset.homeBlock==='kontak')return;var r=row.getBoundingClientRect();list.insertBefore(drag,e.clientY<r.top+r.height/2?row:row.nextSibling);});
    });
    function sync(){list.querySelectorAll('.builder-row').forEach(function(row,i){var input=row.querySelector('input[type="number"]');if(input)input.value=i+1;});}
    sync();
  })();
  </script>
<?php }

function pg_blog($pdo,$S){
  $ps=$pdo->query('SELECT * FROM posts WHERE deleted_at IS NULL ORDER BY created_at DESC,id DESC')->fetchAll();
  $published=count(array_filter($ps,fn($r)=>(int)$r['published']===1));$drafts=count($ps)-$published;
  pg_head('Blog',count($ps).' tulisan','<a class="btn ghost sm" href="admin.php?p=trash">Sampah</a> <a class="btn sm" href="admin.php?p=post&id=0">'.aicon('plus').' Tulisan baru</a>');?>
  <div class="blog-summary"><div class="card"><span>Total tulisan</span><b><?=count($ps)?></b></div><div class="card"><span>Sudah terbit</span><b><?=$published?></b></div><div class="card"><span>Draft</span><b><?=$drafts?></b></div></div>
  <section class="blog-toolbar"><input type="search" id="blog-search" placeholder="Cari judul atau ringkasan…" aria-label="Cari tulisan">
   <select id="blog-status" aria-label="Filter status"><option value="">Semua status</option><option value="published">Terbit</option><option value="draft">Draft</option></select>
   <select id="blog-sort" aria-label="Urutkan tulisan"><option value="newest">Terbaru</option><option value="oldest">Terlama</option><option value="title">Judul A–Z</option></select>
   <span class="hint" id="blog-count"><?=count($ps)?> tulisan</span></section>
  <div class="blog-admin-list" id="blog-list">
  <?php foreach($ps as $r):?>
   <article class="card blog-admin-item<?=$r['published']?'':' dim'?>" data-search="<?=e(strtolower($r['title'].' '.$r['excerpt']))?>" data-status="<?=$r['published']?'published':'draft'?>" data-date="<?=(int)$r['created_at']?>" data-title="<?=e(strtolower($r['title']))?>">
    <?php if($r['image']&&is_file($r['image'])):?><img class="blog-admin-thumb" src="<?=e($r['image'])?>" alt="" loading="lazy"><?php else:?><span class="blog-admin-thumb blog-thumb-empty"><?=aicon('doc')?></span><?php endif;?>
    <div class="blog-admin-info"><b><?=e($r['title'])?></b><span class="hint"><?=date('d/m/Y',(int)$r['created_at'])?> · <?=e($r['slug'])?></span><?php if($r['excerpt']):?><p><?=e($r['excerpt'])?></p><?php endif;?></div>
    <span class="badge <?=$r['published']?'b-selesai':'b-batal'?>"><?=$r['published']?'Terbit':'Draft'?></span>
    <form method="post" class="acts"><?=t()?><input type="hidden" name="id" value="<?=(int)$r['id']?>"><a class="btn ghost sm" href="admin.php?p=post&id=<?=(int)$r['id']?>">Ubah</a>
     <?php if($r['published']):?><a class="btn ghost sm" href="tulisan.php?s=<?=e($r['slug'])?>" target="_blank" rel="noopener">Lihat</a><?php endif;?>
     <button class="btn ghost sm" name="a" value="posttoggle"><?=$r['published']?'Jadikan draft':'Terbitkan'?></button><button class="btn danger sm" name="a" value="postdel" onclick="return confirm('Pindahkan tulisan ke sampah?')">Hapus</button></form>
   </article>
  <?php endforeach;?>
  <?php if(!$ps):?><div class="card media-empty"><span class="ico-mini"><?=aicon('pen')?></span><h2>Belum ada tulisan</h2><p class="hint">Buat artikel pertama untuk mulai mengisi blog.</p></div><?php endif;?>
  </div>
  <div class="card blog-no-results" id="blog-no-results" hidden><b>Tidak ada tulisan yang cocok.</b><p class="hint">Ubah kata pencarian atau filter status.</p></div>
  <script>(function(){var q=document.getElementById('blog-search'),st=document.getElementById('blog-status'),so=document.getElementById('blog-sort'),list=document.getElementById('blog-list'),count=document.getElementById('blog-count'),empty=document.getElementById('blog-no-results');if(!list)return;var cards=Array.prototype.slice.call(list.querySelectorAll('.blog-admin-item'));function apply(){var v=(q.value||'').toLowerCase(),status=st.value,n=0;cards.forEach(function(c){var ok=c.dataset.search.indexOf(v)!==-1&&(!status||c.dataset.status===status);c.hidden=!ok;if(ok)n++;});var mode=so.value;cards.sort(function(a,b){if(mode==='oldest')return +a.dataset.date- +b.dataset.date;if(mode==='title')return a.dataset.title.localeCompare(b.dataset.title);return +b.dataset.date- +a.dataset.date;});cards.forEach(function(c){list.appendChild(c);});count.textContent=n+' tulisan';empty.hidden=n!==0;}[q,st,so].forEach(function(el){el.addEventListener(el===q?'input':'change',apply);});apply();})();</script>
<?php }

function pg_post($pdo,$S){
  $id=(int)($_GET['id']??0);$r=['id'=>0,'slug'=>'','title'=>'','excerpt'=>'','body'=>'','image'=>'','published'=>0];
  if($id){$st=$pdo->prepare('SELECT * FROM posts WHERE id=?');$st->execute([$id]);$r=$st->fetch();if(!$r)go('admin.php?p=blog');}
  pg_head($id?'Ubah tulisan':'Tulisan baru',$id?$r['title']:'Susun artikel, periksa tampilannya, lalu simpan sebagai draft atau terbitkan.',$id?'<a class="btn ghost sm" href="admin.php?p=revisions&id='.$id.'">Riwayat versi</a> '.($r['published']?'<a class="btn ghost sm" target="_blank" href="tulisan.php?s='.e($r['slug']).'" rel="noopener">'.aicon('eye').' Lihat di situs</a>':''):'');?>
<form method="post" enctype="multipart/form-data" class="stack blog-editor" id="blog-editor"><?=t()?><input type="hidden" name="a" value="postsave"><input type="hidden" name="id" value="<?=$id?>">
<section class="card"><div class="editor-section-head"><div><h2>Identitas artikel</h2><p class="hint">Judul dan alamat artikel menjadi identitas utama saat dibagikan.</p></div><span class="chip"><?=$id?'Mengedit artikel #'.$id:'Artikel baru'?></span></div>
 <div class="f"><label>Judul artikel</label><input id="post-title" name="title" value="<?=e($r['title'])?>" required maxlength="200" placeholder="Contoh: Panduan Membuat Website Sekolah"><div class="editor-meter"><span id="title-count"><?=mb_strlen($r['title'])?></span>/200 karakter</div></div>
 <div class="g2"><div class="f"><label>Alamat artikel (slug)</label><input id="post-slug" name="slug" value="<?=e($r['slug'])?>" placeholder="otomatis dari judul"><span class="hint">Gunakan huruf kecil, angka, dan tanda hubung.</span><div class="slug-preview" id="slug-preview">tulisan.php?s=<?=e($r['slug']?:'alamat-artikel')?></div></div>
 <div class="f"><label>Gambar sampul</label><?php if($r['image']&&is_file($r['image'])):?><img class="blog-cover-preview" src="<?=e($r['image'])?>" alt="Sampul artikel"><label class="chkline"><input type="checkbox" name="del_image" value="1"> Hapus gambar</label><?php endif;?><input type="file" name="image" accept="image/jpeg,image/png,image/webp"><span class="hint">JPG, PNG, WebP · Maksimal 8 MB.</span></div></div>
 <div class="f"><label>Ringkasan artikel</label><textarea id="post-excerpt" name="excerpt" rows="3" maxlength="300" placeholder="Jelaskan isi artikel secara singkat…"><?=e($r['excerpt'])?></textarea><div class="editor-meter"><span id="excerpt-count"><?=mb_strlen($r['excerpt'])?></span>/300 karakter · Digunakan pada daftar blog dan pratinjau tautan jika didukung tema.</div></div>
</section>
<section class="card"><h2>SEO &amp; pratinjau Google</h2><p class="hint">Kosongkan jika ingin memakai judul dan ringkasan artikel secara otomatis.</p>
 <div class="f"><label>SEO title</label><input name="meta_title" maxlength="200" value="<?=e($r['meta_title']??'')?>" placeholder="Judul hasil pencarian Google"><span class="hint">Disarankan sekitar 50–60 karakter.</span></div>
 <div class="f"><label>Meta description</label><textarea name="meta_description" rows="3" maxlength="320" placeholder="Ringkasan singkat artikel untuk hasil pencarian"><?=e($r['meta_description']??'')?></textarea><span class="hint">Disarankan sekitar 140–160 karakter.</span></div>
</section>
<section class="card"><div class="editor-section-head"><div><h2>Isi artikel</h2><p class="hint">Gunakan paragraf singkat agar artikel mudah dibaca di ponsel.</p></div><span class="chip" id="word-count">0 kata</span></div>
 <div class="editor-writing-tips"><b>Panduan format</b><ul><li>Paragraf baru: pisahkan dengan satu baris kosong.</li><li>Subjudul: awali baris dengan <code>##</code>.</li><li>Daftar: awali baris dengan <code>-</code>.</li><li>Alamat web HTTPS akan otomatis menjadi tautan.</li></ul></div>
 <div class="f"><label>Naskah artikel</label><textarea id="post-body" name="body" rows="20" required placeholder="Mulai tulis artikel di sini…"><?=e($r['body'])?></textarea><span class="hint">Jumlah kata diperbarui otomatis saat mengetik.</span></div>
</section>
<section class="card"><h2>Publikasi</h2><label class="chkline"><input type="checkbox" name="published" value="1"<?=$r['published']?' checked':''?>> Terbitkan artikel setelah disimpan</label><p class="hint">Jika tidak dicentang, artikel disimpan sebagai draft dan tidak tampil untuk pengunjung.</p></section>
<div class="savebar"><a class="btn ghost sm" href="admin.php?p=blog">Batal</a><button class="btn"><?= $r['published']?'Simpan perubahan':'Simpan artikel'?></button></div></form>
<script>
(function(){
 var title=document.getElementById('post-title'),slug=document.getElementById('post-slug'),preview=document.getElementById('slug-preview'),tc=document.getElementById('title-count'),ex=document.getElementById('post-excerpt'),ec=document.getElementById('excerpt-count'),body=document.getElementById('post-body'),wc=document.getElementById('word-count'),slugTouched=!!slug.value;
 function makeSlug(v){return v.toLowerCase().normalize('NFD').replace(/[\\u0300-\\u036f]/g,'').replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'');}
 function update(){if(!slugTouched)slug.value=makeSlug(title.value);preview.textContent='tulisan.php?s='+(slug.value||makeSlug(title.value)||'alamat-artikel');tc.textContent=title.value.length;ec.textContent=ex.value.length;var words=body.value.trim()?body.value.trim().split(/\\s+/).length:0;wc.textContent=words+' kata';}
 title.addEventListener('input',update);slug.addEventListener('input',function(){slugTouched=true;update();});ex.addEventListener('input',update);body.addEventListener('input',update);update();
})();
</script>
<?php }

function pg_media($pdo,$S){
  $files=[];$dir=__DIR__.'/../uploads';$usage=$pdo->prepare("SELECT
    (SELECT COUNT(*) FROM settings WHERE v=?)+
    (SELECT COUNT(*) FROM product_images WHERE file=?)+
    (SELECT COUNT(*) FROM links WHERE image=?)+
    (SELECT COUNT(*) FROM posts WHERE image=?)+
    (SELECT COUNT(*) FROM products WHERE preview_file=?)");
  if(is_dir($dir))foreach(glob($dir.'/*')?:[] as $path){
    if(!is_file($path)||is_link($path))continue;
    $ext=strtolower(pathinfo($path,PATHINFO_EXTENSION));
    if(!in_array($ext,['jpg','jpeg','png','webp'],true))continue;
    $rel='uploads/'.basename($path);$size=(int)filesize($path);$time=(int)filemtime($path);
    $dim=@getimagesize($path);$width=(int)($dim[0]??0);$height=(int)($dim[1]??0);
    $usage->execute([$rel,$rel,$rel,$rel,$rel]);$used=(int)$usage->fetchColumn();
    $files[]=['path'=>$rel,'name'=>basename($path),'size'=>$size,'time'=>$time,'ext'=>$ext,'width'=>$width,'height'=>$height,'used'=>$used];
  }
  usort($files,fn($a,$b)=>$b['time']<=>$a['time']);$total=array_sum(array_column($files,'size'));
  $unused=count(array_filter($files,fn($f)=>$f['used']===0));
  pg_head('Media Library',count($files).' gambar · '.number_format($total/1048576,2,',','.').' MB digunakan');?>
  <section class="card media-upload"><div><h2>Unggah media baru</h2><p class="hint">JPG, PNG, WebP · Maksimal 8 MB per gambar. Gambar akan dioptimalkan otomatis.</p></div>
    <form method="post" enctype="multipart/form-data" class="media-upload-form"><?=t()?><input type="hidden" name="a" value="media_upload"><input type="file" name="media" accept="image/jpeg,image/png,image/webp" required><button class="btn sm"><?=aicon('plus')?> Unggah gambar</button></form>
  </section>
  <div class="media-summary">
   <div class="card"><span>Total gambar</span><b><?=count($files)?></b><small>File gambar di folder uploads</small></div>
   <div class="card"><span>Total penyimpanan</span><b><?=number_format($total/1048576,2,',','.')?> MB</b><small>Akumulasi ukuran file</small></div>
   <div class="card"><span>Belum digunakan</span><b><?=$unused?></b><small>Periksa sebelum menghapus</small></div>
  </div>
  <section class="media-toolbar">
   <div><b>Perpustakaan media</b><span class="hint"><span id="media-visible-count"><?=count($files)?></span> dari <?=count($files)?> file ditampilkan</span></div>
   <div class="media-controls">
    <input type="search" id="media-filter" placeholder="Cari nama file…" aria-label="Cari media">
    <select id="media-type" aria-label="Filter format"><option value="">Semua format</option><option value="jpg">JPG</option><option value="jpeg">JPEG</option><option value="png">PNG</option><option value="webp">WebP</option></select>
    <select id="media-usage" aria-label="Filter penggunaan"><option value="">Semua status</option><option value="used">Sedang digunakan</option><option value="unused">Belum digunakan</option></select>
    <select id="media-sort" aria-label="Urutkan media"><option value="newest">Terbaru</option><option value="oldest">Terlama</option><option value="largest">Ukuran terbesar</option><option value="smallest">Ukuran terkecil</option><option value="name">Nama A–Z</option></select>
   </div>
  </section>
  <?php if(!$files):?><div class="card media-empty"><span class="ico-mini"><?=aicon('media')?></span><h2>Belum ada media</h2><p class="hint">Unggah gambar pertama untuk mulai mengisi pustaka media.</p></div><?php else:?>
  <div class="media-grid" id="media-grid"><?php foreach($files as $f):$full=base_url().'/'.$f['path'];?>
    <article class="card media-item" data-name="<?=e(strtolower($f['name']))?>" data-type="<?=e($f['ext'])?>" data-used="<?=$f['used']>0?'used':'unused'?>" data-size="<?=$f['size']?>" data-time="<?=$f['time']?>">
      <button class="media-preview" type="button" data-preview="<?=e($f['path'])?>" data-title="<?=e($f['name'])?>" aria-label="Pratinjau <?=e($f['name'])?>"><img src="<?=e($f['path'])?>" loading="lazy" alt="<?=e($f['name'])?>"><span class="media-preview-hint">Pratinjau</span></button>
      <div class="media-meta"><b title="<?=e($f['name'])?>"><?=e($f['name'])?></b>
       <span class="hint"><?=number_format($f['size']/1024,1,',','.')?> KB · <?=e(strtoupper($f['ext']))?></span>
       <span class="hint"><?=$f['width']&&$f['height']?$f['width'].' × '.$f['height'].' px':'Dimensi tidak tersedia'?> · <?=date('d/m/Y',$f['time'])?></span>
       <span class="media-usage <?=$f['used']>0?'is-used':'is-unused'?>"><?=$f['used']>0?'Digunakan di '.$f['used'].' referensi':'Belum terdeteksi digunakan'?></span>
      </div>
      <div class="media-actions"><button class="btn ghost sm" type="button" data-copy="<?=e($full)?>">Salin URL</button>
      <form method="post" onsubmit="return confirm('Hapus file media ini? Sistem akan menolak jika file masih digunakan.')"><?=t()?><input type="hidden" name="a" value="media_delete"><input type="hidden" name="path" value="<?=e($f['path'])?>"><button class="btn danger sm"<?=$f['used']>0?' disabled title="File masih digunakan"':''?>>Hapus</button></form></div>
    </article><?php endforeach;?></div>
  <div class="card media-no-results" id="media-no-results" hidden><b>Tidak ada media yang cocok.</b><p class="hint">Ubah kata pencarian atau filter.</p></div>
  <?php endif;?>
  <dialog class="media-dialog" id="media-dialog"><div class="media-dialog-head"><b id="media-dialog-title">Pratinjau media</b><button type="button" class="btn ghost sm" id="media-dialog-close">Tutup</button></div><img id="media-dialog-image" src="" alt=""></dialog>
  <script>
  (function(){
    var q=document.getElementById('media-filter'),type=document.getElementById('media-type'),usage=document.getElementById('media-usage'),sort=document.getElementById('media-sort'),grid=document.getElementById('media-grid'),count=document.getElementById('media-visible-count'),empty=document.getElementById('media-no-results');
    if(grid){
      var cards=Array.prototype.slice.call(grid.querySelectorAll('.media-item'));
      function apply(){
        var term=(q.value||'').toLowerCase(),typ=type.value,use=usage.value,shown=0;
        cards.forEach(function(c){var ok=c.dataset.name.indexOf(term)!==-1&&(!typ||c.dataset.type===typ)&&(!use||c.dataset.used===use);c.hidden=!ok;if(ok)shown++;});
        var key=sort.value;cards.sort(function(a,b){if(key==='oldest')return +a.dataset.time- +b.dataset.time;if(key==='largest')return +b.dataset.size- +a.dataset.size;if(key==='smallest')return +a.dataset.size- +b.dataset.size;if(key==='name')return a.dataset.name.localeCompare(b.dataset.name);return +b.dataset.time- +a.dataset.time;});
        cards.forEach(function(c){grid.appendChild(c);});if(count)count.textContent=shown;if(empty)empty.hidden=shown!==0;
      }
      [q,type,usage,sort].forEach(function(el){if(el)el.addEventListener(el===q?'input':'change',apply);});apply();
    }
    document.querySelectorAll('[data-copy]').forEach(function(b){b.addEventListener('click',function(){var v=b.dataset.copy,old=b.textContent;function done(){b.textContent='Tersalin';setTimeout(function(){b.textContent=old;},1400);}if(navigator.clipboard&&navigator.clipboard.writeText)navigator.clipboard.writeText(v).then(done).catch(function(){window.prompt('Salin URL media:',v);});else window.prompt('Salin URL media:',v);});});
    var dlg=document.getElementById('media-dialog'),img=document.getElementById('media-dialog-image'),title=document.getElementById('media-dialog-title'),close=document.getElementById('media-dialog-close');
    document.querySelectorAll('[data-preview]').forEach(function(b){b.addEventListener('click',function(){img.src=b.dataset.preview;img.alt=b.dataset.title;title.textContent=b.dataset.title;if(dlg&&dlg.showModal)dlg.showModal();else window.open(b.dataset.preview,'_blank','noopener');});});
    if(close)close.addEventListener('click',function(){dlg.close();});
    if(dlg)dlg.addEventListener('click',function(e){if(e.target===dlg)dlg.close();});
  })();
  </script>
<?php }

function pg_trash($pdo,$S){
  $rows=$pdo->query('SELECT id,title,slug,deleted_at FROM posts WHERE deleted_at IS NOT NULL ORDER BY deleted_at DESC')->fetchAll();
  pg_head('Sampah','Tulisan yang dihapus masih dapat dipulihkan.');?>
  <div class="card list"><?php if(!$rows):?><p class="hint">Sampah kosong. Tidak ada tulisan yang menunggu pemulihan.</p><?php endif;?>
  <?php foreach($rows as $r):?><div class="row-item"><div class="grow"><b><?=e($r['title'])?></b><div class="hint">Dihapus <?=date('d M Y H:i',(int)$r['deleted_at'])?></div></div>
  <form method="post" class="acts"><?=t()?><input type="hidden" name="id" value="<?=(int)$r['id']?>"><button class="btn sm" name="a" value="postrestore">Pulihkan</button><button class="btn danger sm" name="a" value="postpurge" onclick="return confirm('Hapus permanen? Tindakan ini tidak dapat dibatalkan.')">Hapus permanen</button></form></div><?php endforeach;?></div>
<?php }

function pg_revisions($pdo,$S){
  $id=(int)($_GET['id']??0);$q=$pdo->prepare('SELECT * FROM posts WHERE id=?');$q->execute([$id]);$post=$q->fetch();
  if(!$post){pg_head('Riwayat versi','Tulisan tidak ditemukan.');return;}
  $q=$pdo->prepare('SELECT r.*,a.username FROM post_revisions r LEFT JOIN admins a ON a.id=r.admin_id WHERE r.post_id=? ORDER BY r.created_at DESC,r.id DESC');$q->execute([$id]);$rows=$q->fetchAll();
  pg_head('Riwayat versi',$post['title'],'<a class="btn ghost sm" href="admin.php?p=post&id='.$id.'">Kembali ke editor</a>');?>
  <div class="card list"><?php if(!$rows):?><p class="hint">Belum ada versi sebelumnya. Setiap penyimpanan berikutnya akan membuat snapshot otomatis.</p><?php endif;?>
  <?php foreach($rows as $r):?><div class="row-item"><div class="grow"><b><?=e($r['title'])?></b><div class="hint"><?=date('d M Y H:i',(int)$r['created_at'])?> · <?=e($r['username']??'Admin')?></div><div class="hint"><?=e(mb_substr(strip_tags($r['body']),0,150))?>…</div></div>
  <form method="post" class="acts"><?=t()?><input type="hidden" name="a" value="revision_restore"><input type="hidden" name="post_id" value="<?=$id?>"><input type="hidden" name="revision_id" value="<?=(int)$r['id']?>"><button class="btn sm" onclick="return confirm('Pulihkan versi ini? Versi saat ini juga akan disimpan sebagai riwayat.')">Pulihkan versi</button></form></div><?php endforeach;?></div>
<?php }

function pg_users($pdo,$S){
  $rows=$pdo->query('SELECT id,username,role FROM admins ORDER BY id')->fetchAll();
  pg_head('Pengguna','Kelola akun admin dan editor. Hanya admin utama yang dapat membuka halaman ini.');?>
  <div class="card"><h2>Tambah pengguna</h2><form method="post" class="g2"><?=t()?><input type="hidden" name="a" value="user_save"><div class="f"><label>Username</label><input name="username" required minlength="3" maxlength="50"></div><div class="f"><label>Password awal (min. 12 karakter)</label><input name="password" type="password" required minlength="12"></div><div class="f"><label>Peran</label><select name="role"><option value="editor">Editor</option><option value="admin">Admin utama</option></select></div><div class="f" style="align-self:end"><button class="btn">Buat pengguna</button></div></form></div>
  <div class="card list" style="margin-top:1rem"><h2>Akun terdaftar</h2><?php foreach($rows as $r):?><div class="row-item user-row"><form method="post" class="user-edit"><?=t()?><input type="hidden" name="a" value="user_save"><input type="hidden" name="id" value="<?=(int)$r['id']?>"><div class="f"><label>Username</label><input name="username" value="<?=e($r['username'])?>" required maxlength="50"></div><div class="f"><label>Peran</label><select name="role"><option value="editor"<?=$r['role']==='editor'?' selected':''?>>Editor</option><option value="admin"<?=$r['role']!=='editor'?' selected':''?>>Admin utama</option></select></div><div class="f"><label>Password baru (opsional)</label><input type="password" name="password" minlength="10" placeholder="Kosongkan jika tetap"></div><button class="btn ghost sm">Simpan</button></form><?php if((int)$r['id']!==(int)($_SESSION['uid']??0)):?><form method="post" class="acts" onsubmit="return confirm('Hapus akun ini?')"><?=t()?><input type="hidden" name="a" value="user_delete"><input type="hidden" name="id" value="<?=(int)$r['id']?>"><button class="btn danger sm">Hapus</button></form><?php else:?><span class="chip">Akun aktif</span><?php endif;?></div><?php endforeach;?></div>
<?php }


function pg_activity($pdo,$S){
  $from=(string)($_GET['from']??date('Y-m-d',strtotime('-30 days')));$to=(string)($_GET['to']??date('Y-m-d'));$q=trim((string)($_GET['q']??''));
  $df=DateTime::createFromFormat('!Y-m-d',$from);$dt=DateTime::createFromFormat('!Y-m-d',$to);
  if(!$df||!$dt||$df->format('Y-m-d')!==$from||$dt->format('Y-m-d')!==$to||$from>$to){$from=date('Y-m-d',strtotime('-30 days'));$to=date('Y-m-d');}
  $where='created_at BETWEEN ? AND ?';$args=[strtotime($from.' 00:00:00'),strtotime($to.' 23:59:59')];
  if($q!==''){$where.=" AND (username LIKE ? OR action LIKE ? OR detail LIKE ? OR ip LIKE ?)";$l='%'.$q.'%';array_push($args,$l,$l,$l,$l);}
  $st=$pdo->prepare("SELECT * FROM admin_logs WHERE $where ORDER BY created_at DESC,id DESC LIMIT 250");$st->execute($args);$rows=$st->fetchAll();
  $total=(int)val($pdo,"SELECT COUNT(*) FROM admin_logs WHERE $where",$args);
  pg_head('Aktivitas admin','Audit trail perubahan, login, dan aktivitas admin. Maksimal 250 baris ditampilkan.','<a class="btn ghost sm" href="admin.php?p=security">Keamanan akun →</a>');?>
  <section class="card" style="margin-bottom:1rem"><form method="get" class="g2" style="align-items:end"><input type="hidden" name="p" value="activity">
   <div class="f"><label>Dari tanggal</label><input type="date" name="from" value="<?=e($from)?>"></div><div class="f"><label>Sampai tanggal</label><input type="date" name="to" value="<?=e($to)?>"></div>
   <div class="f"><label>Kata kunci</label><input name="q" value="<?=e($q)?>" placeholder="Pengguna, aksi, detail, IP"></div><div class="acts"><button class="btn sm">Filter</button></div></form>
   <form method="post" style="margin-top:.7rem"><?=t()?><input type="hidden" name="a" value="audit_export"><input type="hidden" name="from" value="<?=e($from)?>"><input type="hidden" name="to" value="<?=e($to)?>"><input type="hidden" name="q" value="<?=e($q)?>"><button class="btn ghost sm">Ekspor hasil ke CSV</button></form>
  </section>
  <div class="card list"><div class="dash-section-head"><h2><?=$total?> catatan ditemukan</h2><span class="chip"><?=count($rows)?> ditampilkan</span></div>
  <?php if(!$rows):?><p class="hint">Tidak ada catatan pada filter ini.</p><?php else:foreach($rows as $r):?><div class="row-item"><div class="grow"><b><?=e($r['action'])?></b><div class="hint"><?=e($r['username'])?> · <?=e($r['detail'])?></div><small class="hint">IP: <?=e($r['ip']?:'-')?></small></div><span class="hint"><?=date('d/m/Y H:i',(int)$r['created_at'])?></span></div><?php endforeach;endif;?></div>
<?php }

function pg_security($pdo,$S){
  $since=time()-30*86400;
  $failed=(int)val($pdo,"SELECT COUNT(*) FROM login_attempts WHERE ts>=?",[$since]);
  $lockWindow=time()-900;$locked=(int)val($pdo,"SELECT COUNT(*) FROM (SELECT ip,COUNT(*) n FROM login_attempts WHERE ts>? GROUP BY ip HAVING n>=5) x",[$lockWindow]);
  $failedLogs=$pdo->prepare("SELECT ip,COUNT(*) attempts,MAX(ts) last_at FROM login_attempts WHERE ts>=? GROUP BY ip ORDER BY last_at DESC LIMIT 10");$failedLogs->execute([$since]);$ips=$failedLogs->fetchAll();
  $users=$pdo->query("SELECT id,username,role,totp_on FROM admins ORDER BY username")->fetchAll();
  $no2fa=count(array_filter($users,fn($u)=>empty($u['totp_on'])));
  $recent=$pdo->prepare("SELECT username,detail,ip,created_at FROM admin_logs WHERE action='login_failed' AND created_at>=? ORDER BY created_at DESC,id DESC LIMIT 12");$recent->execute([$since]);$events=$recent->fetchAll();
  pg_head('Keamanan admin','Pantau perlindungan akun, percobaan login gagal, dan status verifikasi dua langkah.');?>
  <div class="cards dash-stats" style="margin-bottom:1rem">
   <div class="card stat"><span>Percobaan login gagal · 30 hari</span><b><?=$failed?></b><small>Data dari tabel pembatasan login</small></div>
   <div class="card stat"><span>IP dengan ≥5 percobaan · 15 menit</span><b><?=$locked?></b><small>Ambang pembatasan login</small></div>
   <div class="card stat"><span>Akun admin/editor</span><b><?=count($users)?></b><small><?=$no2fa?> akun belum mengaktifkan 2FA</small></div>
  </div>
  <div class="g2" style="align-items:start">
   <section class="card"><div class="dash-section-head"><h2>Status akun</h2><a class="link" href="admin.php?p=users">Kelola pengguna →</a></div>
    <?php foreach($users as $u):?><div class="row-item"><div class="grow"><b><?=e($u['username'])?></b><div class="hint"><?=e($u['role'])?> · ID <?= (int)$u['id']?></div></div><span class="chip"><?=!empty($u['totp_on'])?'2FA aktif':'2FA belum aktif'?></span></div><?php endforeach;?>
    <?php if($no2fa):?><p class="hint" style="margin-top:.8rem">Rekomendasi: aktifkan verifikasi dua langkah pada setiap akun admin/editor melalui menu Akun.</p><?php endif;?>
   </section>
   <section class="card"><div class="dash-section-head"><h2>IP dengan percobaan gagal</h2><a class="link" href="admin.php?p=activity&q=login_failed">Audit login →</a></div>
    <?php if(!$ips):?><p class="hint">Tidak ada percobaan login gagal dalam 30 hari terakhir.</p><?php else:foreach($ips as $r):?><div class="row-item"><div class="grow"><b><?=e($r['ip'])?></b><small class="hint"><?= (int)$r['attempts']?> percobaan</small></div><span class="hint"><?=date('d/m H:i',(int)$r['last_at'])?></span></div><?php endforeach;endif;?>
   </section>
   <section class="card"><div class="dash-section-head"><h2>Peristiwa autentikasi gagal</h2><a class="link" href="admin.php?p=activity&q=login_failed">Semua audit →</a></div>
    <?php if(!$events):?><p class="hint">Belum ada catatan autentikasi gagal yang terekam selama 30 hari.</p><?php else:foreach($events as $r):?><div class="row-item"><div class="grow"><b><?=e($r['username'])?></b><div class="hint"><?=e($r['detail'])?> · <?=e($r['ip'])?></div></div><small class="hint"><?=date('d/m/Y H:i',(int)$r['created_at'])?></small></div><?php endforeach;endif;?>
   </section>
  </div>
  <p class="dash-footnote">Pembatasan login yang sudah ada tetap berlaku: 5 percobaan gagal dari IP yang sama dalam 15 menit. Riwayat login gagal baru mulai tercatat di audit log setelah versi ini dipasang; data lama tetap hanya tersedia di tabel login_attempts.</p>
<?php }


/**
 * Phase 15: CRM computed from order records. No customer table or migration.
 * The checkout normalizes WhatsApp numbers to digits with country code 62.
 */
function pg_customers($pdo,$S){
  $defaultFrom='2000-01-01';$defaultTo=date('Y-m-d');
  $from=(string)($_GET['from']??$defaultFrom);$to=(string)($_GET['to']??$defaultTo);
  $df=DateTime::createFromFormat('!Y-m-d',$from);$dt=DateTime::createFromFormat('!Y-m-d',$to);
  if(!$df||!$dt||$df->format('Y-m-d')!==$from||$dt->format('Y-m-d')!==$to||$from>$to){$from=$defaultFrom;$to=$defaultTo;}
  $q=trim((string)($_GET['q']??''));$type=(string)($_GET['type']??'all');
  if(!in_array($type,['all','repeat','single'],true))$type='all';
  $sort=(string)($_GET['sort']??'revenue');
  if(!in_array($sort,['revenue','last_order','orders_count','buyer_name'],true))$sort='revenue';
  $start=strtotime($from.' 00:00:00');$end=strtotime($to.' 23:59:59');
  $identity="CASE WHEN TRIM(COALESCE(buyer_wa,''))<>'' THEN CONCAT('wa:',TRIM(buyer_wa)) WHEN TRIM(COALESCE(buyer_email,''))<>'' THEN CONCAT('email:',LOWER(TRIM(buyer_email))) ELSE CONCAT('order:',id) END";
  $base="SELECT $identity customer_key, COUNT(*) orders_count,
    SUM(CASE WHEN status IN ('dibayar','selesai') THEN 1 ELSE 0 END) paid_count,
    COALESCE(SUM(CASE WHEN status IN ('dibayar','selesai') THEN price ELSE 0 END),0) revenue,
    MIN(created_at) first_order,MAX(created_at) last_order
    FROM orders WHERE created_at BETWEEN ? AND ? GROUP BY customer_key";
  $sum=$pdo->prepare("SELECT COUNT(*) total_customers,
    COALESCE(SUM(orders_count>=2),0) repeat_customers,
    COALESCE(SUM(paid_count),0) paid_orders,COALESCE(SUM(revenue),0) revenue
    FROM ($base) customer_totals");
  $sum->execute([$start,$end]);$summary=$sum->fetch()?:[];
  $where='created_at BETWEEN ? AND ?';$args=[$start,$end];
  if($q!==''){$where.=" AND (buyer_name LIKE ? OR buyer_wa LIKE ? OR buyer_email LIKE ? OR institution LIKE ?)";$like='%'.$q.'%';array_push($args,$like,$like,$like,$like);}
  $having=$type==='repeat'?' HAVING COUNT(*)>=2':($type==='single'?' HAVING COUNT(*)=1':'');
  $orderBy=['revenue'=>'revenue DESC,last_order DESC','last_order'=>'last_order DESC','orders_count'=>'orders_count DESC,last_order DESC','buyer_name'=>'buyer_name ASC'][$sort];
  $sql="SELECT SHA2(customer_key,256) customer_ref,customer_key,
    MAX(buyer_name) buyer_name,MAX(institution) institution,
    MAX(buyer_wa) buyer_wa,MAX(buyer_email) buyer_email,
    COUNT(*) orders_count,
    SUM(CASE WHEN status IN ('dibayar','selesai') THEN 1 ELSE 0 END) paid_count,
    COALESCE(SUM(CASE WHEN status IN ('dibayar','selesai') THEN price ELSE 0 END),0) revenue,
    MIN(created_at) first_order,MAX(created_at) last_order,
    SUBSTRING_INDEX(GROUP_CONCAT(status ORDER BY created_at DESC),',',1) last_status
    FROM orders WHERE $where GROUP BY customer_key$having ORDER BY $orderBy LIMIT 300";
  $st=$pdo->prepare($sql);$st->execute($args);$rows=$st->fetchAll();
  $selected=(string)($_GET['customer']??'');$history=[];
  if(preg_match('/^[a-f0-9]{64}$/',$selected)){
    $detailSql="SELECT code,created_at,paid_at,product_name,price,discount,status,pay_method
      FROM orders WHERE SHA2($identity,256)=? AND created_at BETWEEN ? AND ?
      ORDER BY created_at DESC LIMIT 100";
    $ds=$pdo->prepare($detailSql);$ds->execute([$selected,$start,$end]);$history=$ds->fetchAll();
  }
  $statusLabels=['baru'=>'Baru','dibayar'=>'Dibayar','selesai'=>'Selesai','batal'=>'Batal'];
  pg_head('Manajemen Pelanggan','CRM berbasis riwayat pesanan. Identitas pelanggan dikelompokkan dari nomor WhatsApp; email digunakan sebagai cadangan jika nomor kosong.');?>
<section class="card" style="margin-bottom:1rem">
 <form method="get" class="g2" style="align-items:end">
  <input type="hidden" name="p" value="customers">
  <div class="f"><label>Dari tanggal pesanan</label><input type="date" name="from" value="<?=e($from)?>" required></div>
  <div class="f"><label>Sampai tanggal pesanan</label><input type="date" name="to" value="<?=e($to)?>" required></div>
  <div class="f"><label>Cari pelanggan</label><input name="q" value="<?=e($q)?>" placeholder="Nama, WhatsApp, email, instansi"></div>
  <div class="f"><label>Jenis pelanggan</label><select name="type"><option value="all"<?=$type==='all'?' selected':''?>>Semua pelanggan</option><option value="repeat"<?=$type==='repeat'?' selected':''?>>Pelanggan berulang (2+ pesanan)</option><option value="single"<?=$type==='single'?' selected':''?>>Satu pesanan</option></select></div>
  <div class="f"><label>Urutkan</label><select name="sort"><option value="revenue"<?=$sort==='revenue'?' selected':''?>>Belanja terbesar</option><option value="last_order"<?=$sort==='last_order'?' selected':''?>>Pesanan terbaru</option><option value="orders_count"<?=$sort==='orders_count'?' selected':''?>>Jumlah pesanan terbanyak</option><option value="buyer_name"<?=$sort==='buyer_name'?' selected':''?>>Nama A–Z</option></select></div>
  <div class="acts"><button class="btn sm">Terapkan filter</button></div>
 </form>
 <form method="post" style="margin-top:.8rem"><?=t()?><input type="hidden" name="from" value="<?=e($from)?>"><input type="hidden" name="to" value="<?=e($to)?>"><input type="hidden" name="q" value="<?=e($q)?>"><input type="hidden" name="type" value="<?=e($type)?>"><button class="btn ghost sm" name="a" value="customers_export">Ekspor pelanggan CSV</button></form>
</section>
<div class="cards">
 <div class="card stat"><span>Total pelanggan</span><b><?=number_format((int)($summary['total_customers']??0),0,',','.')?></b><small>Kontak unik pada periode tanggal pesanan</small></div>
 <div class="card stat"><span>Pelanggan berulang</span><b><?=number_format((int)($summary['repeat_customers']??0),0,',','.')?></b><small>Memiliki minimal dua pesanan</small></div>
 <div class="card stat"><span>Transaksi dibayar</span><b><?=number_format((int)($summary['paid_orders']??0),0,',','.')?></b><small>Status Dibayar atau Selesai</small></div>
 <div class="card stat"><span>Omzet pelanggan</span><b><?=rp((int)($summary['revenue']??0))?></b><small>Nilai price dari pesanan dibayar/selesai</small></div>
</div>
<?php if($selected&&preg_match('/^[a-f0-9]{64}$/',$selected)):?>
<section class="card" style="margin-top:1rem"><div class="row-item"><div class="grow"><h2 style="margin:0">Riwayat transaksi pelanggan</h2><small class="hint">Maksimal 100 pesanan dalam periode filter.</small></div><a class="btn ghost sm" href="admin.php?p=customers&from=<?=e($from)?>&to=<?=e($to)?>&q=<?=urlencode($q)?>&type=<?=e($type)?>&sort=<?=e($sort)?>">Tutup riwayat</a></div>
 <div style="overflow-x:auto"><table class="table"><thead><tr><th>Kode</th><th>Tanggal</th><th>Produk</th><th>Status</th><th>Harga</th><th>Diskon</th><th>Metode</th></tr></thead><tbody>
 <?php if(!$history):?><tr><td colspan="7" class="hint">Tidak ada transaksi untuk pelanggan ini pada periode tersebut.</td></tr><?php endif;?>
 <?php foreach($history as $h):?><tr><td><a class="link" href="admin.php?p=orders&q=<?=urlencode($h['code'])?>"><?=e($h['code'])?></a></td><td><?=e(fdt($h['created_at']))?></td><td><?=e($h['product_name'])?></td><td><span class="badge b-<?=e($h['status'])?>"><?=e($statusLabels[$h['status']]??$h['status'])?></span></td><td><?=rp((int)$h['price'])?></td><td><?=rp((int)$h['discount'])?></td><td><?=e($h['pay_method']?:'—')?></td></tr><?php endforeach;?>
 </tbody></table></div>
</section>
<?php endif;?>
<section class="card" style="margin-top:1rem"><h2>Daftar pelanggan</h2><p class="hint">Maksimal 300 pelanggan ditampilkan. Ekspor CSV memuat seluruh pelanggan sesuai filter. Detail riwayat dibuka melalui tautan pada setiap baris.</p>
<div style="overflow-x:auto"><table class="table"><thead><tr><th>Pelanggan</th><th>Kontak</th><th>Pesanan</th><th>Transaksi dibayar</th><th>Total belanja</th><th>Pesanan terakhir</th><th>Riwayat</th></tr></thead><tbody>
<?php if(!$rows):?><tr><td colspan="7" class="hint">Tidak ada pelanggan yang cocok dengan filter.</td></tr><?php endif;?>
<?php foreach($rows as $r):?><tr>
 <td><b><?=e($r['buyer_name']?:'Tanpa nama')?></b><?php if($r['institution']):?><small><?=e($r['institution'])?></small><?php endif;?></td>
 <td><?php if($r['buyer_wa']):?><a class="link" href="https://wa.me/<?=e(preg_replace('/\D/','',$r['buyer_wa']))?>" target="_blank" rel="noopener"><?=e($r['buyer_wa'])?></a><?php endif;?><?php if($r['buyer_email']):?><small><?=e($r['buyer_email'])?></small><?php endif;?></td>
 <td><?=number_format((int)$r['orders_count'],0,',','.')?><?=((int)$r['orders_count']>=2?' · Berulang':'')?></td>
 <td><?=number_format((int)$r['paid_count'],0,',','.')?></td><td><b><?=rp((int)$r['revenue'])?></b></td><td><?=e(fdt($r['last_order']))?><small><?=e($statusLabels[$r['last_status']]??$r['last_status'])?></small></td>
 <td><a class="btn ghost sm" href="admin.php?p=customers&from=<?=e($from)?>&to=<?=e($to)?>&q=<?=urlencode($q)?>&type=<?=e($type)?>&sort=<?=e($sort)?>&customer=<?=e($r['customer_ref'])?>">Lihat</a></td>
</tr><?php endforeach;?>
</tbody></table></div></section>
<p class="hint" style="margin-top:1rem">Catatan: pelanggan diidentifikasi berdasarkan nomor WhatsApp yang dinormalisasi saat checkout. Email hanya menjadi identitas cadangan jika nomor WhatsApp kosong. Total belanja hanya menjumlahkan pesanan berstatus Dibayar atau Selesai. Data CRM dihitung dari tabel pesanan yang sudah ada; tidak ada tabel baru atau perubahan status transaksi.</p>
<?php }


/**
 * Phase 16: Coupon and promotion performance reporting.
 * Historical performance is calculated from immutable order coupon snapshots.
 */
function pg_promotions($pdo,$S){
  $defaultFrom='2000-01-01';$defaultTo=date('Y-m-d');
  $from=(string)($_GET['from']??$defaultFrom);$to=(string)($_GET['to']??$defaultTo);
  $df=DateTime::createFromFormat('!Y-m-d',$from);$dt=DateTime::createFromFormat('!Y-m-d',$to);
  if(!$df||!$dt||$df->format('Y-m-d')!==$from||$dt->format('Y-m-d')!==$to||$from>$to){$from=$defaultFrom;$to=$defaultTo;}
  $start=strtotime($from.' 00:00:00');$end=strtotime($to.' 23:59:59');
  $q=trim((string)($_GET['q']??''));
  $where="created_at BETWEEN ? AND ? AND TRIM(COALESCE(coupon_code,''))<>''";
  $args=[$start,$end];
  if($q!==''){$where.=' AND coupon_code LIKE ?';$args[]='%'.$q.'%';}
  $sql="SELECT coupon_code,COUNT(*) redemptions,
    SUM(CASE WHEN status IN ('dibayar','selesai') THEN 1 ELSE 0 END) paid_redemptions,
    SUM(CASE WHEN status='baru' THEN 1 ELSE 0 END) pending_redemptions,
    SUM(CASE WHEN status='batal' THEN 1 ELSE 0 END) cancelled_redemptions,
    COALESCE(SUM(CASE WHEN status IN ('dibayar','selesai') THEN discount ELSE 0 END),0) discount_paid,
    COALESCE(SUM(CASE WHEN status IN ('dibayar','selesai') THEN price ELSE 0 END),0) net_revenue,
    COALESCE(SUM(CASE WHEN status IN ('dibayar','selesai') THEN price+discount ELSE 0 END),0) gross_value,
    MAX(created_at) last_used
    FROM orders WHERE $where GROUP BY coupon_code ORDER BY redemptions DESC,net_revenue DESC";
  $st=$pdo->prepare($sql);$st->execute($args);$usedRows=$st->fetchAll();
  $usedMap=[];foreach($usedRows as $r)$usedMap[strtoupper($r['coupon_code'])]=$r;
  $activeCount=(int)val($pdo,"SELECT COUNT(*) FROM coupons WHERE active=1 AND (expires_at IS NULL OR expires_at>=?) AND (max_uses=0 OR used<max_uses)",[time()]);
  $totalRedemptions=0;$paidRedemptions=0;$discountPaid=0;$netRevenue=0;$grossValue=0;$pending=0;$cancelled=0;
  foreach($usedRows as $r){$totalRedemptions+=(int)$r['redemptions'];$paidRedemptions+=(int)$r['paid_redemptions'];$discountPaid+=(int)$r['discount_paid'];$netRevenue+=(int)$r['net_revenue'];$grossValue+=(int)$r['gross_value'];$pending+=(int)$r['pending_redemptions'];$cancelled+=(int)$r['cancelled_redemptions'];}
  $conversion=$totalRedemptions?round($paidRedemptions/$totalRedemptions*100,1):0;
  // Count customers with 2+ orders in the selected period, and those who used a coupon.
  $identity="CASE WHEN TRIM(COALESCE(buyer_wa,''))<>'' THEN CONCAT('wa:',TRIM(buyer_wa)) WHEN TRIM(COALESCE(buyer_email,''))<>'' THEN CONCAT('email:',LOWER(TRIM(buyer_email))) ELSE CONCAT('order:',id) END";
  $repeatSql="SELECT COUNT(*) FROM (
    SELECT $identity customer_key FROM orders
    WHERE created_at BETWEEN ? AND ?
    GROUP BY customer_key HAVING COUNT(*)>=2
  ) repeated_customers";
  $repeatSt=$pdo->prepare($repeatSql);$repeatSt->execute([$start,$end]);$repeatCustomers=(int)$repeatSt->fetchColumn();
  $couponRepeatSql="SELECT COUNT(*) FROM (
    SELECT $identity customer_key FROM orders
    WHERE created_at BETWEEN ? AND ?
    GROUP BY customer_key
    HAVING COUNT(*)>=2 AND SUM(CASE WHEN TRIM(COALESCE(coupon_code,''))<>'' THEN 1 ELSE 0 END)>0
  ) coupon_repeat_customers";
  $cr=$pdo->prepare($couponRepeatSql);$cr->execute([$start,$end]);$repeatCouponCustomers=(int)$cr->fetchColumn();
  $couponRows=$usedRows;
  // Include current coupons that have not been used in the selected period.
  $couponSt=$pdo->query("SELECT code,type,value,min_total,max_uses,used,expires_at,product_id,active,note FROM coupons ORDER BY id DESC");
  foreach($couponSt->fetchAll() as $c){
    if(!isset($usedMap[strtoupper($c['code'])])){
      $couponRows[]=['coupon_code'=>$c['code'],'redemptions'=>0,'paid_redemptions'=>0,'pending_redemptions'=>0,
        'cancelled_redemptions'=>0,'discount_paid'=>0,'net_revenue'=>0,'gross_value'=>0,'last_used'=>0,
        '_current'=>$c];
    }else{
      foreach($couponRows as &$row){if(strtoupper($row['coupon_code'])===strtoupper($c['code'])){$row['_current']=$c;break;}}unset($row);
    }
  }
  if($q!=='')$couponRows=array_values(array_filter($couponRows,fn($r)=>stripos((string)$r['coupon_code'],$q)!==false));
  $csvUrl='admin.php?p=promotions&from='.urlencode($from).'&to='.urlencode($to).'&q='.urlencode($q);
  pg_head('Analitik Promosi','Evaluasi pemakaian kode diskon, nilai potongan yang benar-benar diberikan, omzet transaksi, dan pembelian berulang.');?>
<section class="card" style="margin-bottom:1rem">
 <form method="get" class="g2" style="align-items:end"><input type="hidden" name="p" value="promotions">
  <div class="f"><label>Dari tanggal pesanan</label><input type="date" name="from" value="<?=e($from)?>" required></div>
  <div class="f"><label>Sampai tanggal pesanan</label><input type="date" name="to" value="<?=e($to)?>" required></div>
  <div class="f"><label>Cari kode kupon</label><input name="q" value="<?=e($q)?>" placeholder="Contoh: GURU20"></div>
  <div class="acts"><button class="btn sm">Terapkan filter</button></div>
 </form>
 <form method="post" style="margin-top:.8rem"><?=t()?><input type="hidden" name="from" value="<?=e($from)?>"><input type="hidden" name="to" value="<?=e($to)?>"><input type="hidden" name="q" value="<?=e($q)?>"><button class="btn ghost sm" name="a" value="promotions_export">Ekspor analitik CSV</button></form>
</section>
<div class="cards">
 <div class="card stat"><span>Kupon aktif saat ini</span><b><?=number_format($activeCount,0,',','.')?></b><small>Belum kedaluwarsa dan kuota belum habis</small></div>
 <div class="card stat"><span>Pesanan memakai kupon</span><b><?=number_format($totalRedemptions,0,',','.')?></b><small>Semua status pada periode pesanan</small></div>
 <div class="card stat"><span>Konversi menjadi pembayaran</span><b><?=number_format($conversion,1,',','.')?>%</b><small><?=$paidRedemptions?> dari <?=$totalRedemptions?> pesanan berkupon</small></div>
 <div class="card stat"><span>Diskon terealisasi</span><b><?=rp($discountPaid)?></b><small>Hanya transaksi dibayar/selesai</small></div>
 <div class="card stat"><span>Omzet bersih kupon</span><b><?=rp($netRevenue)?></b><small>Nilai price setelah diskon</small></div>
</div>
<div class="g2" style="margin-top:1rem;align-items:start">
 <section class="card"><h2>Efektivitas promosi</h2>
  <div class="row-item"><span class="grow">Nilai sebelum diskon</span><b><?=rp($grossValue)?></b></div>
  <div class="row-item"><span class="grow">Diskon terealisasi</span><b><?=rp($discountPaid)?></b></div>
  <div class="row-item"><span class="grow">Omzet bersih diterima</span><b><?=rp($netRevenue)?></b></div>
  <div class="row-item"><span class="grow">Pesanan menunggu pembayaran</span><b><?=$pending?></b></div>
  <div class="row-item"><span class="grow">Pesanan batal</span><b><?=$cancelled?></b></div>
 </section>
 <section class="card"><h2>Pembelian berulang</h2>
  <div class="row-item"><span class="grow">Pelanggan dengan 2+ pesanan</span><b><?=number_format($repeatCustomers,0,',','.')?></b></div>
  <div class="row-item"><span class="grow">Pelanggan berulang yang pernah memakai kupon</span><b><?=number_format($repeatCouponCustomers,0,',','.')?></b></div>
  <p class="hint" style="margin-top:.6rem">Dihitung berdasarkan identitas WhatsApp, atau email jika nomor kosong, dalam rentang tanggal yang dipilih.</p>
 </section>
</div>
<section class="card" style="margin-top:1rem"><h2>Kinerja per kode kupon</h2><p class="hint">Penggunaan dihitung dari snapshot `coupon_code` pada pesanan. Diskon dan omzet hanya dihitung dari transaksi Dibayar/Selesai.</p>
<div style="overflow-x:auto"><table class="table"><thead><tr><th>Kode</th><th>Pemakaian</th><th>Dibayar</th><th>Konversi</th><th>Diskon</th><th>Omzet bersih</th><th>Terakhir dipakai</th><th>Status saat ini</th></tr></thead><tbody>
<?php if(!$couponRows):?><tr><td colspan="8" class="hint">Belum ada pemakaian kupon yang sesuai filter.</td></tr><?php endif;?>
<?php foreach($couponRows as $r):$n=(int)$r['redemptions'];$pc=(int)$r['paid_redemptions'];$rate=$n?round($pc/$n*100,1):0;$c=$r['_current']??null;?>
<tr><td><b><?=e($r['coupon_code'])?></b><?php if($c):?><small><?=e($c['type']==='percent'?$c['value'].'%':rp((int)$c['value']))?> · min. <?=rp((int)$c['min_total'])?></small><?php endif;?></td>
<td><?=$n?></td><td><?=$pc?></td><td><?=number_format($rate,1,',','.')?>%</td><td><?=rp((int)$r['discount_paid'])?></td><td><b><?=rp((int)$r['net_revenue'])?></b></td><td><?=!empty($r['last_used'])?e(fdt($r['last_used'])):'—'?></td>
<td><?php if(!$c):?><span class="chip">Riwayat / kupon dihapus</span><?php elseif(!(int)$c['active']):?><span class="chip">Nonaktif</span><?php elseif($c['expires_at']&&(int)$c['expires_at']<time()):?><span class="chip">Kedaluwarsa</span><?php elseif($c['max_uses']&&(int)$c['used']>=(int)$c['max_uses']):?><span class="chip">Kuota habis</span><?php else:?><span class="chip">Aktif</span><?php endif;?></td></tr>
<?php endforeach;?>
</tbody></table></div></section>
<p class="hint" style="margin-top:1rem">Catatan interpretasi: rasio konversi adalah jumlah pesanan berkupon yang berstatus Dibayar/Selesai dibagi seluruh pesanan yang memakai kupon dalam periode ini. Ini bukan atribusi kausal—data tidak membuktikan bahwa kupon menjadi alasan pembelian. Pelanggan berulang dihitung dari seluruh pesanan pada periode filter, bukan hanya transaksi berkupon.</p>
<?php }


/**
 * Phase 17: Follow-up workspace. Customer messages are drafted in WhatsApp
 * and sent only after an admin explicitly opens and sends them.
 */

/**
 * Phase 18: operational notification center.
 * Read-only signals derived from orders, coupons and existing admin_logs.
 */
function pg_notifications($pdo,$S){
  $now=time();$day=$now-86400;$week=$now-7*86400;
  $newCount=(int)val($pdo,"SELECT COUNT(*) FROM orders WHERE created_at>=? AND status='baru'",[$day]);
  $paidCount=(int)val($pdo,"SELECT COUNT(*) FROM orders WHERE paid_at>=? AND status IN ('dibayar','selesai')",[$day]);
  $staleCount=(int)val($pdo,"SELECT COUNT(*) FROM orders WHERE status='baru' AND price>0 AND created_at<?",[$day]);
  $couponCount=(int)val($pdo,"SELECT COUNT(*) FROM coupons WHERE active=1 AND max_uses>0 AND used>=max_uses*0.8 AND used<max_uses AND (expires_at IS NULL OR expires_at>=?)",[$now]);
  $followCount=(int)val($pdo,"SELECT COUNT(*) FROM admin_logs WHERE action IN ('followup_payment','followup_delivery','followup_repeat') AND created_at>=?",[$week]);
  $newRows=$pdo->prepare("SELECT code,buyer_name,product_name,price,created_at FROM orders WHERE created_at>=? AND status='baru' ORDER BY created_at DESC LIMIT 8");$newRows->execute([$day]);$newRows=$newRows->fetchAll();
  $paidRows=$pdo->prepare("SELECT code,buyer_name,product_name,price,paid_at FROM orders WHERE paid_at>=? AND status IN ('dibayar','selesai') ORDER BY paid_at DESC LIMIT 8");$paidRows->execute([$day]);$paidRows=$paidRows->fetchAll();
  $staleRows=$pdo->prepare("SELECT code,buyer_name,product_name,price,created_at FROM orders WHERE status='baru' AND price>0 AND created_at<? ORDER BY created_at ASC LIMIT 8");$staleRows->execute([$day]);$staleRows=$staleRows->fetchAll();
  $couponRows=$pdo->prepare("SELECT code,used,max_uses,expires_at FROM coupons WHERE active=1 AND max_uses>0 AND used>=max_uses*0.8 AND used<max_uses AND (expires_at IS NULL OR expires_at>=?) ORDER BY (used/max_uses) DESC LIMIT 8");$couponRows->execute([$now]);$couponRows=$couponRows->fetchAll();
  $followRows=$pdo->prepare("SELECT username,action,detail,created_at FROM admin_logs WHERE action IN ('followup_payment','followup_delivery','followup_repeat') AND created_at>=? ORDER BY created_at DESC,id DESC LIMIT 8");$followRows->execute([$week]);$followRows=$followRows->fetchAll();
  pg_head('Pusat Notifikasi','Daftar sinyal operasional yang perlu diperiksa. Data bersumber dari pesanan, kupon, dan log admin.','<a class="btn ghost sm" href="admin.php?p=dashboard">Kembali ke ringkasan</a>');?>
  <div class="cards dash-stats" style="margin-bottom:1rem">
   <a class="card stat" href="#notifikasi-pesanan"><span>Pesanan baru · 24 jam</span><b><?=$newCount?></b><small>Belum diproses</small></a>
   <a class="card stat" href="#notifikasi-pembayaran"><span>Pembayaran berhasil · 24 jam</span><b><?=$paidCount?></b><small>Status dibayar atau selesai</small></a>
   <a class="card stat" href="#notifikasi-tertunda"><span>Belum dibayar · &gt;24 jam</span><b><?=$staleCount?></b><small>Perlu pemeriksaan</small></a>
   <a class="card stat" href="#notifikasi-kupon"><span>Kupon hampir habis</span><b><?=$couponCount?></b><small>Kuota terpakai minimal 80%</small></a>
   <a class="card stat" href="#notifikasi-followup"><span>Follow-up · 7 hari</span><b><?=$followCount?></b><small>Aktivitas yang dicatat admin</small></a>
  </div>
  <div class="g2" style="align-items:start">
   <section class="card" id="notifikasi-pesanan"><div class="dash-section-head"><h2>Pesanan baru</h2><a class="link" href="admin.php?p=orders&st=baru">Buka pesanan →</a></div>
   <?php if(!$newRows):?><p class="hint">Tidak ada pesanan baru dalam 24 jam terakhir.</p><?php else:foreach($newRows as $r):?><a class="row-item" href="admin.php?p=orders&q=<?=urlencode($r['code'])?>"><div class="grow"><b><?=e($r['code'])?> · <?=e($r['buyer_name'])?></b><div class="hint"><?=e($r['product_name'])?> · <?=rp((int)$r['price'])?></div><small class="hint"><?=fdt($r['created_at'])?></small></div><span class="badge b-baru">Baru</span></a><?php endforeach;endif;?>
   </section>
   <section class="card" id="notifikasi-pembayaran"><div class="dash-section-head"><h2>Pembayaran berhasil</h2><a class="link" href="admin.php?p=orders&st=dibayar">Buka pesanan →</a></div>
   <?php if(!$paidRows):?><p class="hint">Belum ada pembayaran berhasil dalam 24 jam terakhir.</p><?php else:foreach($paidRows as $r):?><a class="row-item" href="admin.php?p=orders&q=<?=urlencode($r['code'])?>"><div class="grow"><b><?=e($r['code'])?> · <?=e($r['buyer_name'])?></b><div class="hint"><?=e($r['product_name'])?> · <?=rp((int)$r['price'])?></div><small class="hint"><?=fdt($r['paid_at'])?></small></div><span class="badge b-dibayar">Dibayar</span></a><?php endforeach;endif;?>
   </section>
   <section class="card" id="notifikasi-tertunda"><div class="dash-section-head"><h2>Pesanan belum dibayar lebih dari 24 jam</h2><a class="link" href="admin.php?p=followups&type=payment">Buka follow-up →</a></div>
   <?php if(!$staleRows):?><p class="hint">Tidak ada pesanan tertunda pada kategori ini.</p><?php else:foreach($staleRows as $r):?><a class="row-item" href="admin.php?p=orders&q=<?=urlencode($r['code'])?>"><div class="grow"><b><?=e($r['code'])?> · <?=e($r['buyer_name'])?></b><div class="hint"><?=e($r['product_name'])?> · <?=rp((int)$r['price'])?></div><small class="hint">Dibuat <?=fdt($r['created_at'])?></small></div><span class="badge b-baru">Tertunda</span></a><?php endforeach;endif;?>
   </section>
   <section class="card" id="notifikasi-kupon"><div class="dash-section-head"><h2>Kupon hampir mencapai kuota</h2><a class="link" href="admin.php?p=coupons">Kelola kupon →</a></div>
   <?php if(!$couponRows):?><p class="hint">Tidak ada kupon aktif yang mendekati batas penggunaan.</p><?php else:foreach($couponRows as $r):?><div class="row-item"><div class="grow"><b><?=e($r['code'])?></b><div class="hint"><?=number_format((int)$r['used'],0,',','.')?> dari <?=number_format((int)$r['max_uses'],0,',','.')?> penggunaan</div><div class="prog"><i style="width:<?=min(100,round((int)$r['used']/max(1,(int)$r['max_uses'])*100))?>%"></i></div></div><span class="chip"><?=round((int)$r['used']/max(1,(int)$r['max_uses'])*100)?>%</span></div><?php endforeach;endif;?>
   <p class="hint">Kupon dengan kuota tanpa batas (0) tidak dimasukkan.</p>
   </section>
   <section class="card" id="notifikasi-followup"><div class="dash-section-head"><h2>Aktivitas follow-up</h2><a class="link" href="admin.php?p=followups">Buka follow-up →</a></div>
   <?php if(!$followRows):?><p class="hint">Belum ada aktivitas follow-up dalam 7 hari terakhir.</p><?php else:foreach($followRows as $r):$label=['followup_payment'=>'Pengingat pembayaran','followup_delivery'=>'Pemeriksaan akses','followup_repeat'=>'Pelanggan berulang'][$r['action']]??$r['action'];?><div class="row-item"><div class="grow"><b><?=e($label)?></b><div class="hint"><?=e($r['detail'])?></div><small class="hint"><?=e($r['username'])?> · <?=fdt($r['created_at'])?></small></div></div><?php endforeach;endif;?>
   </section>
  </div>
  <p class="dash-footnote">Pusat notifikasi ini membaca data saat halaman dibuka. Belum menggunakan push notification, polling otomatis, atau pengiriman pesan otomatis. Pembayaran tetap perlu diverifikasi sesuai prosedur yang berlaku.</p>
<?php }

function pg_followups($pdo,$S){
  $type=(string)($_GET['type']??'payment');
  if(!in_array($type,['payment','delivery','repeat'],true))$type='payment';
  $now=time();$base=base_url();
  $logRows=$pdo->query("SELECT action,detail,MAX(created_at) last_at FROM admin_logs
    WHERE action IN ('followup_payment','followup_delivery','followup_repeat')
    AND created_at>".($now-90*86400)." GROUP BY action,detail")->fetchAll();
  $logs=[];foreach($logRows as $lr)$logs[$lr['action'].'|'.$lr['detail']]=(int)$lr['last_at'];
  $cooldown=['payment'=>86400,'delivery'=>7*86400,'repeat'=>30*86400][$type];
  $action=['payment'=>'followup_payment','delivery'=>'followup_delivery','repeat'=>'followup_repeat'][$type];
  $rows=[];
  if($type==='payment'){
    $st=$pdo->prepare("SELECT * FROM orders WHERE status='baru' AND price>0 AND created_at<=?
      ORDER BY created_at ASC LIMIT 250");$st->execute([$now-86400]);$rows=$st->fetchAll();
  }elseif($type==='delivery'){
    $st=$pdo->prepare("SELECT * FROM orders WHERE status='dibayar' AND paid_at>0 AND paid_at<=?
      ORDER BY paid_at ASC LIMIT 250");$st->execute([$now-48*3600]);$rows=$st->fetchAll();
  }else{
    $st=$pdo->prepare("SELECT buyer_wa,MAX(buyer_name) buyer_name,MAX(buyer_email) buyer_email,
      COUNT(*) paid_orders,SUM(price) lifetime_value,MAX(paid_at) last_paid,
      SUBSTRING_INDEX(GROUP_CONCAT(code ORDER BY paid_at DESC),',',1) last_code,
      SUBSTRING_INDEX(GROUP_CONCAT(product_name ORDER BY paid_at DESC),',',1) last_product,
      SUBSTRING_INDEX(GROUP_CONCAT(view_key ORDER BY paid_at DESC),',',1) last_view_key
      FROM orders WHERE status IN ('dibayar','selesai') AND TRIM(COALESCE(buyer_wa,''))<>''
      GROUP BY buyer_wa HAVING COUNT(*)>=2 AND MAX(paid_at)<=?
      ORDER BY last_paid DESC LIMIT 250");
    $st->execute([$now-30*86400]);$rows=$st->fetchAll();
  }
  $visible=[];$recent=0;
  foreach($rows as $r){
    $detail=$type==='repeat'?(string)$r['buyer_wa']:(string)$r['code'];
    $last=$logs[$action.'|'.$detail]??0;
    $r['_followup_last']=$last;$r['_followup_wait']=$last>0&&($now-$last)<$cooldown;
    if($r['_followup_wait'])$recent++;
    $visible[]=$r;
  }
  $paymentCount=(int)val($pdo,"SELECT COUNT(*) FROM orders WHERE status='baru' AND price>0 AND created_at<=?",[$now-86400]);
  $deliveryCount=(int)val($pdo,"SELECT COUNT(*) FROM orders WHERE status='dibayar' AND paid_at>0 AND paid_at<=?",[$now-48*3600]);
  $repeatCount=(int)val($pdo,"SELECT COUNT(*) FROM (SELECT buyer_wa FROM orders WHERE status IN ('dibayar','selesai') AND TRIM(COALESCE(buyer_wa,''))<>'' GROUP BY buyer_wa HAVING COUNT(*)>=2 AND MAX(paid_at)<=?) x",[$now-30*86400]);
  $labels=['payment'=>'Pengingat pembayaran','delivery'=>'Pemeriksaan akses produk','repeat'=>'Pelanggan berulang'];
  pg_head('Follow-up pelanggan','Daftar tindak lanjut berdasarkan umur pesanan dan riwayat pembelian. Pesan WhatsApp disiapkan sebagai draft; admin tetap meninjau dan mengirim secara manual.');?>
<section class="card" style="margin-bottom:1rem">
 <div class="tabs">
  <a class="<?=$type==='payment'?'on':''?>" href="admin.php?p=followups&type=payment">Belum dibayar (<?=$paymentCount?>)</a>
  <a class="<?=$type==='delivery'?'on':''?>" href="admin.php?p=followups&type=delivery">Cek akses (<?=$deliveryCount?>)</a>
  <a class="<?=$type==='repeat'?'on':''?>" href="admin.php?p=followups&type=repeat">Pelanggan berulang (<?=$repeatCount?>)</a>
 </div>
 <p class="hint" style="margin-top:.7rem">
 <?php if($type==='payment'):?>Pesanan berstatus Baru, bernilai lebih dari nol, dan telah menunggu minimal 24 jam. Pengingat yang baru dicatat dalam 24 jam terakhir ditandai agar tidak dikirim berulang.<?php
 elseif($type==='delivery'):?>Pesanan berstatus Dibayar yang telah dibayar minimal 48 jam lalu. Gunakan untuk memastikan pelanggan dapat mengakses produk; follow-up yang dicatat dalam 7 hari terakhir ditandai.<?php
 else:?>Pelanggan dengan minimal dua transaksi dibayar/selesai dan tidak melakukan pembayaran baru selama minimal 30 hari. Follow-up yang dicatat dalam 30 hari terakhir ditandai.<?php endif;?>
 </p>
</section>
<div class="cards">
 <div class="card stat"><span><?=$labels[$type]?></span><b><?=number_format(count($visible),0,',','.')?></b><small>Daftar hasil filter saat ini</small></div>
 <div class="card stat"><span>Sudah di-follow-up baru-baru ini</span><b><?=number_format($recent,0,',','.')?></b><small>Ditandai berdasarkan log admin</small></div>
 <div class="card stat"><span>Perlu ditinjau</span><b><?=number_format(count($visible)-$recent,0,',','.')?></b><small>Belum ada follow-up dalam masa jeda</small></div>
</div>
<section class="card" style="margin-top:1rem"><h2><?=$labels[$type]?></h2>
<?php if(!$visible):?><p class="hint">Tidak ada pelanggan atau pesanan yang memenuhi kriteria saat ini.</p><?php endif;?>
<div class="list">
<?php foreach($visible as $r):
 if($type==='repeat'){
   $detail=(string)$r['buyer_wa'];$code=(string)$r['last_code'];$link=$base.'/status.php?k='.$r['last_view_key'];
   $msg='Halo '.$r['buyer_name'].', terima kasih telah beberapa kali menggunakan layanan '.$S['site_name'].'. Kami ingin menanyakan apakah ada kebutuhan produk atau layanan lain yang dapat kami bantu. Pesanan terakhir Anda '.$code.' ('.$r['last_product'].').';
   $date=(int)$r['last_paid'];$sub='Pembelian dibayar: '.(int)$r['paid_orders'].' · Total belanja: '.rp((int)$r['lifetime_value']);
 }else{
   $detail=(string)$r['code'];$link=$base.'/status.php?k='.$r['view_key'];
   if($type==='payment')$msg='Halo '.$r['buyer_name'].', kami ingin mengingatkan bahwa pesanan '.$r['code'].' ('.$r['product_name'].') senilai '.rp((int)$r['price']).' masih menunggu pembayaran. Informasi pesanan dan cara pembayaran dapat dilihat di '.$link.'. Jika sudah membayar, abaikan pesan ini.';
   else $msg='Halo '.$r['buyer_name'].', pembayaran pesanan '.$r['code'].' ('.$r['product_name'].') sudah kami terima. Apakah produk atau file yang Anda pesan sudah dapat diakses dengan baik? Silakan buka '.$link.' atau balas pesan ini jika membutuhkan bantuan.';
   $date=$type==='payment'?(int)$r['created_at']:(int)$r['paid_at'];
   $sub=$type==='payment'?'Menunggu pembayaran · Nilai: '.rp((int)$r['price']):'Dibayar · '.rp((int)$r['price']);
 }
 $wa=preg_replace('/\D/','',(string)$r['buyer_wa']);
 ?>
 <div class="row-item" style="align-items:flex-start">
  <div class="grow">
   <b><?=e($r['buyer_name'])?></b>
   <div class="hint"><?=e($type==='repeat'?$r['last_code']:$r['code'])?> · <?=e($type==='repeat'?$r['last_product']:$r['product_name'])?></div>
   <div class="hint"><?=e($sub)?> · <?=fdt($date)?></div>
   <div class="hint">WhatsApp: <?=e($r['buyer_wa'])?><?=$r['buyer_email']?' · '.e($r['buyer_email']):''?></div>
   <?php if($r['_followup_wait']):?><p class="hint" style="margin-top:.35rem">Follow-up terakhir dicatat <?=fdt($r['_followup_last'])?>. Tunggu masa jeda sebelum mengirim pesan berikutnya.</p><?php endif;?>
  </div>
  <div class="acts" style="flex-direction:column;align-items:flex-end">
   <?php if($wa!==''):?><a class="btn sm" target="_blank" rel="noopener" href="https://wa.me/<?=e($wa)?>?text=<?=urlencode($msg)?>">Buka WhatsApp</a><?php endif;?>
   <?php if(!$r['_followup_wait']):?><form method="post"><?=t()?><input type="hidden" name="kind" value="<?=e($type)?>"><input type="hidden" name="detail" value="<?=e($detail)?>"><button class="btn ghost sm" name="a" value="followup_log" onclick="return confirm('Catat follow-up setelah pesan benar-benar dikirim?')">Catat sudah dikirim</button></form><?php else:?><span class="chip">Masa jeda aktif</span><?php endif;?>
   <?php if($type!=='repeat'):?><a class="btn ghost sm" target="_blank" rel="noopener" href="<?=e($link)?>">Halaman pesanan</a><?php endif;?>
  </div>
 </div>
<?php endforeach;?>
</div></section>
<p class="hint" style="margin-top:1rem">Penting: sistem tidak mengirim pesan otomatis dan tidak menghubungi pelanggan tanpa tindakan admin. Tombol WhatsApp hanya membuka draft pesan. Klik “Catat sudah dikirim” setelah pesan benar-benar dikirim agar masa jeda follow-up tercatat. Pesan untuk pelanggan berulang harus relevan dan tidak dikirim sebagai promosi massal.</p>
<?php }


function pg_homeanalytics($pdo,$S){
  // Retensi 180 hari; pembersihan paling banyak sekali per sesi admin per hari.
  if(($_SESSION['home_events_cleanup_day']??'')!==date('Y-m-d')){
    try{$pdo->exec("DELETE FROM home_events WHERE event_day < DATE_SUB(CURDATE(), INTERVAL 180 DAY)");$_SESSION['home_events_cleanup_day']=date('Y-m-d');}catch(Throwable $e){}
  }
  $today=date('Y-m-d');
  $to=(string)($_GET['to']??$today);
  $from=(string)($_GET['from']??date('Y-m-d',strtotime('-29 days')));
  $validDate=function($v){$d=DateTime::createFromFormat('!Y-m-d',$v);return $d&&$d->format('Y-m-d')===$v;};
  if(!$validDate($from))$from=date('Y-m-d',strtotime('-29 days'));
  if(!$validDate($to))$to=$today;
  if($from>$to){$tmp=$from;$from=$to;$to=$tmp;}
  $range=$pdo->prepare('SELECT COUNT(*) FROM home_events WHERE event_day BETWEEN ? AND ?');
  $range->execute([$from,$to]);$total=(int)$range->fetchColumn();
  $eventStmt=$pdo->prepare('SELECT event_key,COUNT(*) AS total FROM home_events WHERE event_day BETWEEN ? AND ? GROUP BY event_key ORDER BY total DESC,event_key');
  $eventStmt->execute([$from,$to]);$events=$eventStmt->fetchAll();
  $map=[];foreach($events as $row)$map[$row['event_key']]=(int)$row['total'];
  $promoViews=$map['promo_impression']??0;$promoClicks=$map['promo_click']??0;
  $productImpressions=$map['product_impression']??0;$quickViews=$map['quick_view']??0;$detailClicks=$map['product_detail_click']??0;
  $topStmt=$pdo->prepare("SELECT target_id,MAX(target_label) AS product_name,
    SUM(event_key='product_impression') AS impressions,
    SUM(event_key='quick_view') AS quick_views,
    SUM(event_key='product_detail_click') AS detail_clicks,
    SUM(event_key IN ('wishlist_add','compare_add','share_click')) AS engagement
    FROM home_events WHERE event_day BETWEEN ? AND ? AND target_id>0
    AND event_key IN ('product_impression','quick_view','product_detail_click','wishlist_add','compare_add','share_click')
    GROUP BY target_id ORDER BY detail_clicks DESC,quick_views DESC,impressions DESC LIMIT 10");
  $topStmt->execute([$from,$to]);$top=$topStmt->fetchAll();
  $sectionStmt=$pdo->prepare("SELECT section_key,COUNT(*) AS total FROM home_events WHERE event_day BETWEEN ? AND ? AND section_key<>'' GROUP BY section_key ORDER BY total DESC LIMIT 8");
  $sectionStmt->execute([$from,$to]);$sections=$sectionStmt->fetchAll();
  $dailyStmt=$pdo->prepare('SELECT event_day,COUNT(*) AS total FROM home_events WHERE event_day BETWEEN ? AND ? GROUP BY event_day ORDER BY event_day');
  $dailyStmt->execute([$from,$to]);$dailyRows=$dailyStmt->fetchAll();$dailyMap=[];foreach($dailyRows as $r)$dailyMap[$r['event_day']]=(int)$r['total'];
  $days=[];$cursor=new DateTime($from);$last=new DateTime($to);$last->modify('+1 day');while($cursor<$last){$key=$cursor->format('Y-m-d');$days[$key]=$dailyMap[$key]??0;$cursor->modify('+1 day');}
  $paid=$pdo->prepare("SELECT COUNT(*) AS orders_count,COALESCE(SUM(price),0) AS revenue FROM orders WHERE status IN ('dibayar','selesai') AND paid_at>=? AND paid_at<?");
  $paid->execute([strtotime($from.' 00:00:00'),strtotime($to.' 00:00:00 +1 day')]);$paid=$paid->fetch()?:['orders_count'=>0,'revenue'=>0];
  $fmt=function($n){return number_format((int)$n,0,',','.');};
  pg_head('Analitik Beranda','Pantau interaksi pengunjung pada beranda. Data interaksi tidak menyimpan alamat IP, fingerprint, atau identitas pengunjung.');
  ?>
  <section class="card" style="margin-bottom:1rem">
   <form method="get" class="g3" style="align-items:end"><input type="hidden" name="p" value="homeanalytics">
    <div class="f"><label>Dari tanggal</label><input type="date" name="from" value="<?=e($from)?>"></div>
    <div class="f"><label>Sampai tanggal</label><input type="date" name="to" value="<?=e($to)?>"></div>
    <div class="f"><button class="btn">Terapkan filter</button></div>
   </form>
  </section>
  <div class="stats">
   <div class="stat"><span>Total interaksi</span><b><?=$fmt($total)?></b><small>Event tercatat</small></div>
   <div class="stat"><span>Tampilan produk</span><b><?=$fmt($productImpressions)?></b><small>Produk terlihat di layar</small></div>
   <div class="stat"><span>Pratinjau cepat</span><b><?=$fmt($quickViews)?></b><small>Quick view dibuka</small></div>
   <div class="stat"><span>Klik detail produk</span><b><?=$fmt($detailClicks)?></b><small>Menuju halaman produk</small></div>
   <div class="stat"><span>Banner dilihat</span><b><?=$fmt($promoViews)?></b><small>Impresi banner</small></div>
   <div class="stat"><span>Klik banner</span><b><?=$fmt($promoClicks)?></b><small><?=($promoViews>0?number_format($promoClicks/$promoViews*100,1,',','.').'% dari impresi':'Belum ada impresi')?></small></div>
   <div class="stat"><span>Pesanan dibayar / selesai</span><b><?=$fmt($paid['orders_count'])?></b><small>Seluruh situs, bukan atribusi beranda</small></div>
   <div class="stat"><span>Omzet pesanan dibayar</span><b>Rp <?=$fmt($paid['revenue'])?></b><small>Seluruh situs, bukan atribusi beranda</small></div>
  </div>
  <div class="g2" style="margin-top:1rem">
   <section class="card"><h2>Interaksi harian</h2><div style="display:grid;gap:.55rem;margin-top:1rem">
   <?php $maxDaily=max(1,max($days?:[0]));foreach($days as $day=>$count):?><div style="display:grid;grid-template-columns:90px 1fr 42px;gap:.6rem;align-items:center"><small><?=e(date('d/m',strtotime($day)))?></small><div style="height:9px;border-radius:99px;background:var(--soft);overflow:hidden"><i style="display:block;height:100%;width:<?=round($count/$maxDaily*100,2)?>%;background:var(--accent);border-radius:99px"></i></div><b style="text-align:right"><?= $fmt($count) ?></b></div><?php endforeach;?>
   </div></section>
   <section class="card"><h2>Jenis interaksi</h2><div class="table-wrap"><table><thead><tr><th>Event</th><th>Jumlah</th></tr></thead><tbody>
   <?php if(!$events):?><tr><td colspan="2" class="hint">Belum ada data pada periode ini.</td></tr><?php else:foreach($events as $row):?><tr><td><?=e(str_replace('_',' ',ucfirst($row['event_key'])))?></td><td><b><?=$fmt($row['total'])?></b></td></tr><?php endforeach;endif;?>
   </tbody></table></div></section>
  </div>
  <section class="card" style="margin-top:1rem"><h2>Produk dengan interaksi terbanyak</h2><p class="hint">Urutan berdasarkan klik detail, lalu pratinjau dan impresi. Angka menunjukkan interaksi, bukan jumlah pembeli.</p><div class="table-wrap"><table><thead><tr><th>Produk</th><th>Impresi</th><th>Pratinjau</th><th>Klik detail</th><th>Favorit / bandingkan / bagikan</th></tr></thead><tbody>
  <?php if(!$top):?><tr><td colspan="5" class="hint">Belum ada data produk.</td></tr><?php else:foreach($top as $row):?><tr><td><?=e($row['product_name']?:('Produk #'.$row['target_id']))?></td><td><?=$fmt($row['impressions'])?></td><td><?=$fmt($row['quick_views'])?></td><td><?=$fmt($row['detail_clicks'])?></td><td><?=$fmt($row['engagement'])?></td></tr><?php endforeach;endif;?>
  </tbody></table></div></section>
  <section class="card" style="margin-top:1rem"><h2>Bagian beranda yang paling aktif</h2><div class="table-wrap"><table><thead><tr><th>Bagian</th><th>Interaksi</th></tr></thead><tbody><?php if(!$sections):?><tr><td colspan="2" class="hint">Belum ada data.</td></tr><?php else:foreach($sections as $row):?><tr><td><?=e($row['section_key'])?></td><td><?=$fmt($row['total'])?></td></tr><?php endforeach;endif;?></tbody></table></div></section>
  <p class="hint" style="margin-top:1rem">Catatan: data mulai terkumpul setelah Phase 28 aktif. Pesanan dibayar dan omzet ditampilkan sebagai konteks bisnis keseluruhan; sistem tidak menghubungkan pengunjung anonim dengan pesanan tertentu.</p>
  <?php
}

function pg_pixel($pdo,$S){
  require_once __DIR__.'/../inc/home_content.php';$c=px_content($S);
  pg_head('Beranda','Ubah teks halaman depan.','<a class="btn ghost sm" href="/" target="_blank" rel="noopener">Lihat beranda</a>');
  echo '<form method="post" class="card stack">'.t().'<input type="hidden" name="a" value="pixelsave">';
  foreach(px_fields() as $k=>[$label,,$max]){
    echo '<div class="f"><label for="px_'.$k.'">'.e($label).'</label>';
    if($max>120)echo '<textarea id="px_'.$k.'" name="'.$k.'" rows="3" maxlength="'.$max.'">'.e($c[$k]).'</textarea>';
    else echo '<input id="px_'.$k.'" name="'.$k.'" maxlength="'.$max.'" value="'.e($c[$k]).'">';
    echo '</div>';
  }
  echo '<div class="savebar"><button class="btn">Simpan beranda</button></div></form>';
}
