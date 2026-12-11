<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
require_admin();
function admin_menu(): array {
    return [
        'UTAMA'=>['index.php'=>['▦','Dashboard'],'analytics.php'=>['◴','Statistik'],'messages.php'=>['✉','Pesan Masuk']],
        'KONTEN'=>['profile.php'=>['◉','Profil'],'homepage.php'=>['⌂','Beranda'],'projects.php'=>['▣','Karya'],'posts.php'=>['▤','Tulisan'],'pages.php'=>['▥','Halaman'],'timeline.php'=>['◷','Perjalanan'],'skills.php'=>['✳','Keahlian'],'links.php'=>['↗','Portal Link'],'media.php'=>['▧','Media']],
        'SITUS'=>['settings.php'=>['⚙','Pengaturan'],'appearance.php'=>['◐','Tampilan'],'backup.php'=>['⇩','Backup'],'password.php'=>['♙','Password']],
    ];
}
function admin_unread(): int {
    try { return (int)db()->query("SELECT COUNT(*) FROM contact_messages WHERE status='unread'")->fetchColumn(); } catch (Throwable $e) { return 0; }
}
function admin_header(string $title): void {
    $flash = get_flash();
    $cur = basename($_SERVER['PHP_SELF']);
    $unread = admin_unread();
    ?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title><?=e($title)?> — Admin PADAY.ID</title><?=theme_head()?><link rel="stylesheet" href="<?=url('assets/style.css')?>"><link rel="stylesheet" href="<?=url('assets/admin.css')?>"></head><body class="admin-body"><div class="admin-shell"><header class="a-top"><a class="a-brand" href="<?=url('admin/index.php')?>">PADAY<i>.ID</i><small>ADMIN</small></a><button class="a-burger" id="aBurger" type="button" aria-expanded="false" aria-controls="aSide"><span></span><span></span><span></span><b>MENU</b></button></header><aside class="sidebar" id="aSide"><a class="a-brand a-brand-side" href="<?=url('admin/index.php')?>">PADAY<i>.ID</i><small>ADMIN</small></a><nav><?php foreach(admin_menu() as $group=>$items):?><p class="a-group"><?=e($group)?></p><?php foreach($items as $file=>[$ic,$label]):?><a class="item <?=$cur===$file?'active':''?>" href="<?=url('admin/'.$file)?>"><span class="ic"><?=e($ic)?></span><span class="tx"><?=e($label)?></span><?php if($file==='messages.php'&&$unread>0):?><em class="badge"><?=$unread?></em><?php endif?></a><?php endforeach?><?php endforeach?><p class="a-group">LAINNYA</p><a class="item" href="<?=url()?>" target="_blank" rel="noopener"><span class="ic">↗</span><span class="tx">Lihat Website</span></a><a class="item out" href="<?=url('admin/logout.php')?>"><span class="ic">⇥</span><span class="tx">Keluar</span></a></nav></aside><div class="a-scrim" id="aScrim"></div><main class="admin-main"><div class="admin-head"><div><div class="eyebrow">PANEL ADMIN</div><h1><?=e($title)?></h1></div><span class="a-user">Halo, <b><?=e($_SESSION['admin_username'] ?? 'Admin')?></b></span></div><?php if($flash):?><div class="notice <?=e($flash['type'])?>"><?=e($flash['message'])?></div><?php endif;
}
function admin_footer(): void { ?></main></div><script>(function(){var b=document.getElementById('aBurger'),s=document.getElementById('aScrim'),d=document.body;if(!b)return;function t(o){d.classList.toggle('a-open',o);b.setAttribute('aria-expanded',o?'true':'false')}b.addEventListener('click',function(){t(!d.classList.contains('a-open'))});s.addEventListener('click',function(){t(false)});document.querySelectorAll('.sidebar a').forEach(function(a){a.addEventListener('click',function(){t(false)})});document.addEventListener('keydown',function(e){if(e.key==='Escape')t(false)})})();</script></body></html><?php }
