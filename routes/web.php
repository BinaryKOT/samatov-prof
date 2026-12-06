<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\RecipeController;
use App\Http\Controllers\Admin\IngredientController;
use App\Http\Controllers\Admin\InstructionController;
use App\Http\Controllers\Admin\CategoryController;

Route::group(['prefix' => 'admin'], function () {
    Route::post('/recipes', [RecipeController::class, 'store']);
    Route::delete('/recipes/{id}', [RecipeController::class, 'delete']);
    Route::post('/recipes/{id}/restore', [RecipeController::class, 'restore']);
    Route::delete('/recipes/{id}/force', [RecipeController::class, 'forceDelete']);
    Route::get('/recipes', [RecipeController::class, 'index']);
    Route::get('/recipes/{id}', [RecipeController::class, 'show']);
    Route::put('/recipes/{recipe}', [RecipeController::class, 'update']);

    Route::post('/ingredients', [IngredientController::class, 'store']);
    Route::get('/ingredients', [IngredientController::class, 'index']);
    Route::put('/ingredients/{ingredient}', [IngredientController::class, 'update']);
    Route::delete('/ingredients/{ingredient}', [IngredientController::class, 'delete']);

    Route::post('/categories', [CategoryController::class, 'store']);
    Route::delete('/categories/{category}', [CategoryController::class, 'delete']);
    Route::put('/categories/{category}', [CategoryController::class, 'update']);
    Route::get('/categories', [CategoryController::class, 'index']);

    Route::post('/instructions', [InstructionController::class, 'store']);
    Route::get('/instructions', [InstructionController::class, 'index']);
    Route::put('/instructions/{instruction}', [InstructionController::class, 'update']);
    Route::delete('/instructions/{instruction}', [InstructionController::class, 'delete']);
});