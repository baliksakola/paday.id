<?php
require __DIR__.'/config.php'; require __DIR__.'/inc/layout.php';
http_response_code(404);
$s=settings($pdo);
page_head($s,'Halaman tidak ditemukan | PADAY.ID','','',false);
echo '<h1>Salah belok</h1><p class="lead">Halaman ini tidak ada. Yuk kayuh kembali ke rumah.</p><p><a class="btn" href="/">Ke beranda</a></p>';
page_foot($s);
