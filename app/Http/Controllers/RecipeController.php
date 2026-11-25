<?php

namespace App\Http\Controllers;

use App\Enums\RecipeDifficult;
use App\Models\Ingredient;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Recipe;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class RecipeController extends Controller
{
    public function store(Request $request)
    {
        $attributes = $request->validate([
            'title' => ['required', 'string', 'max:20'],
            'description' => ['required', 'string', 'min:50', 'max:250'],
            'duration' => ['required', 'integer:strict'],
            'difficulty' => ['required', Rule::enum(RecipeDifficult::class)],
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['gt:100'],

            'images' => ['required', 'array', 'min:2'],
            'images.*' => [
                File::types(['jpg', 'jpeg', 'png', 'webp'])
                ->max('2mb')
                ->dimensions(
                    Rule::dimensions()
                    ->minHeight(500)
                    ->minWidth(500)
                )
            ],

            'ingredients' => ['reqired', 'array', 'min:1'],
            'ingredients.id' => ['required', 'exists:ingredients,id'],
            'ingredients.quantity' => ['required'],

            'instructions' => ['reqired', 'array', 'min:1'],
            'instructions.title' => ['required', 'string', 'max:40'],
            'instructions.description' => ['required', 'string', 'max:255'],
        ]);
    }
}
