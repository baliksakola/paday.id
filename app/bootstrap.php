<?php
declare(strict_types=1);
$configFile = dirname(__DIR__) . '/config/config.php';
if (!is_file($configFile)) {
    http_response_code(500);
    exit('Konfigurasi belum tersedia. Salin config/config.example.php menjadi config/config.php.');
}
$config = require $configFile;
// File rahasia di hosting (tidak ikut Git) menimpa nilai di atas, mis. password database.
$localFile = dirname(__DIR__) . '/config/config.local.php';
if (is_file($localFile) && is_array($local = require $localFile)) {
    $config = array_replace_recursive($config, $local);
}
date_default_timezone_set($config['app']['timezone'] ?? 'Asia/Jakarta');
if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params(['httponly'=>true, 'secure'=>$secure, 'samesite'=>'Lax']);
    session_start();
}
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/world.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/auth.php';

require_once __DIR__ . '/analytics.php';
