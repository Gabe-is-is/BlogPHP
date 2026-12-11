<?php

namespace src\Domain\Validate\User;

use src\Domain\Dtos\User\UserCreateDto;
use src\Domain\Validate\Validate;

class UserCreateValidate extends Validate
{

    /**
     * Summary of validate
     * @return array
     */
    public function validate(): array
    {
        $this->validateName($this->getData('name'));
        $this->validateEmail($this->getData('email'));
        $this->validatePassword($this->getData('password'), $this->getData('password_confirmation'));
        $this->validateTerms($this->getData('terms'));

        $this->sendErrorsIfExist();

        return $this->validated;
    }

    private function validateName(string $name): void
    {
        if (empty(trim($name))) {
            $this->setError('O campo do nome é obrigatório.');
        }

        if (mb_strlen($name) < 6 || mb_strlen($name) > 40) {
            $this->setError('O nome deve ter entre 6 e 40 caracteres.');
        }
    }
    private function validateEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->setError('Email inválido.');
        }
    }
    private function validatePassword(string $password, string $passwordConfirmation): void
    {
        if (empty($password) || empty($passwordConfirmation)) {
            $this->setError('Preencha os campos de senha.');
        }

        if ($password !== $passwordConfirmation) {
            $this->setError('As senhas não coincidem.');
        }

        if (mb_strlen($password) < 8 || mb_strlen($password) > 16) {
            $this->setError('A senha deve ter entre 8 e 16 caracteres.');
        }

        if (!preg_match('/[A-Z]/', $password)) {
            $this->setError('A senha deve ter no mínimo uma letra maiúscula.');
        }

        if (!preg_match('/[a-z]/', $password)) {
            $this->setError('A senha deve ter no mínimo uma letra minúscula.');
        }

        if (!preg_match('/\d/', $password)) {
            $this->setError('A senha deve ter no mínimo um número.');
        }
    }
    private function validateTerms(bool $terms)
    {
        return $terms;
    }

    public function toDto(): UserCreateDto
    {
        $validatedData = $this->validate();

        return new UserCreateDto(
            terms: $validatedData['terms'],
            passwordConfirmation: $validatedData['password_confirmation'],
            email: $validatedData['email'],
            password: $validatedData['password'],
            name: $validatedData['name']
        );
    }
}
