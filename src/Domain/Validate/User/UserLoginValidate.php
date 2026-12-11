<?php

namespace src\Domain\Validate\User;

use src\Domain\Dtos\User\UserLoginDto;
use src\Domain\Validate\Validate;

class UserLoginValidate extends Validate
{
    /**
     * @return array
     */
    public function validate(): array
    {
        $this->validateEmail($this->getData('email'));
        $this->validatePassword($this->getData('password'));

        $this->sendErrorsIfExist();

        return $this->validated;
    }

    private function validateEmail(?string $email): void
    {
        if (empty(trim((string) $email)) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->setError('Email inválido.');
        }
    }

    private function validatePassword(?string $password): void
    {
        if (empty((string) $password)) {
            $this->setError('O campo de senha é obrigatório.');
        }
    }

        public function toDto(): UserLoginDto
    {
        $validatedData = $this->validate();

        return new UserLoginDto(
            email: $validatedData['email'],
            password: $validatedData['password'],
        );
    }
}
