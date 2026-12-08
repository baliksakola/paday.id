<?php
date_default_timezone_set('Asia/Jakarta');
// Canonical production origin. Do not trust the incoming Host header for generated links.
if (!defined('PADAY_BASE_URL')) define('PADAY_BASE_URL', 'https://paday.id');
if (!headers_sent()) {
  header('X-Content-Type-Options: nosniff');
  header('X-Frame-Options: SAMEORIGIN');
  header('Referrer-Policy: strict-origin-when-cross-origin');
  header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
  if ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
      (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')) {
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
  }
}
// Konfigurasi database melalui environment variables hosting.
// Jangan simpan kredensial database di repository atau arsip publik.
$dbHost=getenv('DB_HOST') ?: 'localhost';
$dbName=getenv('DB_NAME') ?: 'u657323524_paday';
$dbUser=getenv('DB_USER') ?: 'u657323524_paday';
$dbPass=getenv('DB_PASS') ?: 'B@l1k$4k0l4';
// File khusus di hosting (tidak ikut Git) mengalahkan nilai di atas.
if(is_file(__DIR__.'/config.local.php')){
  $local=require __DIR__.'/config.local.php';
  if(is_array($local)){
    $dbHost=$local['host']??$dbHost;
    $dbName=$local['name']??$dbName;
    $dbUser=$local['user']??$dbUser;
    $dbPass=$local['pass']??$dbPass;
  }
}
if($dbName==='' || $dbUser==='' || $dbPass===''){
  http_response_code(503);
  exit('Konfigurasi database belum lengkap. Isi DB_HOST, DB_NAME, DB_USER, dan DB_PASS pada environment hosting.');
}
// Harden PHP sessions. A fresh cookie name intentionally invalidates legacy sessions.
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
if (PHP_VERSION_ID >= 70300) {
  session_name('PADAYSESSID');
  ini_set('session.use_strict_mode', '1');
  ini_set('session.use_only_cookies', '1');
  ini_set('session.use_trans_sid', '0');
  session_set_cookie_params([
    'lifetime'=>0, 'path'=>'/', 'secure'=>$isHttps,
    'httponly'=>true, 'samesite'=>'Lax'
  ]);
} else {
  ini_set('session.use_strict_mode', '1');
  ini_set('session.use_only_cookies', '1');
  ini_set('session.use_trans_sid', '0');
  session_set_cookie_params(0, '/; samesite=Lax', '', $isHttps, true);
}
session_start();
$pdo=new PDO('mysql:host='.$dbHost.';dbname='.$dbName.';charset=utf8mb4',$dbUser,$dbPass,[
  PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES=>false
]);
/*
 * Schema upgrade, versioned per visitor session to avoid INFORMATION_SCHEMA
 * and CREATE TABLE checks on every public page request.
 */
function cms_ensure_column(PDO $pdo,string $table,string $column,string $definition):void{
  $allowed=['admins'=>['role'],'posts'=>['deleted_at','meta_title','meta_description'],
            'products'=>['meta_title','meta_description']];
  if(!isset($allowed[$table])||!in_array($column,$allowed[$table],true))return;
  $q=$pdo->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=? AND COLUMN_NAME=?");
  $q->execute([$table,$column]);
  if(!(int)$q->fetchColumn())$pdo->exec("ALTER TABLE `$table` ADD COLUMN `$column` $definition");
}
$schemaVersion=13;
if((int)($_SESSION['paday_schema_version']??0)<$schemaVersion){
  try{
    cms_ensure_column($pdo,'admins','role',"VARCHAR(20) NOT NULL DEFAULT 'admin'");
    cms_ensure_column($pdo,'posts','deleted_at','INT NULL DEFAULT NULL');
    cms_ensure_column($pdo,'posts','meta_title',"VARCHAR(200) NOT NULL DEFAULT ''");
    cms_ensure_column($pdo,'posts','meta_description',"VARCHAR(320) NOT NULL DEFAULT ''");
    cms_ensure_column($pdo,'products','meta_title',"VARCHAR(200) NOT NULL DEFAULT ''");
    cms_ensure_column($pdo,'products','meta_description',"VARCHAR(320) NOT NULL DEFAULT ''");
    $pdo->exec("CREATE TABLE IF NOT EXISTS post_revisions(
      id BIGINT AUTO_INCREMENT PRIMARY KEY, post_id INT NOT NULL, admin_id INT NULL,
      title VARCHAR(200) NOT NULL, slug VARCHAR(120) NOT NULL, excerpt VARCHAR(300) NOT NULL DEFAULT '',
      body MEDIUMTEXT NOT NULL, image VARCHAR(255) NOT NULL DEFAULT '', published TINYINT(1) NOT NULL DEFAULT 0,
      created_at INT NOT NULL, KEY(post_id,created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS admin_logs(
      id BIGINT AUTO_INCREMENT PRIMARY KEY, admin_id INT NULL, username VARCHAR(50) NOT NULL DEFAULT '',
      action VARCHAR(80) NOT NULL, detail VARCHAR(255) NOT NULL DEFAULT '', ip VARCHAR(45) NOT NULL DEFAULT '',
      created_at INT NOT NULL, KEY(created_at), KEY(admin_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS analytics_daily(
      day DATE NOT NULL, path VARCHAR(160) NOT NULL, source VARCHAR(100) NOT NULL DEFAULT 'direct',
      device VARCHAR(20) NOT NULL DEFAULT 'desktop', hits INT UNSIGNED NOT NULL DEFAULT 0,
      PRIMARY KEY(day,path,source,device), KEY(day), KEY(source,day), KEY(device,day)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS home_events(
      id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
      event_day DATE NOT NULL,
      event_key VARCHAR(40) NOT NULL,
      target_id INT UNSIGNED NOT NULL DEFAULT 0,
      target_label VARCHAR(160) NOT NULL DEFAULT '',
      section_key VARCHAR(40) NOT NULL DEFAULT '',
      created_at INT UNSIGNED NOT NULL,
      KEY(event_day), KEY(event_key,event_day), KEY(target_id,event_key,event_day), KEY(section_key,event_day)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $_SESSION['paday_schema_version']=$schemaVersion;
  }catch(Throwable $ex){
    error_log('Dayang CMS migration: '.$ex->getMessage());
  }
}
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function settings($pdo){return $pdo->query('SELECT k,v FROM settings')->fetchAll(PDO::FETCH_KEY_PAIR);}
function home_copy_defaults(): array {
  return [
    'home_hero_kicker'=>'DAYANG FRESH • DIGITAL STUDIO / INDONESIA',
    'home_hero_title'=>'Ide bagus.', 'home_hero_accent'=>'Dibuat jadi nyata.',
    'home_hero_lead'=>'Saya {owner} — guru matematika yang senang membangun website, merancang produk digital, dan mengeksplorasi ide lewat teknologi.',
    'home_hero_support'=>'Dari kebutuhan sekolah sampai kebutuhan bisnis, saya bantu ubah proses yang rumit menjadi pengalaman digital yang lebih sederhana.',
    'home_hero_cta_primary'=>'Lihat layanan', 'home_hero_cta_secondary'=>'Lihat karya',
    'home_hero_meta_left'=>'DESIGN • BUILD • TEACH', 'home_hero_meta_right'=>'CREATED WITH CURIOSITY',
    'home_showcase_title'=>'DAYANG_FRESH.STUDIO', 'home_showcase_index'=>'CREATIVE WORKSPACE / 001',
    'home_showcase_caption'=>'THINK / MAKE / REPEAT', 'home_showcase_status'=>'✓ ready to launch',
    'home_showcase_bottom_left'=>'PRESS START TO EXPLORE', 'home_showcase_bottom_right'=>'INDEPENDENT DIGITAL STUDIO',
    'home_showcase_web_label'=>'01 / WEB', 'home_showcase_web_title'=>'Build digital things',
    'home_showcase_math_label'=>'02 / MATH', 'home_showcase_math_title'=>'Find the pattern',
    'home_showcase_ride_label'=>'03 / RIDE', 'home_showcase_ride_title'=>'Take the long way',
    'home_showcase_sound_label'=>'04 / SOUND', 'home_showcase_sound_title'=>'Keep the rhythm',
    'home_showcase_terminal_line1'=>'const idea = creativity;', 'home_showcase_terminal_line2'=>'idea.build();',
    'home_hero_float_label1'=>'CREATIVE MODE: ON', 'home_hero_float_label2'=>'EST. DAYANG FRESH',
    'home_header_cta'=>'Jelajahi Layanan',
    'home_ribbon_1'=>'WEBSITE & DIGITAL SYSTEM', 'home_ribbon_2'=>'EDUCATION TOOLS',
    'home_ribbon_3'=>'PERSONAL PROJECTS', 'home_ribbon_4'=>'MADE TO BE USEFUL',
    'home_services_kicker'=>'APA YANG SAYA KERJAKAN', 'home_services_title'=>'Dari ide sampai siap digunakan',
    'home_services_subtitle'=>'Layanan digital yang dirancang untuk kebutuhan sekolah, usaha, dan personal.',
    'home_service1_label'=>'01 / DIGITAL EXPERIENCE', 'home_service1_title'=>'Website & landing page',
    'home_service1_desc'=>'Website profil, company profile, landing page, dan katalog digital yang jelas, responsif, serta mudah dikelola.', 'home_service1_link'=>'Diskusikan website',
    'home_service2_label'=>'02 / SYSTEM & AUTOMATION', 'home_service2_title'=>'Sistem & administrasi',
    'home_service2_desc'=>'Formulir online, dashboard, sistem pencatatan, dan perangkat kerja digital untuk membantu proses lebih tertata.', 'home_service2_link'=>'Diskusikan sistem',
    'home_service3_label'=>'03 / DIGITAL GOODS', 'home_service3_title'=>'Produk digital',
    'home_service3_desc'=>'Template, perangkat administrasi guru, dokumen, dan produk siap pakai yang dapat disesuaikan dengan kebutuhan.', 'home_service3_link'=>'Lihat produk',
    'home_categories_kicker'=>'DIGITAL CATALOG', 'home_categories_title'=>'Temukan alat yang tepat',
    'home_categories_subtitle'=>'Jelajahi kategori, buka detail produk, dan lihat preview sebelum memesan.',
    'home_featured_kicker'=>'PILIHAN DIGITAL', 'home_featured_title'=>'Produk yang siap membantu pekerjaan',
    'home_featured_subtitle'=>'Perangkat digital, template, dan solusi yang bisa langsung digunakan.',
    'home_portfolio_kicker'=>'SELECTED WORKS', 'home_portfolio_title'=>'Proyek dan karya terpilih',
    'home_portfolio_subtitle'=>'Beberapa contoh ruang digital, eksperimen, dan pekerjaan yang pernah dibuat.',
    'home_steps_kicker'=>'CARA PESAN', 'home_steps_title'=>'Tiga langkah, sekali kayuh sampai', 'home_steps_subtitle'=>'Tanpa antre, tanpa ribet — alurnya sederhana dan jelas.',
    'home_testimonials_kicker'=>'TESTIMONI', 'home_testimonials_title'=>'Kata mereka yang sudah memakai', 'home_testimonials_subtitle'=>'Pengalaman pengguna setelah menggunakan produk dan layanan.',
    'home_blog_kicker'=>'ARTIKEL', 'home_blog_title'=>'Informasi dan artikel terbaru', 'home_blog_view_all'=>'Lihat semua',
    'home_about_kicker'=>'BEHIND THE WORK / TENTANG SAYA', 'home_about_title'=>'Guru di kelas. Pembuat solusi di dunia digital.',
    'home_fact1_label'=>'01 / EDUCATION', 'home_fact1_title'=>'Guru Matematika', 'home_fact1_desc'=>'Menyederhanakan konsep, menyusun pembelajaran, dan menemukan pola dalam pemecahan masalah.',
    'home_fact2_label'=>'02 / WEB & TECH', 'home_fact2_title'=>'Web development', 'home_fact2_desc'=>'Senang merancang website, mencoba teknologi, dan mengubah kebutuhan menjadi solusi digital.',
    'home_fact3_label'=>'03 / CYCLING', 'home_fact3_title'=>'Bersepeda', 'home_fact3_desc'=>'Menikmati perjalanan, mengeksplorasi rute, dan menjaga ritme di luar layar.',
    'home_fact4_label'=>'04 / MUSIC', 'home_fact4_title'=>'Musik & hip-hop', 'home_fact4_desc'=>'Menikmati musik, menulis ide, dan menyalurkan kreativitas lewat kata serta irama.',
    'home_faq_kicker'=>'FAQ', 'home_faq_title'=>'Pertanyaan yang sering muncul', 'home_faq_subtitle'=>'Jawaban singkat sebelum Anda memesan.',
    'home_contact_kicker'=>'KONTAK', 'home_contact_title'=>'Punya ide atau kebutuhan digital?',
    'home_contact_accent'=>'Mari kita bangun bersama.', 'home_contact_copy'=>'Ceritakan kebutuhan Anda. Kita bahas solusi, ruang lingkup, dan langkah pengerjaannya.',
    'home_contact_button'=>'WhatsApp', 'home_contact_catalog'=>'Lihat katalog',
    'home_footer_browse'=>'JELAJAHI', 'home_footer_info'=>'INFORMASI', 'home_footer_signature'=>'built with focus',
    'home_footer_home'=>'Beranda', 'home_footer_products'=>'Produk digital', 'home_footer_services'=>'Jasa & layanan', 'home_footer_blog'=>'Blog', 'home_footer_copyright'=>'Seluruh hak dilindungi.',
    'home_nav_home'=>'Beranda', 'home_nav_services'=>'Layanan', 'home_nav_products'=>'Produk digital',
    'home_nav_portfolio'=>'Portfolio', 'home_nav_about'=>'Tentang saya', 'home_nav_contact'=>'Kontak',
    'home_discovery_title'=>'Temukan yang kamu butuhkan.',
    'home_discovery_subtitle'=>'Cari produk digital berdasarkan nama, kebutuhan, atau kategori.',
    'home_smart_new_title'=>'Produk terbaru', 'home_smart_popular_title'=>'Paling diminati',
    'home_offer_title'=>'Penawaran pilihan', 'home_free_title'=>'Produk gratis'
  ];
}
function home_text(array $s,string $key): string {
  static $defaults=null;
  if($defaults===null)$defaults=home_copy_defaults();
  $value=array_key_exists($key,$s)?(string)$s[$key]:(string)($defaults[$key]??'');
  return str_replace(['{owner}','{site_name}'],[(string)($s['owner']??''),(string)($s['site_name']??'')],$value);
}
function rp($n){return 'Rp '.number_format((int)$n,0,',','.');}

function themes(){static $t=[
 'pelangi'=>['Pelangi',['#FBF7F2','#FEFDFB','#E9E2D8','#E8452E','#FCE9E6','#7CC4FF','#FF9E8F','#FFD166','#7DE0B8','#7CC4FF','#C4A8FF','#FF9ECB'],['#1D1811','#282218','#342C20','#534837','#F48171','#4F2722','#7EBDF1','#7E352A','#7E652A','#2A7E5C','#2A587E','#452A7E','#7E2A51']],
 'permen'=>['Permen',['#FBF2F8','#FEFBFD','#E9D8E3','#C026A3','#F7E5F4','#FFD3A1','#FF9ECB','#C9A8FF','#8FE3F0','#FFD3A1','#B5F0C5','#FFADAD'],['#1D1119','#281823','#34202D','#533749','#EA7BD5','#4F2246','#F1BB7E','#7E2A51','#4A2A7E','#2A737E','#7E572A','#2A7E41','#7E2A2A']],
 'tropis'=>['Tropis',['#F2FBF6','#FBFEFC','#D8E9E0','#0E9F6E','#E2F3EE','#7CC4FF','#7DE0B8','#FFD166','#FF9E8F','#7CC4FF','#B7F07D','#FFB57A'],['#111D17','#182820','#20342A','#375345','#6FF6C9','#224F3F','#7EBDF1','#2A7E5C','#7E652A','#7E352A','#2A587E','#557E2A','#7E4F2A']],
 'samudra'=>['Samudra',['#F2F7FB','#FBFDFE','#D8E2E9','#0B7BD6','#E2EFFA','#7DE0B8','#7CC4FF','#8FE3F0','#B7C8FF','#7DE0B8','#C4A8FF','#FFD166'],['#11181D','#182128','#202C34','#374753','#6ABAFB','#223A4F','#7EF1C3','#2A587E','#2A737E','#2A3E7E','#2A7E5C','#452A7E','#7E652A']],
 'senja'=>['Senja',['#FBF5F2','#FEFCFB','#E9DED8','#E0531F','#FBEAE4','#FF9ECB','#FFB57A','#FF9E8F','#FFD166','#FF9ECB','#C4A8FF','#F7E08B'],['#1D1511','#281E18','#342720','#534137','#F09675','#4F2E22','#F17EB3','#7E4F2A','#7E352A','#7E652A','#7E2A51','#452A7E','#7E6C2A']],
 'ungu'=>['Ungu',['#F5F2FB','#FCFBFE','#DFD8E9','#6D3DE0','#EDE8FB','#8FE3F0','#C4A8FF','#FF9ECB','#7CC4FF','#8FE3F0','#FFD166','#B5F0C5'],['#16111D','#1E1828','#282034','#433753','#9A77EE','#2F224F','#7EE1F1','#452A7E','#7E2A51','#2A587E','#2A737E','#7E652A','#2A7E41']],
 'hutan'=>['Hutan',['#F2FBF2','#FBFEFB','#D8E9D8','#2F8F3A','#E6F2E7','#F2C78F','#B7F07D','#7DE0B8','#FFD166','#F2C78F','#9ED8FF','#D9B8FF'],['#111D11','#182818','#203420','#375337','#88DD92','#224F27','#F1BF7E','#557E2A','#2A7E5C','#7E652A','#7E5A2A','#2A5C7E','#512A7E']],
 'mawar'=>['Mawar',['#FBF2F4','#FEFBFC','#E9D8DC','#D6336C','#FAE7ED','#C9A8FF','#FF9ECB','#FFB3B3','#FFD3A1','#C9A8FF','#8FE3F0','#B5F0C5'],['#1D1114','#28181C','#342025','#53373E','#E97CA2','#4F2231','#AA7EF1','#7E2A51','#7E2A2A','#7E572A','#4A2A7E','#2A737E','#2A7E41']],
 'mentari'=>['Mentari',['#FBF9F2','#FEFDFB','#E9E6D8','#C77700','#F8EFE0','#B7F07D','#FFD166','#FFB57A','#FF9E8F','#B7F07D','#7CC4FF','#D9B8FF'],['#1D1B11','#282518','#343020','#534D37','#FFC166','#4F3C22','#B8F17E','#7E652A','#7E4F2A','#7E352A','#557E2A','#2A587E','#512A7E']],
 'laut'=>['Laut',['#F2FAFB','#FBFDFE','#D8E8E9','#0A8F9E','#E2F2F3','#FFD166','#8FE3F0','#7DE0B8','#7CC4FF','#FFD166','#FF9ECB','#C4A8FF'],['#111C1D','#182728','#203234','#375053','#6BEBFA','#224A4F','#F1CE7E','#2A737E','#2A7E5C','#2A587E','#7E652A','#7E2A51','#452A7E']],
 'lavender'=>['Lavender',['#F8F2FB','#FDFBFE','#E5D8E9','#9B3DD6','#F3E8FA','#8FE3F0','#D9B8FF','#FF9ECB','#B7C8FF','#8FE3F0','#FFE08A','#B5F0C5'],['#1A111D','#241828','#2F2034','#4C3753','#BF7DE8','#3D224F','#7EE1F1','#512A7E','#7E2A51','#2A3E7E','#2A737E','#7E682A','#2A7E41']],
 'mono'=>['Monokrom',['#F5F5F7','#FCFCFD','#DFDEE3','#1F1B2E','#E4E4E6','#7CC4FF','#E7E3F5','#D4D0E6','#F2E9DA','#DDE8F5','#E8F0DE','#F5E0E6'],['#161519','#1E1E22','#28282D','#434148','#E6E6E6','#36353B','#7EBDF1','#36343D','#35343D','#3D3934','#34383D','#393D34','#3D3436']],

 'midnight'=>['Midnight',['#F0F4FA','#FAFCFF','#D9E1ED','#315CBA','#E4ECFA','#A7C5FF','#8FB5FF','#A7C5FF','#7E9FE0','#9FC8E9','#B9A7F4','#A8D8D0'],['#0D1424','#151F34','#1D2B45','#354968','#7EA8FF','#243B65','#9BC0FF','#365A9B','#4D6FA8','#315D80','#51458A','#2B756F','#7E5B9B']],
 'cyberpunk'=>['Cyberpunk',['#F3F0FA','#FCFAFF','#DDD5EF','#7C3AED','#EEE5FF','#B8FF3B','#A78BFA','#B8FF3B','#FF4FD8','#32D7F5','#FF8A4C','#A78BFA'],['#100B1D','#19112B','#24183B','#46335F','#B8FF3B','#302044','#FF4FD8','#B8FF3B','#FF4FD8','#32D7F5','#A78BFA','#FF8A4C','#7FE8D8']],
 'kopi'=>['Kopi',['#F6F0E7','#FFFCF7','#E4D7C5','#8B5E3C','#F0E4D5','#C9A27E','#D9B99B','#A97852','#D6B48F','#8B5E3C','#C7A77A','#B9C5A5'],['#1D1713','#292019','#382B21','#584638','#D8A77C','#493425','#E4C19D','#8B5E3C','#A97852','#C49A6C','#6C7C5A','#8A6B8F','#557A83']],
 'terracotta'=>['Terracotta',['#FAF1EB','#FFFCF9','#EAD8CC','#C45D3A','#F5E4DA','#E8A27C','#D98A68','#E7B08D','#C9A27A','#B9C9A5','#D8A7A1','#E7C66B'],['#211512','#2E1E1A','#402923','#62463C','#F09A75','#4B2C25','#E7B08D','#A84D35','#C46C4B','#8B6246','#657A54','#8A5260','#A78A45']],
 'sakura'=>['Sakura',['#FBF1F5','#FFFCFD','#EBD8E1','#C94F82','#F7E3EC','#F5B7D0','#EAA0C0','#F4C2D7','#D9B5EA','#A9DDE8','#F5D58D','#B9E0C6'],['#21131A','#2D1B25','#3B2632','#5A3C4B','#F18AB6','#4A2638','#F5B7D0','#A94F78','#C96F9A','#8C6A9C','#4D8290','#9C7B3F','#5B8B6B']],
 'arctic'=>['Arctic',['#EFF8FC','#FBFEFF','#D6E8EF','#1685A5','#E1F3F8','#A7E3F2','#8ED5E8','#B5E7F2','#B9D6F5','#A6D9C8','#D5C7F2','#F3D4A6'],['#101B22','#172832','#203641','#3B5B68','#65CDE5','#244652','#8EDFF0','#287F98','#3B9BB1','#527F9B','#4B8A78','#796C9A','#A17A4D']],
 'emerald'=>['Emerald',['#EFF7F2','#FAFDFB','#D5E5DA','#167A55','#DDF0E5','#A9D7B7','#8DC9A4','#B5DDBD','#E2C77E','#82C9C2','#A8C8E8','#D5B9E5'],['#101C17','#172820','#20372B','#3B5948','#75D4A3','#234C36','#A5E3B8','#267B52','#4C9568','#8D8750','#287B78','#4E7394','#86639A']],
 'graphite'=>['Graphite',['#F0F1F3','#FCFCFD','#D9DCE1','#3D4654','#E7E9ED','#A8B1BE','#7E8998','#B4BBC5','#D0D4DA','#A7B6C8','#B8B0C8','#B4C7BB'],['#111317','#1A1E24','#252A32','#414852','#C2CBD7','#2D333D','#A8B8CA','#4A5360','#657080','#8D99A8','#67768A','#7A718B','#63796F']],
 'sunset'=>['Sunset',['#FFF4EC','#FFFCF8','#EAD9CD','#E35D3B','#FBE4D7','#FFC078','#FF9B73','#F4B183','#E7C36A','#D78BAA','#A6B8DB','#B5C9A7'],['#211512','#2D1E1A','#3B2923','#5B4037','#FF9B73','#4B2C25','#FFC078','#D65A3A','#E47A59','#B87C43','#8C6285','#647DA5','#708C64']],
 'ocean'=>['Ocean Deep',['#EDF6F8','#FBFEFF','#D3E5E9','#087E8B','#DDF1F3','#8ED8D9','#5BC0BE','#83D4CF','#A5C9E8','#8FC7B7','#D8B7E8','#E7CA8A'],['#0B1B20','#12272E','#1B353D','#35545C','#55C9C8','#20444C','#8ED8D9','#197E83','#2C9A9A','#3B7891','#4E8D72','#785B91','#A18A4D']],
 'retro'=>['Retro Digital',['#F7F3E8','#FFFCF4','#DED5C4','#2855D9','#E7ECFC','#B9D94A','#FF7959','#EEC45C','#6FA7E8','#E6A0C4','#7BC7B1','#C6A0E8'],['#131925','#1B2332','#252F40','#3B4961','#7FA5FF','#263B60','#C4E36B','#FF9578','#E8C46C','#8CB9F5','#E9A8CC','#83D4BD','#C4A0F0']],
];return $t;}
// Karakter tema: [font judul, Google Fonts query, bobot judul, bobot sub-judul, radius px, pola latar, simbol hero]
function theme_meta($k){static $m=[
 'pelangi'=>['Fredoka','',600,600,30,'dots',['∑','π','△']],
 'permen'=>['Fredoka','',600,600,36,'dots',['+','×','○']],
 'tropis'=>['Fredoka','',600,600,30,'dots',['√','π','□']],
 'samudra'=>['Fredoka','',600,600,28,'dots',['∞','Δ','θ']],
 'senja'=>['Fredoka','',600,600,32,'dots',['½','≈','÷']],
 'ungu'=>['Fredoka','',600,600,30,'dots',['Σ','λ','∂']],
 'hutan'=>['Fredoka','',600,600,28,'dots',['x²','√','π']],
 'mawar'=>['Fredoka','',600,600,34,'dots',['φ','∮','ψ']],
 'mentari'=>['Fredoka','',600,600,30,'dots',['☼','∑','π']],
 'laut'=>['Fredoka','',600,600,30,'dots',['∿','Δ','π']],
 'lavender'=>['Fredoka','',600,600,32,'dots',['λ','Σ','∂']],
 'mono'=>['Fredoka','',600,600,22,'dots',['{ }','//','=>']],

 'midnight'=>['Space Grotesk','',700,600,18,'grid',['☾','✦','∞']],
 'cyberpunk'=>['Space Grotesk','',800,700,8,'diag',['//','01','⚡']],
 'kopi'=>['Georgia','',700,500,16,'lines',['☕','✳','⌂']],
 'terracotta'=>['Georgia','',700,600,20,'diag',['◒','✿','△']],
 'sakura'=>['Nunito','',800,700,28,'dots',['✿','❀','♡']],
 'arctic'=>['Inter','',700,600,20,'lines',['❄','◇','○']],
 'emerald'=>['Manrope','',800,700,16,'dots',['♧','✦','◈']],
 'graphite'=>['Space Grotesk','',700,600,6,'grid',['#','01','//']],
 'sunset'=>['Outfit','',800,700,24,'diag',['☼','◒','✦']],
 'ocean'=>['Inter','',700,600,18,'lines',['≈','◉','∞']],
 'retro'=>['Manrope','',800,700,12,'grid',['</>','∑','♫']],
];return $m[$k]??$m['retro'];}
function site_font_meta($key){static $fonts=[
 'manrope'=>['Manrope','Manrope:wght@400;500;600;700;800'],
 'inter'=>['Inter','Inter:wght@400;500;600;700;800'],
 'outfit'=>['Outfit','Outfit:wght@400;500;600;700;800'],
 'space-grotesk'=>['Space Grotesk','Space+Grotesk:wght@400;500;600;700'],
 'nunito'=>['Nunito',''],
 'system'=>['system-ui','']
 ];return $fonts[$key]??$fonts['manrope'];}
function theme_font_links($k,array $s=[]){$f=site_font_meta($s['site_font']??'manrope');if(!$f[1])return '';
 $u='https://fonts.googleapis.com/css2?family='.$f[1].'&display=swap';
 return '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="'.$u.'" media="print" onload="this.media=\'all\'"><noscript><link rel="stylesheet" href="'.$u.'"></noscript>';}
function theme_pattern($p){static $P=[
 'mm'=>'linear-gradient(var(--grid) 1px,transparent 1px) 0 0/8px 8px,linear-gradient(90deg,var(--grid) 1px,transparent 1px) 0 0/8px 8px,linear-gradient(color-mix(in srgb,var(--text) 11%,transparent) 1px,transparent 1px) 0 0/40px 40px,linear-gradient(90deg,color-mix(in srgb,var(--text) 11%,transparent) 1px,transparent 1px) 0 0/40px 40px',
 'grid'=>'linear-gradient(var(--grid) 1px,transparent 1px) 0 0/32px 32px,linear-gradient(90deg,var(--grid) 1px,transparent 1px) 0 0/32px 32px',
 'dots'=>'radial-gradient(color-mix(in srgb,var(--text) 22%,transparent) 1.5px,transparent 1.8px) 0 0/22px 22px',
 'lines'=>'repeating-linear-gradient(transparent 0 31px,var(--grid) 31px 32px)',
 'diag'=>'repeating-linear-gradient(45deg,transparent 0 14px,var(--grid) 14px 15px)'];return $P[$p]??$P['grid'];}
function theme_get($k){$t=themes();return $t[$k]??$t['retro'];}
function theme_css($k,array $s=[]){
 $t=theme_get($k);$l=$t[1];$d=$t[2];
 $font=site_font_meta($s['site_font']??'manrope')[0];
 $fontStack=$font==='system-ui'?'system-ui,-apple-system,"Segoe UI",Roboto,sans-serif':'"'.$font.'",system-ui,-apple-system,"Segoe UI",sans-serif';
 $fontSize=(int)($s['site_font_size']??20);if(!in_array($fontSize,[16,17,18,19,20,21,22],true))$fontSize=20;
 $shape=$s['site_shape']??'soft';$shapeMap=['sharp'=>['4px','4px','4px'],'soft'=>['12px','10px','9px'],'round'=>['22px','18px','999px']];$r=$shapeMap[$shape]??$shapeMap['soft'];
 $width=$s['site_content_width']??'wide';$widthMap=['compact'=>'1040px','standard'=>'1160px','wide'=>'1280px'];$widthCss=$widthMap[$width]??$widthMap['wide'];
 $layout=$s['site_layout']??'editorial';if(!in_array($layout,['editorial','bento','centered'],true))$layout='editorial';
 $custom=trim((string)($s['theme_accent']??''));$custom=preg_match('/^#[0-9a-fA-F]{6}$/',$custom)?strtoupper($custom):'';
 if($custom!==''){$l[3]=$custom;$d[4]=$custom;}
 $lp='';$dp='';for($i=0;$i<6;$i++){$lp.='--p'.($i+1).':'.$l[6+$i].';';$dp.='--p'.($i+1).':'.$d[7+$i].';';}
 $cmsLight='--cms-background:'.$l[0].';--cms-surface:'.$l[1].';--cms-elev:'.$l[1].';--cms-border:'.$l[2].';--cms-accent:'.$l[3].';--cms-soft:'.$l[4].';--cms-lamp:'.$l[5].';--cms-pt:#201E26;';
 $cmsDark='--cms-background:'.$d[0].';--cms-surface:'.$d[1].';--cms-elev:'.$d[2].';--cms-border:'.$d[3].';--cms-accent:'.$d[4].';--cms-soft:'.$d[5].';--cms-lamp:'.$d[6].';--cms-pt:#F7F3E8;';
 for($i=0;$i<6;$i++){$cmsLight.='--cms-p'.($i+1).':'.$l[6+$i].';';$cmsDark.='--cms-p'.($i+1).':'.$d[7+$i].';';}
 $common='--site-font-family:'.$fontStack.';--site-font-size:'.$fontSize.'px;--site-content-width:'.$widthCss.';--site-layout:'.$layout.';--site-card-radius:'.$r[0].';--site-control-radius:'.$r[1].';--site-button-radius:'.$r[2].';--fd:'.$fontStack.';--fb:'.$fontStack.';--fw:800;--fw2:750;--wrap:'.$widthCss.';';
 $light='--background:'.$l[0].';--surface:'.$l[1].';--elev:'.$l[1].';--border:'.$l[2].';--accent:'.$l[3].';--soft:'.$l[4].';--lamp:'.$l[5].';--text:#202432;--text2:#4F596B;--muted:#70798A;--on:#FFFFFF;--pt:#202432;--line:color-mix(in srgb,#202432 13%,transparent);--shadow:0 8px 28px rgba(20,30,50,.07);'.$lp.$common.$cmsLight.'color-scheme:light;';
 $dark='--background:'.$d[0].';--surface:'.$d[1].';--elev:'.$d[2].';--border:'.$d[3].';--accent:'.$d[4].';--soft:'.$d[5].';--lamp:'.$d[6].';--text:#F4F2EC;--text2:#D1D5DE;--muted:#A2AAB8;--on:#FFFFFF;--pt:#202432;--line:color-mix(in srgb,#F4F2EC 15%,transparent);--shadow:0 10px 30px rgba(0,0,0,.2);'.$dp.$common.$cmsDark.'color-scheme:dark;';
 $baseCss=':root{'.$light.'}:root[data-theme=dark]{'.$dark.'}';
 $presetCss=[
  'midnight'=>':root[data-theme-preset="midnight"] .hero{background-image:radial-gradient(circle at 82% 18%,color-mix(in srgb,var(--accent) 17%,transparent),transparent 34%)}:root[data-theme-preset="midnight"] .prob,:root[data-theme-preset="midnight"] .card{box-shadow:0 12px 34px rgba(22,45,90,.10)}',
  'cyberpunk'=>':root[data-theme-preset="cyberpunk"] .chip-o,:root[data-theme-preset="cyberpunk"] .btn{text-transform:uppercase;letter-spacing:.055em}:root[data-theme-preset="cyberpunk"] .prob,:root[data-theme-preset="cyberpunk"] .card{border:1px solid color-mix(in srgb,var(--accent) 38%,var(--border));box-shadow:0 0 0 1px color-mix(in srgb,var(--accent) 10%,transparent),0 16px 38px rgba(35,10,60,.13)}:root[data-theme-preset="cyberpunk"] .hero{background-image:linear-gradient(120deg,color-mix(in srgb,var(--accent) 9%,transparent),transparent 55%)}',
  'kopi'=>':root[data-theme-preset="kopi"] .hero .display,:root[data-theme-preset="kopi"] h1,:root[data-theme-preset="kopi"] h2,:root[data-theme-preset="kopi"] h3{font-family:Georgia,"Times New Roman",serif}:root[data-theme-preset="kopi"] .prob,:root[data-theme-preset="kopi"] .card{box-shadow:0 12px 28px rgba(80,48,25,.09)}',
  'terracotta'=>':root[data-theme-preset="terracotta"] .hero .display,:root[data-theme-preset="terracotta"] h1,:root[data-theme-preset="terracotta"] h2{font-family:Georgia,"Times New Roman",serif}:root[data-theme-preset="terracotta"] .chip-o{transform:rotate(-1deg)}',
  'sakura'=>':root[data-theme-preset="sakura"] .btn{border-radius:999px}:root[data-theme-preset="sakura"] .prob,:root[data-theme-preset="sakura"] .card{box-shadow:0 12px 30px rgba(160,75,120,.09)}:root[data-theme-preset="sakura"] .hero{background-image:radial-gradient(circle at 12% 15%,color-mix(in srgb,var(--accent) 10%,transparent),transparent 28%)}',
  'arctic'=>':root[data-theme-preset="arctic"] .prob,:root[data-theme-preset="arctic"] .card{box-shadow:0 14px 34px rgba(35,105,130,.09);border-color:color-mix(in srgb,var(--accent) 16%,var(--border))}:root[data-theme-preset="arctic"] .hero{background-image:radial-gradient(circle at 88% 10%,color-mix(in srgb,var(--lamp) 25%,transparent),transparent 32%)}',
  'emerald'=>':root[data-theme-preset="emerald"] .prob,:root[data-theme-preset="emerald"] .card{border-top:2px solid color-mix(in srgb,var(--accent) 60%,var(--border))}:root[data-theme-preset="emerald"] .hero{background-image:radial-gradient(circle at 80% 20%,color-mix(in srgb,var(--accent) 12%,transparent),transparent 34%)}',
  'graphite'=>':root[data-theme-preset="graphite"] .prob,:root[data-theme-preset="graphite"] .card{box-shadow:none;border:1px solid var(--border)}:root[data-theme-preset="graphite"] h1,:root[data-theme-preset="graphite"] h2,:root[data-theme-preset="graphite"] h3{letter-spacing:-.035em}:root[data-theme-preset="graphite"] .chip-o{text-transform:uppercase;letter-spacing:.08em}',
  'sunset'=>':root[data-theme-preset="sunset"] .hero{background-image:linear-gradient(125deg,color-mix(in srgb,var(--accent) 9%,transparent),transparent 58%),radial-gradient(circle at 90% 15%,color-mix(in srgb,var(--lamp) 25%,transparent),transparent 30%)}:root[data-theme-preset="sunset"] .prob,:root[data-theme-preset="sunset"] .card{box-shadow:0 12px 30px rgba(170,80,45,.09)}',
  'ocean'=>':root[data-theme-preset="ocean"] .hero{background-image:radial-gradient(ellipse at 82% 12%,color-mix(in srgb,var(--accent) 15%,transparent),transparent 38%)}:root[data-theme-preset="ocean"] .prob,:root[data-theme-preset="ocean"] .card{border-color:color-mix(in srgb,var(--accent) 20%,var(--border));box-shadow:0 12px 30px rgba(10,95,110,.08)}'
 ];
 return $baseCss.($presetCss[$k]??'');
}
function icons(){static $i=[
 'web'=>['Web / Globe','<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3.5 3 14.5 0 18M12 3c-3 3.5-3 14.5 0 18"/>'],
 'code'=>['Kode','<path d="M8 8l-5 4 5 4M16 8l5 4-5 4M14 5l-4 14"/>'],
 'laptop'=>['Laptop','<rect x="4" y="5" width="16" height="11" rx="1.5"/><path d="M2 19h20"/>'],
 'book'=>['Buku','<path d="M4 5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2V5Z"/><path d="M8 7h7"/>'],
 'doc'=>['Dokumen','<path d="M7 3h7l5 5v13H7z"/><path d="M14 3v5h5M10 13h6M10 17h6"/>'],
 'clipboard'=>['Papan Catatan','<rect x="6" y="4" width="12" height="17" rx="2"/><path d="M9 4h6v3H9zM9 12h6M9 16h6"/>'],
 'pencil'=>['Pensil','<path d="M4 20l1-4L16 5l3 3L8 19l-4 1Z"/><path d="M14 7l3 3"/>'],
 'cap'=>['Pendidikan','<path d="M2 9l10-5 10 5-10 5L2 9Z"/><path d="M6 11.5V16c3 2.5 9 2.5 12 0v-4.5"/>'],
 'sigma'=>['Matematika','<path d="M18 5H7l6 7-6 7h11"/>'],
 'palette'=>['Desain','<path d="M12 3a9 9 0 0 0 0 18c1.5 0 2-1 1.5-2-.6-1.3.3-2.5 1.7-2.5H18a3 3 0 0 0 3-3A9 9 0 0 0 12 3Z"/><circle cx="8" cy="11" r="1"/><circle cx="12" cy="7.5" r="1"/><circle cx="16" cy="11" r="1"/>'],
 'music'=>['Musik','<path d="M9 18V6l10-2v12"/><circle cx="7" cy="18" r="2.5"/><circle cx="17" cy="16" r="2.5"/>'],
 'gift'=>['Paket / Hadiah','<rect x="3" y="9" width="18" height="12" rx="1"/><path d="M12 9v12M3 13h18M12 9c-3 0-5-1-5-3s3-2 5 3c2-5 5-5 5-3s-2 3-5 3"/>'],
 'box'=>['Kotak','<path d="M12 3l8 4v10l-8 4-8-4V7l8-4Z"/><path d="M4 7l8 4 8-4M12 11v10"/>'],
 'star'=>['Bintang','<path d="M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9L12 3Z"/>'],
];return $i;}
function icon_svg($k){$i=icons();$p=($i[$k]??$i['box'])[1];
 return '<svg class="ico" viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$p.'</svg>';}
// Upgrade otomatis (sekali): menambah kolom ikon kategori
function ensure_schema(PDO $pdo){
  try{
    $v=(int)$pdo->query("SELECT v FROM settings WHERE k='schema_v'")->fetchColumn();
    if($v>=8)return;
    foreach(["ALTER TABLE categories ADD COLUMN icon VARCHAR(30) NOT NULL DEFAULT 'box'",
      "ALTER TABLE products ADD COLUMN long_desc TEXT NULL",
      "ALTER TABLE products ADD COLUMN file_format VARCHAR(120) NOT NULL DEFAULT ''",
      "ALTER TABLE products ADD COLUMN features TEXT NULL",
      "ALTER TABLE products ADD COLUMN digital_file VARCHAR(255) NOT NULL DEFAULT ''",
      "ALTER TABLE products ADD COLUMN digital_name VARCHAR(200) NOT NULL DEFAULT ''",
      "ALTER TABLE products ADD COLUMN visible TINYINT(1) NOT NULL DEFAULT 1",
      "ALTER TABLE products ADD COLUMN featured TINYINT(1) NOT NULL DEFAULT 0",
      "ALTER TABLE products ADD COLUMN badge VARCHAR(20) NOT NULL DEFAULT ''",
      "ALTER TABLE products ADD COLUMN old_price INT NOT NULL DEFAULT 0",
      "ALTER TABLE links ADD COLUMN image VARCHAR(255) NOT NULL DEFAULT ''",
      "ALTER TABLE products ADD COLUMN ask_brief TINYINT(1) NOT NULL DEFAULT 0",
      "ALTER TABLE orders ADD COLUMN institution VARCHAR(150) NOT NULL DEFAULT ''",
      "ALTER TABLE orders ADD COLUMN brief TEXT NULL",
      "ALTER TABLE orders ADD COLUMN coupon_code VARCHAR(40) NOT NULL DEFAULT ''",
      "ALTER TABLE orders ADD COLUMN discount INT NOT NULL DEFAULT 0",
      "ALTER TABLE orders ADD COLUMN pay_method VARCHAR(20) NOT NULL DEFAULT 'manual'",
      "ALTER TABLE orders ADD COLUMN mt_status VARCHAR(30) NOT NULL DEFAULT ''",
      "ALTER TABLE orders ADD COLUMN mt_url VARCHAR(255) NOT NULL DEFAULT ''",
      "ALTER TABLE orders ADD COLUMN mt_at INT NOT NULL DEFAULT 0",
      "ALTER TABLE orders ADD COLUMN mt_try INT NOT NULL DEFAULT 0",
      "ALTER TABLE admins ADD COLUMN totp_secret VARCHAR(64) NULL",
      "ALTER TABLE admins ADD COLUMN totp_on TINYINT(1) NOT NULL DEFAULT 0",
      "ALTER TABLE admins ADD COLUMN totp_backup TEXT NULL"] as $q){try{$pdo->exec($q);}catch(Throwable $e){}}
    $pdo->exec("CREATE TABLE IF NOT EXISTS product_images(id INT AUTO_INCREMENT PRIMARY KEY, product_id INT NOT NULL, file VARCHAR(255) NOT NULL, sort INT NOT NULL DEFAULT 0, KEY(product_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS login_attempts(id INT AUTO_INCREMENT PRIMARY KEY, ip VARCHAR(45) NOT NULL, ts INT NOT NULL, KEY(ip,ts)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS orders(id INT AUTO_INCREMENT PRIMARY KEY, code VARCHAR(20) NOT NULL UNIQUE, view_key CHAR(32) NOT NULL UNIQUE, product_id INT NULL, product_name VARCHAR(150) NOT NULL, price INT NOT NULL DEFAULT 0, buyer_name VARCHAR(100) NOT NULL, buyer_wa VARCHAR(20) NOT NULL, buyer_email VARCHAR(120) NOT NULL DEFAULT '', note TEXT NULL, status VARCHAR(12) NOT NULL DEFAULT 'baru', admin_note TEXT NULL, downloads INT NOT NULL DEFAULT 0, max_downloads INT NOT NULL DEFAULT 0, expires_at INT NULL, paid_at INT NULL, created_at INT NOT NULL, ip VARCHAR(45) NOT NULL DEFAULT '', KEY(status), KEY(created_at), KEY(ip,created_at)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS faqs(id INT AUTO_INCREMENT PRIMARY KEY, q VARCHAR(255) NOT NULL, ans TEXT NOT NULL, sort INT NOT NULL DEFAULT 0) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS testimonials(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, role VARCHAR(150) NOT NULL DEFAULT '', body TEXT NOT NULL, sort INT NOT NULL DEFAULT 0) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $si=$pdo->prepare("INSERT INTO settings(k,v) VALUES(?,?) ON DUPLICATE KEY UPDATE k=k");
    foreach(['step1_t'=>'Pilih produk','step1_d'=>'Jelajahi etalase, lihat demo atau preview, lalu klik Pesan.','step2_t'=>'Isi data & transfer','step2_d'=>'Isi data pemesan, transfer sesuai petunjuk, lalu konfirmasi lewat WhatsApp.','step3_t'=>'Terima pesanan','step3_d'=>'Produk digital bisa langsung diunduh. Untuk jasa, kami menghubungi Anda lewat WhatsApp.'] as $k=>$x)$si->execute([$k,$x]);
    if((int)$pdo->query('SELECT COUNT(*) FROM faqs')->fetchColumn()===0){
      $fi=$pdo->prepare('INSERT INTO faqs(q,ans,sort) VALUES(?,?,?)');
      foreach([['Bagaimana cara memesan?','Klik Pesan pada produk, isi data pemesan, transfer sesuai petunjuk, lalu konfirmasi lewat WhatsApp.'],['Bagaimana cara mengunduh produk digital?','Setelah pembayaran dikonfirmasi, buka halaman pesanan Anda. Tombol Unduh akan muncul di sana.'],['Bagaimana jika ada kendala?','Hubungi kami lewat WhatsApp. Kami siap membantu.']] as $i=>$r)$fi->execute([$r[0],$r[1],$i+1]);
    }
    $pdo->exec("CREATE TABLE IF NOT EXISTS pages(slug VARCHAR(30) PRIMARY KEY, title VARCHAR(150) NOT NULL, body MEDIUMTEXT NOT NULL, sort INT NOT NULL DEFAULT 0) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pi=$pdo->prepare('INSERT INTO pages(slug,title,body,sort) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE slug=slug');
    $pi->execute(['syarat','Syarat & Ketentuan',<<<'TXT'
Dengan memesan di {situs}, Anda menyetujui ketentuan berikut.

## Layanan
{situs} menyediakan produk digital (misalnya perangkat administrasi guru dan template dokumen) serta jasa pembuatan website. Deskripsi, harga, dan isi setiap produk tertera di halaman produknya.

## Pemesanan dan pembayaran
- Pemesanan dilakukan melalui formulir pesanan di situs ini.
- Pembayaran dilakukan dengan transfer sesuai petunjuk di halaman pesanan, lalu dikonfirmasi lewat WhatsApp.
- Pesanan diproses setelah pembayaran kami terima.

## Pengiriman produk digital
Setelah pembayaran dikonfirmasi, tombol unduh tersedia di halaman pesanan Anda. Tautan unduhan memiliki batas waktu dan jumlah unduhan yang tertera di halaman tersebut. Simpan file Anda segera setelah diunduh.

## Jasa pembuatan website
Ruang lingkup, tenggat, dan biaya jasa disepakati bersama lewat WhatsApp sebelum pengerjaan dimulai.

## Perubahan
Harga dan isi produk dapat berubah sewaktu-waktu. Pesanan yang sudah dibayar mengikuti harga saat pemesanan.

## Kontak
Pertanyaan dapat disampaikan lewat WhatsApp {whatsapp}.
TXT,1]);
    $pi->execute(['privasi','Kebijakan Privasi',<<<'TXT'
Kebijakan ini menjelaskan data yang dikumpulkan {situs} dan cara penggunaannya.

## Data yang kami kumpulkan
- Nama, nomor WhatsApp, dan email (opsional) yang Anda isi saat memesan.
- Nama instansi, catatan, atau keterangan kebutuhan jika Anda mengisinya.
- Alamat IP saat membuat pesanan, untuk mencegah penyalahgunaan formulir.

## Penggunaan data
Data dipakai untuk memproses pesanan, menghubungi Anda terkait pesanan, dan membuat bukti pembayaran. Kami tidak menjual data Anda kepada pihak lain. Ringkasan pesanan dapat diteruskan ke aplikasi pesan milik admin (misalnya Telegram) agar pesanan segera ditindaklanjuti.

## Penyimpanan
Data disimpan pada basis data situs ini dan hanya dapat diakses oleh admin.

## Cookie dan penyimpanan lokal
Situs memakai penyimpanan lokal peramban untuk mengingat pilihan tema terang atau gelap. Formulir dan halaman admin memakai cookie sesi untuk keamanan.

## Hak Anda
Anda dapat meminta data pesanan Anda diperbarui atau dihapus dengan menghubungi kami lewat WhatsApp {whatsapp}.
TXT,2]);
    $pi->execute(['lisensi','Lisensi & Pengembalian Dana',<<<'TXT'
## Lisensi penggunaan
Produk digital dari {situs} dilisensikan untuk penggunaan pribadi atau satu instansi pembeli. Anda boleh mengubah file untuk keperluan sendiri.

## Yang tidak diperbolehkan
- Menjual ulang, membagikan, atau mengunggah ulang file produk, baik utuh maupun sebagian, tanpa izin tertulis.
- Mengklaim file produk sebagai karya sendiri untuk dijual.

## Bantuan
Jika file rusak atau tidak dapat dibuka, hubungi kami lewat WhatsApp {whatsapp} untuk mendapat file pengganti.

## Pengembalian dana
Karena berupa produk digital yang langsung dapat diunduh, pembayaran pada dasarnya tidak dapat dikembalikan setelah file diunduh. Pengembalian dana dapat dipertimbangkan jika file tidak dapat digunakan dan masalahnya tidak dapat kami perbaiki.
TXT,3]);
    $pdo->exec("CREATE TABLE IF NOT EXISTS coupons(id INT AUTO_INCREMENT PRIMARY KEY, code VARCHAR(40) NOT NULL UNIQUE, type VARCHAR(10) NOT NULL DEFAULT 'percent', value INT NOT NULL DEFAULT 0, min_total INT NOT NULL DEFAULT 0, max_uses INT NOT NULL DEFAULT 0, used INT NOT NULL DEFAULT 0, expires_at INT NULL, product_id INT NOT NULL DEFAULT 0, active TINYINT(1) NOT NULL DEFAULT 1, note VARCHAR(150) NOT NULL DEFAULT '') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS visits(day DATE NOT NULL, path VARCHAR(160) NOT NULL, hits INT NOT NULL DEFAULT 0, PRIMARY KEY(day,path)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS clicks(day DATE NOT NULL, label VARCHAR(100) NOT NULL, hits INT NOT NULL DEFAULT 0, PRIMARY KEY(day,label)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS posts(id INT AUTO_INCREMENT PRIMARY KEY, slug VARCHAR(120) NOT NULL UNIQUE, title VARCHAR(200) NOT NULL, excerpt VARCHAR(300) NOT NULL DEFAULT '', body MEDIUMTEXT NOT NULL, image VARCHAR(255) NOT NULL DEFAULT '', published TINYINT(1) NOT NULL DEFAULT 0, created_at INT NOT NULL, KEY(published,created_at)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $si2=$pdo->prepare("INSERT INTO settings(k,v) VALUES(?,?) ON DUPLICATE KEY UPDATE k=k");
    foreach(['home_order'=>'services,portal,about,kontak','home_hide'=>'etalase,featured,steps,quote,faq,blog','mt_env'=>'sandbox'] as $k=>$x)$si2->execute([$k,$x]);
    if($v<2){
      $pdo->exec("UPDATE categories SET icon='web' WHERE slug='projek-web'");
      $pdo->exec("UPDATE categories SET icon='book' WHERE slug='administrasi-guru'");
    }
    $pdo->exec("INSERT INTO settings(k,v) VALUES('schema_v','8') ON DUPLICATE KEY UPDATE v='8'");
  }catch(Throwable $e){}
}
ensure_schema($pdo);

// V4 visual settings: safe key/value additions; no table or order data is changed.
try{
  $defaults=[
    'theme'=>'retro','theme_accent'=>'','site_mode'=>'light','site_mode_rev'=>'1','site_font'=>'manrope',
    'site_font_size'=>'20','site_shape'=>'soft','site_content_width'=>'wide','site_layout'=>'editorial'
  ];
  $ins=$pdo->prepare('INSERT IGNORE INTO settings(k,v) VALUES(?,?)');
  foreach($defaults as $dk=>$dv)$ins->execute([$dk,$dv]);
  $sv=(int)$pdo->query("SELECT v FROM settings WHERE k='schema_v'")->fetchColumn();
  if($sv<10){
    $oldTheme=$pdo->query("SELECT v FROM settings WHERE k='theme'")->fetchColumn();
    if($oldTheme==='pelangi')$pdo->exec("UPDATE settings SET v='retro' WHERE k='theme'");
    $oldOrder=$pdo->query("SELECT v FROM settings WHERE k='home_order'")->fetchColumn();
    $oldHide=$pdo->query("SELECT v FROM settings WHERE k='home_hide'")->fetchColumn();
    $legacyOrders=['etalase,featured,portal,steps,quote,faq,blog,kontak','services,about,etalase,featured,portal,kontak'];
    if($oldOrder==='etalase,featured,portal,steps,quote,faq,blog,kontak')$pdo->exec("UPDATE settings SET v='services,about,etalase,featured,portal,kontak' WHERE k='home_order'");
    if(($oldHide===null||$oldHide==='')&&in_array((string)$oldOrder,$legacyOrders,true))$pdo->exec("UPDATE settings SET v='steps,quote,faq,blog' WHERE k='home_hide'");
    $pdo->exec("UPDATE settings SET v='10' WHERE k='schema_v'");
    $sv=10;
  }
  // Increase the legacy 18px default once; preserve any other explicit admin choice.
  if($sv<11){
    $oldFontSize=$pdo->query("SELECT v FROM settings WHERE k='site_font_size'")->fetchColumn();
    if($oldFontSize==='18')$pdo->exec("UPDATE settings SET v='20' WHERE k='site_font_size'");
    $pdo->exec("UPDATE settings SET v='11' WHERE k='schema_v'");
  }
}catch(Throwable $ex){error_log('Dayang visual migration: '.$ex->getMessage());}

// V5 homepage copy defaults. Existing customized settings are never overwritten.
try{
  $homeCopyInsert=$pdo->prepare('INSERT IGNORE INTO settings(k,v) VALUES(?,?)');
  foreach(home_copy_defaults() as $copyKey=>$copyValue)$homeCopyInsert->execute([$copyKey,$copyValue]);
  $pdo->exec("UPDATE settings SET v='12' WHERE k='schema_v' AND CAST(v AS UNSIGNED)<12");
}catch(Throwable $ex){error_log('Dayang homepage copy migration: '.$ex->getMessage());}

// V6 Creative Showcase homepage: move catalog and long-form content to dedicated pages.
try{
  $orderNow=$pdo->query("SELECT v FROM settings WHERE k='home_order'")->fetchColumn();
  if(in_array((string)$orderNow,[
    'services,about,etalase,featured,portal,kontak',
    'services,about,etalase,featured,portal,steps,quote,faq,blog,kontak',
    'etalase,featured,portal,steps,quote,faq,blog,kontak'
  ],true))$pdo->exec("UPDATE settings SET v='services,portal,about,kontak' WHERE k='home_order'");
  $pdo->exec("UPDATE settings SET v='etalase,featured,steps,quote,faq,blog' WHERE k='home_hide' AND (v='' OR v='steps,quote,faq,blog')");
  $pdo->exec("UPDATE settings SET v='Lihat karya' WHERE k='home_hero_cta_secondary' AND v='Jelajahi produk'");
  $pdo->exec("UPDATE settings SET v='13' WHERE k='schema_v' AND CAST(v AS UNSIGNED)<13");
}catch(Throwable $ex){error_log('Dayang Creative Showcase migration: '.$ex->getMessage());}

// V7 navigation and service-discovery copy migration. Only untouched defaults change.
try{
  $pdo->exec("UPDATE settings SET v='Jelajahi Layanan' WHERE k='home_header_cta' AND v='Mulai Proyek'");
  $pdo->exec("UPDATE settings SET v='Lihat paket layanan' WHERE k='home_service1_link' AND v='Diskusikan website'");
  $pdo->exec("UPDATE settings SET v='Lihat solusi sistem' WHERE k='home_service2_link' AND v='Diskusikan sistem'");
  $pdo->exec("UPDATE settings SET v='Lihat produk layanan' WHERE k='home_service3_link' AND v='Lihat produk'");
  $pdo->exec("UPDATE settings SET v='14' WHERE k='schema_v' AND CAST(v AS UNSIGNED)<14");
}catch(Throwable $ex){error_log('Dayang V7 navigation migration: '.$ex->getMessage());}

function site_base(){return rtrim(PADAY_BASE_URL,'/');}
function terbilang($n){$n=(int)$n;if($n===0)return 'nol';
  $s=['','satu','dua','tiga','empat','lima','enam','tujuh','delapan','sembilan','sepuluh','sebelas'];
  $f=function($n)use(&$f,$s){
    if($n<12)return $s[$n];if($n<20)return $s[$n-10].' belas';
    if($n<100)return $s[intdiv($n,10)].' puluh'.($n%10?' '.$s[$n%10]:'');
    if($n<200)return 'seratus'.($n%100?' '.$f($n%100):'');
    if($n<1000)return $s[intdiv($n,100)].' ratus'.($n%100?' '.$f($n%100):'');
    if($n<2000)return 'seribu'.($n%1000?' '.$f($n%1000):'');
    if($n<1000000)return $f(intdiv($n,1000)).' ribu'.($n%1000?' '.$f($n%1000):'');
    if($n<1000000000)return $f(intdiv($n,1000000)).' juta'.($n%1000000?' '.$f($n%1000000):'');
    return $f(intdiv($n,1000000000)).' miliar'.($n%1000000000?' '.$f($n%1000000000):'');};
  return trim($f($n));}
function tg_call($token,$method,$params=[],$api=null){
  $url=rtrim($api?:'https://api.telegram.org','/').'/bot'.$token.'/'.$method;$body=http_build_query($params);
  if(function_exists('curl_init')){$ch=curl_init($url);curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>$body,CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>5,CURLOPT_CONNECTTIMEOUT=>3]);$r=curl_exec($ch);curl_close($ch);}
  else{$r=@file_get_contents($url,false,stream_context_create(['http'=>['method'=>'POST','header'=>'Content-Type: application/x-www-form-urlencoded','content'=>$body,'timeout'=>5,'ignore_errors'=>true]]));}
  $j=$r?json_decode($r,true):null;return is_array($j)?$j:['ok'=>false,'description'=>'Tidak ada respons dari Telegram'];}
function tg_notify(array $s,$text){
  if(empty($s['tg_token'])||empty($s['tg_chat']))return null;
  try{return tg_call($s['tg_token'],'sendMessage',['chat_id'=>$s['tg_chat'],'text'=>$text,'disable_web_page_preview'=>1],$s['tg_api']??null);}catch(Throwable $e){return null;}}
function render_text($body,array $s){
  $rep=['{situs}'=>$s['site_name']??'','{pemilik}'=>$s['owner']??'','{whatsapp}'=>'+'.($s['whatsapp']??''),'{email}'=>$s['email']??''];
  $o='';$list=false;
  foreach(preg_split('/\R/',strtr(trim((string)$body),$rep)) as $ln){$ln=rtrim($ln);
    if(strpos($ln,'- ')===0){if(!$list){$o.='<ul>';$list=true;}$o.='<li>'.e(substr($ln,2)).'</li>';continue;}
    if($list){$o.='</ul>';$list=false;}
    if($ln==='')continue;
    if(strpos($ln,'## ')===0)$o.='<h3>'.e(substr($ln,3)).'</h3>';else $o.='<p>'.preg_replace('~(https?://[^\s<]+)~','<a href="$1" target="_blank" rel="noopener">$1</a>',e($ln)).'</p>';}
  if($list)$o.='</ul>';return $o;}
require __DIR__.'/inc/helpers.php';
