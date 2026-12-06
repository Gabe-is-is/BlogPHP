<?php

use src\Domain\Dtos\User\UserCreateDto;
use src\Domain\Validate\User\UserCreateValidate;
use src\Models\User;

$user = new User();

$validator = new UserCreateValidate();

$validator->validate();

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$passwordConfirmation = $_POST['password_confirmation'];
$terms = $_POST['terms'];

$createUserDto = new UserCreateDto(
    $name,
    $email,
    $password,
    $passwordConfirmation,
    $terms
);

$user->create($createUserDto);
