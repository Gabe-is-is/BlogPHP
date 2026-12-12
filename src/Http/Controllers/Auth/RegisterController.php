<?php

namespace src\Http\Controllers\Auth;

use src\Helpers\RouteHelper;

class RegisterController
{
    public function index()
    {
        $helperRoute = new RouteHelper();
        return $helperRoute->resolveRoute('Visitor.register');
    }

    public function admin()
    {
        $helperRoute = new RouteHelper();
        return $helperRoute->resolveRoute('Admin.register');
    }
}
