<?php


ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    ini_set('session.cookie_secure', '1');
}
require __DIR__ . "/../Framework/ClassLoader.php";

use Framework\Core\App;

try {
    $app = new App();
    $app->run();
} catch (Exception $e) {
    http_response_code(500);
    error_log($e->getMessage());
    echo 'Aplikáciu sa nepodarilo spustiť.';
}
