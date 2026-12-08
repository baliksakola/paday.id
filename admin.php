<?php
require __DIR__.'/config.php';
require __DIR__.'/inc/content.php';

$_SESSION['t']=$_SESSION['t']??bin2hex(random_bytes(16));
header('Cache-Control: no-store');
if(!empty($_SESSION['admin'])&&time()-(int)($_SESSION['last_activity']??0)>1800){$_SESSION=['t'=>bin2hex(random_bytes(16))];}
$in=!empty($_SESSION['admin']);
if($in)$_SESSION['last_activity']=time();
$adminCount=(int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
$ip=$_SERVER['REMOTE_ADDR']??'0';
$err='';
function go(string $to='admin.php',string $msg=''):void{if($msg!=='')$_SESSION['fl']=$msg;header('Location: '.$to,true,303);exit;}
function token():string{return '<input type="hidden" name="t" value="'.e($_SESSION['t']).'">';}
function admin_row(PDO $pdo,int $id){$q=$pdo->prepare('SELECT * FROM admins WHERE id=?');$q->execute([$id]);return $q->fetch();}
function blocked(PDO $pdo,string $ip):bool{$q=$pdo->prepare('SELECT COUNT(*) FROM login_attempts WHERE ip=? AND ts>?');$q->execute([$ip,time()-900]);return (int)$q->fetchColumn()>=5;}
function fail(PDO $pdo,string $ip):void{$pdo->prepare('INSERT INTO login_attempts(ip,ts) VALUES(?,?)')->execute([$ip,time()]);}
function login(PDO $pdo,string $ip,int $id):void{$pdo->prepare('DELETE FROM login_attempts WHERE ip=?')->execute([$ip]);session_regenerate_id(true);$_SESSION=['admin'=>1,'uid'=>$id,'last_activity'=>time(),'t'=>bin2hex(random_bytes(16))];go();}

if($_SERVER['REQUEST_METHOD']==='POST'){
  if(!hash_equals($_SESSION['t'],(string)($_POST['t']??'')))$err='Sesi berakhir. Muat ulang lalu coba lagi.';
  else try{
    $a=(string)($_POST['a']??'');
    if($a==='setup'&&$adminCount===0){
      if(!preg_match('/^\w{3,50}$/',$_POST['u']??'')||strlen($_POST['p']??'')<12)throw new RuntimeException('Username 3-50 huruf/angka, password minimal 12 karakter.');
      $pdo->prepare('INSERT INTO admins(username,password_hash) VALUES(?,?)')->execute([$_POST['u'],password_hash($_POST['p'],PASSWORD_DEFAULT)]);
      login($pdo,$ip,(int)$pdo->lastInsertId());
    }elseif($a==='login'){
      if(blocked($pdo,$ip))throw new RuntimeException('Terlalu banyak percobaan. Coba lagi 15 menit lagi.');
      $q=$pdo->prepare('SELECT * FROM admins WHERE username=?');$q->execute([(string)($_POST['u']??'')]);$u=$q->fetch();
      if(!$u||!password_verify((string)($_POST['p']??''),$u['password_hash'])){fail($pdo,$ip);throw new RuntimeException('Username atau password salah.');}
      if(!empty($u['totp_on'])){session_regenerate_id(true);$_SESSION['pre2fa']=['uid'=>(int)$u['id'],'ts'=>time()];go();}
      login($pdo,$ip,(int)$u['id']);
    }elseif($a==='code'&&!empty($_SESSION['pre2fa'])){
      $pre=$_SESSION['pre2fa'];
      if(time()-$pre['ts']>300){unset($_SESSION['pre2fa']);throw new RuntimeException('Waktu habis. Masuk ulang.');}
      if(blocked($pdo,$ip))throw new RuntimeException('Terlalu banyak percobaan. Coba lagi 15 menit lagi.');
      $u=admin_row($pdo,$pre['uid']);$code=preg_replace('/\s/','',(string)($_POST['code']??''));
      if($u&&totp_verify((string)$u['totp_secret'],$code))login($pdo,$ip,(int)$u['id']);
      $backup=json_decode((string)($u['totp_backup']??''),true)?:[];$k=array_search(hash('sha256',$code),$backup,true);
      if($u&&$k!==false){unset($backup[$k]);$pdo->prepare('UPDATE admins SET totp_backup=? WHERE id=?')->execute([json_encode(array_values($backup)),$u['id']]);login($pdo,$ip,(int)$u['id']);}
      fail($pdo,$ip);throw new RuntimeException('Kode salah.');
    }elseif($in&&$a==='logout'){$_SESSION=[];session_destroy();go();
    }elseif($in&&$a==='profile'){
      $data=[];foreach(px_fields() as $k=>[,,$max])$data[$k]=mb_substr(trim((string)($_POST[$k]??'')),0,$max);
      $name=trim((string)($_POST['owner']??''));
      if($name===''||$data['role']==='')throw new RuntimeException('Nama dan peran utama wajib diisi.');
      $photo=upload_image($_FILES['photo']??[]);
      set_setting($pdo,'owner',mb_substr($name,0,80));
      set_setting($pdo,'px_home',json_encode($data,JSON_UNESCAPED_UNICODE));
      if($photo!=='')set_setting($pdo,'photo',$photo);elseif(!empty($_POST['nophoto']))set_setting($pdo,'photo','');
      foreach(['whatsapp','email','instagram','youtube','tiktok','github'] as $k)set_setting($pdo,$k,mb_substr(trim((string)($_POST[$k]??'')),0,200));
      go('admin.php','Profil disimpan.');
    }elseif($in&&$a==='post'){
      $id=(int)($_POST['id']??0);$title=mb_substr(trim((string)($_POST['title']??'')),0,200);$body=trim((string)($_POST['body']??''));
      if($title===''||$body==='')throw new RuntimeException('Judul dan isi wajib diisi.');
      $room=in_array($_POST['room']??'',['kelas','garasi'],true)?$_POST['room']:'';
      $data=[$title,mb_substr(trim((string)($_POST['excerpt']??'')),0,300),$body,$room,empty($_POST['published'])?0:1];
      $img=upload_image($_FILES['image']??[]);
      if($id)$pdo->prepare('UPDATE posts SET title=?,excerpt=?,body=?,room=?,published=? WHERE id=?')->execute([...$data,$id]);
      else{
        $slug=trim(preg_replace('/[^a-z0-9]+/','-',strtolower($title)),'-');$slug=substr($slug?:'catatan',0,90).'-'.bin2hex(random_bytes(3));
        $pdo->prepare('INSERT INTO posts(title,excerpt,body,room,published,slug,created_at) VALUES(?,?,?,?,?,?,?)')->execute([...$data,$slug,time()]);$id=(int)$pdo->lastInsertId();
      }
      if($img!=='')$pdo->prepare('UPDATE posts SET image=? WHERE id=?')->execute([$img,$id]);
      go('admin.php?p=tulisan','Tulisan disimpan.');
    }elseif($in&&$a==='delpost'){$pdo->prepare('UPDATE posts SET deleted_at=?,published=0 WHERE id=?')->execute([time(),(int)$_POST['id']]);go('admin.php?p=tulisan','Tulisan dihapus.');
    }elseif($in&&$a==='work'){
      $id=(int)($_POST['id']??0);$title=mb_substr(trim((string)($_POST['title']??'')),0,150);$url=mb_substr(trim((string)($_POST['url']??'')),0,255);
      if($title===''||!preg_match('~^https?://~i',$url))throw new RuntimeException('Isi judul dan tautan yang diawali https://');
      $img=upload_image($_FILES['image']??[]);$sort=(int)($_POST['sort']??0);
      if($id)$pdo->prepare('UPDATE links SET title=?,url=?,sort=? WHERE id=?')->execute([$title,$url,$sort,$id]);
      else{$pdo->prepare('INSERT INTO links(title,url,sort) VALUES(?,?,?)')->execute([$title,$url,$sort]);$id=(int)$pdo->lastInsertId();}
      if($img!=='')$pdo->prepare('UPDATE links SET image=? WHERE id=?')->execute([$img,$id]);
      go('admin.php?p=karya','Karya disimpan.');
    }elseif($in&&$a==='delwork'){$pdo->prepare('DELETE FROM links WHERE id=?')->execute([(int)$_POST['id']]);go('admin.php?p=karya','Karya dihapus.');
    }elseif($in&&in_array($a,['password','2faon','2faoff'],true)){
      $u=admin_row($pdo,(int)$_SESSION['uid']);
      if(!$u||!password_verify((string)($_POST['old']??''),$u['password_hash']))throw new RuntimeException('Password saat ini salah.');
      if($a==='password'){
        if(strlen($_POST['new']??'')<12)throw new RuntimeException('Password baru minimal 12 karakter.');
        $pdo->prepare('UPDATE admins SET password_hash=? WHERE id=?')->execute([password_hash($_POST['new'],PASSWORD_DEFAULT),$u['id']]);go('admin.php?p=akun','Password diganti.');
      }
      if($a==='2faoff'){$pdo->prepare('UPDATE admins SET totp_on=0,totp_secret=NULL,totp_backup=NULL WHERE id=?')->execute([$u['id']]);go('admin.php?p=akun','Verifikasi dua langkah dimatikan.');}
      $secret=(string)($_SESSION['newsecret']??'');
      if($secret===''||!totp_verify($secret,(string)($_POST['code']??'')))throw new RuntimeException('Kode dari aplikasi autentikator tidak cocok.');
      $codes=[];for($i=0;$i<8;$i++)$codes[]=str_pad((string)random_int(0,99999999),8,'0',STR_PAD_LEFT);
      $pdo->prepare('UPDATE admins SET totp_on=1,totp_secret=?,totp_backup=? WHERE id=?')->execute([$secret,json_encode(array_map(fn($c)=>hash('sha256',$c),$codes)),$u['id']]);
      unset($_SESSION['newsecret']);go('admin.php?p=akun','Aktif. Catat kode cadangan ini (hanya tampil sekali): '.implode(' ',$codes));
    }
  }catch(RuntimeException $x){$err=$x->getMessage();}
}

$p=in_array($_GET['p']??'',['tulisan','karya','akun'],true)?$_GET['p']:'profil';
$msg=$_SESSION['fl']??'';unset($_SESSION['fl']);
$s=settings($pdo);
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Admin · PADAY.ID</title><link rel="stylesheet" href="assets/pd.css?v=<?=@filemtime(__DIR__.'/assets/pd.css')?>"></head><body class="adm">
<header class="top"><a class="logo" href="admin.php">PADAY.ID</a><?php if($in):?><nav aria-label="Menu admin"><?php foreach(['profil'=>'Profil','tulisan'=>'Tulisan','karya'=>'Karya','akun'=>'Akun'] as $k=>$l):?><a class="<?=$p===$k?'on':''?>" href="admin.php?p=<?=$k?>"><?=$l?></a><?php endforeach;?><a href="/" target="_blank" rel="noopener">Lihat situs</a></nav><?php endif;?></header>
<main class="wrap">
<?php if($msg):?><p class="flash"><?=e($msg)?></p><?php endif; if($err):?><p class="flash err"><?=e($err)?></p><?php endif;?>
<?php if(!$in&&!empty($_SESSION['pre2fa'])):?>
<form method="post" class="box"><?=token()?><input type="hidden" name="a" value="code"><h1>Kode verifikasi</h1><label>Kode 6 digit atau kode cadangan<input name="code" inputmode="numeric" autocomplete="one-time-code" required autofocus></label><button class="btn">Masuk</button></form>
<?php elseif(!$in):?>
<form method="post" class="box"><?=token()?><input type="hidden" name="a" value="<?=$adminCount?'login':'setup'?>"><h1><?=$adminCount?'Masuk':'Buat admin'?></h1><label>Username<input name="u" required autocomplete="username"></label><label>Password<input type="password" name="p" required></label><button class="btn">Lanjut</button></form>
<?php elseif($p==='profil'):$c=px_content($s);?>
<h1>Profil</h1><p class="lead">Inilah yang dilihat orang saat membuka paday.id.</p>
<form method="post" enctype="multipart/form-data" class="box"><?=token()?><input type="hidden" name="a" value="profile">
<label>Nama<input name="owner" maxlength="80" required value="<?=e($s['owner']??'')?>"></label>
<label>Foto (kosongkan untuk avatar piksel)<input type="file" name="photo" accept="image/*"></label>
<?php if(!empty($s['photo'])):?><label><span><input type="checkbox" name="nophoto" value="1"> Hapus foto, pakai avatar piksel</span></label><?php endif;?>
<?php foreach(px_fields() as $k=>[$label,,$max]):?><label><?=e($label)?><?php if($max>150):?><textarea name="<?=$k?>" rows="3" maxlength="<?=$max?>"><?=e($c[$k])?></textarea><?php else:?><input name="<?=$k?>" maxlength="<?=$max?>" value="<?=e($c[$k])?>"><?php endif;?></label><?php endforeach;?>
<h2>Kontak (kosongkan yang tidak ingin tampil)</h2>
<?php foreach(['whatsapp'=>'WhatsApp','email'=>'Email','instagram'=>'Instagram (https://…)','youtube'=>'YouTube (https://…)','tiktok'=>'TikTok (https://…)','github'=>'GitHub (https://…)'] as $k=>$l):?><label><?=$l?><input name="<?=$k?>" maxlength="200" value="<?=e($s[$k]??'')?>"></label><?php endforeach;?>
<button class="btn">Simpan profil</button></form>
<?php elseif($p==='tulisan'):$q=$pdo->prepare('SELECT * FROM posts WHERE id=? AND deleted_at IS NULL');$q->execute([(int)($_GET['id']??0)]);$r=$q->fetch()?:['id'=>0,'title'=>'','excerpt'=>'','body'=>'','room'=>'','published'=>1];
if($err&&$_SERVER['REQUEST_METHOD']==='POST')$r=array_merge($r,array_intersect_key($_POST,$r));?>
<h1><?=$r['id']?'Ubah tulisan':'Tulisan baru'?></h1>
<form method="post" enctype="multipart/form-data" class="box"><?=token()?><input type="hidden" name="a" value="post"><input type="hidden" name="id" value="<?=(int)$r['id']?>">
<label>Judul<input name="title" maxlength="200" required value="<?=e($r['title'])?>"></label>
<label>Tampil juga di<select name="room"><?php foreach([''=>'Catatan saja','kelas'=>'Kelas','garasi'=>'Garasi'] as $k=>$l):?><option value="<?=$k?>"<?=$r['room']===$k?' selected':''?>><?=$l?></option><?php endforeach;?></select></label>
<label>Ringkasan (boleh kosong)<input name="excerpt" maxlength="300" value="<?=e($r['excerpt'])?>"></label>
<label>Isi (baris "## " jadi judul, "- " jadi daftar)<textarea name="body" rows="12" required><?=e($r['body'])?></textarea></label>
<label>Gambar (boleh kosong)<input type="file" name="image" accept="image/*"></label>
<label><span><input type="checkbox" name="published" value="1"<?=$r['published']?' checked':''?>> Tampilkan di situs</span></label>
<button class="btn">Simpan tulisan</button></form>
<?php foreach($pdo->query('SELECT id,title,published FROM posts WHERE deleted_at IS NULL ORDER BY created_at DESC') as $row):?><div class="row"><a href="admin.php?p=tulisan&amp;id=<?=(int)$row['id']?>"><?=e($row['title'])?><?=$row['published']?'':' (draf)'?></a><form method="post" onsubmit="return confirm('Hapus tulisan ini?')"><?=token()?><input type="hidden" name="a" value="delpost"><input type="hidden" name="id" value="<?=(int)$row['id']?>"><button class="btn danger">Hapus</button></form></div><?php endforeach;?>
<?php elseif($p==='karya'):$q=$pdo->prepare('SELECT * FROM links WHERE id=?');$q->execute([(int)($_GET['id']??0)]);$r=$q->fetch()?:['id'=>0,'title'=>'','url'=>'','sort'=>0];?>
<h1><?=$r['id']?'Ubah karya':'Karya baru'?></h1>
<form method="post" enctype="multipart/form-data" class="box"><?=token()?><input type="hidden" name="a" value="work"><input type="hidden" name="id" value="<?=(int)$r['id']?>">
<label>Judul<input name="title" maxlength="150" required value="<?=e($r['title'])?>"></label><label>Tautan<input name="url" type="url" required value="<?=e($r['url'])?>"></label><label>Urutan<input name="sort" type="number" value="<?=(int)$r['sort']?>"></label><label>Gambar (boleh kosong)<input type="file" name="image" accept="image/*"></label><button class="btn">Simpan karya</button></form>
<?php foreach($pdo->query('SELECT id,title FROM links ORDER BY sort,id') as $row):?><div class="row"><a href="admin.php?p=karya&amp;id=<?=(int)$row['id']?>"><?=e($row['title'])?></a><form method="post" onsubmit="return confirm('Hapus karya ini?')"><?=token()?><input type="hidden" name="a" value="delwork"><input type="hidden" name="id" value="<?=(int)$row['id']?>"><button class="btn danger">Hapus</button></form></div><?php endforeach;?>
<?php else:$u=admin_row($pdo,(int)$_SESSION['uid']);?>
<h1>Akun</h1>
<form method="post" class="box"><?=token()?><input type="hidden" name="a" value="password"><label>Password saat ini<input type="password" name="old" required></label><label>Password baru (minimal 12)<input type="password" name="new" required minlength="12"></label><button class="btn">Ganti password</button></form>
<?php if(!empty($u['totp_on'])):?><form method="post" class="box"><?=token()?><input type="hidden" name="a" value="2faoff"><h2>Verifikasi dua langkah: aktif</h2><label>Password saat ini<input type="password" name="old" required></label><button class="btn danger">Matikan</button></form>
<?php else:$_SESSION['newsecret']=$_SESSION['newsecret']??b32enc(random_bytes(20));?><form method="post" class="box"><?=token()?><input type="hidden" name="a" value="2faon"><h2>Verifikasi dua langkah (disarankan)</h2><p>Masukkan kunci ini di aplikasi autentikator: <code><?=e($_SESSION['newsecret'])?></code></p><label>Kode 6 digit<input name="code" inputmode="numeric" required></label><label>Password saat ini<input type="password" name="old" required></label><button class="btn">Aktifkan</button></form><?php endif;?>
<form method="post"><?=token()?><input type="hidden" name="a" value="logout"><button class="btn ghost">Keluar</button></form>
<?php endif;?>
</main></body></html>
