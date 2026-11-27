<?php

namespace App\Models;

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

    protected function formattedTime(): Attribute
    {
        return Attribute::get(function () {
            $minutes = $this->cooking_time % 60;
            $hours = intdiv($this->cooking_time, 60);

            if ($hours === 0) {
                return "{$minutes} " . $this->pluralize($minutes, [
                    'минута',
                    'минуты',
                    'минут',
                ]);
            }

            $result = $hours . ' ' . $this->pluralize($hours, [
                'час',
                'часа',
                'часов',
            ]);

            if ($minutes > 0) {
                $result .= ' ' . $minutes . ' ' . $this->pluralize($minutes, [
                    'минута',
                    'минуты',
                    'минут',
                ]);
            }

            return $result;
        });
    }

    private function pluralize(int $number, array $forms): string
    {
        $number %= 100;

        if ($number >= 11 && $number <= 14) {
            return $forms[2];
        }

        return match ($number % 10) {
            1 => $forms[0],
            2, 3, 4 => $forms[1],
            default => $forms[2],
        };
    }
}
