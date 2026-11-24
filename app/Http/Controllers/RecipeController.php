<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class RecipeController extends Controller
{
    public function index()
    {
        $category = Category::find(2);
        dd($category->recipes);
    }
}
