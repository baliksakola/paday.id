<?php
require 'config.php';
header('Content-Type: text/plain; charset=utf-8');
$s=settings($pdo);$cfg=mt_cfg($s);
$r=json_decode(file_get_contents('php://input'),true);
if(!$cfg['on']||!is_array($r)||empty($r['order_id'])||empty($r['signature_key'])){http_response_code(400);echo 'bad request';exit;}
$sig=hash('sha512',($r['order_id']??'').($r['status_code']??'').($r['gross_amount']??'').$cfg['key']);
if(!hash_equals($sig,(string)$r['signature_key'])){http_response_code(403);echo 'invalid signature';exit;}
if(!preg_match('/^(PD\d{6}-[A-Z0-9]{5})(?:-\d+)?$/',$r['order_id'],$m)){echo 'ignored';exit;}
$st=$pdo->prepare('SELECT * FROM orders WHERE code=?');$st->execute([$m[1]]);$o=$st->fetch();
if(!$o){http_response_code(404);echo 'order not found';exit;}
mt_apply($pdo,$s,$o,$r);
echo 'OK';
