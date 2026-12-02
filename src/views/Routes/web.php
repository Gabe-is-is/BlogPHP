<?php 

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

$routes = [
    'GET' => [
        '/' => fn() => 'Página inicial',
    ],
];

if (!isset($routes[$method][$uri])) {
    http_response_code(404);
    echo '404 - Rota não encontrada';
    exit;
}

echo $routes[$method][$uri]();