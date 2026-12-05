<?php

namespace src\Helpers;

class RouteHelper
{
    public static function route(string $path): string
    {
        return BASE_PATH . $path;
    }

    public function resolveRoute(string $path): callable
    {
        $normalized = str_replace('.', '/', trim($path, '.'));
        return fn() => require_once BASE_PATH . '/' . $normalized . '.php';
        // return '/' . $normalized . '.php';
    }
}
