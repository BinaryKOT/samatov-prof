<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RecipeDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'cooking_time' => $this->cooking_time,
            'difficulty' => $this->difficulty,
            'price' => $this->price,
            'category' => [
                'id' => $this->category->id,
                'title' => $this->category->title,
            ],
            'images' => [
                'id' => $this->defaultImage->id,
                'path' => $this->defaultImage->original_path,
                'thumbnail' => $this->defaultImage->thumbnail_path,
                'is_default' => $this->defaultImage->default_image,
            ],
            'ingredients' => $this->ingredients->map(fn ($ingredient) => [
                'id' => $ingredient->id,
                'title' => $ingredient->title,
                'pivot' => [
                    'quantity' => $ingredient->pivot->quantity,
                    'unit' => $ingredient->unit,
                ]
            ]),
            'steps' => $this->instructions->map(fn ($instruction) => [
                'id' => $instruction->id,
                'title' => $instruction->title,
                'description' => $instruction->description,
            ]),
            'formatted_time' => $this->formatted_time,
            'created_at' => $this->created_at,
        ];
    }
}
