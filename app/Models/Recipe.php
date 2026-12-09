<?php

namespace App\Models;

use Carbon\CarbonInterval;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use function Illuminate\Support\hours;

class Recipe extends Model
{
    use SoftDeletes;

    protected $guarded = false;

    public function category() {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function images() {
        return $this->hasMany(Image::class, 'recipe_id', 'id');
    }

    public function instructions() {
        return $this->hasMany(Instruction::class, 'recipe_id', 'id');
    }

    public function ingredients()
    {
        return $this->belongsToMany(Ingredient::class, 'ingredient_recipe', 'recipe_id', 'ingredient_id')->withPivot('quantity');
    }

    public function defaultImage() {
        return $this->hasOne(Image::class, 'recipe_id', 'id')->where('default_image', true);
    }

    protected function cookingTime(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => CarbonInterval::minutes($value)
            ->cascade()->forHumans()
        );
    }
}