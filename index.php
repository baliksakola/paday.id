<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
require __DIR__ . '/inc/content.php';

try { $s = settings($pdo); } catch (Throwable $x) { error_log('[PADAY] ' . $x->getMessage()); $s = []; }
$c = px_content($s);
require __DIR__ . '/inc/home_pixel.php';
