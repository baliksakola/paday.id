<?php
/* ===== TOTP (verifikasi dua langkah) ===== */
function b32enc($bin){$a='ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';$o='';$bits='';foreach(str_split($bin) as $c)$bits.=str_pad(decbin(ord($c)),8,'0',STR_PAD_LEFT);
  foreach(str_split($bits,5) as $b)$o.=$a[bindec(str_pad($b,5,'0'))];return $o;}
function b32dec($s){$a='ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';$bits='';foreach(str_split(strtoupper(preg_replace('/[^A-Za-z2-7]/','',$s))) as $c)$bits.=str_pad(decbin(strpos($a,$c)),5,'0',STR_PAD_LEFT);
  $o='';foreach(str_split($bits,8) as $b)if(strlen($b)===8)$o.=chr(bindec($b));return $o;}
function totp_code($secret,$t=null){$c=intdiv($t??time(),30);$h=hash_hmac('sha1',pack('J',$c),b32dec($secret),true);$o=ord($h[19])&15;
  return str_pad((string)((unpack('N',substr($h,$o,4))[1]&0x7fffffff)%1000000),6,'0',STR_PAD_LEFT);}
function totp_verify($secret,$code){$code=preg_replace('/\D/','',$code);if(strlen($code)!==6)return false;
  foreach([-1,0,1] as $w)if(hash_equals(totp_code($secret,time()+30*$w),$code))return true;return false;}

/* ===== HTTP & email ===== */
function http_json($method,$url,array $headers=[],$body=null){
  $hd=array_merge(['Accept: application/json'],$headers);
  if(function_exists('curl_init')){$ch=curl_init($url);curl_setopt_array($ch,[CURLOPT_CUSTOMREQUEST=>$method,CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>12,CURLOPT_CONNECTTIMEOUT=>5,CURLOPT_HTTPHEADER=>$hd]);
    if($body!==null)curl_setopt($ch,CURLOPT_POSTFIELDS,$body);$r=curl_exec($ch);$code=(int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE);curl_close($ch);}
  else{$ctx=stream_context_create(['http'=>['method'=>$method,'header'=>implode("\r\n",$hd),'content'=>$body??'','timeout'=>12,'ignore_errors'=>true]]);
    $r=@file_get_contents($url,false,$ctx);$code=0;if(!empty($http_response_header[0])&&preg_match('/\s(\d{3})\s/',$http_response_header[0],$m))$code=(int)$m[1];}
  $j=$r?json_decode($r,true):null;return [$code,is_array($j)?$j:null,(string)$r];}
function mail_wrap(array $s,$title,$html,$url='',$btn=''){
  $b=$url?'<p style="margin:22px 0"><a href="'.e($url).'" style="background:#E8461A;color:#fff;text-decoration:none;padding:12px 22px;border-radius:999px;font-weight:600;display:inline-block">'.e($btn).'</a></p>':'';
  return '<div style="font-family:Arial,Helvetica,sans-serif;max-width:560px;margin:auto;padding:24px;color:#17181C;line-height:1.6"><h2 style="margin:0 0 12px">'.e($title).'</h2>'.$html.$b.'<hr style="border:0;border-top:1px solid #e5e5e5;margin:24px 0 12px"><p style="color:#777;font-size:12px;margin:0">'.e($s['site_name']??'').' · '.e($s['owner']??'').(!empty($s['whatsapp'])?' · WhatsApp +'.e($s['whatsapp']):'').'</p></div>';}
function send_mail(array $s,$to,$subject,$html){
  if(empty($s['mail_on'])||!filter_var($to,FILTER_VALIDATE_EMAIL))return false;
  $host=preg_replace('/^www\./','',$_SERVER['HTTP_HOST']??'localhost');$from=filter_var($s['mail_from']??'',FILTER_VALIDATE_EMAIL)?$s['mail_from']:'no-reply@'.$host;
  $hd=['MIME-Version: 1.0','Content-Type: text/html; charset=UTF-8','Content-Transfer-Encoding: 8bit','From: '.mb_encode_mimeheader($s['site_name']??'Situs','UTF-8').' <'.$from.'>','Reply-To: '.$from];
  try{return @mail($to,'=?UTF-8?B?'.base64_encode($subject).'?=',$html,implode("\r\n",$hd));}catch(Throwable $e){return false;}}

/* ===== kupon ===== */
function coupon_apply(PDO $pdo,$code,$price,$pid){
  $code=strtoupper(trim((string)$code));if($code==='')return [true,0,'',null];
  $st=$pdo->prepare('SELECT * FROM coupons WHERE code=?');$st->execute([$code]);$c=$st->fetch();
  if(!$c||!$c['active'])return [false,0,'Kode diskon tidak ditemukan atau tidak aktif.',null];
  if($c['expires_at']&&(int)$c['expires_at']<time())return [false,0,'Kode diskon sudah kedaluwarsa.',null];
  if((int)$c['max_uses']>0&&(int)$c['used']>=(int)$c['max_uses'])return [false,0,'Kuota kode diskon sudah habis.',null];
  if((int)$c['product_id']&&(int)$c['product_id']!==(int)$pid)return [false,0,'Kode ini tidak berlaku untuk produk ini.',null];
  if($price<(int)$c['min_total'])return [false,0,'Kode ini berlaku untuk pembelian minimal '.rp($c['min_total']).'.',null];
  $d=$c['type']==='percent'?(int)floor($price*min(100,(int)$c['value'])/100):min($price,(int)$c['value']);
  $d=max(0,min($d,$price));return [true,$d,'Diskon '.rp($d).' diterapkan.',$c];}

/* ===== pembayaran diterima ===== */
function mark_paid(PDO $pdo,array $s,$oid,$status='dibayar',$method=''){
  $q=$pdo->prepare('SELECT * FROM orders WHERE id=?');$q->execute([$oid]);$o=$q->fetch();if(!$o)return false;
  $days=max(1,min(365,(int)($s['dl_days']??7)));$mx=max(1,min(50,(int)($s['dl_max']??5)));
  $new=empty($o['paid_at']);
  if($new){$pdo->prepare('UPDATE orders SET status=?,paid_at=?,expires_at=?,downloads=0,max_downloads=?,pay_method=IF(?=\'\',pay_method,?) WHERE id=?')->execute([$status,time(),time()+$days*86400,$mx,$method,$method,$oid]);
    $o['status']=$status;$o['paid_at']=time();notify_paid($s,$o,$method);}
  else $pdo->prepare('UPDATE orders SET status=? WHERE id=?')->execute([$status,$oid]);
  return $new;}
function notify_paid(array $s,array $o,$method=''){
  $link=site_base().'/status.php?k='.$o['view_key'];
  if(!empty($o['buyer_email'])){
    $h='<p>Halo '.e($o['buyer_name']).',</p><p>Pembayaran pesanan <b>'.e($o['code']).'</b> ('.e($o['product_name']).') sudah kami terima. Terima kasih!</p>';
    if((int)$o['price']>0)$h.='<p>Bukti pembayaran: <a href="'.e(site_base().'/nota.php?k='.$o['view_key']).'">lihat nota</a>.</p>';
    send_mail($s,$o['buyer_email'],'Pembayaran diterima · '.$o['code'],mail_wrap($s,'Pembayaran diterima',$h,$link,'Buka halaman pesanan'));}
  if($method==='midtrans')tg_notify($s,"💰 Pembayaran online diterima\n".$o['code'].' · '.$o['product_name']."\n".rp($o['price']).' dari '.$o['buyer_name']);}

/* ===== Midtrans ===== */
function mt_cfg(array $s){$p=($s['mt_env']??'sandbox')==='production';
  return ['on'=>!empty($s['mt_on'])&&!empty($s['mt_key']),'key'=>$s['mt_key']??'',
   'snap'=>rtrim($s['mt_snap']??($p?'https://app.midtrans.com':'https://app.sandbox.midtrans.com'),'/'),
   'api'=>rtrim($s['mt_api']??($p?'https://api.midtrans.com':'https://api.sandbox.midtrans.com'),'/')];}
function mt_auth($k){return 'Authorization: Basic '.base64_encode($k.':');}
function mt_create(PDO $pdo,array $s,array $o){
  $cfg=mt_cfg($s);if(!$cfg['on'])return [false,'Pembayaran online belum aktif.'];
  if(!empty($o['mt_url'])&&(int)$o['mt_at']>time()-72000)return [true,$o['mt_url']];
  $try=!empty($o['mt_url'])?(int)$o['mt_try']+1:(int)$o['mt_try'];$oid=$o['code'].($try>0?'-'.$try:'');
  $pay=['transaction_details'=>['order_id'=>$oid,'gross_amount'=>(int)$o['price']],
   'item_details'=>[['id'=>'P'.(int)$o['product_id'],'price'=>(int)$o['price'],'quantity'=>1,'name'=>mb_substr($o['product_name'],0,50)]],
   'customer_details'=>array_filter(['first_name'=>mb_substr($o['buyer_name'],0,40),'phone'=>'+'.$o['buyer_wa'],'email'=>$o['buyer_email']?:null]),
   'callbacks'=>['finish'=>site_base().'/status.php?k='.$o['view_key']]];
  [$code,$j,$raw]=http_json('POST',$cfg['snap'].'/snap/v1/transactions',[mt_auth($cfg['key']),'Content-Type: application/json'],json_encode($pay));
  if($code>=200&&$code<300&&!empty($j['redirect_url'])){
    $pdo->prepare("UPDATE orders SET mt_url=?,mt_at=?,mt_try=?,pay_method='midtrans' WHERE id=?")->execute([$j['redirect_url'],time(),$try,$o['id']]);return [true,$j['redirect_url']];}
  return [false,'Midtrans: '.($j['error_messages'][0]??($j['status_message']??'gagal membuat transaksi (kode '.$code.')'))];}
function mt_apply(PDO $pdo,array $s,array $o,array $r){
  $ts=$r['transaction_status']??'';$fs=$r['fraud_status']??'accept';
  $pdo->prepare('UPDATE orders SET mt_status=? WHERE id=?')->execute([substr($ts,0,30),$o['id']]);
  $ok=$ts==='settlement'||($ts==='capture'&&$fs==='accept');
  if($ok&&(int)round((float)($r['gross_amount']??0))===(int)$o['price']&&in_array($o['status'],['baru'],true))return mark_paid($pdo,$s,$o['id'],'dibayar','midtrans');
  return false;}
function mt_reconcile(PDO $pdo,array $s,array $o){
  $cfg=mt_cfg($s);if(!$cfg['on']||empty($o['mt_url'])||$o['status']!=='baru')return;
  $oid=$o['code'].((int)$o['mt_try']>0?'-'.(int)$o['mt_try']:'');
  [$c,$j]=http_json('GET',$cfg['api'].'/v2/'.rawurlencode($oid).'/status',[mt_auth($cfg['key'])]);
  if($j&&isset($j['transaction_status']))mt_apply($pdo,$s,$o,$j);}

/* ===== statistik agregat (tanpa IP, cookie pelacakan, atau identitas pengunjung) ===== */
function analytics_source(): string {
  $utm=trim((string)($_GET['utm_source']??''));
  if($utm!=='') return substr(preg_replace('/[^a-zA-Z0-9._ -]/','',strtolower($utm)),0,100) ?: 'campaign';
  $ref=trim((string)($_SERVER['HTTP_REFERER']??''));
  if($ref==='') return 'direct';
  $host=strtolower((string)parse_url($ref,PHP_URL_HOST));
  if($host==='' || preg_match('/(^|\.)paday\.id$/',$host)) return 'internal';
  if(preg_match('/google\.|bing\.|yahoo\.|duckduckgo\.|yandex\./',$host)) return 'search';
  if(preg_match('/facebook\.|instagram\.|tiktok\.|youtube\.|t\.co$|twitter\.|linkedin\.|pinterest\./',$host)) return 'social';
  return substr(preg_replace('/^www\./','',$host),0,100) ?: 'referral';
}
function analytics_device(string $ua): string {
  if(preg_match('/ipad|tablet|playbook|silk/i',$ua)) return 'tablet';
  if(preg_match('/mobile|android|iphone|ipod|windows phone/i',$ua)) return 'mobile';
  return 'desktop';
}
function track(PDO $pdo,$key){
  try{
    $ua=(string)($_SERVER['HTTP_USER_AGENT']??'');
    if($ua===''||!empty($_SESSION['admin'])||
      preg_match('/bot|crawl|spider|slurp|preview|monitor|curl|wget|python|headless|facebookexternalhit|whatsapp|telegrambot/i',$ua)) return;
    $path=substr((string)$key,0,160);
    $day=date('Y-m-d');
    $pdo->prepare('INSERT INTO visits(day,path,hits) VALUES(?,?,1) ON DUPLICATE KEY UPDATE hits=hits+1')->execute([$day,$path]);
    $pdo->prepare('INSERT INTO analytics_daily(day,path,source,device,hits) VALUES(?,?,?,?,1)
      ON DUPLICATE KEY UPDATE hits=hits+1')->execute([$day,$path,analytics_source(),analytics_device($ua)]);
  }catch(Throwable $e){error_log('PADAY analytics: '.$e->getMessage());}
}
function post_excerpt($p,$n=160){return $p['excerpt']!==''?$p['excerpt']:mb_substr(trim(preg_replace('/\s+/',' ',preg_replace('/^(## |- )/m','',(string)$p['body']))),0,$n);}

function coupon_take(PDO $pdo,$id){$q=$pdo->prepare('UPDATE coupons SET used=used+1 WHERE id=? AND (max_uses=0 OR used<max_uses)');$q->execute([$id]);return $q->rowCount()>0;}
