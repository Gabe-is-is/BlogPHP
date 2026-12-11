<?php

use src\Domain\Validate\User\UserLoginValidate;
use src\Models\User;


$validator = new UserLoginValidate();
$userLoginDto = $validator->toDto();

$user = new User();
$user->login($userLoginDto);
