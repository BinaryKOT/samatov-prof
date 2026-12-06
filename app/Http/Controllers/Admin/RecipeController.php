<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\RecipeRequest;
use App\Http\Requests\RecipeUpdateRequest;
use App\Http\Resources\RecipeDetailResource;
use App\Http\Resources\RecipeResource;
use DB;
use Exception;
use App\Models\Recipe;
use Illuminate\Support\Facades\Image;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Throwable;

class RecipeController extends Controller
{
    public function index() {
        $recipes = Recipe::withTrashed()->with(['category', 'defaultImage'])->paginate();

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
        $recipe = Recipe::withTrashed()->find($id);
        
        if (!$recipe) {
            return response()->json([
                'message' => 'Recipe not found',
            ], 404);
        }

        return new RecipeDetailResource($recipe);
    }

    public function store(RecipeRequest $request)
    {
        $attributes = $request->validated();

        try {
            DB::beginTransaction();

            $images = $attributes['images'];

            $defaultImage = $attributes['default_image'];

            $ingredients = $attributes['ingredients']; // Создание ингредиента прям внутри этого запроса нужно?

            $instructions = $attributes['instructions'];
            unset(
                $attributes['images'],
                $attributes['default_image'],
                $attributes['ingredients'],
                $attributes['instructions']
            );

            $recipe = Recipe::create($attributes);

            foreach ($images as $index => $image) {
                $originalPath = $image->store("recipes/{$recipe->id}", 'public');
                $thumbnailPath = Image::fromUpload($image)->resize(350, 200)->toWebp()->store("recipes/{$recipe->id}", 'public');

                $recipe->images()->create([
                    'original_path' => '/storage/' . $originalPath,
                    'thumbnail_path' => '/storage/' . $thumbnailPath,
                    'default_image' => $index == $defaultImage,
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
            throw $exception;
        }

        return response()->json([
            'message' => 'Recipe successfully created' 
        ], 201);
    }

    public function update(RecipeUpdateRequest $request, Recipe $recipe)
    {
        $attributes = $request->validated();

        try {
            DB::beginTransaction();

            $images = $attributes['images'];

            $defaultImage = $attributes['default_image'];

            $ingredients = $attributes['ingredients'];

            $instructions = $attributes['instructions'];
            unset(
                $attributes['images'],
                $attributes['default_image'],
                $attributes['ingredients'],
                $attributes['instructions']
            );

            $imageIds = [];

            $recipe->update($attributes);

            // Вычленяем id из массива images
            foreach ($images as $index => $image) {
                if (isset($image['id'])) {
                    $imageIds[] = $image['id'];
                }
            }

            $existingImages = $recipe->images()->whereIn('id', $imageIds)->get();

            $imagesToDelete = $recipe->images()->whereNotIn('id', $imageIds)->get();

            $filesToDelete = [];

            foreach ($imagesToDelete as $image) {
                $filesToDelete[] = $image->original_path;
                $filesToDelete[] = $image->thumbnail_path;

                $image->delete();
            }

            $resultImages = [];
            $newFiles = []; 

            foreach ($images as $index => $image) {
                if (isset($image['file'])) {
                    $file = $image['file'];
                    $originalPath = $file->store("recipes/{$recipe->id}", 'public');
                    $thumbnailPath = Image::fromUpload($file)->resize(350, 200)->toWebp()->store("recipes/{$recipe->id}", 'public');

                    $newFiles[] = $originalPath; 
                    $newFiles[] = $thumbnailPath; 

                    $newImage = $recipe->images()->create([
                        'original_path' => '/storage' . $originalPath,
                        'thumbnail_path' => '/storage' . $thumbnailPath,
                        'default_image' => false,
                    ]);

                    $resultImages[$index] = $newImage;
                }
            }

            foreach ($images as $index => $image) {
                if (isset($image['id'])) {
                    $resultImages[$index] = $existingImages
                        ->firstWhere('id', $image['id']);
                }
            }

            $defaultImage = $resultImages[$defaultImage];

            $recipe->images()->update([
                'default_image' => false,
            ]);

            $defaultImage->update([
                'default_image' => true,
            ]);

                $ingredientsData = [];
                foreach ($ingredients as $ingredient) {
                    $ingredientsData[$ingredient['id']] = ['quantity' => $ingredient['quantity']];
                }

                $recipe->ingredients()->sync($ingredientsData);

                $instructionIds = [];

                foreach ($instructions as $instruction) {
                    if (isset($instruction['id'])) {
                        $instructionIds[] = $instruction['id'];
                    }
                }

                $recipe->instructions()
                    ->whereNotIn('id', $instructionIds)
                    ->delete();

                foreach ($instructions as $instruction) {
                    if (isset($instruction['id'])) {
                        $recipe->instructions()
                            ->where('id', $instruction['id'])
                            ->update([
                                'title' => $instruction['title'],
                                'description' => $instruction['description'],
                            ]);
                    } else {
                        $recipe->instructions()->create($instruction);
                    }
                }

            DB::commit();
        } catch (Throwable $exception) {
            DB::rollBack();

            Storage::disk('public')->delete($newFiles);

            throw $exception;
        }
        
        Storage::disk('public')->delete($filesToDelete);

        return response()->json([
            'message' => 'Recipe successfully created'
        ], 201);
    }

    public function delete($id)
    {
        $recipe = Recipe::find($id);

        if (!$recipe) {
            return response()->json([
                'message' => 'Recipe not found',
            ], 404);
        }

        $recipe->delete();

        return response()->json([
            'message' => 'Recipe successfully deleted'
        ]);
    }
    public function restore($id)
    {
        $recipe = Recipe::withTrashed()->find($id);

        if (!$recipe) {
            return response()->json([
                'message' => 'Recipe not found',
            ], 404);
        }

        $recipe->restore();

        return response()->json([
            'message' => 'Recipe successfully restored'
        ]);
    }
    public function forceDelete($id)
    {
        $recipe = Recipe::withTrashed()->find($id);

        if (!$recipe) {
            return response()->json([
                'message' => 'Recipe not found',
            ], 404);
        }

        $recipe->forceDelete();

        return response()->json([
            'message' => 'Recipe successfully force deleted'
        ]);
    }
}
