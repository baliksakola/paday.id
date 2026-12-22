<?php
require 'config.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}
$ua=$_SERVER['HTTP_USER_AGENT']??'';
if($ua===''||!empty($_SESSION['admin'])||preg_match('/bot|crawl|spider|curl|wget|python|headless/i',$ua)){http_response_code(204);exit;}
$_SESSION['kc']=($_SESSION['kc']??0)+1;if($_SESSION['kc']>60){http_response_code(204);exit;}
$label=mb_substr(trim(preg_replace('/[^\p{L}\p{N} :\-_.()\/@?=&]/u','',(string)($_POST['label']??''))),0,100);
if($label===''){http_response_code(204);exit;}
try{$pdo->prepare('INSERT INTO clicks(day,label,hits) VALUES(?,?,1) ON DUPLICATE KEY UPDATE hits=hits+1')->execute([date('Y-m-d'),$label]);}catch(Throwable $e){}
http_response_code(204);
