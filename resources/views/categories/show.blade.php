@extends('layouts.app')
@section('title', $category->name)
@section('content')
<h2>Recepti</h2>
@forelse($category->recipes as $recipe)
<p><a href="{{ route('recipes.show',$recipe) }}">{{ $recipe->title }}</a></p>
@empty
<p>V tej kategoriji še ni receptov.</p>
@endforelse
<form action="{{ route('categories.destroy',$category) }}" method="post" onsubmit="return confirm('Želiš izbrisati kategorijo?')">
@csrf
@method('DELETE')
<a class="btn" href="{{ route('categories.edit',$category) }}">Uredi</a>
<button class="danger">Izbriši</button>
</form>
@endsection
