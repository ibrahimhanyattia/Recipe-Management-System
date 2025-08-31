<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\FavoriteRequest;
use App\Http\Resources\FavoriteResource;
use App\Models\Favorite;
use Illuminate\Http\Request;

class favoriteController extends Controller
{
    /**
     * show by request.
     */
    public function index(FavoriteRequest $request)
    {
        $favorites = Favorite::where('device_id', $request->device_id)->get();

        return response()->json([
            'message' => 'Favorites retrieved successfully',
            'count' => $favorites->count(),
            'data' => FavoriteResource::collection($favorites)
        ]);
    }

    /**
     * show by device_id.  same as index
     */
    public function show($device_id)
    {
        $favorites = Favorite::where('device_id', $device_id)->get();
        return response()->json([
            'message' => 'Favorites retrieved successfully',
            'count' => $favorites->count(),
            'data' => FavoriteResource::collection($favorites)
        ]);
    }

    /**
     * add recipe to favorites.
     */
    public function store(FavoriteRequest $request)
    {
        $favoriteExist = Favorite::where('device_id', $request->device_id)
            ->where('recipe_id', $request->recipe_id)
            ->first();

        if ($favoriteExist) {
            return response()->json([
                'message' => 'Recipe already in favorites',
                'data' => FavoriteResource::make($favoriteExist)
            ]);
        }

        $favorite = Favorite::create($request->all());
        return response()->json([
            'message' => 'Recipe added to favorites successfully',
            'data' => FavoriteResource::make($favorite)
        ]);
    }

    /**
     * delete recipe from favorites by recipe_id.
     */
    public function destroy(FavoriteRequest $request, $recipe_id)
    {
        $favorite = Favorite::where('device_id', $request->device_id)
            ->where('recipe_id', $recipe_id)
            ->first();

        if (!$favorite) {
            return response()->json([
                'message' => 'Recipe is not in favorites'
            ]);
        }

        $favorite->delete();
        return response()->json([
            'message' => 'Recipe removed from favorites successfully'
        ]);
    }

    /**
     * Show likes count for a recipe.
     */
    public function getRecipeCount($recipe_id)
    {
        $count = Favorite::where('recipe_id', $recipe_id)->count();
        return response()->json([
            'recipe_id' => $recipe_id,
            'count' => $count
        ]);
    }
}
