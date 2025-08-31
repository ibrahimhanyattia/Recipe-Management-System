<?php

use App\Http\Controllers\Api\favoriteController;
use App\Http\Controllers\recipeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [recipeController::class, 'home'])->name('website.home');


// Website routes
Route::get('/home', [recipeController::class, 'home'])->name('website.home');
Route::get('/all-recipes', [recipeController::class, 'allRecipes'])->name('website.all-recipes');
Route::get('/show/{id}', [recipeController::class, 'webShow'])->name('website.show');

Route::get('/about', function () {return view('website.about');})->name('website.about');
Route::get('/contact', function () {return view('website.contact');})->name('website.contact');


// likes count route
Route::get('/favorites/recipe/{recipe_id}/count', [favoriteController::class, 'getRecipeCount']);

// not logged in
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// logged in
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protect recipe routes
Route::middleware('auth')->group(function () {
    Route::resource('recipe', recipeController::class);
});


// wrong urls
Route::fallback(function () {
    return response()->view('website.404', [], 404);
});