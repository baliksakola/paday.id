<?php
require __DIR__ . '/app/bootstrap.php';
header('Content-Type: application/xml; charset=utf-8');
$base=rtrim(url(),'/');
$urls=[['loc'=>$base.'/','changefreq'=>'weekly','priority'=>'1.0'],['loc'=>$base.'/kamar.php','changefreq'=>'monthly','priority'=>'0.6']];
foreach(db()->query("SELECT slug,updated_at FROM posts WHERE status='published' ORDER BY updated_at DESC") as $row){
 $urls[]=['loc'=>$base.'/article.php?slug='.rawurlencode($row['slug']),'lastmod'=>date('Y-m-d',strtotime($row['updated_at'])),'changefreq'=>'monthly','priority'=>'0.7'];
}
foreach(db()->query("SELECT id,updated_at FROM projects WHERE status='published' ORDER BY updated_at DESC") as $row){
 $urls[]=['loc'=>$base.'/project.php?id='.(int)$row['id'],'lastmod'=>date('Y-m-d',strtotime($row['updated_at'])),'changefreq'=>'monthly','priority'=>'0.7'];
}
foreach(db()->query("SELECT slug,updated_at FROM pages WHERE status='published' ORDER BY updated_at DESC") as $row){
 $urls[]=['loc'=>$base.'/page.php?slug='.rawurlencode($row['slug']),'lastmod'=>date('Y-m-d',strtotime($row['updated_at'])),'changefreq'=>'monthly','priority'=>'0.6'];
}
echo '<?xml version="1.0" encoding="UTF-8"?>'."\n";
?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"><?php foreach($urls as $item):?><url><loc><?=htmlspecialchars($item['loc'],ENT_XML1|ENT_QUOTES,'UTF-8')?></loc><?php if(!empty($item['lastmod'])):?><lastmod><?=e($item['lastmod'])?></lastmod><?php endif?><changefreq><?=e($item['changefreq'])?></changefreq><priority><?=e($item['priority'])?></priority></url><?php endforeach?></urlset>