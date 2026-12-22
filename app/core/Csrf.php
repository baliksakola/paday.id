<?php
declare(strict_types=1);

final class Csrf
{
    public static function field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
    }

    public static function verifyRequest(): void
    {
        if (!csrf_valid($_POST['_csrf'] ?? null)) {
            http_response_code(419);
            exit('Sesi formulir berakhir. Silakan kembali dan muat ulang halaman.');
        }
    }
}
