<?php
define('ADM',1);
require 'config.php'; require 'adm/lib.php';
// Legacy GET logout links must never destroy a session; logout is POST + CSRF only.
if(isset($_GET['out'])){header('Location: admin.php',true,303);exit;}
$_SESSION['t']=$_SESSION['t']??bin2hex(random_bytes(16));

// Database schema upgrades are versioned and handled once by config.php.

$n=(int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
$in=!empty($_SESSION['admin']);$role=$_SESSION['role']??'admin';
// Admin sessions expire after 30 minutes of inactivity.
if($in){
  $last=(int)($_SESSION['last_activity']??0);
  if($last>0 && time()-$last>1800){
    $_SESSION=[];
    if(ini_get('session.use_cookies')){
      $cp=session_get_cookie_params();
      setcookie(session_name(),'',time()-42000,$cp['path']??'/',$cp['domain']??'',$cp['secure']??false,$cp['httponly']??true);
    }
    session_destroy();
    header('Location: admin.php?expired=1',true,303);exit;
  }
  $_SESSION['last_activity']=time();
}
if(!headers_sent()){header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');header('Pragma: no-cache');}
$p=preg_replace('/[^a-z]/','',$_GET['p']??'dashboard');
$msg='';$err='';$redir=null;
function login_blocked($pdo,$ip){return (int)val($pdo,'SELECT COUNT(*) FROM login_attempts WHERE ip=? AND ts>?',[$ip,time()-900])>=5;}
function login_fail($pdo,$ip){
  $now=time();
  $pdo->prepare('INSERT INTO login_attempts(ip,ts) VALUES(?,?)')->execute([$ip,$now]);
  try{$pdo->prepare("INSERT INTO admin_logs(admin_id,username,action,detail,ip,created_at) VALUES(NULL,'SYSTEM','login_failed','Percobaan autentikasi gagal',?,?)")->execute([$ip,$now]);}catch(Throwable $e){}
}
function admin_log($pdo,$action,$detail=''){try{$u=$pdo->prepare('SELECT username FROM admins WHERE id=?');$u->execute([$_SESSION['uid']??0]);$name=(string)($u->fetchColumn()?:'');$pdo->prepare('INSERT INTO admin_logs(admin_id,username,action,detail,ip,created_at) VALUES(?,?,?,?,?,?)')->execute([$_SESSION['uid']??null,$name,$action,mb_substr($detail,0,255),$_SERVER['REMOTE_ADDR']??'',time()]);}catch(Throwable $e){}}
function finish_login($pdo,$ip,$uid){$pdo->prepare('DELETE FROM login_attempts WHERE ip=?')->execute([$ip]);session_regenerate_id(true);unset($_SESSION['pre2fa']);$_SESSION['uid']=(int)$uid;$_SESSION['admin']=1;$_SESSION['role']=(string)(val($pdo,'SELECT role FROM admins WHERE id=?',[$uid])?:'admin');$_SESSION['last_activity']=time();$_SESSION['t']=bin2hex(random_bytes(16));admin_log($pdo,'login','Login berhasil');go('admin.php');}
function make_backup(){$codes=[];$hs=[];for($i=0;$i<8;$i++){$c=str_pad((string)random_int(0,99999999),8,'0',STR_PAD_LEFT);$codes[]=$c;$hs[]=hash('sha256',$c);}return [$codes,$hs];}

if($_SERVER['REQUEST_METHOD']==='POST'){
  if(!hash_equals($_SESSION['t'],$_POST['t']??''))die('Token tidak valid. Muat ulang halaman lalu coba lagi.');
  $a=$_POST['a']??'';$ip=$_SERVER['REMOTE_ADDR']??'0';
  if($a==='logout' && $in){
    admin_log($pdo,'logout','Keluar dari dashboard');
    $_SESSION=[];
    if(ini_get('session.use_cookies')){
      $cp=session_get_cookie_params();
      setcookie(session_name(),'',time()-42000,$cp['path']??'/',$cp['domain']??'',$cp['secure']??false,$cp['httponly']??true);
    }
    session_destroy();header('Location: admin.php',true,303);exit;
  }elseif($a==='setup'&&$n===0){
    if(strlen($_POST['p']??'')<12||!preg_match('/^\w{3,50}$/',$_POST['u']??''))$err='Username 3-50 karakter, password minimal 12 karakter.';
    else{$pdo->prepare('INSERT INTO admins(username,password_hash) VALUES(?,?)')->execute([$_POST['u'],password_hash($_POST['p'],PASSWORD_DEFAULT)]);
      session_regenerate_id(true);$_SESSION['uid']=(int)$pdo->lastInsertId();$_SESSION['admin']=1;$_SESSION['role']='admin';$_SESSION['last_activity']=time();$_SESSION['t']=bin2hex(random_bytes(16));go('admin.php');}
  }elseif($a==='login'){
    try{$pdo->exec('DELETE FROM login_attempts WHERE ts<'.(time()-86400));}catch(Throwable $e){}
    if(login_blocked($pdo,$ip))$err='Terlalu banyak percobaan gagal. Coba lagi dalam 15 menit.';
    else{
      $st=$pdo->prepare('SELECT * FROM admins WHERE username=?');$st->execute([$_POST['u']??'']);$u=$st->fetch();
      if($u&&password_verify($_POST['p']??'',$u['password_hash'])){
        if(password_needs_rehash($u['password_hash'],PASSWORD_DEFAULT)){
          $pdo->prepare('UPDATE admins SET password_hash=? WHERE id=?')->execute([password_hash($_POST['p'],PASSWORD_DEFAULT),$u['id']]);
        }
        if(!empty($u['totp_on'])){session_regenerate_id(true);$_SESSION['pre2fa']=['uid'=>(int)$u['id'],'ts'=>time()];go('admin.php');}
        finish_login($pdo,$ip,$u['id']);}
      login_fail($pdo,$ip);$err='Username atau password salah.';
    }
  }elseif($a==='login2'&&!empty($_SESSION['pre2fa'])){
    $pre=$_SESSION['pre2fa'];
    if(time()-$pre['ts']>300){unset($_SESSION['pre2fa']);$err='Waktu habis. Masuk ulang.';}
    elseif(login_blocked($pdo,$ip))$err='Terlalu banyak percobaan gagal. Coba lagi dalam 15 menit.';
    else{
      $st=$pdo->prepare('SELECT * FROM admins WHERE id=?');$st->execute([$pre['uid']]);$u=$st->fetch();$code=trim((string)($_POST['code']??''));$ok=false;
      if($u&&totp_verify((string)$u['totp_secret'],$code))$ok=true;
      elseif($u&&preg_match('/^\d{8}$/',preg_replace('/\s/','',$code))){$bk=json_decode((string)$u['totp_backup'],true)?:[];$h=hash('sha256',preg_replace('/\s/','',$code));$k=array_search($h,$bk,true);
        if($k!==false){unset($bk[$k]);$pdo->prepare('UPDATE admins SET totp_backup=? WHERE id=?')->execute([json_encode(array_values($bk)),$u['id']]);$ok=true;}}
      if($ok)finish_login($pdo,$ip,$u['id']);
      login_fail($pdo,$ip);$err='Kode salah. Coba lagi.';
    }
  }elseif($a==='cancel2fa'){unset($_SESSION['pre2fa']);go('admin.php');
  }elseif($in){
    if($role!=='admin'&&in_array($a,['settings','backup','export','optimize','account_save','account_2fa','audit_export'],true)){$err='Aksi ini hanya tersedia untuk admin utama.';}
    elseif($a==='settings'){
      $cur=settings($pdo);
      $up=$pdo->prepare('INSERT INTO settings(k,v) VALUES(?,?) ON DUPLICATE KEY UPDATE v=VALUES(v)');
      foreach(['site_name','owner','tagline','about','bank_info','pay_note','tg_chat'] as $k)if(isset($_POST[$k]))$up->execute([$k,trim($_POST[$k])]);
      foreach(home_copy_defaults() as $copyKey=>$copyDefault)if(isset($_POST[$copyKey]))$up->execute([$copyKey,mb_substr(trim((string)$_POST[$copyKey]),0,4000)]);
      // Pengaturan banner promosi beranda (tanpa perubahan skema database).
      if(isset($_POST['home_promo_on'])){
        $promoOn=!empty($_POST['home_promo_on'])?'1':'0';
        $up->execute(['home_promo_on',$promoOn]);
      }
      foreach(['home_promo_title'=>160,'home_promo_text'=>600,'home_promo_cta'=>60] as $pk=>$maxLen){
        if(isset($_POST[$pk]))$up->execute([$pk,mb_substr(trim((string)$_POST[$pk]),0,$maxLen)]);
      }
      if(isset($_POST['home_promo_url'])){
        $pu=trim((string)$_POST['home_promo_url']);
        $safePromoUrl=$pu==='' || (preg_match('~^https://~i',$pu)&&filter_var($pu,FILTER_VALIDATE_URL)) || (!preg_match('~^[a-z][a-z0-9+.-]*:|^//~i',$pu)&&!preg_match('~[\\\r\n]~',$pu));
        if($safePromoUrl)$up->execute(['home_promo_url',mb_substr($pu,0,500)]);
        else $err='Tautan promosi harus berupa URL HTTPS atau alamat relatif situs.';
      }
      if(isset($_POST['home_promo_end'])){
        $pe=trim((string)$_POST['home_promo_end']);
        if($pe==='')$up->execute(['home_promo_end','']);
        else{$dt=DateTime::createFromFormat('!Y-m-d\TH:i',$pe,new DateTimeZone('Asia/Jakarta'));$validDate=$dt&&$dt->format('Y-m-d\TH:i')===$pe;
          if($validDate)$up->execute(['home_promo_end',$pe]);else $err='Format waktu akhir promosi tidak valid.';}
      }
      if(isset($_POST['site_name'])&&trim($_POST['site_name'])==='')$err='Nama situs tidak boleh kosong.';
      if(isset($_POST['whatsapp'])){$w=preg_replace('/\D/','',$_POST['whatsapp']);if(strpos($w,'0')===0)$w='62'.substr($w,1);$up->execute(['whatsapp',$w]);}
      foreach(['instagram','youtube','tiktok','facebook'] as $k)if(isset($_POST[$k])){$v=trim($_POST[$k]);
        if($v===''||preg_match('~^https?://~i',$v))$up->execute([$k,$v]);else $err='Tautan media sosial harus diawali https://';}
      if(isset($_POST['email'])){$v=trim($_POST['email']);if($v===''||filter_var($v,FILTER_VALIDATE_EMAIL))$up->execute(['email',$v]);else $err='Format email tidak valid.';}
      if(!empty($_POST['tg_token']))$up->execute(['tg_token',trim($_POST['tg_token'])]);
      if(!empty($_POST['tg_clear'])){$up->execute(['tg_token','']);$up->execute(['tg_chat','']);}
      foreach(['mail_on','mt_on'] as $k)if(isset($_POST[$k]))$up->execute([$k,$_POST[$k]?'1':'0']);
      if(isset($_POST['mail_from'])){$mf=trim($_POST['mail_from']);if($mf===''||filter_var($mf,FILTER_VALIDATE_EMAIL))$up->execute(['mail_from',$mf]);else $err='Alamat email pengirim tidak valid.';}
      if(isset($_POST['mt_env'])&&in_array($_POST['mt_env'],['sandbox','production'],true))$up->execute(['mt_env',$_POST['mt_env']]);
      if(!empty($_POST['mt_key']))$up->execute(['mt_key',trim($_POST['mt_key'])]);
      if(!empty($_POST['mt_clear'])){$up->execute(['mt_key','']);$up->execute(['mt_on','0']);}
      if(isset($_POST['dl_days']))$up->execute(['dl_days',(string)max(1,min(365,(int)$_POST['dl_days']))]);
      if(isset($_POST['dl_max']))$up->execute(['dl_max',(string)max(1,min(50,(int)$_POST['dl_max']))]);
      if(isset($_POST['theme'])&&isset(themes()[$_POST['theme']]))$up->execute(['theme',$_POST['theme']]);
      // Pengaturan visual global yang benar-benar diterapkan pada frontend publik.
      $visualLists=[
        'site_mode'=>['light','dark'],
        'site_font'=>['manrope','inter','outfit','space-grotesk','nunito','system'],
        'site_font_size'=>['16','17','18','19','20','21','22'],
        'site_shape'=>['sharp','soft','round'],
        'site_content_width'=>['compact','standard','wide'],
        'site_layout'=>['editorial','bento','centered']
      ];
      $bumpSiteModeRevision=false;
      foreach($visualLists as $vk=>$allowed){
        if(isset($_POST[$vk])){
          $vv=(string)$_POST[$vk];
          if(in_array($vv,$allowed,true)){
            $up->execute([$vk,$vv]);
            if($vk==='site_mode')$bumpSiteModeRevision=true;
          }else $err='Pengaturan tampilan tidak valid: '.$vk.'.';
        }
      }
      // Mode value is already persisted above; invalidate old browser overrides even if a later, unrelated field reports an error.
      if($bumpSiteModeRevision){$rev=max(1,(int)($cur['site_mode_rev']??0)+1);$up->execute(['site_mode_rev',(string)$rev]);}
      if(isset($_POST['theme_accent'])){
        $ca=trim((string)$_POST['theme_accent']);
        if($ca===''||preg_match('/^#[0-9a-fA-F]{6}$/',$ca))$up->execute(['theme_accent',strtoupper($ca)]);
        else $err='Warna utama harus berupa kode HEX, contoh #2855D9.';
      }
      $photoTouched=false;
      if(!empty($_POST['photo_reset'])){rm($cur['photo']??'');$up->execute(['photo','']);$cur['photo']='';$photoTouched=true;}
      if(isset($_FILES['photo'])&&($_FILES['photo']['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_NO_FILE){
        $f=up_file($_FILES['photo'],8388608,IMG,'foto',1200);
        if($f){rm($cur['photo']??'');$up->execute(['photo',$f]);$photoTouched=true;}
        else $err='Foto profil gagal diunggah. Gunakan JPG, PNG, atau WebP maksimal 8 MB.';
      }
      if(!empty($_POST['favicon_reset'])){rm($cur['favicon']??'');$up->execute(['favicon','']);}
      if(!empty($_FILES['favicon']['tmp_name'])){$f=up_file($_FILES['favicon'],524288,FAVT,'favicon');
        if($f){rm($cur['favicon']??'');$up->execute(['favicon',$f]);}else $err='Favicon harus PNG/ICO/WebP/JPG maksimal 512 KB.';}
      if(!empty($_POST['qris_reset'])){rm($cur['qris']??'');$up->execute(['qris','']);}
      if(!empty($_FILES['qris']['tmp_name'])){$f=up_file($_FILES['qris'],2097152,IMG,'qris');
        if($f){rm($cur['qris']??'');$up->execute(['qris',$f]);}else $err='QRIS harus JPG/PNG/WebP maksimal 2 MB.';}
      if(!$err)$msg=$photoTouched?'Pengaturan disimpan. Foto profil sudah diperbarui.':'Pengaturan disimpan.';
    }elseif($a==='tgtest'){
      $r=tg_notify(settings($pdo),"✅ Tes notifikasi dari ".($S0=settings($pdo))['site_name']." berhasil.");
      if($r===null)$err='Isi token bot dan chat ID dulu, lalu simpan.';elseif(!empty($r['ok']))$msg='Pesan tes terkirim. Cek Telegram Bapak.';else $err='Telegram menolak: '.($r['description']??'tidak diketahui');
    }elseif($a==='tgfind'){
      $S0=settings($pdo);
      if(empty($S0['tg_token']))$err='Simpan token bot dulu.';
      else{$r=tg_call($S0['tg_token'],'getUpdates',['limit'=>20],$S0['tg_api']??null);
        if(empty($r['ok']))$err='Telegram menolak: '.($r['description']??'tidak diketahui');
        else{$ids=[];foreach($r['result'] as $u){$c=$u['message']['chat']??($u['channel_post']['chat']??null);if($c)$ids[$c['id']]=trim(($c['first_name']??'').' '.($c['last_name']??'')).($c['title']??'').(isset($c['username'])?' @'.$c['username']:'');}
          if(!$ids)$err='Belum ada pesan masuk ke bot. Kirim satu pesan (misalnya "halo") ke bot Anda di Telegram, lalu klik tombol ini lagi.';
          else{foreach($ids as $id=>$nm)$list[]=$id.' ('.trim($nm).')';$msg='Chat ID ditemukan: '.implode('; ',$list).'. Salin angkanya ke kolom Chat ID.';}}}
    }elseif($a==='pgsave'){
      $slug=preg_replace('/[^a-z]/','',$_POST['slug']??'');$ti=trim($_POST['title']??'');$bd=trim($_POST['body']??'');
      if($slug===''||$ti===''||$bd==='')$err='Judul dan isi halaman wajib diisi.';
      else{$pdo->prepare('UPDATE pages SET title=?,body=? WHERE slug=?')->execute([$ti,$bd,$slug]);$msg='Halaman disimpan.';}
    }elseif($a==='tfa_start'){
      $_SESSION['totp_new']=b32enc(random_bytes(20));$redir='admin.php?p=account';$msg='Pindai kode QR di aplikasi autentikator, lalu masukkan kode 6 digit untuk mengaktifkan.';
    }elseif($a==='tfa_enable'){
      $sec=$_SESSION['totp_new']??'';$redir='admin.php?p=account';
      if($sec===''||!totp_verify($sec,$_POST['code']??''))$err='Kode tidak cocok. Pastikan jam HP Anda akurat lalu coba lagi.';
      else{[$codes,$hs]=make_backup();$uid=(int)($_SESSION['uid']??$pdo->query('SELECT id FROM admins ORDER BY id LIMIT 1')->fetchColumn());
        $pdo->prepare('UPDATE admins SET totp_secret=?,totp_on=1,totp_backup=? WHERE id=?')->execute([$sec,json_encode($hs),$uid]);
        unset($_SESSION['totp_new']);$_SESSION['bk_show']=$codes;$msg='Verifikasi dua langkah aktif. Simpan kode cadangan di bawah.';}
    }elseif($a==='tfa_off'){
      $uid=(int)($_SESSION['uid']??$pdo->query('SELECT id FROM admins ORDER BY id LIMIT 1')->fetchColumn());$st=$pdo->prepare('SELECT * FROM admins WHERE id=?');$st->execute([$uid]);$u=$st->fetch();
      if(!$u||!password_verify($_POST['cp']??'',$u['password_hash'])||!totp_verify((string)$u['totp_secret'],$_POST['code']??''))$err='Password atau kode salah.';
      else{$pdo->prepare('UPDATE admins SET totp_on=0,totp_secret=NULL,totp_backup=NULL WHERE id=?')->execute([$uid]);$msg='Verifikasi dua langkah dimatikan.';}
    }elseif($a==='cpsave'){
      $code=strtoupper(preg_replace('/[^A-Za-z0-9_-]/','',$_POST['code']??''));$type=($_POST['type']??'')==='fixed'?'fixed':'percent';$val=max(0,(int)($_POST['value']??0));
      if($code===''||$val<=0)$err='Kode dan nilai diskon wajib diisi.';
      elseif($type==='percent'&&$val>100)$err='Diskon persen maksimal 100.';
      else{$exp=trim($_POST['expires']??'');$ex=$exp!==''?strtotime($exp.' 23:59:59'):null;
        $d=[$code,$type,$val,max(0,(int)($_POST['min_total']??0)),max(0,(int)($_POST['max_uses']??0)),$ex?:null,(int)($_POST['product_id']??0),!empty($_POST['active'])?1:0,trim($_POST['note']??'')];
        try{if(!empty($_POST['id']))$pdo->prepare('UPDATE coupons SET code=?,type=?,value=?,min_total=?,max_uses=?,expires_at=?,product_id=?,active=?,note=? WHERE id=?')->execute([...$d,(int)$_POST['id']]);
          else $pdo->prepare('INSERT INTO coupons(code,type,value,min_total,max_uses,expires_at,product_id,active,note) VALUES(?,?,?,?,?,?,?,?,?)')->execute($d);
          $msg='Kode diskon disimpan.';}catch(PDOException $x){$err='Kode itu sudah dipakai.';}}
    }elseif($a==='cpdel'){$pdo->prepare('DELETE FROM coupons WHERE id=?')->execute([(int)$_POST['id']]);$msg='Kode diskon dihapus.';
    }elseif($a==='pixelsave'){
      require_once __DIR__.'/inc/home_content.php';
      $data=[];foreach(px_fields() as $k=>[,,$max])$data[$k]=mb_substr(trim((string)($_POST[$k]??'')),0,$max);
      if($data['title']==='')$err='Judul besar tidak boleh kosong.';
      else{$pdo->prepare('INSERT INTO settings(k,v) VALUES(?,?) ON DUPLICATE KEY UPDATE v=VALUES(v)')->execute(['px_home',json_encode($data,JSON_UNESCAPED_UNICODE)]);$msg='Beranda disimpan.';}
    }elseif($a==='homesave'){
      $known=['hero','promo','discover','smart','conversion','services','portal','about','kontak'];
      $ord=[];foreach($known as $k)$ord[$k]=max(1,min(99,(int)($_POST['ord_'.$k]??99)));
      asort($ord,SORT_NUMERIC);
      $ordKeys=array_values(array_filter(array_keys($ord),fn($k)=>$k!=='kontak'));$ordKeys[]='kontak';
      $hide=[];foreach($known as $k)if(empty($_POST['show_'.$k])&&!in_array($k,['kontak'],true))$hide[]=$k;
      $save=[
        'home_order'=>implode(',',$ordKeys),'home_hide'=>implode(',',$hide),
        'home_products_count'=>(string)max(4,min(16,(int)($_POST['home_products_count']??8))),
        'home_shelf_count'=>(string)max(2,min(8,(int)($_POST['home_shelf_count']??4))),
        'home_promo_on'=>!empty($_POST['home_promo_on'])?'1':'0'
      ];
      // Phase 30: whitelist-only visual controls; no arbitrary CSS or HTML is accepted.
      $visualAllow=[
        'home_visual_density'=>['compact','normal','airy'],
        'home_visual_surface'=>['plain','soft','contrast'],
        'home_visual_hero'=>['left','center'],
        'home_visual_cards'=>['soft','rounded','sharp'],
        'home_visual_accent'=>['theme','blue','violet','green','orange','rose']
      ];
      $visualDefaults=[
        'home_visual_density'=>'normal','home_visual_surface'=>'soft',
        'home_visual_hero'=>'left','home_visual_cards'=>'rounded',
        'home_visual_accent'=>'theme'
      ];
      foreach($visualAllow as $key=>$allowed){
        $candidate=(string)($_POST[$key]??'');
        $save[$key]=in_array($candidate,$allowed,true)?$candidate:$visualDefaults[$key];
      }
      $textLimits=[
        'home_hero_kicker'=>100,'home_hero_title'=>100,'home_hero_accent'=>120,
        'home_hero_lead'=>500,'home_hero_support'=>500,
        'home_hero_cta_primary'=>60,'home_hero_cta_secondary'=>60,
        'home_discovery_title'=>150,'home_discovery_subtitle'=>250,
        'home_smart_new_title'=>100,'home_smart_popular_title'=>100,
        'home_offer_title'=>100,'home_free_title'=>100,
        'home_promo_title'=>160,'home_promo_text'=>400,'home_promo_cta'=>60
      ];
      foreach($textLimits as $key=>$max)$save[$key]=mb_substr(trim((string)($_POST[$key]??'')),0,$max);
      // Phase 31: editable content for the remaining homepage sections.
      $sectionTextLimits=[
        'home_services_kicker'=>100,'home_services_title'=>150,'home_services_subtitle'=>300,
        'home_service1_title'=>120,'home_service1_desc'=>400,'home_service1_link'=>60,
        'home_service2_title'=>120,'home_service2_desc'=>400,'home_service2_link'=>60,
        'home_service3_title'=>120,'home_service3_desc'=>400,'home_service3_link'=>60,
        'home_portfolio_kicker'=>100,'home_portfolio_title'=>150,'home_portfolio_subtitle'=>300,
        'home_about_kicker'=>100,'home_about_title'=>150,
        'home_fact1_label'=>80,'home_fact1_title'=>120,'home_fact1_desc'=>250,
        'home_fact2_label'=>80,'home_fact2_title'=>120,'home_fact2_desc'=>250,
        'home_fact3_label'=>80,'home_fact3_title'=>120,'home_fact3_desc'=>250,
        'home_fact4_label'=>80,'home_fact4_title'=>120,'home_fact4_desc'=>250,
        'home_contact_kicker'=>100,'home_contact_title'=>150,'home_contact_accent'=>120,
        'home_contact_copy'=>400,'home_contact_button'=>60,'home_contact_catalog'=>60
      ];
      foreach($sectionTextLimits as $key=>$max)$save[$key]=mb_substr(trim((string)($_POST[$key]??'')),0,$max);
      $save['about']=mb_substr(trim((string)($_POST['about']??'')),0,3000);
      $safeLocalOrHttps=function($value,$fallback){
        $value=trim((string)$value);
        if($value===''||preg_match('~^(?:javascript|data|vbscript):|^//~i',$value))return $fallback;
        if(preg_match('~^https?://~i',$value))return filter_var($value,FILTER_VALIDATE_URL)&&preg_match('~^https://~i',$value)?$value:$fallback;
        return preg_match('~^[a-z][a-z0-9+.-]*:~i',$value)?$fallback:mb_substr($value,0,300);
      };
      $save['home_hero_cta_primary_url']=$safeLocalOrHttps($_POST['home_hero_cta_primary_url']??'#layanan','#layanan');
      $save['home_hero_cta_secondary_url']=$safeLocalOrHttps($_POST['home_hero_cta_secondary_url']??'portfolio.php','portfolio.php');
      $promoUrl=trim((string)($_POST['home_promo_url']??'katalog.php'));
      if($promoUrl===''||preg_match('~^(?:javascript|data|vbscript):|^//~i',$promoUrl))$promoUrl='katalog.php';
      elseif(preg_match('~^https?://~i',$promoUrl)){if(!filter_var($promoUrl,FILTER_VALIDATE_URL)||!preg_match('~^https://~i',$promoUrl))$promoUrl='katalog.php';}
      elseif(preg_match('~^[a-z][a-z0-9+.-]*:~i',$promoUrl))$promoUrl='katalog.php';
      $save['home_promo_url']=mb_substr($promoUrl,0,300);
      // Draft berisi snapshot pengaturan homepage. Tidak mengubah pengaturan publik.
      $publishedSettings=settings($pdo);
      $previousDraft=json_decode((string)($publishedSettings['home_draft_json']??''),true);
      if(!is_array($previousDraft))$previousDraft=[];
      $baseSettings=array_merge($publishedSettings,$previousDraft);
      $publishedHero=(string)($publishedSettings['home_hero_image']??'');
      $draftHero=(string)($baseSettings['home_hero_image']??$publishedHero);
      $save['home_hero_image']=$draftHero;
      $removeHero=!empty($_POST['home_hero_image_reset']);
      if($removeHero)$save['home_hero_image']='';
      $newHero='';
      if(isset($_FILES['home_hero_image'])&&($_FILES['home_hero_image']['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_NO_FILE){
        $newHero=up_file($_FILES['home_hero_image'],8388608,IMG,'home-hero',1600);
        if($newHero)$save['home_hero_image']=$newHero;
        else $err='Gambar hero gagal diunggah. Gunakan JPG, PNG, atau WebP maksimal 8 MB.';
      }
      $homeAction=(string)($_POST['home_action']??'publish');
      if(!in_array($homeAction,['draft','publish'],true))$homeAction='draft';
      if(!$err){
        $up=$pdo->prepare('INSERT INTO settings(k,v) VALUES(?,?) ON DUPLICATE KEY UPDATE v=VALUES(v)');
        if($homeAction==='draft'){
          $draftJson=json_encode($save,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
          if($draftJson===false)throw new RuntimeException('Draft beranda gagal disiapkan.');
          $up->execute(['home_draft_json',$draftJson]);
          if($draftHero!==''&&$draftHero!==$save['home_hero_image']&&$draftHero!==$publishedHero)rm($draftHero);
          $_SESSION['home_preview_token']=bin2hex(random_bytes(24));
          admin_log($pdo,'homepage_draft_save','Draft beranda disimpan');
          $msg='Draft beranda disimpan. Perubahan belum terlihat oleh pengunjung.';
        }else{
          foreach($save as $key=>$value)$up->execute([$key,(string)$value]);
          $up->execute(['home_draft_json','']);
          if($publishedHero!==''&&$publishedHero!==$save['home_hero_image'])rm($publishedHero);
          if($draftHero!==''&&$draftHero!==$save['home_hero_image']&&$draftHero!==$publishedHero)rm($draftHero);
          unset($_SESSION['home_preview_token']);
          admin_log($pdo,'homepage_publish','Perubahan beranda dipublikasikan');
          $msg='Perubahan beranda berhasil dipublikasikan.';
        }
      }
    }elseif($a==='homediscard'&&$in){
      $current=settings($pdo);
      $draft=json_decode((string)($current['home_draft_json']??''),true);
      $draftHero=is_array($draft)?(string)($draft['home_hero_image']??''):'';
      $publishedHero=(string)($current['home_hero_image']??'');
      $pdo->prepare('INSERT INTO settings(k,v) VALUES(?,?) ON DUPLICATE KEY UPDATE v=VALUES(v)')->execute(['home_draft_json','']);
      if($draftHero!==''&&$draftHero!==$publishedHero)rm($draftHero);
      unset($_SESSION['home_preview_token']);
      admin_log($pdo,'homepage_draft_discard','Draft beranda dibuang');
      $msg='Draft beranda dibuang. Versi publik tidak berubah.';
      $redir='admin.php?p=home';
    }elseif($a==='postsave'){
      $ti=trim($_POST['title']??'');$bd=trim($_POST['body']??'');$slug=trim(preg_replace('/[^a-z0-9]+/','-',strtolower(trim($_POST['slug']??'')?:$ti)),'-');
      if($ti===''||$bd===''||$slug==='')$err='Judul dan isi tulisan wajib diisi.';
      else try{
        $d=[$slug,$ti,trim($_POST['excerpt']??''),$bd,!empty($_POST['published'])?1:0];
        $seoTitle=mb_substr(trim($_POST['meta_title']??''),0,200);$seoDesc=mb_substr(trim($_POST['meta_description']??''),0,320);
        if(!empty($_POST['id'])){$pid=(int)$_POST['id'];$old=$pdo->prepare('SELECT * FROM posts WHERE id=?');$old->execute([$pid]);$prev=$old->fetch();if($prev){$pdo->prepare('INSERT INTO post_revisions(post_id,admin_id,title,slug,excerpt,body,image,published,created_at) VALUES(?,?,?,?,?,?,?,?,?)')->execute([$pid,$_SESSION['uid']??null,$prev['title'],$prev['slug'],$prev['excerpt'],$prev['body'],$prev['image'],$prev['published'],time()]);}$pdo->prepare('UPDATE posts SET slug=?,title=?,excerpt=?,body=?,published=?,meta_title=?,meta_description=?,deleted_at=NULL WHERE id=?')->execute([...$d,$seoTitle,$seoDesc,$pid]);}
        else{$pdo->prepare('INSERT INTO posts(slug,title,excerpt,body,published,meta_title,meta_description,created_at) VALUES(?,?,?,?,?,?,?,?)')->execute([...$d,$seoTitle,$seoDesc,time()]);$pid=(int)$pdo->lastInsertId();}
        if(!empty($_POST['del_image'])){rm(val($pdo,'SELECT image FROM posts WHERE id=?',[$pid]));$pdo->prepare("UPDATE posts SET image='' WHERE id=?")->execute([$pid]);}
        if(!empty($_FILES['image']['tmp_name'])){$f=up_file($_FILES['image'],8388608,IMG,'post',1400);
          if($f){rm(val($pdo,'SELECT image FROM posts WHERE id=?',[$pid]));$pdo->prepare('UPDATE posts SET image=? WHERE id=?')->execute([$f,$pid]);}else $err='Gambar harus JPG/PNG/WebP maksimal 8 MB.';}
        $redir='admin.php?p=post&id='.$pid;if(!$err){admin_log($pdo,'post_save',$ti);$msg='Tulisan disimpan.';}
      }catch(PDOException $x){$err='Alamat tulisan (slug) itu sudah dipakai.';}
    }elseif($a==='posttoggle'){$pdo->prepare('UPDATE posts SET published=1-published WHERE id=?')->execute([(int)$_POST['id']]);admin_log($pdo,'post_toggle','ID '.(int)$_POST['id']);$msg='Status tulisan diubah.';
    }elseif($a==='postdel'){$pid=(int)$_POST['id'];$pdo->prepare('UPDATE posts SET deleted_at=? WHERE id=?')->execute([time(),$pid]);$redir='admin.php?p=trash';admin_log($pdo,'post_trash','ID '.$pid);$msg='Tulisan dipindahkan ke sampah.';
    }elseif($a==='postrestore'){
      $pdo->prepare('UPDATE posts SET deleted_at=NULL WHERE id=?')->execute([(int)$_POST['id']]);$redir='admin.php?p=trash';admin_log($pdo,'post_restore','ID '.(int)$_POST['id']);$msg='Tulisan dipulihkan.';
    }elseif($a==='postpurge'){
      $pid=(int)$_POST['id'];$pdo->prepare('DELETE FROM posts WHERE id=? AND deleted_at IS NOT NULL')->execute([$pid]);$msg='Tulisan dihapus permanen.';admin_log($pdo,'post_purge','ID '.$pid);$redir='admin.php?p=trash';
    }elseif($a==='revision_restore'){
      $rid=(int)$_POST['revision_id'];$pid=(int)$_POST['post_id'];$q=$pdo->prepare('SELECT * FROM post_revisions WHERE id=? AND post_id=?');$q->execute([$rid,$pid]);$rv=$q->fetch();
      if($rv){$cur=$pdo->prepare('SELECT * FROM posts WHERE id=?');$cur->execute([$pid]);$now=$cur->fetch();if($now)$pdo->prepare('INSERT INTO post_revisions(post_id,admin_id,title,slug,excerpt,body,image,published,created_at) VALUES(?,?,?,?,?,?,?,?,?)')->execute([$pid,$_SESSION['uid']??null,$now['title'],$now['slug'],$now['excerpt'],$now['body'],$now['image'],$now['published'],time()]);$pdo->prepare('UPDATE posts SET title=?,slug=?,excerpt=?,body=?,image=?,published=? WHERE id=?')->execute([$rv['title'],$rv['slug'],$rv['excerpt'],$rv['body'],$rv['image'],$rv['published'],$pid]);$msg='Versi tulisan dipulihkan.';admin_log($pdo,'revision_restore','Tulisan #'.$pid);}else $err='Versi tidak ditemukan.';
      $redir='admin.php?p=revisions&id='.$pid;
    }elseif($a==='user_save'){
      if($role!=='admin')$err='Hanya admin utama yang dapat mengelola pengguna.';
      else{$uid=(int)($_POST['id']??0);$un=trim($_POST['username']??'');$pw=(string)($_POST['password']??'');$rl=($_POST['role']??'editor')==='admin'?'admin':'editor';
        if(!preg_match('/^\w{3,50}$/',$un))$err='Username 3–50 karakter.';
        elseif($pw!==''&&strlen($pw)<12)$err='Password pengguna minimal 12 karakter.';
        else try{if($uid){if($pw!=='')$pdo->prepare('UPDATE admins SET username=?,role=?,password_hash=? WHERE id=?')->execute([$un,$rl,password_hash($pw,PASSWORD_DEFAULT),$uid]);else $pdo->prepare('UPDATE admins SET username=?,role=? WHERE id=?')->execute([$un,$rl,$uid]);}
        else $pdo->prepare('INSERT INTO admins(username,password_hash,role) VALUES(?,?,?)')->execute([$un,password_hash($pw,PASSWORD_DEFAULT),$rl]);admin_log($pdo,'user_save',$un.' · '.$rl);$msg='Pengguna disimpan.';$redir='admin.php?p=users';
        }catch(PDOException $e){$err='Username sudah digunakan atau data tidak valid.';}}
    }elseif($a==='user_delete'){
      if($role!=='admin')$err='Hanya admin utama yang dapat mengelola pengguna.';
      else{$uid=(int)$_POST['id'];if($uid===(int)($_SESSION['uid']??0))$err='Akun yang sedang digunakan tidak dapat dihapus.';elseif((int)val($pdo,'SELECT COUNT(*) FROM admins WHERE role=\'admin\'')<=1 && val($pdo,'SELECT role FROM admins WHERE id=?',[$uid])==='admin')$err='Minimal harus ada satu admin utama.';else{$pdo->prepare('DELETE FROM admins WHERE id=?')->execute([$uid]);admin_log($pdo,'user_delete','ID '.$uid);$msg='Pengguna dihapus.';$redir='admin.php?p=users';}}
    }elseif($a==='mailtest'){
      $to=trim($_POST['to']??'');$S0=settings($pdo);$S0['mail_on']=1;
      if(!filter_var($to,FILTER_VALIDATE_EMAIL))$err='Isi alamat email tujuan yang valid.';
      elseif(send_mail($S0,$to,'Tes email dari '.$S0['site_name'],mail_wrap($S0,'Tes email','<p>Jika Anda membaca ini, pengiriman email dari situs berfungsi.</p>')))$msg='Email tes dikirim ke '.$to.'. Periksa kotak masuk dan folder spam.';
      else $err='Server menolak mengirim email. Coba isi alamat "Dari" dengan email domain Anda (mis. info@paday.id).';
    }elseif($a==='mttest'){
      $S0=settings($pdo);$S0['mt_on']=1;$cfg=mt_cfg($S0);
      if($cfg['key']==='')$err='Simpan Server Key dulu.';
      else{[$c,$j]=http_json('GET',$cfg['api'].'/v2/TES-KUNCI/status',[mt_auth($cfg['key'])]);
        if($c===401||($j['status_code']??'')==='401')$err='Server Key ditolak Midtrans. Periksa lagi kuncinya dan pilihan Sandbox/Production.';
        elseif($c===0)$err='Tidak bisa menghubungi Midtrans dari server ini.';
        else $msg='Server Key diterima Midtrans (mode '.($S0['mt_env']??'sandbox').').';}
    }elseif($a==='optimize'){
      $fl=[];$c0=settings($pdo);if(!empty($c0['photo']))$fl[]=[$c0['photo'],900];
      foreach($pdo->query('SELECT file FROM product_images')->fetchAll(PDO::FETCH_COLUMN) as $x)$fl[]=[$x,1400];
      foreach($pdo->query("SELECT preview_file FROM products WHERE preview_file<>''")->fetchAll(PDO::FETCH_COLUMN) as $x)$fl[]=[$x,1600];
      $cnt=0;$bs=0;$as=0;
      foreach($fl as [$x,$mx]){if(strpos($x,'uploads/')!==0||!is_file($x))continue;$b=filesize($x);shrink($x,$mx);clearstatcache(true,$x);$z=filesize($x);if($z<$b){$cnt++;$bs+=$b;$as+=$z;}}
      $msg=$cnt?$cnt.' gambar dikecilkan, hemat '.round(($bs-$as)/1048576,1).' MB.':'Semua gambar sudah ringan.';
    }elseif($a==='acc'){
      $uid=(int)($_SESSION['uid']??$pdo->query('SELECT id FROM admins ORDER BY id LIMIT 1')->fetchColumn());
      $st=$pdo->prepare('SELECT * FROM admins WHERE id=?');$st->execute([$uid]);$u=$st->fetch();
      $nu=trim($_POST['u']??'');$np=$_POST['np']??'';
      if(!$u||!password_verify($_POST['cp']??'',$u['password_hash']))$err='Password saat ini salah.';
      elseif(!preg_match('/^\w{3,50}$/',$nu))$err='Username 3-50 karakter (huruf, angka, garis bawah).';
      elseif($np!==''&&(strlen($np)<12||$np!==($_POST['np2']??'')))$err='Password baru minimal 12 karakter dan harus sama dengan konfirmasi.';
      else{try{
        if($np!=='')$pdo->prepare('UPDATE admins SET username=?,password_hash=? WHERE id=?')->execute([$nu,password_hash($np,PASSWORD_DEFAULT),$uid]);
        else $pdo->prepare('UPDATE admins SET username=? WHERE id=?')->execute([$nu,$uid]);
        $_SESSION['uid']=$uid;session_regenerate_id(true);$_SESSION['last_activity']=time();admin_log($pdo,'account_update',$np!==''?'Username dan password diperbarui':'Username diperbarui');$msg=$np!==''?'Username dan password diperbarui.':'Username diperbarui.';
      }catch(PDOException $x){$err='Username sudah dipakai.';}}
    }elseif($a==='psave'){
      $d=[(int)$_POST['category_id'],trim($_POST['name']),trim($_POST['description']),max(0,(int)$_POST['price']),(int)$_POST['sort'],trim($_POST['demo_url']),trim($_POST['long_desc']),trim($_POST['file_format']),trim($_POST['features']),!empty($_POST['visible'])?1:0,!empty($_POST['featured'])?1:0,in_array($_POST['badge']??'',['Baru','Terlaris','Gratis','Diskon'],true)?$_POST['badge']:'',max(0,(int)($_POST['old_price']??0)),!empty($_POST['ask_brief'])?1:0];
      $seoTitle=mb_substr(trim($_POST['meta_title']??''),0,200);$seoDesc=mb_substr(trim($_POST['meta_description']??''),0,320);
      if($d[1]==='')$err='Nama produk wajib diisi.';
      elseif($d[5]!==''&&!preg_match('~^https?://~i',$d[5]))$err='URL demo harus diawali http:// atau https://';
      else{
        if(!empty($_POST['id'])){$pid=(int)$_POST['id'];$pdo->prepare('UPDATE products SET category_id=?,name=?,description=?,price=?,sort=?,demo_url=?,long_desc=?,file_format=?,features=?,visible=?,featured=?,badge=?,old_price=?,ask_brief=?,meta_title=?,meta_description=? WHERE id=?')->execute([...$d,$seoTitle,$seoDesc,$pid]);}
        else{$pdo->prepare('INSERT INTO products(category_id,name,description,price,sort,demo_url,long_desc,file_format,features,visible,featured,badge,old_price,ask_brief,meta_title,meta_description) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)')->execute([...$d,$seoTitle,$seoDesc]);$pid=(int)$pdo->lastInsertId();}
        if(!empty($_FILES['preview']['tmp_name'])){$f=up_file($_FILES['preview'],8388608,IMG+['application/pdf'=>'pdf'],'prev',1600);
          if($f){rm(val($pdo,'SELECT preview_file FROM products WHERE id=?',[$pid]));$pdo->prepare('UPDATE products SET preview_file=? WHERE id=?')->execute([$f,$pid]);}else $err='Preview harus PDF/JPG/PNG/WebP maksimal 8 MB.';}
        if(!empty($_POST['del_digital'])){rm(val($pdo,'SELECT digital_file FROM products WHERE id=?',[$pid]));$pdo->prepare("UPDATE products SET digital_file='',digital_name='' WHERE id=?")->execute([$pid]);}
        if(!empty($_FILES['digital']['name'])){$r2=up_digital($_FILES['digital']);
          if($r2){rm(val($pdo,'SELECT digital_file FROM products WHERE id=?',[$pid]));$pdo->prepare('UPDATE products SET digital_file=?,digital_name=? WHERE id=?')->execute([$r2[0],$r2[1],$pid]);}
          else $err='File digital gagal diunggah. Format didukung: pdf, doc(x), xls(x), ppt(x), zip, rar, 7z, dll. Batas server: '.ini_get('upload_max_filesize').'.';}
        foreach((array)($_POST['del_img']??[]) as $iid){$fl=val($pdo,'SELECT file FROM product_images WHERE id=? AND product_id=?',[(int)$iid,$pid]);
          if($fl){rm($fl);$pdo->prepare('DELETE FROM product_images WHERE id=?')->execute([(int)$iid]);}}
        if(!empty($_FILES['images']['name'][0])){
          $cnt=(int)val($pdo,'SELECT COUNT(*) FROM product_images WHERE product_id=?',[$pid]);
          foreach($_FILES['images']['name'] as $i=>$_nm){
            if($cnt>=8){$err='Maksimal 8 gambar per produk.';break;}
            $f=['tmp_name'=>$_FILES['images']['tmp_name'][$i],'error'=>$_FILES['images']['error'][$i],'size'=>$_FILES['images']['size'][$i]];
            if(!$f['tmp_name'])continue;
            if($pth=up_file($f,8388608,IMG,'img',1400)){$pdo->prepare('INSERT INTO product_images(product_id,file,sort) VALUES(?,?,?)')->execute([$pid,$pth,$cnt]);$cnt++;}
            else $err='Gambar harus JPG/PNG/WebP maksimal 8 MB.';}}
        $redir='admin.php?p=product&id='.$pid;
        if(!$err)$msg="Produk disimpan.";
      }
    }elseif($a==='ptoggle'){$pdo->prepare('UPDATE products SET visible=1-visible WHERE id=?')->execute([(int)$_POST['id']]);$msg='Status tampil produk diubah.';
    }elseif($a==='pdup'){
      $pdo->prepare("INSERT INTO products(category_id,name,description,price,sort,demo_url,long_desc,file_format,features,visible,featured,badge,old_price,ask_brief) SELECT category_id,CONCAT(name,' (salinan)'),description,price,sort,demo_url,long_desc,file_format,features,0,0,badge,old_price,ask_brief FROM products WHERE id=?")->execute([(int)$_POST['id']]);
      $redir='admin.php?p=product&id='.(int)$pdo->lastInsertId();$msg='Produk diduplikat (disembunyikan sampai Bapak tampilkan).';
    }elseif($a==='pdel'){
      $pid=(int)$_POST['id'];
      foreach($pdo->query('SELECT file FROM product_images WHERE product_id='.$pid)->fetchAll(PDO::FETCH_COLUMN) as $fl)rm($fl);
      $pdo->exec('DELETE FROM product_images WHERE product_id='.$pid);
      rm(val($pdo,'SELECT preview_file FROM products WHERE id=?',[$pid]));rm(val($pdo,'SELECT digital_file FROM products WHERE id=?',[$pid]));
      $pdo->prepare('DELETE FROM products WHERE id=?')->execute([$pid]);$redir='admin.php?p=products';$msg='Produk dihapus.';
    }elseif($a==='csave'){
      $name=trim($_POST['name']);$slug=trim(preg_replace('/[^a-z0-9]+/','-',strtolower($name)),'-');
      if($name===''||$slug==='')$err='Nama kategori wajib diisi (huruf/angka).';
      else try{
        $ic=isset(icons()[$_POST['icon']??''])?$_POST['icon']:'box';
        $d=[$name,$slug,trim($_POST['description']),(int)$_POST['sort'],$ic];
        if(!empty($_POST['id']))$pdo->prepare('UPDATE categories SET name=?,slug=?,description=?,sort=?,icon=? WHERE id=?')->execute([...$d,(int)$_POST['id']]);
        else $pdo->prepare('INSERT INTO categories(name,slug,description,sort,icon) VALUES(?,?,?,?,?)')->execute($d);
        $msg='Kategori disimpan.';
      }catch(PDOException $x){$err='Nama kategori sudah dipakai.';}
    }elseif($a==='cdel'){
      if((int)val($pdo,'SELECT COUNT(*) FROM products WHERE category_id=?',[(int)$_POST['id']])>0)$err='Kategori masih berisi produk. Pindahkan atau hapus produknya dulu.';
      else{$pdo->prepare('DELETE FROM categories WHERE id=?')->execute([(int)$_POST['id']]);$msg='Kategori dihapus.';}
    }elseif($a==='lsave'){
      $url=trim($_POST['url']);
      if(!preg_match('~^https?://~i',$url))$err='URL harus diawali http:// atau https://';
      else{$d=[trim($_POST['title']),$url,(int)$_POST['sort']];
        if(!empty($_POST['id'])){$lid=(int)$_POST['id'];$pdo->prepare('UPDATE links SET title=?,url=?,sort=? WHERE id=?')->execute([...$d,$lid]);}
        else{$pdo->prepare('INSERT INTO links(title,url,sort) VALUES(?,?,?)')->execute($d);$lid=(int)$pdo->lastInsertId();}
        if(!empty($_POST['del_image'])){rm(val($pdo,'SELECT image FROM links WHERE id=?',[$lid]));$pdo->prepare("UPDATE links SET image='' WHERE id=?")->execute([$lid]);}
        if(!empty($_FILES['image']['tmp_name'])){$f=up_file($_FILES['image'],8388608,IMG,'proj',1000);
          if($f){rm(val($pdo,'SELECT image FROM links WHERE id=?',[$lid]));$pdo->prepare('UPDATE links SET image=? WHERE id=?')->execute([$f,$lid]);}else $err='Gambar harus JPG/PNG/WebP maksimal 8 MB.';}
        if(!$err)$msg='Tautan disimpan.';}
    }elseif($a==='ldel'){$lid=(int)$_POST['id'];rm(val($pdo,'SELECT image FROM links WHERE id=?',[$lid]));$pdo->prepare('DELETE FROM links WHERE id=?')->execute([$lid]);$msg='Tautan dihapus.';
    }elseif($a==='steps'){
      $up=$pdo->prepare('INSERT INTO settings(k,v) VALUES(?,?) ON DUPLICATE KEY UPDATE v=VALUES(v)');
      for($i=1;$i<=3;$i++){$up->execute(["step{$i}_t",trim($_POST["step{$i}_t"]??'')]);$up->execute(["step{$i}_d",trim($_POST["step{$i}_d"]??'')]);}
      $msg='Cara pesan disimpan.';
    }elseif($a==='fsave'){
      $fq=trim($_POST['q']??'');$fa=trim($_POST['ans']??'');
      if($fq===''||$fa==='')$err='Pertanyaan dan jawaban wajib diisi.';
      else{if(!empty($_POST['id']))$pdo->prepare('UPDATE faqs SET q=?,ans=?,sort=? WHERE id=?')->execute([$fq,$fa,(int)$_POST['sort'],(int)$_POST['id']]);
        else $pdo->prepare('INSERT INTO faqs(q,ans,sort) VALUES(?,?,?)')->execute([$fq,$fa,(int)$_POST['sort']]);$msg='FAQ disimpan.';}
    }elseif($a==='fdel'){$pdo->prepare('DELETE FROM faqs WHERE id=?')->execute([(int)$_POST['id']]);$msg='FAQ dihapus.';
    }elseif($a==='tsave'){
      $nm=trim($_POST['name']??'');$bd=trim($_POST['body']??'');
      if($nm===''||$bd==='')$err='Nama dan isi testimoni wajib diisi.';
      else{$d=[$nm,trim($_POST['role']??''),$bd,(int)$_POST['sort']];
        if(!empty($_POST['id']))$pdo->prepare('UPDATE testimonials SET name=?,role=?,body=?,sort=? WHERE id=?')->execute([...$d,(int)$_POST['id']]);
        else $pdo->prepare('INSERT INTO testimonials(name,role,body,sort) VALUES(?,?,?,?)')->execute($d);$msg='Testimoni disimpan.';}
    }elseif($a==='tdel'){$pdo->prepare('DELETE FROM testimonials WHERE id=?')->execute([(int)$_POST['id']]);$msg='Testimoni dihapus.';
    }elseif($a==='osave'||$a==='oext'){
      $oid=(int)$_POST['id'];$o=$pdo->prepare('SELECT * FROM orders WHERE id=?');$o->execute([$oid]);$o=$o->fetch();
      $cs=settings($pdo);$days=max(1,min(365,(int)($cs['dl_days']??7)));$mx=max(1,min(50,(int)($cs['dl_max']??5)));
      if($o&&$a==='oext'){$pdo->prepare('UPDATE orders SET downloads=0,expires_at=?,max_downloads=? WHERE id=?')->execute([time()+$days*86400,max($mx,(int)$o['max_downloads']),$oid]);$msg='Akses unduhan diperpanjang.';}
      elseif($o&&in_array($_POST['status']??'',['baru','dibayar','selesai','batal'],true)){
        $stn=$_POST['status'];$an=trim($_POST['admin_note']??'');
        if(in_array($stn,['dibayar','selesai'],true)&&!$o['paid_at'])$pdo->prepare('UPDATE orders SET status=?,admin_note=?,paid_at=?,expires_at=?,downloads=0,max_downloads=? WHERE id=?')->execute([$stn,$an,time(),time()+$days*86400,$mx,$oid]);
        else $pdo->prepare('UPDATE orders SET status=?,admin_note=? WHERE id=?')->execute([$stn,$an,$oid]);
        $msg='Pesanan diperbarui.';}
    }elseif($a==='odel'){$pdo->prepare('DELETE FROM orders WHERE id=?')->execute([(int)$_POST['id']]);$msg='Pesanan dihapus.';
    }elseif($a==='media_upload'){
      $f=up_file($_FILES['media']??[],8388608,IMG,'media',1600);
      if($f){$msg='Media berhasil diunggah.';$redir='admin.php?p=media';}
      else $err='Unggahan gagal. Gunakan JPG, PNG, atau WebP maksimal 8 MB.';
    }elseif($a==='media_delete'){
      $path=(string)($_POST['path']??'');$real=realpath(__DIR__.'/'.ltrim($path,'/'));$root=realpath(__DIR__.'/uploads');
      if(!$real||!$root||strpos($real,$root.DIRECTORY_SEPARATOR)!==0||!is_file($real))$err='File media tidak valid.';
      else{
        $used=(int)val($pdo,'SELECT COUNT(*) FROM settings WHERE v=?',[$path])
          +(int)val($pdo,'SELECT COUNT(*) FROM product_images WHERE file=?',[$path])
          +(int)val($pdo,'SELECT COUNT(*) FROM links WHERE image=?',[$path])
          +(int)val($pdo,'SELECT COUNT(*) FROM posts WHERE image=?',[$path])
          +(int)val($pdo,'SELECT COUNT(*) FROM products WHERE preview_file=?',[$path]);
        if($used>0)$err='Media masih digunakan oleh '.$used.' konten. Lepaskan dari konten terlebih dahulu.';
        elseif(!@unlink($real))$err='File tidak dapat dihapus.';
        else{$msg='Media berhasil dihapus.';$redir='admin.php?p=media';}
      }
    }elseif($a==='backup'){dump_sql($pdo);
    }elseif($a==='export'){export_orders($pdo);
    }elseif($a==='sales_export'){export_sales_report($pdo,(string)($_POST['from']??''),(string)($_POST['to']??''),(string)($_POST['status']??''));
    }elseif($a==='reconcile_export'){export_reconciliation_report($pdo,(string)($_POST['from']??''),(string)($_POST['to']??''));
    }elseif($a==='customers_export'){export_customer_report($pdo,(string)($_POST['from']??''),(string)($_POST['to']??''),(string)($_POST['q']??''),(string)($_POST['type']??'all'));
    }elseif($a==='promotions_export'){export_promotion_report($pdo,(string)($_POST['from']??''),(string)($_POST['to']??''),(string)($_POST['q']??''));
    }elseif($a==='audit_export'){export_admin_audit($pdo,(string)($_POST['from']??''),(string)($_POST['to']??''),(string)($_POST['q']??''));
    }elseif($a==='followup_log'){
      $kind=(string)($_POST['kind']??'');$detail=trim((string)($_POST['detail']??''));
      $allowed=['payment'=>'followup_payment','delivery'=>'followup_delivery','repeat'=>'followup_repeat'];
      if(!isset($allowed[$kind])||$detail===''||mb_strlen($detail)>180)$err='Data follow-up tidak valid.';
      else{$action=$allowed[$kind];admin_log($pdo,$action,$detail);$msg='Follow-up dicatat pada log admin.';$redir='admin.php?p=followups&type='.urlencode($kind);}
    }
  }
  if($msg&&!$err){flash($msg);go($redir??($_SERVER['REQUEST_URI']??'admin.php'));}
}
$fl=$_SESSION['fl']??null;unset($_SESSION['fl']);
$S=settings($pdo);
if($p==='home'&&$in){
  $homeDraft=json_decode((string)($S['home_draft_json']??''),true);
  if(is_array($homeDraft)){
    $S=array_merge($S,$homeDraft);
    $S['home_draft_active']='1';
    $_SESSION['home_preview_token']=$_SESSION['home_preview_token']??bin2hex(random_bytes(24));
    $S['home_preview_url']=site_base().'/?home_preview='.urlencode($_SESSION['home_preview_token']);
  }
}
$tk=$S['theme']??'retro';
$nb=$in?(int)val($pdo,"SELECT COUNT(*) FROM orders WHERE status='baru'"):0;
$NAV=[['dashboard','Ringkasan','home'],['pixel','Beranda','layout'],['blog','Blog','pen'],['content','Konten','doc'],['media','Media Library','media'],['links','Portal','link'],['products','Produk','box'],['categories','Kategori','grid'],['orders','Pesanan','bag'],['coupons','Diskon','tag'],['sales','Laporan Penjualan','chart'],['reconcile','Rekonsiliasi','check'],['customers','Pelanggan / CRM','user'],['promotions','Analitik Promosi','chart'],['followups','Follow-up','message'],['notifications','Pusat Notifikasi','bell'],['stats','Statistik','chart'],['settings','Pengaturan','gear'],['account','Akun','user'],['users','Pengguna','user'],['security','Keamanan','shield'],['activity','Aktivitas','chart'],['trash','Sampah','doc'],['backup','Cadangan','db']];
$valid=['pixel','dashboard','sales','reconcile','customers','promotions','followups','notifications','security','users','trash','activity','revisions','homeanalytics','orders','products','media','product','categories','coupons','links','content','blog','post','home','stats','settings','account','backup'];
if(!in_array($p,$valid,true))$p='dashboard';
if($role!=='admin'){$NAV=array_values(array_filter($NAV,fn($x)=>!in_array($x[0],['users','backup','settings','account','activity','security','homeanalytics'],true)));if(in_array($p,['users','backup','settings','account','activity','security','homeanalytics'],true))$p='dashboard';}
$cur=$p==='product'?'products':($p==='post'?'blog':$p);
if($in)require 'adm/pages.php';
$v='?v='.@filemtime(__DIR__.'/assets/css/admin.css');
?><!DOCTYPE html><html lang="id" data-theme="light" data-theme-preset="<?=e($S['theme']??'retro')?>" data-theme-rev="<?=e($S['site_mode_rev']??'1')?>"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow"><title>Admin · <?=e($S['site_name']??'Paday')?></title>
<link rel="stylesheet" href="assets/css/site.css?v=<?=@filemtime(__DIR__.'/assets/css/site.css')?>"><link rel="stylesheet" href="assets/css/admin.css<?=$v?>"><link rel="stylesheet" href="assets/css/paday-admin-workspace-phase37.css?v=<?=@filemtime(__DIR__."/assets/css/paday-admin-workspace-phase37.css")?>"><?php if($p==='home'):?><link rel="stylesheet" href="assets/css/paday-home-control-center-phase29.css?v=<?=@filemtime(__DIR__.'/assets/css/paday-home-control-center-phase29.css')?>"><link rel="stylesheet" href="assets/css/paday-home-control-center-phase30.css?v=<?=@filemtime(__DIR__.'/assets/css/paday-home-control-center-phase30.css')?>"><link rel="stylesheet" href="assets/css/paday-home-control-center-phase31.css?v=<?=@filemtime(__DIR__.'/assets/css/paday-home-control-center-phase31.css')?>"><link rel="stylesheet" href="assets/css/paday-home-control-center-phase32.css?v=<?=@filemtime(__DIR__.'/assets/css/paday-home-control-center-phase32.css')?>"><?php endif;?><?=theme_font_links($tk,$S)?><style><?=theme_css($tk,$S)?></style><link rel="stylesheet" href="assets/css/paday-unified-theme.css?v=<?=@filemtime(__DIR__."/assets/css/paday-unified-theme.css")?>">
<script>(function(){var r=document.documentElement,base='<?=e(($S['site_mode']??'light')==='dark'?'dark':'light')?>',rev=r.dataset.themeRev||'1',mode=base;try{var p=JSON.parse(localStorage.getItem('df-theme-pref')||'null');if(p&&p.rev===rev&&(p.mode==='light'||p.mode==='dark'))mode=p.mode;else localStorage.setItem('df-theme-pref',JSON.stringify({rev:rev,mode:base}));}catch(e){}r.dataset.theme=mode;})();</script></head><body class="adm">
<?php if(!$in&&!empty($_SESSION['pre2fa'])):?>
<div class="auth"><form method="post" class="card"><?=t()?><input type="hidden" name="a" value="login2">
 <p class="kw">Verifikasi dua langkah</p><h1>Masukkan kode</h1><p class="hint">Buka aplikasi autentikator dan masukkan kode 6 digit, atau salah satu kode cadangan 8 digit.</p>
 <?php if($err):?><div class="flash err" style="margin-top:1rem"><?=e($err)?></div><?php endif;?>
 <div class="f"><label>Kode</label><input name="code" inputmode="numeric" autocomplete="one-time-code" required autofocus></div>
 <p style="margin-top:1.2rem"><button class="btn" style="width:100%">Masuk</button></p><p style="margin-top:.6rem;text-align:center"><button class="link" name="a" value="cancel2fa" style="background:none;border:0;cursor:pointer;font:inherit">Batal</button></p></form></div>
<?php elseif(!$in):?>
<div class="auth"><form method="post" class="card"><?=t()?><input type="hidden" name="a" value="<?=$n===0?'setup':'login'?>">
 <p class="kw">Admin</p><h1><?=$n===0?'Buat akun admin pertama':'Masuk'?></h1><p class="hint"><?=e($S['site_name']??'Paday')?></p>
 <?php if($err):?><div class="flash err" style="margin-top:1rem"><?=e($err)?></div><?php endif;?>
 <div class="f"><label>Username</label><input name="u" required autocomplete="username" autofocus></div>
 <div class="f"><label>Password<?=$n===0?' (minimal 12 karakter)':''?></label><input type="password" name="p" required autocomplete="<?=$n===0?'new-password':'current-password'?>"></div>
 <p style="margin-top:1.2rem"><button class="btn" style="width:100%">Lanjut</button></p></form></div>
<?php else:?>
<div class="shell">
 <aside class="side" aria-label="Navigasi admin"><a class="brand" href="admin.php"><?=e($S['site_name']??'Admin')?><small>Panel admin</small></a>
  <nav aria-label="Menu admin"><?php foreach($NAV as [$k,$l,$ic]):?><a class="<?=$cur===$k?'on':''?>" href="admin.php?p=<?=$k?>"<?=$cur===$k?' aria-current="page"':''?>><?=aicon($ic)?><span><?=$l?></span><?php if($k==='orders'&&$nb):?><em class="cnt"><?=$nb?></em><?php elseif($k==='notifications'):$nn=(int)val($pdo,"SELECT COUNT(*) FROM orders WHERE (status='baru' AND created_at>".(time()-86400).") OR (status='baru' AND price>0 AND created_at<".(time()-86400).")");if($nn):?><em class="cnt"><?=$nn?></em><?php endif;endif;?></a><?php endforeach;?></nav>
  <div class="foot"><a href="/" target="_blank" rel="noopener"><?=aicon('eye')?><span>Lihat situs</span></a><button type="button" data-admin-theme><?=aicon('gear')?><span>Mode terang/gelap</span></button><form method="post" action="admin.php" class="admin-logout"><?=t()?><input type="hidden" name="a" value="logout"><button type="submit"><?=aicon('out')?><span>Keluar</span></button></form></div></aside>
 <main class="main"><div class="content">
  <?php if($fl):?><div class="flash <?=$fl[0]==='ok'?'ok':'err'?>"><?=e($fl[1])?></div><?php endif;?>
  <?php if($err):?><div class="flash err"><?=e($err)?></div><?php endif;?>
  <?php ('pg_'.$p)($pdo,$S);?>
 </div></main></div>
<?php endif;?>
<?php if($in):?><script>(function(){var r=document.documentElement,b=document.querySelector('[data-admin-theme]'),rev=r.dataset.themeRev||'1';function apply(t,save){if(t!=='light'&&t!=='dark')return;r.dataset.theme=t;if(save){try{localStorage.setItem('df-theme-pref',JSON.stringify({rev:rev,mode:t}))}catch(e){}}}if(b)b.addEventListener('click',function(){apply(r.dataset.theme==='dark'?'light':'dark',true)});window.addEventListener('storage',function(e){if(e.key==='df-theme-pref'){try{var p=JSON.parse(e.newValue||'null');if(p&&p.rev===rev)apply(p.mode,false)}catch(x){}}})})();</script><?php endif;?>
</body></html>
