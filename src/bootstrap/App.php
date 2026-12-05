<?php


namespace src\Bootstrap;

use function src\Views\Routes\web;

class App
{

    private function loadRoutes()
    {
        web();
    }

    public function execute()
    {
        $this->loadRoutes();
    }
}
