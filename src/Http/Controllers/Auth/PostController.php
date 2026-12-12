<?php

namespace src\Http\Controllers\Auth;

use src\Helpers\RouteHelper;

class PostController
{
    public function index()
    {
        $helperRoute = new RouteHelper();
        return $helperRoute->resolveRoute('Visitor.post');
    }
}
