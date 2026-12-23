<?php
require 'config.php'; require 'layout.php'; require 'inc/home_blocks.php'; require 'inc/home_clean.php';
$s=settings($pdo);
$homePreview=false;
if(isset($_GET['home_preview'])&&!empty($_SESSION['admin'])&&!empty($_SESSION['uid'])){
  $lastAdminActivity=(int)($_SESSION['last_activity']??0);
  $sessionToken=(string)($_SESSION['home_preview_token']??'');
  $requestToken=(string)($_GET['home_preview']??'');
  if($lastAdminActivity>0&&time()-$lastAdminActivity<=1800&&$sessionToken!==''&&hash_equals($sessionToken,$requestToken)){
    $previewDraft=json_decode((string)($s['home_draft_json']??''),true);
    if(is_array($previewDraft)){
      $s=array_merge($s,$previewDraft);
      $homePreview=true;
      header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
      header('Pragma: no-cache');
    }
  }
}
$links=$pdo->query('SELECT * FROM links ORDER BY sort,id')->fetchAll();
$wa=preg_replace('/\\D/','',$s['whatsapp']??'');
$photoRaw=trim((string)($s['photo']??''));
$photo=''; $photoUrl=''; $hasPhoto=false;
// Resolve uploaded profile images against the real uploads directory. This avoids
// false negatives caused by relative working directories or a leading slash in DB values.
if($photoRaw!=='' && !preg_match('~^(?:https?:)?//~i',$photoRaw)){
  $relative=ltrim(str_replace('\\','/',$photoRaw),'/');
  if(strpos($relative,'..')===false){
    $uploadRoot=realpath(__DIR__.'/uploads');
    $candidate=realpath(__DIR__.'/'.$relative);
    if($uploadRoot && $candidate && strpos($candidate,$uploadRoot.DIRECTORY_SEPARATOR)===0 && is_file($candidate) && @getimagesize($candidate)){
      $photo=$relative; $hasPhoto=true;
      $photoUrl=site_base().'/'.implode('/',array_map('rawurlencode',explode('/',$relative)));
    }
  }
}
// Legacy installations may store an absolute HTTPS image URL instead of a local upload.
if(!$hasPhoto && preg_match('~^https://~i',$photoRaw) && filter_var($photoRaw,FILTER_VALIDATE_URL)){
  $photoUrl=$photoRaw; $hasPhoto=true;
}
$heroPhoto='';$heroPhotoUrl='';
$heroPhotoRaw=trim((string)($s['home_hero_image']??''));
if($heroPhotoRaw!==''&&!preg_match('~^(?:https?:)?//~i',$heroPhotoRaw)){
  $heroRelative=ltrim(str_replace('\\','/',$heroPhotoRaw),'/');
  if(strpos($heroRelative,'..')===false){
    $heroRoot=realpath(__DIR__.'/uploads');
    $heroCandidate=realpath(__DIR__.'/'.$heroRelative);
    if($heroRoot&&$heroCandidate&&strpos($heroCandidate,$heroRoot.DIRECTORY_SEPARATOR)===0&&is_file($heroCandidate)&&@getimagesize($heroCandidate)){
      $heroPhoto=$heroRelative;
      $heroPhotoUrl=site_base().'/'.implode('/',array_map('rawurlencode',explode('/',$heroRelative)));
    }
  }
}
$heroPreloadUrl='';
$heroPreloadPath=$heroPhoto!==''?__DIR__.'/'.$heroPhoto:($photo!==''?__DIR__.'/'.$photo:'');
$heroPreloadBase=$heroPhotoUrl!==''?$heroPhotoUrl:($hasPhoto?$photoUrl:'');
if($heroPreloadBase!==''){
  $heroPreloadUrl=$heroPreloadBase.(str_contains($heroPreloadBase,'?')?'&':'?').'v='.(string)(is_file($heroPreloadPath)?@filemtime($heroPreloadPath):time());
}
$owner=trim((string)($s['owner']??$s['site_name']??'Dayang'));
$brand=trim((string)($s['site_name']??'Dayang Fresh'));
$tagline=trim((string)($s['tagline']??'Website, sistem digital, dan produk praktis untuk kebutuhan nyata.'));
$ld=['@context'=>'https://schema.org','@type'=>'Person','name'=>$owner,'url'=>site_base().'/','description'=>$tagline];
if($hasPhoto)$ld['image']=$photoUrl;
if($wa)$ld['contactPoint']=['@type'=>'ContactPoint','contactType'=>'business inquiries','telephone'=>'+'.$wa];
$hasBlog=(int)$pdo->query('SELECT COUNT(*) FROM posts WHERE published=1 AND deleted_at IS NULL')->fetchColumn()>0;
$pages=$pdo->query('SELECT slug,title FROM pages ORDER BY sort,slug')->fetchAll();
$D=compact('s','links','wa','photo','hasPhoto','owner','tagline','photoUrl','heroPhoto','heroPhotoUrl','hasBlog','pages');
page_head($s,$brand.' — '.$tagline,$tagline,true,'',['jsonld'=>$ld,'preload_image'=>$heroPreloadUrl]);
?>
<?php if($homePreview):?>
<style>
.phase32-preview-bar{position:relative;z-index:9999;display:flex;align-items:center;justify-content:center;gap:.75rem;flex-wrap:wrap;padding:12px 18px;background:#182033;color:#fff;font:600 13px/1.4 system-ui,sans-serif;text-align:center}
.phase32-preview-bar strong{color:#ffd36a}.phase32-preview-bar a{color:#fff;text-decoration:underline;text-underline-offset:3px}
</style>
<div class="phase32-preview-bar"><strong>PRATINJAU DRAFT</strong><span>Hanya terlihat oleh sesi admin ini. Pengunjung masih melihat versi publik.</span><a href="<?=e(site_base())?>/admin.php?p=home">Kembali ke editor</a></div>
<?php endif;?>
<?php hc_portal($D); ?>
<?php page_foot($s);
