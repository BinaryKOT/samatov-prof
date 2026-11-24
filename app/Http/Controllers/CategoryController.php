<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected $guarded = false;    

    public function store(Request $request)
    {
        $attributes = $request->validate([
            'title' => ['required'],
        ]);

        Category::create($attributes);
    }
}
