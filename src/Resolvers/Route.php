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
}
