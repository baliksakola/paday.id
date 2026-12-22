<?php
declare(strict_types=1);

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'httponly' => true,
        'secure' => $secure,
        'samesite' => 'Lax',
        'path' => '/',
    ]);
    session_start();
}

function db(): ?PDO { return database_connection(); }
function e(mixed $value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function site_setting(string $key, string $fallback = ''): string {
    static $settings = null;
    if ($settings === null) {
        $settings = [];
        $pdo = db();
        if ($pdo) {
            try {
                foreach ($pdo->query('SELECT setting_key, setting_value FROM site_settings')->fetchAll() as $row) {
                    $settings[$row['setting_key']] = (string) $row['setting_value'];
                }
            } catch (Throwable $error) { error_log('[PADAY.ID] Settings read failed: ' . $error->getMessage()); }
        }
    }
    return (string) ($settings[$key] ?? $fallback);
}
function rows(string $sql, array $params = []): array {
    $pdo = db();
    if (!$pdo) return [];
    try {
        $statement = $pdo->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    } catch (Throwable $error) {
        error_log('[PADAY.ID] Query failed: ' . $error->getMessage());
        return [];
    }
}
function row(string $sql, array $params = []): ?array {
    $result = rows($sql, $params);
    return $result[0] ?? null;
}
function page_url(string $path = ''): string {
    return APP_BASE_URL . '/' . ltrim($path, '/');
}
function csrf_token(): string {
    if (empty($_SESSION['_csrf'])) $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    return (string) $_SESSION['_csrf'];
}
function csrf_valid(?string $token): bool {
    return is_string($token) && isset($_SESSION['_csrf']) && hash_equals((string) $_SESSION['_csrf'], $token);
}
function site_header(string $title, string $active = ''): void {
    $fullTitle = e($title . ' — PADAY.ID');
    $description = e(site_setting('site_description', 'Profil, karya, catatan matematika, dan portal digital.'));
    $items = ['index.php'=>'Beranda','profile.php'=>'Profil & CV','portfolio.php'=>'Portofolio','blog.php'=>'Blog & Materi','portal.php'=>'Portal','contact.php'=>'Kontak'];
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="description" content="'.$description.'"><meta name="theme-color" content="#eef0f6"><title>'.$fullTitle.'</title><link rel="stylesheet" href="assets/css/workshop.css"><link rel="stylesheet" href="assets/css/pages.css"><link rel="stylesheet" href="assets/css/kotak.css"></head><body><div class="site-shell">';
    echo '<header class="page-topbar"><a class="brand" href="index.php"><span class="brand-mark">P<span>.</span></span><span class="brand-copy"><strong>PADAY.ID</strong><small>PERSONAL WORKSHOP</small></span></a><nav aria-label="Navigasi utama">';
    foreach ($items as $href=>$label) {
        $isActive = $active === $href ? ' aria-current="page"' : '';
        echo '<a href="'.e(page_url($href)).'"'.$isActive.'>'.e($label).'</a>';
    }
    echo '</nav></header><main class="page-main"><div class="page-kicker">PADAY.ID <span>/</span> '.e(strtoupper($title)).'</div>';
}
function site_footer(): void {
    echo '</main><footer class="footer page-footer"><a class="footer-brand" href="index.php">PADAY<span>.</span>ID</a><p>Dirakit dengan rasa ingin tahu oleh Dani Yayang Abdullah.</p><span class="footer-code">THINK / MAKE / RIDE — © '.date('Y').'</span></footer></div></body></html>';
}
