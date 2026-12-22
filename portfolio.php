<?php
require 'config.php'; require 'layout.php';
$s=settings($pdo);
$links=$pdo->query('SELECT * FROM links ORDER BY sort,id')->fetchAll();
page_head($s,'Portfolio | '.$s['site_name'],'Kumpulan website, sistem, dan karya digital dari '.$s['owner'].'.',false,'portfolio');
?>
<section class="sec"><div class="wrap"><a class="back" href="/">← Beranda</a><div class="sec-head"><p class="kw">SELECTED WORKS</p><h1 class="display" style="font-size:clamp(2.6rem,6vw,4.6rem)"><?=e(home_text($s,'home_portfolio_title'))?></h1><p class="lead"><?=e(home_text($s,'home_portfolio_subtitle'))?></p></div>
<?php if($links):?><div class="jgrid" style="margin-top:2rem"><?php foreach($links as $i=>$l):$im=$l['image']??'';?><a class="pj" style="--c:var(--p<?=($i%6)+1?>)" href="<?=e($l['url'])?>" target="_blank" rel="noopener"><div class="bar2"><i></i><i></i><i></i></div><span class="shot"><?php if($im&&is_file(__DIR__.'/'.$im)):?><img src="<?=e($im)?>" alt="Tampilan <?=e($l['title'])?>" loading="lazy" decoding="async"><?php else:?><?=icon_svg('web')?><?php endif;?></span><span class="meta"><b><?=e($l['title'])?></b><span class="muted"><?=e((string)parse_url($l['url'],PHP_URL_HOST))?> ↗</span></span></a><?php endforeach;?></div><?php else:?><p class="muted" style="margin-top:2rem">Portfolio belum ditambahkan. Kelola tautan karya melalui menu Portal di admin.</p><?php endif;?>
</div></section>
<?php page_foot($s);
