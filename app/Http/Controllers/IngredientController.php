<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ingredient;

class IngredientController extends Controller
{
    public function store(Request $request)
    {   
        $attributes = $request->validate([
            'title' => ['required'],
            'unit' => ['required'],
        ]);

        Ingredient::create($attributes);
    }
}
