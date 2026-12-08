<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/layout.php';

// Setiap query berdiri sendiri agar satu kegagalan tidak menjatuhkan beranda.
$rows = static function (string $sql) use ($pdo): array {
    try {
        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $error) {
        error_log('[PADAY HOME] ' . $error->getMessage());
        return [];
    }
};

try {
    $s = settings($pdo);
    track($pdo, '/');
} catch (Throwable $error) {
    error_log('[PADAY HOME] ' . $error->getMessage());
    $s = $s ?? [];
}

$pages = $rows('SELECT slug,title FROM pages ORDER BY sort,slug');
$wa = preg_replace('/\D/', '', (string) ($s['whatsapp'] ?? ''));
$wa = preg_replace('/^0/', '62', $wa);

require __DIR__ . '/inc/home_content.php';
$c = px_content($s);
require __DIR__ . '/inc/home_pixel.php';
