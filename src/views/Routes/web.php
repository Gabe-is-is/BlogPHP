<?php

namespace src\Views\Routes;

use src\Helpers\RouteHelper;
use src\Http\Controllers\Auth\AboutController;
use src\Http\Controllers\Auth\AuthorController;
use src\Http\Controllers\Auth\DashboardController;
use src\Http\Controllers\Auth\HomeController;
use src\Http\Controllers\Auth\LoginController;
use src\Http\Controllers\Auth\PostController;
use src\Http\Controllers\Auth\RegisterController;
use src\Resolvers\Route;

function web()
{
    $method = $_SERVER['REQUEST_METHOD'];
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    $helper = new RouteHelper();

    // $dashboardController = new DashboardController();
    // $registerController = new RegisterController();
    // $loginController = new LoginController();
    // $homeController = new HomeController();
    // $aboutController = new AboutController();

    // $routes = [
    // 'GET' => [
    //     '/' => $homeController->index(),
    //     '/about' => $aboutController->index(),
    //     '/login' => $loginController->index(),
    //     '/register' => $registerController->index(),
    //     '/dashboard' => $dashboardController->index(),
    //     '/500' => $helper->resolveRoute('errors.500')
    // ],
    // 'POST' => [
    //     '/dashboard' => $helper->resolveRoute('Admin.dashboard'),
    //     '/register' => $helper->resolveRoute('Admin.register'),
    //     '/login' => $helper->resolveRoute('Admin.login'),
    // ],
    // ];

    Route::get('/', [HomeController::class, 'index']);
    Route::get('/about', [AboutController::class, 'index']);
    Route::get('/post', [PostController::class, 'index']);
    Route::get('/author', [AuthorController::class, 'index']);
    Route::get('/login', [LoginController::class, 'index']);
    Route::get('/register', [RegisterController::class, 'index']);
    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::post('/dashboard', [DashboardController::class, 'admin']);
    Route::post('/register', [RegisterController::class, 'admin']);
    Route::post('/login', [LoginController::class, 'admin']);

    $routes = Route::allRoutes();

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
