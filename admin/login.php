<?php
require_once dirname(__DIR__) . '/app/bootstrap.php';
if (admin_logged_in()) redirect('admin/index.php');
$error='';
if (!isset($_SESSION['_login_attempts'])) $_SESSION['_login_attempts'] = 0;
if (!isset($_SESSION['_login_window'])) $_SESSION['_login_window'] = time();
if (time() - (int)$_SESSION['_login_window'] > 900) { $_SESSION['_login_attempts']=0; $_SESSION['_login_window']=time(); }
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    if ((int)$_SESSION['_login_attempts'] >= 8) {
        $error='Terlalu banyak percobaan. Tunggu 15 menit lalu coba lagi.';
    } elseif (attempt_login(trim((string)($_POST['username']??'')), (string)($_POST['password']??''))) {
        unset($_SESSION['_login_attempts'], $_SESSION['_login_window']);
        redirect('admin/index.php');
    } else {
        $_SESSION['_login_attempts']++;
        $error='Username atau password tidak sesuai.';
    }
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login</title><?=theme_head()?><link rel="stylesheet" href="<?=url('assets/style.css')?>"></head><body class="admin-body"><form class="panel login-card" method="post"><div class="eyebrow">PRIVATE ACCESS / CMS</div><h1>PIXEL ADMIN.EXE</h1><p class="hint">Masuk untuk mengelola website personal kamu.</p><?php if($error):?><div class="notice error"><?=e($error)?></div><?php endif?><?=csrf_field()?><div class="field"><label>USERNAME</label><input name="username" required autocomplete="username"></div><div class="field"><label>PASSWORD</label><input type="password" name="password" required autocomplete="current-password"></div><button class="admin-btn">LOGIN →</button><p class="hint"><a href="<?=url()?>">← Kembali ke website</a></p></form></body></html>