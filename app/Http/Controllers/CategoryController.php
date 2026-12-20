<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('recipes')->orderBy('name')->get();

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        $category = new Category;

        return view('categories.form', compact('category'));
    }

    public function store(CategoryRequest $request)
    {
        $category = Category::create($request->validated());

        return redirect()->route('categories.show', $category)->with('success', 'Kategorija je dodana.');
    }

    public function show(Category $category)
    {
        $category->load('recipes');

        return view('categories.show', compact('category'));
    }

    public function edit(Category $category)
    {

        return view('categories.form', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $category->update($request->validated());

        return redirect()->route('categories.show', $category)->with('success', 'Spremembe so shranjene.');
    }

    public function destroy(Category $category)
    {
        if ($category->recipes()->exists()) {
            return back()->withErrors(['category' => 'Pred brisanjem premakni ali izbriši recepte iz te kategorije.']);
        }
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Kategorija je izbrisana.');
    }
}
