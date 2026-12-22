<?php
declare(strict_types=1);

final class Validator
{
    public static function required(string $value, string $label, int $max = 255): string
    {
        $value = trim($value);
        if ($value === '' || strlen($value) > $max) {
            throw new InvalidArgumentException($label . ' wajib diisi dan maksimal ' . $max . ' karakter.');
        }
        return $value;
    }

    public static function optionalUrl(string $value, string $label = 'URL'): ?string
    {
        $value = trim($value);
        if ($value === '') return null;
        if (strlen($value) > 500 || !filter_var($value, FILTER_VALIDATE_URL) || !in_array(strtolower((string)parse_url($value, PHP_URL_SCHEME)), ['http','https'], true)) {
            throw new InvalidArgumentException($label . ' harus berupa URL http/https yang valid.');
        }
        return $value;
    }

    public static function email(string $value): string
    {
        $value = trim($value);
        if (strlen($value) > 190 || !filter_var($value, FILTER_VALIDATE_EMAIL)) throw new InvalidArgumentException('Alamat email tidak valid atau terlalu panjang.');
        return $value;
    }
}
