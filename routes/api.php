<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;

Route::post('/registration', [AuthController::class, 'register']);

Route::get('/profile', [ProfileController::class, 'profile']);