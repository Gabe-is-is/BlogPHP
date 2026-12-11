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
            '/500' => $helper->resolveRoute('errors.500')
        ],
        'POST' => [
            '/dashboard' => $dashboard,
            '/register' => $helper->resolveRoute('Admin.register'),
            '/login' => $helper->resolveRoute('Admin.login'),
        ],
    ];

    if (!isset($routes[$method][$uri])) {
        http_response_code(404);
        $errorCode = 404;
        $errorTitle = 'Página não encontrada';
        $errorMessage = 'A página que você está procurando pode ter sido removida, renomeada ou está temporariamente indisponível.';
        require_once __DIR__ . '/../Pages/errors/error.php';
        exit;
    }

    $routes[$method][$uri]();
}
