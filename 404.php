<?php
require 'config.php'; require 'layout.php';
http_response_code(404);
$s=settings($pdo);
page_head($s,'Halaman tidak ditemukan | '.$s['site_name'],'',false,'',['noindex'=>true,'base'=>rtrim(dirname($_SERVER['SCRIPT_NAME']),'/').'/']);
?>
<section class="sec"><div class="wrap nf"><p class="nf-big" aria-hidden="true">∅</p><p class="kw">Error 404</p><h1 class="display" style="font-size:clamp(2.2rem,5vw,3.6rem)">Himpunan kosong</h1>
<p class="lead">Halaman yang Anda cari tidak ada di himpunan ini. Mungkin sudah dipindahkan, atau alamatnya keliru.</p>
<div class="cta"><a class="btn" href="/">Kembali ke beranda</a><a class="link" href="layanan.php">Lihat etalase</a></div></div></section>
<?php page_foot($s);
