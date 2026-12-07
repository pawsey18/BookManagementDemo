<?php declare(strict_types=1);

use App\Core\Router;

session_start();

$baseDir = dirname(__DIR__);

if (!function_exists('app_url')) {
    function app_url(string $path = '/'): string
    {
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        $base = ($scriptDir === '/' || $scriptDir === '.' || $scriptDir === '') ? '' : rtrim($scriptDir, '/');
        return $base . '/' . ltrim($path, '/');
    }
}

spl_autoload_register(static function (string $class) use ($baseDir): void {
    $prefixes = [
        'App\\' => $baseDir . '/src/',
        'Config\\' => $baseDir . '/config/',
    ];

    foreach ($prefixes as $prefix => $dir) {
        if (str_starts_with($class, $prefix)) {
            $relativeClass = substr($class, strlen($prefix));
            $file = $dir . str_replace('\\', '/', $relativeClass) . '.php';
            if (is_file($file)) {
                require $file;
            }
            return;
        }
    }
});

$router = new Router();
$registerRoutes = require $baseDir . '/config/routes.php';
$registerRoutes($router);

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
