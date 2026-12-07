<?php

namespace src\Domain\Validate;

use src\Domain\Exceptions\UnprocessableContentException;

use function count;

class Validate
{
    private array $post;

    public array $validated;

    public array $errors = [];

    public function __construct()
    {
        $this->post = $_POST;
    }

    private function addToArray(string $index, ?string $validated = null)
    {
        $this->validated[$index] = $validated;
    }

    public function getData(string $index)
    {
        $value = $this->post[$index] ?? null;
        $this->addToArray($index, $value);

        return $value;
    }

    public function setError(string $error)
    {
        $this->errors[] = $error;
    }

    public function sendErrorsIfExist()
    {
        if (count($this->errors) > 0) {
            throw new UnprocessableContentException($this->errors);
        }
    }
}
