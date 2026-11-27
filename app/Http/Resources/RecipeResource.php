<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RecipeResource extends JsonResource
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
            'default_image' => $this->defaultImage->thumbnail_path,
            'formatted_time' => $this->formatted_time,
            'created_at' => $this->created_at,
        ];
    }
}
