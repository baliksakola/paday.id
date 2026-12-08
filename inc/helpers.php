<?php
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function settings($pdo){return $pdo->query('SELECT k,v FROM settings')->fetchAll(PDO::FETCH_KEY_PAIR);}
function set_setting(PDO $pdo,string $k,string $v):void{$pdo->prepare('INSERT INTO settings(k,v) VALUES(?,?) ON DUPLICATE KEY UPDATE v=VALUES(v)')->execute([$k,$v]);}
function site_base(){return defined('PADAY_BASE_URL')?rtrim(PADAY_BASE_URL,'/'):'https://paday.id';}

function ensure_tables(PDO $pdo):void{
  $opt=' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4';
  foreach([
    "CREATE TABLE IF NOT EXISTS settings(k VARCHAR(50) PRIMARY KEY, v TEXT)$opt",
    "CREATE TABLE IF NOT EXISTS admins(id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) UNIQUE NOT NULL, password_hash VARCHAR(255) NOT NULL, totp_secret VARCHAR(64) NULL, totp_on TINYINT(1) NOT NULL DEFAULT 0, totp_backup TEXT NULL)$opt",
    "CREATE TABLE IF NOT EXISTS login_attempts(id INT AUTO_INCREMENT PRIMARY KEY, ip VARCHAR(45) NOT NULL, ts INT NOT NULL, KEY(ip,ts))$opt",
    "CREATE TABLE IF NOT EXISTS posts(id INT AUTO_INCREMENT PRIMARY KEY, slug VARCHAR(120) NOT NULL UNIQUE, title VARCHAR(200) NOT NULL, excerpt VARCHAR(300) NOT NULL DEFAULT '', body MEDIUMTEXT NOT NULL, image VARCHAR(255) NOT NULL DEFAULT '', published TINYINT(1) NOT NULL DEFAULT 0, created_at INT NOT NULL)$opt",
    "CREATE TABLE IF NOT EXISTS links(id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(150) NOT NULL, url VARCHAR(255) NOT NULL, sort INT NOT NULL DEFAULT 0, image VARCHAR(255) NOT NULL DEFAULT '')$opt",
  ] as $sql)$pdo->exec($sql);
  // Kolom tambahan untuk instalasi lama; bila sudah ada, galatnya diabaikan.
  foreach([
    "ALTER TABLE admins ADD COLUMN totp_secret VARCHAR(64) NULL",
    "ALTER TABLE admins ADD COLUMN totp_on TINYINT(1) NOT NULL DEFAULT 0",
    "ALTER TABLE admins ADD COLUMN totp_backup TEXT NULL",
    "ALTER TABLE links ADD COLUMN image VARCHAR(255) NOT NULL DEFAULT ''",
    "ALTER TABLE posts ADD COLUMN deleted_at INT NULL DEFAULT NULL",
    "ALTER TABLE posts ADD COLUMN room VARCHAR(10) NOT NULL DEFAULT ''",
  ] as $sql){try{$pdo->exec($sql);}catch(Throwable $x){}}
  set_setting($pdo,'hub_v','1');
}

/* Kode verifikasi dua langkah (TOTP) */
function b32enc($bin){$a='ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';$bits='';foreach(str_split($bin) as $c)$bits.=str_pad(decbin(ord($c)),8,'0',STR_PAD_LEFT);$o='';foreach(str_split($bits,5) as $b)$o.=$a[bindec(str_pad($b,5,'0'))];return $o;}
function b32dec($s){$a='ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';$bits='';foreach(str_split(strtoupper(preg_replace('/[^A-Za-z2-7]/','',$s))) as $c)$bits.=str_pad(decbin(strpos($a,$c)),5,'0',STR_PAD_LEFT);$o='';foreach(str_split($bits,8) as $b)if(strlen($b)===8)$o.=chr(bindec($b));return $o;}
function totp_code($secret,$t=null){$c=intdiv($t??time(),30);$h=hash_hmac('sha1',pack('J',$c),b32dec($secret),true);$o=ord($h[19])&15;return str_pad((string)((unpack('N',substr($h,$o,4))[1]&0x7fffffff)%1000000),6,'0',STR_PAD_LEFT);}
function totp_verify($secret,$code){$code=preg_replace('/\D/','',$code);if(strlen($code)!==6)return false;foreach([-1,0,1] as $w)if(hash_equals(totp_code($secret,time()+30*$w),$code))return true;return false;}

/* Tulisan */
function tanggal($ts){$b=[1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];return date('j',(int)$ts).' '.$b[(int)date('n',(int)$ts)].' '.date('Y',(int)$ts);}
function post_excerpt(array $p,int $n=150):string{return $p['excerpt']!==''?$p['excerpt']:mb_strimwidth(trim(preg_replace('/\s+/',' ',preg_replace('/^(## |- )/m','',(string)$p['body']))),0,$n,'…');}
function render_text(string $body):string{
  $out='';
  foreach(preg_split('/\R\s*\R/',trim($body)) as $block){
    $lines=preg_split('/\R/',trim($block));
    if(str_starts_with($lines[0],'## ')){$out.='<h2>'.e(substr(array_shift($lines),3)).'</h2>';if(!$lines)continue;}
    if(!array_filter($lines,fn($l)=>!str_starts_with($l,'- ')))$out.='<ul>'.implode('',array_map(fn($l)=>'<li>'.e(substr($l,2)).'</li>',$lines)).'</ul>';
    else $out.='<p>'.implode('<br>',array_map('e',$lines)).'</p>';
  }
  return $out;
}
function posts_list(PDO $pdo,string $room='',int $limit=60):array{
  $st=$pdo->prepare('SELECT * FROM posts WHERE published=1 AND deleted_at IS NULL'.($room!==''?' AND room=?':'').' ORDER BY created_at DESC,id DESC LIMIT '.$limit);
  $st->execute($room!==''?[$room]:[]);return $st->fetchAll();
}
function works_list(PDO $pdo):array{
  // Contoh bawaan (example.com) tidak ditampilkan.
  return $pdo->query("SELECT * FROM links WHERE url NOT LIKE '%example.com%' ORDER BY sort,id")->fetchAll();
}
function local_image($path):string{$path=(string)$path;return $path!==''&&str_starts_with($path,'uploads/')&&!str_contains($path,'..')&&is_file(__DIR__.'/../'.$path)?$path:'';}

/* Unggah gambar: jenis diperiksa dari isi berkas, nama diacak. */
function upload_image(array $f):string{
  if(($f['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE)return '';
  if($f['error']!==UPLOAD_ERR_OK||$f['size']>3*1024*1024)throw new RuntimeException('Gambar gagal diunggah (maksimal 3 MB).');
  $info=@getimagesize($f['tmp_name']);$ext=[IMAGETYPE_JPEG=>'jpg',IMAGETYPE_PNG=>'png',IMAGETYPE_WEBP=>'webp',IMAGETYPE_GIF=>'gif'][$info[2]??0]??null;
  if(!$ext)throw new RuntimeException('Gambar harus JPG, PNG, WEBP, atau GIF.');
  $name='uploads/img-'.bin2hex(random_bytes(8)).'.'.$ext;
  if(!move_uploaded_file($f['tmp_name'],__DIR__.'/../'.$name))throw new RuntimeException('Folder uploads tidak bisa ditulisi.');
  return $name;
}
