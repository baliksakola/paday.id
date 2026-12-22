<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/app/bootstrap.php';

$pdo = db();
if (!$pdo) {
    http_response_code(503);
    exit('Database belum terhubung. Periksa konfigurasi DB_* di Hostinger.');
}

$setupKey = (string) (getenv('ADMIN_SETUP_KEY') ?: '');
$providedKey = (string) ($_GET['key'] ?? $_POST['key'] ?? '');
if ($setupKey === '' || !hash_equals($setupKey, $providedKey)) {
    http_response_code(404);
    exit('Not found');
}

$errors = [];
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['_csrf'] ?? null)) {
        $errors[] = 'Sesi tidak valid. Muat ulang halaman.';
    } else {
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');

        if ($name === '' || strlen($name) > 120) $errors[] = 'Nama wajib diisi (maksimal 120 karakter).';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) $errors[] = 'Email tidak valid.';
        if (strlen($password) < 14) $errors[] = 'Password minimal 14 karakter.';
        if ($password !== $confirm) $errors[] = 'Konfirmasi password tidak sama.';

        if (!$errors) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO admins (name,email,password_hash,is_active) VALUES (?,?,?,1) ON DUPLICATE KEY UPDATE name=VALUES(name),password_hash=VALUES(password_hash),is_active=1');
            $stmt->execute([$name, $email, $hash]);
            $success = true;
        }
    }
}
?><!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Setup Admin — PADAY.ID</title>
<link rel="stylesheet" href="../assets/css/workshop.css">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="login-body">
<main class="login-card">
<a class="admin-brand" href="../index.php">PADAY<span>.</span>ID <small>ADMIN SETUP SEMENTARA</small></a>
<p class="eyebrow">ONE-TIME ADMIN RECOVERY</p>
<h1><?= $success ? 'Akun admin tersimpan.' : 'Buat / reset akun admin.' ?></h1>
<?php foreach ($errors as $error): ?><div class="admin-alert error"><?= e($error) ?></div><?php endforeach; ?>
<?php if ($success): ?>
<div class="admin-alert" role="status">Akun admin berhasil dibuat atau diperbarui. Sekarang login melalui halaman admin, lalu hapus file <code>public/admin/setup-admin.php</code> dari repository dan hapus variabel ADMIN_SETUP_KEY dari Hostinger.</div>
<a class="admin-button" href="login.php">BUKA LOGIN ADMIN ↗</a>
<?php else: ?>
<p>Halaman sementara ini dapat membuat akun baru atau memperbarui password akun dengan email yang sama. Gunakan password unik minimal 14 karakter.</p>
<form method="post" class="admin-form" autocomplete="off">
<input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
<input type="hidden" name="key" value="<?= e($providedKey) ?>">
<label>Nama admin<input name="name" maxlength="120" required></label>
<label>Email login<input type="email" name="email" maxlength="190" autocomplete="username" required></label>
<label>Password baru<input type="password" name="password" minlength="14" autocomplete="new-password" required></label>
<label>Ulangi password<input type="password" name="confirm_password" minlength="14" autocomplete="new-password" required></label>
<button class="admin-button" type="submit">SIMPAN AKUN ADMIN</button>
</form>
<?php endif; ?>
</main>
</body>
</html>
