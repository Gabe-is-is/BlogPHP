<?php

namespace src\Http\Controllers\Auth;

use src\Helpers\RouteHelper;

class AuthorController
{
    public function index()
    {
        $helperRoute = new RouteHelper();
        return $helperRoute->resolveRoute('Visitor.author');
    }
}
