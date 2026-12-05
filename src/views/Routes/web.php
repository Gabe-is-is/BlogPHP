<?php

namespace src\Views\Routes;

use src\Helpers\RouteHelper;

function web()
{
    $method = $_SERVER['REQUEST_METHOD'];
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    $helper = new RouteHelper();
    $routes = [
        'GET' => [
            '/' => $helper->resolveRoute('Visitor.home'),
            '/home' => $helper->resolveRoute('Visitor.home'),
            '/about' => $helper->resolveRoute('Visitor.blog')
        ],
    ];

    if (!isset($routes[$method][$uri])) {
        http_response_code(404);
        echo '404 - Rota não encontrada';
        exit;
    }

    $routes[$method][$uri]();
}
