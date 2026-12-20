<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/recipes');
Route::resource('categories', CategoryController::class);
Route::resource('recipes', RecipeController::class);
