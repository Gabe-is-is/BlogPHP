<?php

namespace src\Http\Controllers;

use src\Helpers\RouteHelper;

class AuthorController
{
    public function index()
    {
        $helperRoute = new RouteHelper();
        return $helperRoute->resolveRoute('Visitor.author');
    }
}
