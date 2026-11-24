<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Recipe;

class RecipeController extends Controller
{
    public function index()
    {
        $ingredient = Ingredient::find(2);
        $recipe = Recipe::find(2);
        dd($recipe->ingredients);
    }
}
