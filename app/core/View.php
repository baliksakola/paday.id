<?php
declare(strict_types=1);

function admin_header(string $title, string $active): void
{
    $sections = ['dashboard'=>'Ringkasan','profile'=>'Profil & CV','projects'=>'Portofolio','articles'=>'Artikel','links'=>'Portal Aplikasi','messages'=>'Pesan Masuk','media'=>'Media','security'=>'Keamanan & Password'];
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>'.e($title).' — Admin PADAY.ID</title><link rel="stylesheet" href="../assets/css/workshop.css"><link rel="stylesheet" href="../assets/css/admin.css"></head><body><div class="admin-shell"><aside class="admin-sidebar"><a class="admin-brand" href="index.php">PADAY<span>.</span>ID <small>ADMIN WORKSHOP</small></a><nav>';
    foreach ($sections as $key=>$label) echo '<a '.($key===$active?'aria-current="page"':'').' href="index.php?section='.e($key).'">'.e($label).'</a>';
    echo '</nav><a class="admin-back" href="../index.php">← Lihat website</a></aside><main class="admin-main"><header class="admin-top"><div><p class="eyebrow">CONTROL ROOM / PADAY.ID</p><h1>'.e($title).'</h1></div><div class="admin-user">'.e(Auth::user()['name'] ?? 'Admin').' · <a href="logout.php">Keluar</a></div></header>';
}
function admin_footer(): void { echo '</main></div></body></html>'; }
