<?php
require __DIR__ . '/app/bootstrap.php';
$error='';$success=false;
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 if(trim((string)($_POST['website']??''))!==''){$success=true;}
 else{
  $now=time();$last=(int)($_SESSION['_contact_last']??0);
  $name=trim((string)($_POST['name']??''));$email=trim((string)($_POST['email']??''));
  $subject=trim((string)($_POST['subject']??''));$message=trim((string)($_POST['message']??''));
  if($now-$last<45){$error='Mohon tunggu sebentar sebelum mengirim pesan berikutnya.';}
  elseif($name===''||mb_strlen($name)>120){$error='Nama wajib diisi (maksimal 120 karakter).';}
  elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)||mb_strlen($email)>190){$error='Alamat email belum valid.';}
  elseif(mb_strlen($subject)>180){$error='Subjek terlalu panjang.';}
  elseif(mb_strlen($message)<10||mb_strlen($message)>5000){$error='Pesan harus terdiri dari 10 sampai 5.000 karakter.';}
  else{
   try{db()->prepare('INSERT INTO contact_messages(sender_name,sender_email,subject,message) VALUES(?,?,?,?)')->execute([$name,$email,$subject,$message]);$_SESSION['_contact_last']=$now;$success=true;}
   catch(Throwable $e){$error='Pesan belum dapat disimpan. Silakan coba lagi nanti.';}
  }
 }
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="description" content="Hubungi PADAY.ID"><title>Contact — PADAY.ID</title><?=theme_head()?><link rel="stylesheet" href="<?=url('assets/style.css')?>"></head><body><header class="top"><div class="wrap nav"><a class="brand" href="<?=url()?>">PADAY<span>.ID</span></a><?=site_tools()?><a class="admin-link" href="<?=url()?>">← KEMBALI</a></div></header><main class="wrap article"><small>OPEN CHANNEL / CONTACT</small><h1>Let's talk<span style="color:var(--accent,#c7f36b)">.</span></h1><p class="muted">Punya pertanyaan tentang matematika, kolaborasi projek, atau sekadar ingin menyapa? Kirim pesan melalui formulir ini.</p><div class="panel"><?php if($success):?><div class="notice">Pesan berhasil dikirim. Terima kasih sudah menghubungi PADAY.ID!</div><a class="read" href="<?=url()?>">← KEMBALI KE HOMEPAGE</a><?php else:?><?php if($error):?><div class="notice error"><?=e($error)?></div><?php endif?><form method="post"><?=csrf_field()?><div class="field"><label>NAMA</label><input name="name" maxlength="120" required value="<?=e((string)($_POST['name']??''))?>"></div><div class="field"><label>EMAIL</label><input type="email" name="email" maxlength="190" required value="<?=e((string)($_POST['email']??''))?>"></div><div class="field"><label>SUBJEK</label><input name="subject" maxlength="180" value="<?=e((string)($_POST['subject']??''))?>"></div><div class="field"><label>PESAN</label><textarea name="message" rows="7" minlength="10" maxlength="5000" required><?=e((string)($_POST['message']??''))?></textarea></div><div class="honeypot" aria-hidden="true"><label>Leave this field empty</label><input name="website" tabindex="-1" autocomplete="off"></div><button class="admin-btn">KIRIM PESAN ↗</button></form><?php endif?></div></main><footer class="footer"><div class="wrap">© <?=date('Y')?> PADAY.ID · THINK. RIDE. CREATE.</div></footer><script src="<?=url('assets/app.js')?>"></script></body></html>