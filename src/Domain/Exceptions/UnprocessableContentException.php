<?php

namespace src\Domain\Exceptions;

class UnprocessableContentException extends ExceptionBase
{
    public function __construct(string | array $message)
    {
        parent::__construct(json_encode($message), 422);

        $this->payload = [
            'Success' => false,
            'Error' => $message,
        ];
    }
}
