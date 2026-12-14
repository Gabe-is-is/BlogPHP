<?php

namespace src\Http\Controllers;

use src\Helpers\RouteHelper;

class HomeController
{
    public function index()
    {
        $helperRoute = new RouteHelper();
        return $helperRoute->resolveRoute('Visitor.home');
    }
}
