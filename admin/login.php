<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
if (admin_logged_in()) redirect('admin/index.php');
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    if (attempt_login(trim((string)($_POST['username']??'')), (string)($_POST['password']??''))) redirect('admin/index.php');
    $error='Username atau password tidak sesuai.';
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login</title><link rel="stylesheet" href="<?=url('assets/style.css')?>"></head><body class="admin-body"><form class="panel login-card" method="post"><div class="eyebrow">PRIVATE ACCESS / CMS</div><h1>PIXEL ADMIN.EXE</h1><p class="hint">Masuk untuk mengelola website personal kamu.</p><?php if($error):?><div class="notice error"><?=e($error)?></div><?php endif?><?=csrf_field()?><div class="field"><label>USERNAME</label><input name="username" required autocomplete="username"></div><div class="field"><label>PASSWORD</label><input type="password" name="password" required autocomplete="current-password"></div><button class="admin-btn">LOGIN →</button><p class="hint"><a href="<?=url()?>">← Kembali ke website</a></p></form></body></html>