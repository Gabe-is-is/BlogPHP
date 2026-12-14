<?php

namespace src\Resolvers;

use function array_merge;

class Route
{

    private static $routes = [];

    private static $get = [];

    private static $post = [];

    /**
     * @param string $route
     * @param array<int, string> $caller
     * @return void
     */
    public static function get(string $route, array $caller): void
    {
        $class = $caller[0];
        $method = $caller[1];

        $instance = new $class();

        self::$get = array_merge(self::$get, [
            $route => $instance->$method(),
        ]);
    }


    /**
     * @param string $route
     * @param array<int, string> $caller
     * @return void
     */
    public static function post(string $route, array $caller): void
    {
        $class = $caller[0];
        $method = $caller[1];

        $instance = new $class();

        self::$post = array_merge(self::$post, [
            $route => $instance->$method(),
        ]);
    }

    public static function getRoutes(): array
    {
        return array_merge(self::$routes, ['GET' => self::$get]);
    }

    public static function postRoutes(): array
    {
        return array_merge(self::$routes, ['POST' => self::$post]);
    }

    public static function allRoutes(): array
    {
        return array_merge(self::$routes, [
            'GET' => self::$get,
            'POST' => self::$post,
        ]);
    }

    public static function resolveAllRoutes(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

        $routes = self::allRoutes();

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
}
