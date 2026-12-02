<?php
declare(strict_types=1);

session_start();

$config = require dirname(__DIR__) . '/config/config.php';
date_default_timezone_set($config['app']['timezone']);

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (str_starts_with($class, $prefix)) {
        $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
        $file = dirname(__DIR__) . '/app/' . $relative . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
});

\App\Core\Database::init($config['database']);
\App\Core\View::setConfig($config['app']);

$router = new \App\Core\Router();
require dirname(__DIR__) . '/routes.php';

try {
    $router->dispatch($_SERVER['REQUEST_METHOD'], parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
} catch (Throwable $e) {
    http_response_code(500);
    if ($config['app']['debug'] ?? false) {
        echo '<pre>' . htmlspecialchars((string)$e) . '</pre>';
    } else {
        echo 'Váratlan hiba történt. Ellenőrizd a szerver naplóját.';
    }
}
