<?php
require_once dirname(__DIR__, 2) . '/app/bootstrap.php';
require_once dirname(__DIR__, 2) . '/app/core/Auth.php';
Auth::logout();
header('Location: login.php');
exit;
