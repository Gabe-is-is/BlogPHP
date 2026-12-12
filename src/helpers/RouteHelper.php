<?php

namespace src\Helpers;

use src\Config\App;

class RouteHelper
{
    public static function route(string $path): string
    {
        return App::BASE_PATH . $path;
    }

    public function resolveRoute(string $path): callable
    {
        $normalized = str_replace('.', '/', trim($path, '.'));
        return fn() => require_once App::BASE_PATH . '/' . $normalized . '.php';
        // return '/' . $normalized . '.php';
    }
}
