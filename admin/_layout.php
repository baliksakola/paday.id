<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
require_admin();
function admin_header(string $title): void {
    $flash = get_flash();
    ?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($title)?> — CMS</title><link rel="stylesheet" href="<?=url('assets/style.css')?>"></head><body class="admin-body"><div class="admin-shell"><aside class="sidebar"><a class="brand" href="<?=url('admin/index.php')?>">PIXEL_ADMIN.EXE</a><nav><?php foreach(['index.php'=>'▦ Dashboard','homepage.php'=>'⌂ Homepage Builder','profile.php'=>'◉ Profil','projects.php'=>'▣ Projek','posts.php'=>'▤ Tulisan','links.php'=>'↗ Portal Link','media.php'=>'▧ Media Library','settings.php'=>'⚙ Pengaturan','appearance.php'=>'▧ Tampilan','backup.php'=>'⇩ Backup','password.php'=>'♙ Password'] as $file=>$label):?><a class="item <?=basename($_SERVER['PHP_SELF'])===$file?'active':''?>" href="<?=url('admin/'.$file)?>"><?=e($label)?></a><?php endforeach?><a class="item" href="<?=url()?>">↗ Lihat Website</a><a class="item" href="<?=url('admin/logout.php')?>">⇥ Logout</a></nav></aside><main class="admin-main"><div class="admin-head"><div><div class="eyebrow">CONTROL PANEL / CMS</div><h1><?=e($title)?></h1></div><span class="muted">Halo, <?=e($_SESSION['admin_username'] ?? 'Admin')?></span></div><?php if($flash):?><div class="notice <?=e($flash['type'])?>"><?=e($flash['message'])?></div><?php endif;
}
function admin_footer(): void { ?></main></div></body></html><?php }
