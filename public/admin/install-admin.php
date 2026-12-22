<?php
// Run only from CLI: php public/admin/install-admin.php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit('Not found'); }
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
if (!$pdo = db()) { fwrite(STDERR, "Database belum terhubung. Periksa environment DB_*\n"); exit(1); }
$username = strtolower(trim((string)($argv[1] ?? '')));
$name = trim((string)($argv[2] ?? 'Administrator'));
if (!preg_match('/^[a-z0-9_.-]{3,50}$/', $username)) { fwrite(STDERR, "Penggunaan: php public/admin/install-admin.php username 'Nama Admin'\n"); exit(1); }
fwrite(STDOUT, "Password admin baru: ");
if (strncasecmp(PHP_OS, 'WIN', 3) !== 0) shell_exec('stty -echo');
$password = trim((string)fgets(STDIN));
if (strncasecmp(PHP_OS, 'WIN', 3) !== 0) shell_exec('stty echo');
fwrite(STDOUT, "\n");
if (strlen($password) < 6) { fwrite(STDERR, "Password minimal 6 karakter.\n"); exit(1); }
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO admins (name,username,password_hash,is_active) VALUES (?,?,?,1) ON DUPLICATE KEY UPDATE name=VALUES(name), password_hash=VALUES(password_hash), is_active=1');
$stmt->execute([$name,$username,$hash]);
fwrite(STDOUT, "Akun admin berhasil dibuat/diperbarui. Hapus atau lindungi script installer setelah penggunaan.\n");
