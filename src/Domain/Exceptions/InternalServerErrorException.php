<?php

namespace src\Domain\Exceptions;

class InternalServerErrorException extends ExceptionBase
{
    public function __construct(string | array $message)
    {
        parent::__construct(json_encode($message), 500);

        $this->payload = [
            'Success' => false,
            'Error' => $message,
        ];
    }
}
