<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
require_once dirname(__DIR__, 2) . '/app/core/Auth.php';
if (Auth::check()) { header('Location: index.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['_csrf'] ?? null)) $error = 'Sesi tidak valid. Muat ulang halaman.';
    else {
        $attempts = (int)($_SESSION['_login_attempts'] ?? 0);
        $last = (int)($_SESSION['_login_last'] ?? 0);
        if ($attempts >= 8 && time() - $last < 900) $error = 'Terlalu banyak percobaan. Coba kembali 15 menit lagi.';
        elseif (Auth::attempt((string)($_POST['username'] ?? ''), (string)($_POST['password'] ?? ''))) {
            unset($_SESSION['_login_attempts'], $_SESSION['_login_last']);
            header('Location: index.php'); exit;
        } else {
            $_SESSION['_login_attempts'] = $attempts + 1;
            $_SESSION['_login_last'] = time();
            $error = 'Username atau password salah, atau akun tidak aktif.';
        }
    }
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Login Admin — PADAY.ID</title><link rel="stylesheet" href="../assets/css/workshop.css"><link rel="stylesheet" href="../assets/css/admin.css"></head><body class="login-body"><main class="login-card"><a class="admin-brand" href="../index.php">PADAY<span>.</span>ID <small>ADMIN WORKSHOP</small></a><p class="eyebrow">CONTROL ROOM / LOGIN</p><h1>Masuk ke bengkel.</h1><?php if ($error): ?><div class="admin-alert error"><?= e($error) ?></div><?php endif; ?><form method="post" class="admin-form"><?= '<input type="hidden" name="_csrf" value="'.e(csrf_token()).'">' ?><label>Username<input type="text" name="username" autocomplete="username" autocapitalize="none" spellcheck="false" required maxlength="50"></label><label>Password<input type="password" name="password" autocomplete="current-password" required></label><button class="admin-button" type="submit">MASUK ↗</button></form><a class="admin-back" href="../index.php">← Kembali ke website</a></main></body></html>
