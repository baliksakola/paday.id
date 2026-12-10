<?php
declare(strict_types=1);
/*
 * Salin file ini menjadi config.php, lalu sesuaikan kredensial hosting.
 * Jangan pernah mengunggah config.php ke repositori publik.
 */
return [
    'db' => [
        'host' => 'localhost',
        'name' => 'u657323524_paday',
        'user' => 'u657323524_paday',
        'pass' => 'B@l1k$4k0l4',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'base_url' => 'https://paday.id', // contoh: https://domainkamu.com ; kosongkan jika di root domain
        'timezone' => 'Asia/Jakarta',
    ],
];
