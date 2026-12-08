<?php if(!defined('ADM'))exit;
const IMG=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
const FAVT=['image/png'=>'png','image/x-icon'=>'ico','image/vnd.microsoft.icon'=>'ico','image/webp'=>'webp','image/jpeg'=>'jpg'];
function t(){return '<input type="hidden" name="t" value="'.e($_SESSION['t']).'">';}
function flash($m,$type='ok'){$_SESSION['fl']=[$type,$m];}
function go($u){header('Location: '.$u);exit;}
function val($pdo,$sql,$a=[]){$s=$pdo->prepare($sql);$s->execute($a);return $s->fetchColumn();}
function fdt($ts){return $ts?date('d/m/Y H:i',(int)$ts):'-';}
function base_url(){return defined('PADAY_BASE_URL')?rtrim(PADAY_BASE_URL,'/'):'https://paday.id';}
function rm($p){if($p&&(strpos($p,'uploads/')===0||strpos($p,'files/')===0)&&is_file($p))@unlink($p);}
function up_file($f,$max,$types,$pre,$shrink=0){
  if(empty($f['tmp_name'])||($f['error']??1)!==UPLOAD_ERR_OK||$f['size']>$max)return null;
  $ext=$types[(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name'])]??null;if(!$ext)return null;
  if(!is_dir('uploads'))mkdir('uploads',0755);
  $p='uploads/'.$pre.'-'.bin2hex(random_bytes(5)).'.'.$ext;
  if(!move_uploaded_file($f['tmp_name'],$p))return null;
  if($shrink)shrink($p,$shrink);
  return $p;}
function up_digital($f){
  // Maximum 50 MiB per digital product. Validate both extension and detected MIME.
  $max=50*1024*1024;
  if(empty($f['tmp_name'])||($f['error']??1)!==UPLOAD_ERR_OK||!is_uploaded_file($f['tmp_name']))return null;
  $size=(int)($f['size']??0);
  if($size<1||$size>$max||!is_file($f['tmp_name']))return null;
  $name=basename(str_replace('\\\\','/',(string)($f['name']??'')));
  $ext=strtolower(pathinfo($name,PATHINFO_EXTENSION));
  $allowed=['pdf','doc','docx','xls','xlsx','ppt','pptx','zip','rar','7z','odt','ods','odp','txt','png','jpg','jpeg'];
  if(!in_array($ext,$allowed,true))return null;
  $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
  $mimeByExt=[
    'pdf'=>['application/pdf'],
    'doc'=>['application/msword','application/x-ole-storage','application/CDFV2'],
    'docx'=>['application/vnd.openxmlformats-officedocument.wordprocessingml.document','application/zip','application/octet-stream'],
    'xls'=>['application/vnd.ms-excel','application/x-ole-storage','application/CDFV2'],
    'xlsx'=>['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet','application/zip','application/octet-stream'],
    'ppt'=>['application/vnd.ms-powerpoint','application/x-ole-storage','application/CDFV2'],
    'pptx'=>['application/vnd.openxmlformats-officedocument.presentationml.presentation','application/zip','application/octet-stream'],
    'zip'=>['application/zip','application/x-zip','application/x-zip-compressed','application/octet-stream'],
    'rar'=>['application/vnd.rar','application/x-rar','application/x-rar-compressed','application/octet-stream'],
    '7z'=>['application/x-7z-compressed','application/octet-stream'],
    'odt'=>['application/vnd.oasis.opendocument.text','application/zip','application/octet-stream'],
    'ods'=>['application/vnd.oasis.opendocument.spreadsheet','application/zip','application/octet-stream'],
    'odp'=>['application/vnd.oasis.opendocument.presentation','application/zip','application/octet-stream'],
    'txt'=>['text/plain'],
    'png'=>['image/png'],'jpg'=>['image/jpeg'],'jpeg'=>['image/jpeg']
  ];
  if(!in_array($mime,$mimeByExt[$ext]??[],true))return null;
  if(!is_dir('files')&&!mkdir('files',0750,true))return null;
  $p='files/'.bin2hex(random_bytes(16)).'.'.$ext;
  return move_uploaded_file($f['tmp_name'],$p)?[$p,mb_substr($name,0,190)]:null;
}
function shrink($p,$max=1400,$q=82){
  if(!function_exists('imagecreatetruecolor')||!is_file($p))return;
  $i=@getimagesize($p);if(!$i)return;
  $w=$i[0];$t=$i[2];
  if($w<=$max&&filesize($p)<400000)return;
  $src=null;
  if($t===IMAGETYPE_JPEG)$src=@imagecreatefromjpeg($p);
  elseif($t===IMAGETYPE_PNG)$src=@imagecreatefrompng($p);
  elseif($t===IMAGETYPE_WEBP&&function_exists('imagecreatefromwebp'))$src=@imagecreatefromwebp($p);
  if(!$src)return;
  if($t===IMAGETYPE_JPEG&&function_exists('exif_read_data')){
    $ex=@exif_read_data($p);$o=(int)($ex['Orientation']??1);
    if($o===3)$src=imagerotate($src,180,0);elseif($o===6)$src=imagerotate($src,-90,0);elseif($o===8)$src=imagerotate($src,90,0);}
  $w=imagesx($src);$h=imagesy($src);
  if($w>$max){$nh=(int)round($h*$max/$w);$d=imagecreatetruecolor($max,$nh);
    if($t!==IMAGETYPE_JPEG){imagealphablending($d,false);imagesavealpha($d,true);}
    imagecopyresampled($d,$src,0,0,0,0,$max,$nh,$w,$h);imagedestroy($src);$src=$d;}
  $tmp=$p.'.tmp';
  $ok=$t===IMAGETYPE_JPEG?imagejpeg($src,$tmp,$q):($t===IMAGETYPE_PNG?imagepng($src,$tmp,7):(function_exists('imagewebp')?imagewebp($src,$tmp,$q):false));
  imagedestroy($src);
  if($ok&&is_file($tmp)&&filesize($tmp)<filesize($p))rename($tmp,$p);else @unlink($tmp);}
function aicon($k){static $i=[
 'home'=>'<path d="M3 11l9-8 9 8M5 10v10h14V10"/>',
 'bell'=>'<path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/>',
 'shield'=>'<path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/>','bag'=>'<path d="M5 8h14l-1 12H6L5 8Z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/>',
 'box'=>'<path d="M12 3l8 4v10l-8 4-8-4V7l8-4Z"/><path d="M4 7l8 4 8-4M12 11v10"/>','grid'=>'<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
 'link'=>'<path d="M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7l-1 1M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1-1"/>',
 'gear'=>'<circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M4.9 19.1L7 17M17 7l2.1-2.1"/>',
 'user'=>'<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>','db'=>'<ellipse cx="12" cy="6" rx="8" ry="3"/><path d="M4 6v6c0 1.7 3.6 3 8 3s8-1.3 8-3V6M4 12v6c0 1.7 3.6 3 8 3s8-1.3 8-3v-6"/>',
 'out'=>'<path d="M9 4H5v16h4M16 8l4 4-4 4M20 12H9"/>','eye'=>'<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',
 'doc'=>'<path d="M7 3h7l5 5v13H7z"/><path d="M14 3v5h5M10 13h6M10 17h6"/>','media'=>'<rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/>','tag'=>'<path d="M3 12V4h8l10 10-8 8L3 12Z"/><circle cx="7.5" cy="8.5" r="1.3"/>','pen'=>'<path d="M4 20l1-4L16 5l3 3L8 19l-4 1Z"/><path d="M14 7l3 3"/>','layout'=>'<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M3 9h18M9 21V9"/>','chart'=>'<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>','plus'=>'<path d="M12 5v14M5 12h14"/>','check'=>'<path d="M5 12l5 5 9-10"/>','x'=>'<path d="M6 6l12 12M18 6L6 18"/>'];
 return '<svg class="ai" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.($i[$k]??'').'</svg>';}

function export_admin_audit(PDO $pdo,string $from,string $to,string $q=''){
  $df=DateTime::createFromFormat('!Y-m-d',$from);$dt=DateTime::createFromFormat('!Y-m-d',$to);
  if(!$df||!$dt||$df->format('Y-m-d')!==$from||$dt->format('Y-m-d')!==$to||$from>$to){
    $from=date('Y-m-d',strtotime('-30 days'));$to=date('Y-m-d');
  }
  $where='created_at BETWEEN ? AND ?';$args=[strtotime($from.' 00:00:00'),strtotime($to.' 23:59:59')];
  if($q!==''){$where.=" AND (username LIKE ? OR action LIKE ? OR detail LIKE ? OR ip LIKE ?)";$l='%'.$q.'%';array_push($args,$l,$l,$l,$l);}
  $st=$pdo->prepare("SELECT created_at,username,action,detail,ip FROM admin_logs WHERE $where ORDER BY created_at DESC,id DESC");
  $st->execute($args);
  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename="paday-audit-'.$from.'-'.$to.'.csv"');
  $out=fopen('php://output','w');fwrite($out,"\xEF\xBB\xBF");
  fputcsv($out,['Waktu','Pengguna','Aksi','Detail','IP']);
  while($r=$st->fetch())fputcsv($out,[date('Y-m-d H:i:s',(int)$r['created_at']),$r['username'],$r['action'],$r['detail'],$r['ip']]);
  fclose($out);exit;
}
function dump_sql(PDO $pdo){
  header('Content-Type: application/sql; charset=utf-8');
  header('Content-Disposition: attachment; filename="paday-backup-'.date('Ymd-His').'.sql"');
  echo "-- Cadangan Paday.id ".date('c')."\nSET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\n\n";
  foreach($pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN) as $tb){
    $cr=$pdo->query('SHOW CREATE TABLE `'.$tb.'`')->fetch(PDO::FETCH_NUM)[1];
    echo "DROP TABLE IF EXISTS `$tb`;\n$cr;\n\n";
    $rows=[];
    foreach($pdo->query('SELECT * FROM `'.$tb.'`',PDO::FETCH_NUM) as $r){
      $rows[]='('.implode(',',array_map(fn($v)=>$v===null?'NULL':$pdo->quote((string)$v),$r)).')';
      if(count($rows)>=100){echo "INSERT INTO `$tb` VALUES\n".implode(",\n",$rows).";\n";$rows=[];}}
    if($rows)echo "INSERT INTO `$tb` VALUES\n".implode(",\n",$rows).";\n";
    echo "\n";}
  echo "SET FOREIGN_KEY_CHECKS=1;\n";exit;}
function export_orders(PDO $pdo){
  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename="pesanan-'.date('Ymd').'.csv"');
  $o=fopen('php://output','w');fwrite($o,"\xEF\xBB\xBF");
  fputcsv($o,['Kode','Tanggal','Produk','Harga','Nama','WhatsApp','Email','Status','Dibayar pada','Catatan pembeli','Catatan admin']);
  foreach($pdo->query('SELECT * FROM orders ORDER BY id DESC') as $r)
    fputcsv($o,[$r['code'],fdt($r['created_at']),$r['product_name'],$r['price'],$r['buyer_name'],$r['buyer_wa'],$r['buyer_email'],$r['status'],fdt($r['paid_at']),$r['note'],$r['admin_note']]);
  exit;}


function export_sales_report(PDO $pdo,string $from,string $to,string $status=''){
  $allowed=['baru','dibayar','selesai','batal'];
  $df=DateTime::createFromFormat('!Y-m-d',$from);$dt=DateTime::createFromFormat('!Y-m-d',$to);
  if(!$df||!$dt||$df->format('Y-m-d')!==$from||$dt->format('Y-m-d')!==$to||$from>$to){$from=date('Y-m-01');$to=date('Y-m-d');}
  $start=strtotime($from.' 00:00:00');$end=strtotime($to.' 23:59:59');
  $where=['created_at BETWEEN ? AND ?'];$args=[$start,$end];
  if(in_array($status,$allowed,true)){$where[]='status=?';$args[]=$status;}
  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename="laporan-penjualan-'.$from.'-'.$to.'.csv"');
  header('Cache-Control: no-store, no-cache, must-revalidate');
  $out=fopen('php://output','w');fwrite($out,"\xEF\xBB\xBF");
  fputcsv($out,['Kode Pesanan','Tanggal Pesanan','Tanggal Pembayaran','Produk','Harga','Diskon','Total Dibayar','Nama Pembeli','WhatsApp','Email','Status','Metode Pembayaran','Kode Kupon']);
  $sql='SELECT code,created_at,paid_at,product_name,price,discount,buyer_name,buyer_wa,buyer_email,status,pay_method,coupon_code FROM orders WHERE '.implode(' AND ',$where).' ORDER BY created_at ASC';
  $st=$pdo->prepare($sql);$st->execute($args);
  while($r=$st->fetch()){
    $paid=in_array($r['status'],['dibayar','selesai'],true);
    fputcsv($out,[$r['code'],fdt($r['created_at']),$r['paid_at']?fdt($r['paid_at']):'',$r['product_name'],(int)$r['price'],(int)$r['discount'],$paid?(int)$r['price']:0,$r['buyer_name'],$r['buyer_wa'],$r['buyer_email'],$r['status'],$r['pay_method'],$r['coupon_code']]);
  }
  fclose($out);exit;
}


function reconciliation_flags(array $r): array {
  $flags=[];
  $paid=in_array((string)($r['status']??''),['dibayar','selesai'],true);
  $paidAt=(int)($r['paid_at']??0);
  $mt=strtolower((string)($r['mt_status']??''));
  $isMidtrans=(($r['pay_method']??'')==='midtrans'||trim((string)($r['mt_url']??''))!=='');
  if($paid&&$paidAt<=0)$flags[]='Status dibayar/selesai tanpa waktu pembayaran';
  if(($r['status']??'')==='baru'&&$paidAt>0)$flags[]='Memiliki waktu pembayaran tetapi status masih baru';
  if($isMidtrans&&in_array($mt,['settlement','capture'],true)&&!$paid)
    $flags[]='Midtrans menyatakan berhasil tetapi status pesanan belum dibayar';
  if($isMidtrans&&$paid&&in_array($mt,['pending','deny','cancel','expire','failure'],true))
    $flags[]='Status pesanan dibayar tetapi status Midtrans tidak berhasil';
  return $flags;
}
function export_reconciliation_report(PDO $pdo,string $from,string $to){
  $df=DateTime::createFromFormat('!Y-m-d',$from);$dt=DateTime::createFromFormat('!Y-m-d',$to);
  if(!$df||!$dt||$df->format('Y-m-d')!==$from||$dt->format('Y-m-d')!==$to||$from>$to){$from=date('Y-m-01');$to=date('Y-m-d');}
  $start=strtotime($from.' 00:00:00');$end=strtotime($to.' 23:59:59');
  $sql="SELECT code,created_at,paid_at,product_name,price,discount,buyer_name,status,pay_method,mt_status,mt_url
    FROM orders WHERE created_at BETWEEN ? AND ?
    AND ((status IN ('dibayar','selesai') AND (paid_at IS NULL OR paid_at=0))
      OR (status='baru' AND paid_at IS NOT NULL AND paid_at>0)
      OR ((pay_method='midtrans' OR mt_url<>'') AND LOWER(mt_status) IN ('settlement','capture') AND status NOT IN ('dibayar','selesai'))
      OR ((pay_method='midtrans' OR mt_url<>'') AND status IN ('dibayar','selesai') AND LOWER(mt_status) IN ('pending','deny','cancel','expire','failure')))
    ORDER BY created_at DESC";
  $st=$pdo->prepare($sql);$st->execute([$start,$end]);
  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename="rekonsiliasi-pembayaran-'.$from.'-'.$to.'.csv"');
  header('Cache-Control: no-store, no-cache, must-revalidate');
  $out=fopen('php://output','w');fwrite($out,"\xEF\xBB\xBF");
  fputcsv($out,['Kode Pesanan','Tanggal Pesanan','Tanggal Pembayaran','Produk','Nilai Dibayar','Diskon','Status Pesanan','Metode','Status Midtrans','Temuan']);
  while($r=$st->fetch()){
    $flags=reconciliation_flags($r);
    if(!$flags)continue;
    fputcsv($out,[$r['code'],fdt($r['created_at']),$r['paid_at']?fdt($r['paid_at']):'',$r['product_name'],(int)$r['price'],(int)$r['discount'],$r['status'],$r['pay_method'],$r['mt_status'],implode('; ',$flags)]);
  }
  fclose($out);exit;
}


/** Export CRM customer aggregates; grouping mirrors pg_customers(). */
function export_customer_report(PDO $pdo,string $from,string $to,string $q='',string $type='all'):void{
  $df=DateTime::createFromFormat('!Y-m-d',$from);$dt=DateTime::createFromFormat('!Y-m-d',$to);
  if(!$df||!$dt||$df->format('Y-m-d')!==$from||$dt->format('Y-m-d')!==$to||$from>$to){$from='2000-01-01';$to=date('Y-m-d');}
  if(!in_array($type,['all','repeat','single'],true))$type='all';
  $start=strtotime($from.' 00:00:00');$end=strtotime($to.' 23:59:59');
  $identity="CASE WHEN TRIM(COALESCE(buyer_wa,''))<>'' THEN CONCAT('wa:',TRIM(buyer_wa)) WHEN TRIM(COALESCE(buyer_email,''))<>'' THEN CONCAT('email:',LOWER(TRIM(buyer_email))) ELSE CONCAT('order:',id) END";
  $where='created_at BETWEEN ? AND ?';$args=[$start,$end];
  if($q!==''){$where.=" AND (buyer_name LIKE ? OR buyer_wa LIKE ? OR buyer_email LIKE ? OR institution LIKE ?)";$like='%'.$q.'%';array_push($args,$like,$like,$like,$like);}
  $having=$type==='repeat'?' HAVING COUNT(*)>=2':($type==='single'?' HAVING COUNT(*)=1':'');
  $sql="SELECT MAX(buyer_name) buyer_name,MAX(institution) institution,MAX(buyer_wa) buyer_wa,MAX(buyer_email) buyer_email,
    COUNT(*) orders_count,SUM(CASE WHEN status IN ('dibayar','selesai') THEN 1 ELSE 0 END) paid_count,
    COALESCE(SUM(CASE WHEN status IN ('dibayar','selesai') THEN price ELSE 0 END),0) revenue,
    MIN(created_at) first_order,MAX(created_at) last_order
    FROM orders WHERE $where GROUP BY $identity$having ORDER BY revenue DESC,last_order DESC";
  $st=$pdo->prepare($sql);$st->execute($args);
  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename="crm-pelanggan-'.$from.'-'.$to.'.csv"');
  header('Cache-Control: no-store, no-cache, must-revalidate');
  $out=fopen('php://output','w');fwrite($out,"\xEF\xBB\xBF");
  fputcsv($out,['Nama Pelanggan','Instansi','WhatsApp','Email','Jumlah Pesanan','Pesanan Dibayar','Total Belanja','Pesanan Pertama','Pesanan Terakhir']);
  while($r=$st->fetch()){
    fputcsv($out,[$r['buyer_name'],$r['institution'],$r['buyer_wa'],$r['buyer_email'],(int)$r['orders_count'],(int)$r['paid_count'],(int)$r['revenue'],
      date('Y-m-d H:i:s',(int)$r['first_order']),date('Y-m-d H:i:s',(int)$r['last_order'])]);
  }
  fclose($out);exit;
}


/** Export promotion metrics using the same order-date and paid-status rules as pg_promotions(). */
function export_promotion_report(PDO $pdo,string $from,string $to,string $q=''):void{
  $df=DateTime::createFromFormat('!Y-m-d',$from);$dt=DateTime::createFromFormat('!Y-m-d',$to);
  if(!$df||!$dt||$df->format('Y-m-d')!==$from||$dt->format('Y-m-d')!==$to||$from>$to){$from='2000-01-01';$to=date('Y-m-d');}
  $start=strtotime($from.' 00:00:00');$end=strtotime($to.' 23:59:59');
  $where="created_at BETWEEN ? AND ? AND TRIM(COALESCE(coupon_code,''))<>''";$args=[$start,$end];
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
  $st=$pdo->prepare($sql);$st->execute($args);
  header('Content-Type: text/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename="analitik-promosi-'.$from.'-'.$to.'.csv"');
  header('Cache-Control: no-store, no-cache, must-revalidate');
  $out=fopen('php://output','w');fwrite($out,"\xEF\xBB\xBF");
  fputcsv($out,['Kode Kupon','Jumlah Pemakaian','Pesanan Dibayar','Menunggu Pembayaran','Batal','Diskon Terealisasi','Omzet Bersih','Nilai Sebelum Diskon','Pemakaian Terakhir']);
  while($r=$st->fetch()){
    fputcsv($out,[$r['coupon_code'],(int)$r['redemptions'],(int)$r['paid_redemptions'],(int)$r['pending_redemptions'],(int)$r['cancelled_redemptions'],
      (int)$r['discount_paid'],(int)$r['net_revenue'],(int)$r['gross_value'],$r['last_used']?date('Y-m-d H:i:s',(int)$r['last_used']):'']);
  }
  fclose($out);exit;
}
