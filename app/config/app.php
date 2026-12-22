<?php
declare(strict_types=1);

define('APP_NAME', 'PADAY.ID');
define('APP_BASE_URL', rtrim((string) (getenv('APP_BASE_URL') ?: ''), '/'));
define('APP_TIMEZONE', getenv('APP_TIMEZONE') ?: 'Asia/Jakarta');
date_default_timezone_set(APP_TIMEZONE);
