<?php

namespace src\App;

use src\Config\App;
use src\Domain\Exceptions\ExceptionBase;
use src\Domain\Exceptions\InternalServerErrorException;
use src\Resolvers\Route;

class Application
{
    private function routeFileExists(string $path): bool
    {
        return file_exists($path);
    }

    private function withRouting(string|array $routes): self
    {
        if (empty($routes)) {
            throw new InternalServerErrorException(
                'Nenhuma rota informada'
            );
        }

        foreach ((array) $routes as $route) {
            if (!is_string($route) || trim($route) === '') {
                throw new InternalServerErrorException(
                    'Nome de arquivo de rota inválido'
                );
            }

            $route = trim($route);

            $path = App::ROOT_PATH . "routes/$route.php";

            if ($this->routeFileExists($path)) {
                require_once $path;
            } else {
                throw new InternalServerErrorException(
                    "Não foi possível encontrar o arquivo $route"
                );
            }
        }

        return $this;
    }

    private function create()
    {
        Route::resolveAllRoutes();
    }

    public function execute(): void
    {
        try {
            $this->withRouting(['web', 'auth'])->create();
        } catch (ExceptionBase $e) {
            die(json_encode($e->getMessage()));
        }
    }
}
