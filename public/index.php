<?php

use Framework\Core\App;
use Framework\Core\BaseController;

ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');

if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
    ini_set('session.cookie_secure', '1');
}

require __DIR__ . '/../Framework/ClassLoader.php';

foreach (['c', 'a'] as $key) {
    if (isset($_GET[$key]) && !is_string($_GET[$key])) {
        http_response_code(400);
        exit;
    }
}

$action = $_GET['a'] ?? 'index';

if (strcasecmp($action, 'index') !== 0 && method_exists(BaseController::class, $action)) {
    http_response_code(404);
    exit;
}

try {
    $app = new App();
    $app->run();
} catch (Exception $e) {
    http_response_code(500);
    error_log($e->getMessage());
    echo 'Aplikáciu sa nepodarilo spustiť.';
}