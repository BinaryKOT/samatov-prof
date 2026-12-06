<?php

namespace App\Http\Controllers;

use App\Enums\IngredientUnit;
use Illuminate\Http\Request;
use App\Models\Ingredient;
use Illuminate\Validation\Rule;

class IngredientController extends Controller
{
    public function store(Request $request)
    {   
        $attributes = $request->validate([
            'title' => ['required', 'string'],
            'unit' => ['required', Rule::enum(IngredientUnit::class)],
        ]);

        Ingredient::create($attributes);
    }
}
