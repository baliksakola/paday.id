<?php
require __DIR__.'/config.php';
header('Content-Type: application/xml; charset=utf-8');
header('Cache-Control: public, max-age=1800');
$base=site_base();
$urls=[];
$add=static function(string $path,string $changefreq='monthly',string $priority='0.5',?string $lastmod=null) use (&$urls,$base): void {
  $loc=$base.$path;
  $urls[$loc]=['loc'=>$loc,'changefreq'=>$changefreq,'priority'=>$priority,'lastmod'=>$lastmod];
};
$add('/','weekly','1.0');
$add('/katalog.php','weekly','0.9');
$add('/layanan.php','monthly','0.7');
$add('/portfolio.php','monthly','0.6');
$add('/blog.php','weekly','0.7');
$add('/faq.php','monthly','0.5');
$add('/testimoni.php','monthly','0.4');
try{
  $catSql="SELECT DISTINCT c.slug FROM categories c INNER JOIN products p ON p.category_id=c.id WHERE p.visible=1 AND c.slug<>'' ORDER BY c.sort,c.id";
  foreach($pdo->query($catSql) as $r){
    $slug=(string)$r['slug'];
    if(preg_match('/^[a-z0-9-]+$/',$slug))$add('/kategori.php?s='.rawurlencode($slug),'weekly','0.7');
  }
  foreach($pdo->query("SELECT id FROM products WHERE visible=1 ORDER BY id") as $r){
    $add('/produk.php?id='.(int)$r['id'],'weekly','0.8');
  }
  foreach($pdo->query("SELECT slug,created_at FROM posts WHERE published=1 AND deleted_at IS NULL ORDER BY created_at DESC") as $r){
    $slug=(string)$r['slug'];
    if(!preg_match('/^[a-z0-9-]+$/',$slug))continue;
    $last=(int)$r['created_at']>0?date('Y-m-d',(int)$r['created_at']):null;
    $add('/tulisan.php?s='.rawurlencode($slug),'monthly','0.7',$last);
  }
}catch(Throwable $e){
  error_log('Sitemap generation: '.$e->getMessage());
}
echo '<?xml version="1.0" encoding="UTF-8"?>'."\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
foreach($urls as $u){
  echo '<url><loc>'.htmlspecialchars($u['loc'],ENT_XML1|ENT_QUOTES,'UTF-8').'</loc>';
  if($u['lastmod'])echo '<lastmod>'.htmlspecialchars($u['lastmod'],ENT_XML1|ENT_QUOTES,'UTF-8').'</lastmod>';
  echo '<changefreq>'.$u['changefreq'].'</changefreq><priority>'.$u['priority'].'</priority></url>';
}
echo '</urlset>';
