<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/app/bootstrap.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
if (!$id) { http_response_code(404); exit; }
$item = row('SELECT stored_name,mime_type FROM media_library WHERE id=? LIMIT 1',[$id]);
$allowed = ['image/jpeg','image/png','image/webp','image/gif'];
if (!$item || !in_array($item['mime_type'],$allowed,true) || basename($item['stored_name']) !== $item['stored_name']) {
    http_response_code(404); exit;
}
$root = realpath(dirname(__DIR__) . '/storage/uploads');
$file = $root ? realpath($root . DIRECTORY_SEPARATOR . $item['stored_name']) : false;
if (!$file || !$root || !str_starts_with($file, $root . DIRECTORY_SEPARATOR) || !is_file($file)) {
    http_response_code(404); exit;
}
header('Content-Type: '.$item['mime_type']);
header('X-Content-Type-Options: nosniff');
header('Cache-Control: public, max-age=86400');
header('Content-Length: '.filesize($file));
readfile($file);
