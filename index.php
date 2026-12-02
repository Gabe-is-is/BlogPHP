<?php
// header("Location: /src/views/Pages/Visitor/home.php");
// exit;

require_once __DIR__ . '/vendor/autoload.php';

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

require_once __DIR__ . '\src\config\Routes.php';

require_once __DIR__ . '\src\helpers\AssetsHelper.php';

$routes = [
    'GET' => [
        // '/' => fn() => require_once __DIR__ . '\src\views\Pages\Visitor\home.php',
        '/' => fn() => require_once BASE_PATH . '\Visitor\home.php',
    ],
];

if (!isset($routes[$method][$uri])) {
    http_response_code(404);
    echo '404 - Rota não encontrada';
    exit;
}

echo $routes[$method][$uri]();