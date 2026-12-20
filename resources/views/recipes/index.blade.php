@extends('layouts.app')
@section('title', 'Recepti')
@section('content')
<a class="btn" href="{{ route('recipes.create') }}">+ Dodaj recept</a>
<section>
@forelse($recipes as $recipe)
<a class="card" href="{{ route('recipes.show', $recipe) }}">
<small>{{ $recipe->category->name }}</small>
<b>{{ $recipe->title }}</b>
{{ $recipe->minutes }} min · Št. porcij {{ $recipe->servings }}
</a>
@empty
<p>Ni še receptov.</p>
@endforelse
</section>
@endsection
