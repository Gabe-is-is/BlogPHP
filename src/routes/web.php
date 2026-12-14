<?php

use src\Http\Controllers\HomeController;
use src\Http\Controllers\AboutController;
use src\Http\Controllers\PostController;
use src\Http\Controllers\AuthorController;
use src\Http\Controllers\DashboardController;
use src\Resolvers\Route;

Route::get('/', [HomeController::class, 'index']);
Route::get('/about', [AboutController::class, 'index']);
Route::get('/post', [PostController::class, 'index']);
Route::get('/author', [AuthorController::class, 'index']);
Route::get('/dashboard', [DashboardController::class, 'index']);

Route::post('/dashboard', [DashboardController::class, 'admin']);
