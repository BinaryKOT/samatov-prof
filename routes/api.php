<?php

use App\Http\Controllers\Auth\RegisterUserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [RegisterUserController::class, 'store']);
Route::post('/auth', [AuthController::class, 'store']);

Route::post('/recipes', [AuthController::class, 'index']);