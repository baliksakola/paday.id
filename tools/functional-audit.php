<?php
/**
 * PADAY.ID route and asset smoke audit — CLI only, read-only.
 * Run from project root: php tools/functional-audit.php
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit("Not found\n");
}

$root = dirname(__DIR__);
$checks = [];
$add = static function (string $name, bool $ok, string $detail = '') use (&$checks): void {
    $checks[] = [$name, $ok, $detail];
};

$criticalRoutes = [
    'index.php', 'katalog.php', 'kategori.php', 'produk.php',
    'pesan.php', 'bayar.php', 'midtrans.php', 'status.php',
    'nota.php', 'unduh.php', 'layanan.php', 'portfolio.php',
    'blog.php', 'tulisan.php', 'faq.php', 'testimoni.php',
    'halaman.php', 'admin.php', 'adm/pages.php', 'adm/lib.php',
    'config.php', 'layout.php', 'inc/helpers.php',
    'tools/health-check.php',
];
foreach ($criticalRoutes as $route) {
    $exists = is_file($root . '/' . $route);
    $add('Route/source ' . $route, $exists, $exists ? 'File exists' : 'Missing critical file');
}

$entryFiles = ['layout.php', 'admin.php', 'index.php', 'produk.php', 'katalog.php'];
$assetRefs = [];
foreach ($entryFiles as $file) {
    $path = $root . '/' . $file;
    if (!is_file($path)) continue;
    $source = (string)file_get_contents($path);
    if (preg_match_all('~(?:href|src)=["\']([^"\']+\.(?:css|js)(?:\?[^"\']*)?)["\']~i', $source, $matches)) {
        foreach ($matches[1] as $ref) {
            $ref = html_entity_decode($ref, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if (preg_match('~^(?:https?:)?//|^(?:data:|#)~i', $ref)) continue;
            $ref = preg_replace('/[?#].*$/', '', $ref);
            $ref = ltrim($ref, '/');
            if ($ref !== '') $assetRefs[$ref] = true;
        }
    }
}
foreach (array_keys($assetRefs) as $asset) {
    $exists = is_file($root . '/' . $asset);
    $add('Referenced asset ' . $asset, $exists, $exists ? 'File exists' : 'Referenced file not found');
}

$securityFiles = [
    '.htaccess' => 'Rewrite/security configuration',
    'uploads/.htaccess' => 'Upload execution restriction',
    'files/.htaccess' => 'Private files restriction',
    'inc/.htaccess' => 'Include directory restriction',
    'adm/.htaccess' => 'Admin support directory restriction',
];
foreach ($securityFiles as $file => $label) {
    $exists = is_file($root . '/' . $file);
    $add($label, $exists, $exists ? 'Protection/configuration file exists; server behavior still needs HTTP verification' : 'File missing');
}

$checks[] = ['POST CSRF static marker', false, 'Manual review required: verify every state-changing POST form includes a session-bound CSRF token.'];
$checks[] = ['Payment provider callback', false, 'External integration test required: use provider sandbox and verify signature validation.'];
$checks[] = ['Browser/mobile journeys', false, 'Manual browser test required on staging; this CLI tool cannot execute browser interactions.'];

$fail = 0;
$manual = 0;
echo "PADAY.ID — FUNCTIONAL ROUTE & ASSET SMOKE AUDIT\n";
echo "Mode: read-only static file inspection\n\n";
foreach ($checks as [$name, $ok, $detail]) {
    if ($ok === false && ($name === 'POST CSRF static marker' || $name === 'Payment provider callback' || $name === 'Browser/mobile journeys')) {
        $status = 'MANUAL';
        $manual++;
    } else {
        $status = $ok ? 'PASS' : 'FAIL';
        if (!$ok) $fail++;
    }
    echo sprintf("[%s] %s%s\n", $status, $name, $detail !== '' ? ' — ' . $detail : '');
}
echo "\nSummary: {$fail} failed static check(s), {$manual} manual test group(s) remain.\n";
echo $fail ? "RESULT: FIX MISSING FILES BEFORE RELEASE.\n" : "RESULT: STATIC ROUTE/ASSET CHECK PASSED; MANUAL FUNCTIONAL TESTING IS STILL REQUIRED.\n";
exit($fail ? 1 : 0);
