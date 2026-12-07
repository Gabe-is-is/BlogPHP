<?php

use src\Domain\Dtos\User\UserLoginDto;
use src\Domain\Validate\User\UserLoginValidate;
use src\Models\User;

$user = new User();

$validator = new UserLoginValidate();

$validator->validate();

$email = $_POST['email'];
$password = $_POST['password'];
$remember = $_POST['remember'] ?? false;

// die(json_encode($_POST));

$loginUserDto = new UserLoginDto(
    $email,
    $password,
    $remember
);

$user->login($loginUserDto);
