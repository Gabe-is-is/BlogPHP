<?php

namespace src\Http\Controllers\Auth;

use src\Helpers\RouteHelper;

class HomeController
{
    public function index()
    {
        $helperRoute = new RouteHelper();
        return $helperRoute->resolveRoute('Visitor.home');
    }
}
