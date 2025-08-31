<?php

namespace App\Http\Controllers;

use App\Http\Requests\RecipeRequest;
use App\Models\Favorite;
use App\Models\Recipe;
use Illuminate\Http\Request;

class recipeController extends Controller
{
    /**
     * Display all recipes for dashboard.
     */
    public function index(Request $request)
    {
        // get recipes with count of favorites - built in JOIN (withCount)
        $query = Recipe::withCount('favorites');
        if($request->has("search") && $request->search){
            $query = $query->where("name","like","%".$request->search."%");
        }
        $recipes = $query->latest()->get();

        return view("recipe.index",compact("recipes"));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('recipe.create');
    }

    /**
     * Store new recipes.
     */
    public function store(RecipeRequest $request)
    {
        $data = $request->all();
        $image = $request->file('image');
        $imageNewName = time() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('images'), $imageNewName);
        $data['image'] = 'images/' . $imageNewName;

        Recipe::create($data);
        return redirect()->route('recipe.index')->with('success', 'Recipe created successfully.');
    }

    /**
     * show recipe by id.
     */
    public function show(string $id)
    {
        $recipes = Recipe::find($id);

        //show likes count
        $favoritesCount = Favorite::where('recipe_id', $id)->count();

        return view('recipe.show', compact('recipes', 'favoritesCount'));
    }

    /**
     * Show edit form.
     */
    public function edit(string $id)
    {
        $recipes = Recipe::find($id);
        return view('recipe.edit', compact('recipes'));
    }

    /**
     * Update recipe data.
     */
    public function update(RecipeRequest $request, string $id)
    {
        $recipes = Recipe::find($id);
        $data = $request->validated();
        
        if ($request->hasFile('image')) {
            // delete old image
            if ($recipes->image && file_exists(public_path($recipes->image))) {
                unlink(public_path($recipes->image));
            }

            // upload new image
            $image = $request->file('image');
            $imageNewName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageNewName);
            $data['image'] = 'images/' . $imageNewName;
        }
        else {
            // keep old image
            unset($data['image']);
        }

        $recipes->update($data);
        return redirect()->route('recipe.index')->with('success', 'Recipe updated successfully.');
    }

    /**
     * Delete recipe by id.
     */
    public function destroy(string $id)
    {
        $recipes = Recipe::find($id);
        if ($recipes->image && file_exists(public_path($recipes->image))) {
            // delete it's image also
            unlink(public_path($recipes->image));
        }
        $recipes->delete();
        return redirect()->route('recipe.index')->with('success', 'Recipe deleted successfully!');
    }

    /**
     * show all recipes at all-recipes page.
     */
    public function allRecipes()
    {
        $recipes = Recipe::all();
        return view('website.all-recipes', compact('recipes'));
    }

    /**
     * show latest 3 recipes at home page.
     */
    public function home()
    {
        $recipes = Recipe::latest()->take(6)->get();
        return view('website.home', compact('recipes'));
    }

    /**
     * show recipe details at show page.
     */
    public function webShow(string $id)
    {
        $recipes = Recipe::find($id);

        // show 3 random recipes except the current one
        $otherRecipes = Recipe::where('id', '!=', $id)
            ->inRandomOrder()->take(3)->get();

        //show likes count
        $favoritesCount = Favorite::where('recipe_id', $id)->count();

        return view('website.show', compact('recipes', 'otherRecipes', 'favoritesCount'));
    }
}
