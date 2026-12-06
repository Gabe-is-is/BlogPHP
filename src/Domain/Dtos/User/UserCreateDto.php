<?php

namespace src\Domain\Dtos\User;

readonly class UserCreateDto
{

    public function __construct(
        private string $name,
        private string $email,
        private string $password,
        private string $passwordConfirmation,
        private string $terms
    ) {}

    public function getName(): string
    {
        return $this->name;
    }
    public function getEmail(): string
    {
        return $this->email;
    }
    public function getPassword(): string
    {
        return $this->password;
    }
    public function getPasswordConfirmation(): string
    {
        return $this->passwordConfirmation;
    }
    public function getTerms(): string
    {
        return $this->terms;
    }
}
