@extends('layouts.app')
@section('title', $recipe->title)
@section('content')
<a href="{{ route('categories.show',$recipe->category) }}">{{ $recipe->category->name }}</a> · {{ $recipe->minutes }} min · Št. porcij {{ $recipe->servings }}
<h2>Sestavine</h2>
<p class="text">{{ $recipe->ingredients }}</p>
<h2>Priprava</h2>
<p class="text">{{ $recipe->instructions }}</p>
<form action="{{ route('recipes.destroy',$recipe) }}" method="post" onsubmit="return confirm('Želiš izbrisati recept?')">
@csrf
@method('DELETE')
<a class="btn" href="{{ route('recipes.edit',$recipe) }}">Uredi</a>
<button class="danger">Izbriši</button>
</form>
@endsection
