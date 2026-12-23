<?php
/**
 * PADAY.ID deployment diagnostics — CLI only.
 * Run: php tools/health-check.php
 * Does not modify database, files, or application settings.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit("Not found\n");
}

date_default_timezone_set('Asia/Jakarta');
$root = dirname(__DIR__);
$checks = [];
$add = static function (string $name, bool $ok, string $detail, string $level = 'ERROR') use (&$checks): void {
    $checks[] = ['name' => $name, 'ok' => $ok, 'detail' => $detail, 'level' => $level];
};
$local = is_file($root . '/config.local.php') ? require $root . '/config.local.php' : [];
$env = static function (string $key) use ($local): string {
    // Urutannya sama dengan config.php: environment dulu, lalu config.local.php.
    return (string)(getenv($key) ?: ($local[$key] ?? ''));
};

$add('PHP version', PHP_VERSION_ID >= 80000, PHP_VERSION . ' (minimum 8.0)');
$add('PDO extension', extension_loaded('PDO'), extension_loaded('PDO') ? 'Loaded' : 'Missing');
$add('PDO MySQL driver', extension_loaded('pdo_mysql'), extension_loaded('pdo_mysql') ? 'Loaded' : 'Missing');
$add('JSON extension', extension_loaded('json'), extension_loaded('json') ? 'Loaded' : 'Missing');
$add('cURL extension', extension_loaded('curl'), extension_loaded('curl') ? 'Loaded' : 'Missing', 'WARNING');
$add('Fileinfo extension', extension_loaded('fileinfo'), extension_loaded('fileinfo') ? 'Loaded' : 'Missing', 'WARNING');

foreach (['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS'] as $key) {
    $value = $env($key);
    $required = $key !== 'DB_PASS';
    $add('Konfigurasi ' . $key, $value !== '' || !$required,
        $value !== '' ? 'Configured (value hidden)' : ($required ? 'Not configured' : 'Empty; valid only if database user has no password'),
        $required ? 'ERROR' : 'WARNING');
}

foreach ([
    '.htaccess' => false,
    'config.php' => false,
    'schema.sql' => false,
    'uploads' => true,
    'files' => true,
    'inc' => false,
    'adm' => false,
] as $path => $mustWrite) {
    $full = $root . DIRECTORY_SEPARATOR . $path;
    $exists = file_exists($full);
    $writable = !$mustWrite || ($exists && is_writable($full));
    $add('Path ' . $path, $exists && $writable,
        !$exists ? 'Missing' : ($mustWrite ? (is_writable($full) ? 'Exists and writable' : 'Exists but not writable') : 'Exists'));
}

$add('Upload execution protection', is_file($root . '/uploads/.htaccess'),
    is_file($root . '/uploads/.htaccess') ? 'uploads/.htaccess exists; verify rules on hosting' : 'Protection file missing');
$add('Private files protection', is_file($root . '/files/.htaccess'),
    is_file($root . '/files/.htaccess') ? 'files/.htaccess exists; verify HTTP denial on hosting' : 'Protection file missing');

$dbReady = $env('DB_NAME') !== '' && $env('DB_USER') !== '' && extension_loaded('pdo_mysql');
if ($dbReady) {
    try {
        $host = $env('DB_HOST') ?: 'localhost';
        $pdo = new PDO(
            'mysql:host=' . $host . ';dbname=' . $env('DB_NAME') . ';charset=utf8mb4',
            $env('DB_USER'),
            $env('DB_PASS'),
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_TIMEOUT => 5,
            ]
        );
        $server = (string)$pdo->query('SELECT VERSION()')->fetchColumn();
        $add('Database connection', true, 'Connected; MySQL/MariaDB ' . $server);
        $requiredTables = ['settings', 'admins', 'products', 'orders', 'categories', 'posts'];
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?');
        foreach ($requiredTables as $table) {
            $stmt->execute([$table]);
            $found = (int)$stmt->fetchColumn() > 0;
            $add('Database table ' . $table, $found, $found ? 'Present' : 'Missing');
        }
        $charset = (string)$pdo->query("SELECT DEFAULT_CHARACTER_SET_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = DATABASE()")->fetchColumn();
        $add('Database charset', strtolower($charset) === 'utf8mb4', $charset !== '' ? $charset : 'Unable to read charset', 'ERROR');
    } catch (Throwable $e) {
        $add('Database connection', false, 'Connection failed: ' . preg_replace('/[\r\n]+/', ' ', $e->getMessage()));
    }
} else {
    $add('Database connection', false, 'Skipped because DB_NAME/DB_USER or pdo_mysql is unavailable');
}

$errors = 0;
$warnings = 0;
echo "PADAY.ID — DEPLOYMENT HEALTH CHECK\n";
echo "Time: " . date('Y-m-d H:i:s T') . "\n";
echo "Mode: read-only; no database or file changes\n\n";
foreach ($checks as $check) {
    $status = $check['ok'] ? 'PASS' : ($check['level'] === 'WARNING' ? 'WARN' : 'FAIL');
    if (!$check['ok'] && $check['level'] === 'WARNING') $warnings++;
    elseif (!$check['ok']) $errors++;
    echo sprintf("[%s] %s — %s\n", $status, $check['name'], $check['detail']);
}
echo "\nSummary: " . ($errors ? $errors . ' error(s)' : '0 errors') . ', ' . $warnings . " warning(s)\n";
echo $errors ? "RESULT: NOT READY — resolve FAIL items before deployment.\n" : "RESULT: STATIC/CONNECTION CHECK PASSED — still run browser and transaction tests.\n";
exit($errors ? 1 : 0);
