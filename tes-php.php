<?php
require __DIR__ . '/config.php';

echo "PHP berjalan.<br>";
echo "Versi PHP: " . PHP_VERSION . "<br>";
echo "Koneksi database: " . ($pdo instanceof PDO ? "Berhasil" : "Gagal");
