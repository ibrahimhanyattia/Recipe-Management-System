<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    use HasFactory;
    protected $fillable = 
    [
        'name',
        'description',
        'ingredients',
        'steps',
        'image',
    ];

    // Get the favorites for the recipe.
    public function favorites()
    {
        return $this->hasMany(Favorite::class, 'recipe_id');
    }
}
