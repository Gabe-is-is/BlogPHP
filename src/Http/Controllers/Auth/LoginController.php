<?php

namespace src\Http\Controllers\Auth;

use src\Helpers\RouteHelper;

class LoginController
{
    public function index()
    {
        $helperRoute = new RouteHelper();
        return $helperRoute->resolveRoute('Visitor.login');
    }

    public function admin()
    {
        $helperRoute = new RouteHelper();
        return $helperRoute->resolveRoute('Admin.login');
    }
}
