<?php
require __DIR__.'/config.php';
header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: public, max-age=3600');
$b=site_base();
echo "User-agent: *\n";
echo "Allow: /\n";
foreach(['/admin.php','/adm/','/pesan.php','/bayar.php','/midtrans.php','/status.php','/nota.php','/unduh.php','/kupon.php','/klik.php','/config.php','/inc/','/files/'] as $path){
  echo "Disallow: ".$path."\n";
}
echo "\nSitemap: ".$b."/sitemap.xml\n";
