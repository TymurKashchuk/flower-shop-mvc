<?php
declare(strict_types=1);

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || ((int)($_SERVER['SERVER_PORT'] ?? 0) === 443);

ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

require_once dirname(__DIR__) . '/config/config.php';

spl_autoload_register(function (string $class): void {
    $file = ROOT_PATH . '/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

set_exception_handler(function (Throwable $e): void {
    if (ob_get_level() > 0) {
        ob_end_clean();
    }
    error_log(
        '[Error] ' . $e->getMessage() .
        ' in ' . $e->getFile() .
        ' on line ' . $e->getLine() . PHP_EOL,
        3,
        LOG_PATH . '/error.log'
    );
    \core\Response::serverError();
    $request = new \core\Request();
    $controller = new \app\Controllers\ErrorController($request);
    $controller->serverError();
    exit;
});

\core\Middleware::syncUserStatus();
$request = new \core\Request();
$router = new \core\Router($request);
require ROOT_PATH . '/config/routes.php';

$noCache = $request->method !== 'GET'
    || str_starts_with($request->uri, 'cart')
    || str_starts_with($request->uri, 'checkout')
    || str_starts_with($request->uri, 'login')
    || str_starts_with($request->uri, 'register')
    || str_starts_with($request->uri, 'logout')
    || str_starts_with($request->uri, 'admin')
    || str_starts_with($request->uri, 'profile')
    || !empty($_SESSION['user'])
    || !empty($_SESSION['success'])
    || !empty($_SESSION['error']);


if ($noCache) {
    $router->run();
} else {
    $allowedCacheParams = ['page', 'category', 'price_min', 'price_max', 'month'];
    $filteredQuery = array_intersect_key($_GET, array_flip($allowedCacheParams));
    ksort($filteredQuery);
    $cacheKey = $request->method . ':' . $request->uri . ':' . http_build_query($filteredQuery);
    \core\Buffer::start($cacheKey);
    $router->run();
    \core\Buffer::end();
}