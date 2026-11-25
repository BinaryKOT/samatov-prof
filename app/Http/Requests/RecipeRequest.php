<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use App\Enums\RecipeDifficult;

class RecipeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:20'],
            'description' => ['required', 'string', 'min:50', 'max:250'],
            'cooking_time' => ['required', 'integer'],
            'difficulty' => ['required', Rule::enum(RecipeDifficult::class)],
            'category_id' => ['required', 'exists:categories,id'], // возможно здесь надо сделать unset
            'price' => ['gt:100'],

            'images' => ['required', 'array', 'min:2'],
            'images.*' => [
                File::image()->max('2mb')->dimensions(Rule::dimensions()->minHeight(500)->minWidth(500))
            ],

            'default_image' => ['required', 'integer', 'min:0', 'max:'.(count($this->file('images'))-1)],

            'ingredients' => ['required', 'array', 'min:1'],
            'ingredients.*.id' => ['required', 'exists:ingredients,id'],
            'ingredients.*.quantity' => ['required'],

            'instructions' => ['required', 'array', 'min:1'],
            'instructions.*.title' => ['required', 'string', 'max:40'],
            'instructions.*.description' => ['required', 'string', 'max:255'],
        ];
    }
}
