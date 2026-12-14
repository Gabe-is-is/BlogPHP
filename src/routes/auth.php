<?php

use src\Http\Controllers\Auth\RegisterController;
use src\Http\Controllers\Auth\LoginController;
use src\Resolvers\Route;


Route::get('/login', [LoginController::class, 'index']);
Route::get('/register', [RegisterController::class, 'index']);

Route::post('/register', [RegisterController::class, 'admin']);
Route::post('/login', [LoginController::class, 'admin']);