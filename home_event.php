<?php
require __DIR__.'/config.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, max-age=0');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['ok'=>false]);
  exit;
}

// Same-origin guard. No CORS is enabled; reject cross-site submissions when Origin/Referer is present.
$expectedHost = strtolower(preg_replace('/:\\d+$/', '', (string)($_SERVER['HTTP_HOST'] ?? parse_url(PADAY_BASE_URL, PHP_URL_HOST))));
$origin = (string)($_SERVER['HTTP_ORIGIN'] ?? '');
$referer = (string)($_SERVER['HTTP_REFERER'] ?? '');
$sourceHost = '';
if ($origin !== '') $sourceHost = strtolower((string)parse_url($origin, PHP_URL_HOST));
elseif ($referer !== '') $sourceHost = strtolower((string)parse_url($referer, PHP_URL_HOST));
if ($sourceHost !== '' && $expectedHost !== '' && !hash_equals($expectedHost, $sourceHost)) {
  http_response_code(403);
  echo json_encode(['ok'=>false]);
  exit;
}

$allowed = [
  'promo_impression','promo_click','product_impression','quick_view','product_detail_click',
  'wishlist_add','wishlist_remove','compare_add','compare_remove','share_click',
  'product_search','category_filter','hero_cta_click','catalog_click','whatsapp_click'
];
$event = trim((string)($_POST['event'] ?? ''));
if (!in_array($event, $allowed, true)) {
  http_response_code(400);
  echo json_encode(['ok'=>false]);
  exit;
}

// Lightweight per-session rate limit to prevent accidental event floods.
$now = time();
$window = $_SESSION['home_event_rate'] ?? ['start'=>$now,'count'=>0];
if (!is_array($window) || $now - (int)($window['start'] ?? 0) >= 60) $window = ['start'=>$now,'count'=>0];
$window['count'] = (int)($window['count'] ?? 0) + 1;
$_SESSION['home_event_rate'] = $window;
if ($window['count'] > 180) {
  http_response_code(429);
  echo json_encode(['ok'=>false]);
  exit;
}

$targetId = max(0, min(2147483647, (int)($_POST['target_id'] ?? 0)));
$label = trim(strip_tags((string)($_POST['target_label'] ?? '')));
$label = mb_substr(preg_replace('/[\\x00-\\x1F\\x7F]/u', '', $label), 0, 160);
$section = preg_replace('/[^a-z0-9_-]/i', '', (string)($_POST['section'] ?? ''));
$section = mb_substr($section, 0, 40);

try {
  $stmt = $pdo->prepare('INSERT INTO home_events(event_day,event_key,target_id,target_label,section_key,created_at) VALUES(?,?,?,?,?,?)');
  $stmt->execute([date('Y-m-d'), $event, $targetId, $label, $section, $now]);
  echo json_encode(['ok'=>true]);
} catch (Throwable $e) {
  error_log('PADAY homepage analytics: '.$e->getMessage());
  http_response_code(503);
  echo json_encode(['ok'=>false]);
}
