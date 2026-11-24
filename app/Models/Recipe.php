<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Recipe extends Model
{
    use SoftDeletes;

    public function images() {
        return $this->hasMany(Image::class, 'recipe_id', 'id');
    }
}
