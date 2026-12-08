<?php
require __DIR__.'/config.php'; require __DIR__.'/inc/layout.php';
$s=settings($pdo);$works=works_list($pdo);
page_head($s,'Karya | PADAY.ID','Aplikasi, website, dan eksperimen buatan '.owner_name($s).'.','portfolio');
echo '<h1>Karya</h1><p class="lead">Aplikasi, website, dan eksperimen yang saya buat.</p>';
if(!$works)echo '<p class="empty">Karya sedang dirapikan untuk dipajang di sini.</p>';
else{echo '<div class="grid">';foreach($works as $w){$img=local_image($w['image']);$ok=preg_match('~^https?://~i',$w['url']);
  echo '<a class="card" href="'.e($ok?$w['url']:'#').'" target="_blank" rel="noopener">'.($img?'<img src="'.e($img).'" alt="" loading="lazy">':'').'<b>'.e($w['title']).'</b><span>'.e((string)parse_url($w['url'],PHP_URL_HOST)).' ↗</span></a>';}echo '</div>';}
page_foot($s);
