<?php
declare(strict_types=1);
/** Privacy-conscious first-party analytics. No raw IP, user-agent or full referrer URL is stored. */
function track_page_view(string $path): void {
    if (PHP_SAPI === 'cli' || !empty($_SESSION['admin_id'])) return;
    try {
        $ua = strtolower((string)($_SERVER['HTTP_USER_AGENT'] ?? ''));
        if (preg_match('/bot|crawl|spider|slurp|preview|facebookexternalhit|whatsapp/i', $ua)) return;
        if (empty($_SESSION['_analytics_token'])) $_SESSION['_analytics_token'] = bin2hex(random_bytes(24));
        $visitorKey = hash('sha256', (string)$_SESSION['_analytics_token']);
        $path = '/' . ltrim(parse_url($path, PHP_URL_PATH) ?: '/', '/');
        $path = mb_substr($path, 0, 255);
        $refHost = null;
        $ref = (string)($_SERVER['HTTP_REFERER'] ?? '');
        if ($ref !== '') {
            $host = parse_url($ref, PHP_URL_HOST);
            if (is_string($host) && $host !== '') $refHost = mb_substr(strtolower($host), 0, 190);
        }
        db()->prepare('INSERT INTO page_views(page_path,referrer_host,visitor_key,visit_date) VALUES(?,?,?,CURRENT_DATE())')
            ->execute([$path, $refHost, $visitorKey]);
    } catch (Throwable $e) { /* Analytics must never interrupt the public site. */ }
}
