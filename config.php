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

require __DIR__.'/inc/helpers.php';
// Menyiapkan tabel yang dipakai situs. Hanya menambah, tidak pernah menghapus data.
try{
  if((string)$pdo->query("SELECT v FROM settings WHERE k='hub_v'")->fetchColumn()!=='1')ensure_tables($pdo);
}catch(Throwable $ex){ensure_tables($pdo);}
