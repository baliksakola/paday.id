<?php
require 'config.php';
$k=preg_replace('/[^a-f0-9]/','',strtolower($_GET['k']??''));
$st=$pdo->prepare('SELECT o.*,p.digital_file,p.digital_name FROM orders o LEFT JOIN products p ON p.id=o.product_id WHERE o.view_key=?');$st->execute([$k]);$o=$st->fetch();
$ok=$o&&in_array($o['status'],['dibayar','selesai'],true)&&$o['digital_file']&&strpos($o['digital_file'],'files/')===0
  &&strpos($o['digital_file'],'..')===false&&is_file(__DIR__.'/'.$o['digital_file'])
  &&(!$o['expires_at']||(int)$o['expires_at']>time())&&(int)$o['downloads']<(int)$o['max_downloads'];
if(!$ok){http_response_code(403);header('Content-Type:text/plain; charset=utf-8');echo "Akses unduhan tidak tersedia. Buka halaman pesanan Anda atau hubungi admin.";exit;}
// Atomic quota reservation prevents concurrent requests from exceeding max_downloads.
$take=$pdo->prepare("UPDATE orders SET downloads=downloads+1
  WHERE id=? AND status IN ('dibayar','selesai') AND downloads<max_downloads
  AND (expires_at IS NULL OR expires_at=0 OR expires_at>?)");
$take->execute([$o['id'],time()]);
if($take->rowCount()!==1){http_response_code(403);header('Content-Type:text/plain; charset=utf-8');echo "Batas unduhan telah tercapai atau akses kedaluwarsa.";exit;}
$path=__DIR__.'/'.$o['digital_file'];
$name=preg_replace('/[\r\n"]/','',$o['digital_name']?:basename($path));
@set_time_limit(0);while(ob_get_level())ob_end_clean();
header('Content-Type: application/octet-stream');
header('Content-Length: '.filesize($path));
header("Content-Disposition: attachment; filename=\"".addcslashes($name,'"\\')."\"; filename*=UTF-8''".rawurlencode($name));
header('X-Content-Type-Options: nosniff');header('Cache-Control: private, no-store');
readfile($path);
