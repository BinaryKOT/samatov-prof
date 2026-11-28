<?php

namespace App\Http\Controllers;

use App\Enums\RecipeDifficult;
use App\Http\Requests\RecipeRequest;
use App\Http\Resources\RecipeDetailResource;
use App\Http\Resources\RecipeResource;
use App\Models\Ingredient;
use DB;
use Exception;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Recipe;
use Illuminate\Support\Facades\Image;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class RecipeController extends Controller
{
    public function index() {
        $recipes = Recipe::query()->with(['category', 'defaultImage'])->paginate();

        return response()->json([
            'current_page' => $recipes->currentPage(),
            'data' => RecipeResource::collection(
                $recipes->getCollection()
            )->resolve(),
            'first_page_url' => $recipes->url(1),
            'from' => $recipes->firstItem(),
            'last_page' => $recipes->lastPage(),
            'last_page_url' => $recipes->url($recipes->lastPage()),
            'next_page_url' => $recipes->nextPageUrl(),
            'path' => $recipes->path(),
            'per_page' => $recipes->perPage(),
            'prev_page_url' => $recipes->previousPageUrl(),
            'to' => $recipes->lastItem(),
            'total' => $recipes->total()
        ]);
    }

    public function show($id)
    {
        $recipe = Recipe::find($id);
        
        if (!$recipe) {
            return response()->json([
                'message' => 'Recipe not found',
            ], 404);
        }

        return new RecipeDetailResource($recipe);
    }
}
