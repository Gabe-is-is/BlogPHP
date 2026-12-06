<?php

namespace src\Domain\Exceptions;

abstract class ExceptionBase extends \Exception
{
    protected array $payload = [];

    public function response(): void
    {
        http_response_code($this->getCode() ?: 500);
        header('Content-Type: application/json; charset=utf-8');

        echo json_encode($this->payload, JSON_UNESCAPED_UNICODE);

        exit;
    }

    public function __invoke(): void
    {
        $this->response();
    }
}
