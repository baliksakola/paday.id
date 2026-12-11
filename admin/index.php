<?php
require __DIR__ . '/_layout.php';
$q=function(string $sql,array $p=[],$def=0){try{$s=db()->prepare($sql);$s->execute($p);return $s->fetchColumn();}catch(Throwable $e){return $def;}};
$rows=function(string $sql,array $p=[]){try{$s=db()->prepare($sql);$s->execute($p);return $s->fetchAll();}catch(Throwable $e){return [];}};
$cnt=[
 'projects'=>(int)$q('SELECT COUNT(*) FROM projects'),
 'posts'=>(int)$q("SELECT COUNT(*) FROM posts WHERE status='published'"),
 'drafts'=>(int)$q("SELECT COUNT(*) FROM posts WHERE status<>'published'"),
 'links'=>(int)$q('SELECT COUNT(*) FROM portal_links'),
 'unread'=>(int)$q("SELECT COUNT(*) FROM contact_messages WHERE status='unread'"),
 'views7'=>(int)$q('SELECT COUNT(*) FROM page_views WHERE visit_date>=DATE_SUB(CURRENT_DATE(),INTERVAL 6 DAY)'),
 'today'=>(int)$q('SELECT COUNT(DISTINCT visitor_key) FROM page_views WHERE visit_date=CURRENT_DATE()'),
];
$days=$rows('SELECT visit_date d,COUNT(*) v FROM page_views WHERE visit_date>=DATE_SUB(CURRENT_DATE(),INTERVAL 6 DAY) GROUP BY visit_date');
$byDay=[];foreach($days as $r)$byDay[$r['d']]=(int)$r['v'];
$series=[];for($i=6;$i>=0;$i--){$k=date('Y-m-d',strtotime("-$i day"));$series[]=[date('d/m',strtotime($k)),$byDay[$k]??0];}
$max=max(1,...array_column($series,1));
$msgs=$rows('SELECT id,sender_name,subject,status,created_at FROM contact_messages ORDER BY created_at DESC LIMIT 4');
$top=$rows('SELECT page_path,COUNT(*) v FROM page_views GROUP BY page_path ORDER BY v DESC LIMIT 5');
$recent=$rows('SELECT id,title,status,updated_at FROM posts ORDER BY updated_at DESC LIMIT 4');
admin_header('Dashboard');
?><div class="stats">
<a class="stat" href="<?=url('admin/messages.php')?>"><span>PESAN BARU</span><strong class="<?=$cnt['unread']?'hot':''?>"><?=$cnt['unread']?></strong><small>belum dibaca</small></a>
<a class="stat" href="<?=url('admin/analytics.php')?>"><span>KUNJUNGAN 7 HARI</span><strong><?=number_format($cnt['views7'])?></strong><small><?=$cnt['today']?> sesi hari ini</small></a>
<a class="stat" href="<?=url('admin/projects.php')?>"><span>KARYA</span><strong><?=$cnt['projects']?></strong><small>projek tampil</small></a>
<a class="stat" href="<?=url('admin/posts.php')?>"><span>TULISAN</span><strong><?=$cnt['posts']?></strong><small><?=$cnt['drafts']?> draft · <?=$cnt['links']?> portal link</small></a>
</div>
<div class="a-quick"><a class="admin-btn" href="<?=url('admin/posts.php')?>">+ TULIS ARTIKEL</a><a class="admin-btn secondary-btn" href="<?=url('admin/projects.php')?>">+ KARYA BARU</a><a class="admin-btn secondary-btn" href="<?=url('admin/profile.php')?>">EDIT PROFIL</a><a class="admin-btn secondary-btn" href="<?=url()?>" target="_blank" rel="noopener">LIHAT WEBSITE ↗</a></div>
<div class="a-grid">
<section class="panel"><div class="eyebrow">7 HARI TERAKHIR</div><h2>Kunjungan</h2><div class="a-bars" role="img" aria-label="Grafik kunjungan 7 hari"><?php foreach($series as [$lab,$v]):?><div><i style="height:<?=max(4,round($v/$max*100))?>%"><b><?=$v?></b></i><span><?=e($lab)?></span></div><?php endforeach?></div></section>
<section class="panel"><div class="eyebrow">HALAMAN POPULER</div><h2>Paling dibuka</h2><?php if(!$top):?><p class="muted">Belum ada data.</p><?php else:?><ol class="a-list"><?php foreach($top as $r):?><li><span><?=e($r['page_path'])?></span><b><?=number_format((int)$r['v'])?></b></li><?php endforeach?></ol><?php endif?></section>
<section class="panel"><div class="eyebrow">KOTAK MASUK</div><h2>Pesan terbaru</h2><?php if(!$msgs):?><p class="muted">Belum ada pesan.</p><?php else:?><ul class="a-list"><?php foreach($msgs as $m):?><li><a href="<?=url('admin/messages.php')?>"><span><?=e($m['subject']?:'(Tanpa subjek)')?><small><?=e($m['sender_name'])?> · <?=e(date('d M H:i',strtotime($m['created_at'])))?></small></span><?php if($m['status']==='unread'):?><em class="badge">BARU</em><?php endif?></a></li><?php endforeach?></ul><?php endif?></section>
<section class="panel"><div class="eyebrow">TERAKHIR DIUBAH</div><h2>Tulisan</h2><?php if(!$recent):?><p class="muted">Belum ada tulisan.</p><?php else:?><ul class="a-list"><?php foreach($recent as $r):?><li><a href="<?=url('admin/posts.php?edit='.(int)$r['id'])?>"><span><?=e($r['title'])?><small><?=e(date('d M Y',strtotime($r['updated_at'])))?></small></span><em class="badge <?=$r['status']==='published'?'ok':''?>"><?=e(strtoupper($r['status']))?></em></a></li><?php endforeach?></ul><?php endif?></section>
</div><?php admin_footer();
