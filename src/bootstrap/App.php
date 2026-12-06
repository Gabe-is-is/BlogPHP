<?php


namespace src\Bootstrap;

use src\Domain\Exceptions\ExceptionBase;
use function src\Views\Routes\web;

class App
{

    private function loadRoutes()
    {
        web();
    }

    public function execute()
    {
        try {
            $this->loadRoutes();
        } catch (ExceptionBase $e) {
            $e->response();
        }
    }
}
