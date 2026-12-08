<?php
require 'config.php'; require 'layout.php';
$s=settings($pdo);$rows=$pdo->query('SELECT * FROM testimonials ORDER BY sort,id')->fetchAll();
page_head($s,'Testimoni | '.$s['site_name'],'Ulasan pengguna layanan dan produk digital '.$s['site_name'].'.',false,'testimoni');
?>
<section class="sec"><div class="wrap"><a class="back" href="/">← Beranda</a><div class="sec-head"><p class="kw">TESTIMONI</p><h1 class="display" style="font-size:clamp(2.6rem,6vw,4.4rem)"><?=e(home_text($s,'home_testimonials_title'))?></h1><p class="lead"><?=e(home_text($s,'home_testimonials_subtitle'))?></p></div>
<?php if($rows):?><div class="prob-grid" style="margin-top:2rem"><?php foreach($rows as $r):?><article class="card" style="padding:1.5rem"><div style="color:var(--accent);font-size:2rem;font-weight:900">“</div><blockquote style="color:var(--text2);line-height:1.8;margin:.4rem 0 1.25rem"><?=nl2br(e($r['body']))?></blockquote><b><?=e($r['name'])?></b><?php if(trim((string)$r['role'])!==''):?><p class="muted" style="font-size:.86rem"><?=e($r['role'])?></p><?php endif;?></article><?php endforeach;?></div><?php else:?><p class="muted" style="margin-top:2rem">Belum ada testimoni yang ditambahkan.</p><?php endif;?></div></section>
<?php page_foot($s);
