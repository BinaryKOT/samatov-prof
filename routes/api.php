<?php

use App\Http\Controllers\Auth\RegisterUserController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\RecipeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [RegisterUserController::class, 'store']);
Route::post('/auth', [AuthController::class, 'store']);
Route::get('/recipes', [RecipeController::class, 'index']);
Route::get('/recipes/{id}', [RecipeController::class, 'show']);
Route::post('/favorites', [FavoriteController::class, 'store']);
Route::get('/favorites', [FavoriteController::class, 'index']);
Route::delete('/favorites/{id}', [FavoriteController::class, 'delete']);
