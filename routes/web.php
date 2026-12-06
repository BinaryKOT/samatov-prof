<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\RecipeController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\InstructionController;
use App\Http\Controllers\CategoryController;

Route::group(['prefix' => 'admin'], function () {
    Route::post('/recipes', [RecipeController::class, 'store']);
    Route::delete('/recipes/{id}', [RecipeController::class, 'delete']);
    Route::post('/recipes/{id}/restore', [RecipeController::class, 'restore']);
    Route::delete('/recipes/{id}/force', [RecipeController::class, 'forceDelete']);
    Route::post('/ingredients', [IngredientController::class, 'store']);
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::post('/instructions', [InstructionController::class, 'store']);
    Route::post('/instructions', [InstructionController::class, 'store']);
    Route::get('/recipes', [RecipeController::class, 'index']);
    Route::get('/recipes/{id}', [RecipeController::class, 'show']);
    Route::put('/recipes/{recipe}', [RecipeController::class, 'update']);
});