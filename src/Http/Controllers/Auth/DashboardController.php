<?php

namespace src\Http\Controllers\Auth;

use src\Helpers\RouteHelper;

class DashboardController
{
    public function index()
    {
        $helperRoute = new RouteHelper();
        return $helperRoute->resolveRoute('Admin.dashboard');
    }

    public function admin()
    {
        $helperRoute = new RouteHelper();
        return $helperRoute->resolveRoute('Admin.dashboard');
    }
}
