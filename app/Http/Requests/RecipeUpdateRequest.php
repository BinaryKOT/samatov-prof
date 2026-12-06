<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use App\Enums\RecipeDifficult;

class RecipeUpdateRequest extends FormRequest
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
            'category_id' => ['required', 'exists:categories,id'],
            'price' => ['gt:100'],

            'images' => [
                'required',
                'array',
                'min:2',
            ],
            'images.*' => [
                'array:id,file',
            ],
            'images.*.id' => [
                'required_without:images.*.file',
                'integer',
                'distinct',
                'prohibits:images.*.file',
                Rule::exists('images', 'id')->where('recipe_id', $this->route('recipe')->id),
            ],
            'images.*.file' => [
                'required_without:images.*.id',
                'prohibits:images.*.id',
                File::image()->max('2mb')->dimensions(Rule::dimensions()->minHeight(500)->minWidth(500))
            ],

            'default_image' => ['required', 'integer', Rule::in(array_keys($this->all()['images']))],

            'ingredients' => ['required', 'array', 'min:1'],
            'ingredients.*.id' => ['required', 'distinct', 'exists:ingredients,id'],
            'ingredients.*.quantity' => ['required', 'gt:0'],

            'instructions' => ['required', 'array', 'min:1'],
            'instructions.*.id' => [
                'sometimes',
                'distinct',
                Rule::exists('instructions', 'id')->where('recipe_id', $this->route('recipe')->id)
            ],
            'instructions.*.title' => ['required', 'string', 'max:40'],
            'instructions.*.description' => ['required', 'string', 'max:255'],
        ];
    }
}
