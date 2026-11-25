<?php

namespace App\Http\Controllers;

use App\Enums\RecipeDifficult;
use App\Models\Ingredient;
use DB;
use Exception;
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
            'duration' => ['required', 'integer'],
            'difficulty' => ['required', Rule::enum(RecipeDifficult::class)],
            'category_id' => ['required', 'exists:categories,id'], // возможно здесь надо сделать unset
            'price' => ['gt:100'],

            'images' => ['required', 'array', 'min:2'],
            'images.*' => [
                File::image()->max('2mb')->dimensions(Rule::dimensions()->minHeight(500)->minWidth(500))
            ],

            'ingredients' => ['required', 'array', 'min:1'],
            'ingredients.*.id' => ['required', 'exists:ingredients,id'],
            'ingredients.*.quantity' => ['required'],

            'instructions' => ['required', 'array', 'min:1'],
            'instructions.*.title' => ['required', 'string', 'max:40'],
            'instructions.*.description' => ['required', 'string', 'max:255'],
        ]);

        try {
            DB::beginTransaction();

            $images = $attributes['images'];

            $ingredients = $attributes['ingredients']; // Создание ингредиента прям внутри этого запроса нужно?

            $instructions = $attributes['instructions'];
            unset(
                $attributes['images'],
                $attributes['ingredients'],
                $attributes['instructions']
            );

            $recipe = Recipe::create($attributes);

            foreach ($images as $image) {
                $path = $image->store("recipes/{$recipe->id}", 'public');

                $recipe->images()->create([
                    'path' => $path
                ]);
            }

            $ingredientsData = [];
            foreach ($ingredients as $ingredient) {
                $ingredientsData[$ingredient['id']] = ['quantity' => $ingredient['quantity']];
            }

            $recipe->ingredients()->attach($ingredientsData);

            $recipe->instructions()->createMany($instructions);

            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
        }

        return response()->json([
            'recipe' => $recipe
        ], 201);
    }
}
