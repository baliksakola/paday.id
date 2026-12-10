<?php
declare(strict_types=1);
/*
 * Salin file ini menjadi config.php, lalu sesuaikan kredensial hosting.
 * Jangan pernah mengunggah config.php ke repositori publik.
 */
return [
    'db' => [
        'host' => 'localhost',
        'name' => 'nama_database',
        'user' => 'username_database',
        'pass' => 'password_database',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'base_url' => '', // contoh: https://domainkamu.com ; kosongkan jika di root domain
        'timezone' => 'Asia/Jakarta',
    ],
];
