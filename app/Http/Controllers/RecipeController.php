<?php

namespace App\Http\Controllers;

use App\Http\Requests\RecipeRequest;
use App\Models\Category;
use App\Models\Recipe;

class RecipeController extends Controller
{
    public function index()
    {
        $recipes = Recipe::with('category')->orderBy('title')->get();

        return view('recipes.index', compact('recipes'));
    }

    public function create()
    {
        $recipe = new Recipe;
        $categories = Category::orderBy('name')->get();

        return view('recipes.form', compact('recipe', 'categories'));
    }

    public function store(RecipeRequest $request)
    {
        $recipe = Recipe::create($request->validated());

        return redirect()->route('recipes.show', $recipe)->with('success', 'Recept je dodan.');
    }

    public function show(Recipe $recipe)
    {
        $recipe->load('category');

        return view('recipes.show', compact('recipe'));
    }

    public function edit(Recipe $recipe)
    {
        $categories = Category::orderBy('name')->get();

        return view('recipes.form', compact('recipe', 'categories'));
    }

    public function update(RecipeRequest $request, Recipe $recipe)
    {
        $recipe->update($request->validated());

        return redirect()->route('recipes.show', $recipe)->with('success', 'Spremembe so shranjene.');
    }

    public function destroy(Recipe $recipe)
    {

        $recipe->delete();

        return redirect()->route('recipes.index')->with('success','Recept je izbrisan.');
    }
}
