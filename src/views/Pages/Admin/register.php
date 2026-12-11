<?php

use src\Domain\Validate\User\UserCreateValidate;
use src\Models\User;


$validator = new UserCreateValidate();
$userCreateDto = $validator->toDto();

$user = new User();
$user->create($userCreateDto);
