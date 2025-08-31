<?php

use App\Http\Controllers\Api\favoriteController;
use App\Http\Controllers\Api\recipeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Favorites api routes
Route::apiResource('favorites', favoriteController::class);

// show recipes route
Route::get('/recipes', [recipeController::class, 'index']);