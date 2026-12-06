<?php

namespace App\Http\Controllers\Admin;

use App\Enums\IngredientUnit;
use Illuminate\Http\Request;
use App\Models\Ingredient;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;

class IngredientController extends Controller
{
    public function store(Request $request)
    {   
        $attributes = $request->validate([
            'title' => ['required', 'string', 'max:20'],
            'unit' => ['required', Rule::enum(IngredientUnit::class)],
        ]);

        Ingredient::create($attributes);
    }

    public function delete(Ingredient $ingredient)
    {
        $ingredient->delete();
    }

    public function index()
    {
        $ingredients = Ingredient::all();

        return response()->json([
            'data' => $ingredients
        ]);
    }

    public function update(Ingredient $ingredient, Request $request)
    {
        $attributes = $request->validate([
            'title' => ['required', 'string'],
            'unit' => ['required', Rule::enum(IngredientUnit::class)],
        ]);

        $ingredient->update($attributes);
    }
}
