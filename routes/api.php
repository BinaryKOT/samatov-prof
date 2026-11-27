<?php

use App\Http\Controllers\Auth\RegisterUserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\InstructionController;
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
Route::post('/recipes', [RecipeController::class, 'store']);
Route::post('/favorites', [FavoriteController::class, 'store']);
Route::post('/ingredients', [IngredientController::class, 'store']);
Route::post('/categories', [CategoryController::class, 'store']);
Route::post('/instructions', [InstructionController::class, 'store']);