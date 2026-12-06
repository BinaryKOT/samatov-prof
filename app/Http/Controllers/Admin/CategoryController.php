<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    public function store(Request $request)
    {
        $attributes = $request->validate([
            'title' => ['required', 'string', 'max:40'],
        ]);

        Category::create($attributes);
    }

    public function delete(Category $category)
    {
        $category->delete();
    }

    public function index()
    {
        $categories = Category::all();

        return response()->json([
            'data' => $categories
        ]);
    }

    public function update(Category $category, Request $request)
    {
        $attributes = $request->validate([
            'title' => ['required', 'string'],
        ]);

        $category->update($attributes);
    }
}
