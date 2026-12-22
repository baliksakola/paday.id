<?php
/**
 * PADAY.ID static performance inventory — CLI-only, read-only.
 * Run from project root: php tools/performance-audit.php
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit("Not found\n");
}
$root = dirname(__DIR__);
$groups = [
    'CSS' => ['assets/css', ['css']],
    'JavaScript' => ['assets/js', ['js']],
    'Fonts' => ['assets/fonts', ['woff', 'woff2', 'ttf', 'otf']],
    'Images in uploads' => ['uploads', ['jpg', 'jpeg', 'png', 'webp', 'avif', 'gif', 'svg']],
];
$format = static function (int $bytes): string {
    if ($bytes >= 1048576) return number_format($bytes / 1048576, 2) . ' MB';
    return number_format($bytes / 1024, 1) . ' KB';
};
echo "PADAY.ID — STATIC PERFORMANCE INVENTORY\n";
echo "Mode: read-only; no database or file changes\n\n";
$total = 0;
foreach ($groups as $label => [$directory, $extensions]) {
    $base = $root . '/' . $directory;
    $files = [];
    if (is_dir($base)) {
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($base, FilesystemIterator::SKIP_DOTS));
        foreach ($it as $file) {
            if (!$file->isFile()) continue;
            $ext = strtolower($file->getExtension());
            if (!in_array($ext, $extensions, true)) continue;
            $files[] = [$file->getSize(), substr($file->getPathname(), strlen($root) + 1)];
        }
    }
    usort($files, static fn($a, $b) => $b[0] <=> $a[0]);
    $subtotal = array_sum(array_column($files, 0));
    $total += $subtotal;
    echo $label . ': ' . count($files) . ' file(s), ' . $format($subtotal) . "\n";
    foreach (array_slice($files, 0, 8) as [$size, $path]) {
        echo '  - ' . $format($size) . '  ' . $path . "\n";
    }
    if (count($files) > 8) echo '  - ... ' . (count($files) - 8) . " file(s) omitted\n";
}
echo "\nTotal inventoried asset size: " . $format($total) . "\n";
echo "Guidance:\n";
echo "- Keep image dimensions close to their rendered size; use WebP/AVIF where supported.\n";
echo "- Preserve lazy loading for below-the-fold images; prioritize only the actual LCP/hero image.\n";
echo "- Keep CSS/JS cache-busting query versions in sync with filemtime-based URLs.\n";
echo "- Confirm Brotli/gzip and Cache-Control headers using browser DevTools on the live host.\n";
echo "- This inventory does not measure real Core Web Vitals, network transfer, or browser rendering.\n";
