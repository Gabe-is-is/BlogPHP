<?php

namespace src\Views\Routes;

use src\Helpers\RouteHelper;

function web()
{
    $method = $_SERVER['REQUEST_METHOD'];
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    $helper = new RouteHelper();
    $home = $helper->resolveRoute('Visitor.home');
    $dashboard = $helper->resolveRoute('Admin.dashboard');
    $routes = [
        'GET' => [
            '/' => $home,
            '/home' => $home,
            '/about' => $helper->resolveRoute('Visitor.blog'),
            '/login' => $helper->resolveRoute('Visitor.login'),
            '/register' => $helper->resolveRoute('Visitor.register'),
            '/dashboard' => $dashboard,
        ],
        'POST' => [
            '/dashboard' => $dashboard,
            '/register' => $helper->resolveRoute('Admin.register'),
            '/login' => $helper->resolveRoute('Admin.login'),
        ],
    ];

    if (!isset($routes[$method][$uri])) {
        http_response_code(404);
        echo '404 - Rota não encontrada';
        exit;
    }

    $routes[$method][$uri]();
}
