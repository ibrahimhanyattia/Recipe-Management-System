<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RecipeResource;
use App\Models\Recipe;
use Illuminate\Http\Request;

class recipeController extends Controller
{
    /**
     * Show all recipes.
     */
    public function index()
    {
        $recipes = Recipe::all();
        return response()->json([
            'message' => 'Recipes retrieved successfully',
            'count' => $recipes->count(),
            'data' => RecipeResource::collection($recipes),
        ]);
    }
}
