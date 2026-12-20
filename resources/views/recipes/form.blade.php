@extends('layouts.app')
@section('title', $recipe->exists ? 'Uredi recept' : 'Dodaj recept')
@section('content')
@if($categories->isEmpty())
<a href="{{ route('categories.create') }}">Najprej dodaj kategorijo</a>
@else
<form method="post" action="{{ $recipe->exists ? route('recipes.update',$recipe) : route('recipes.store') }}">
@csrf
@if($recipe->exists)
@method('PUT')
@endif
<label>Kategorija
<select name="category_id" required>
<option value="">Izberi kategorijo</option>
@foreach($categories as $category)
<option value="{{ $category->id }}" @selected(old('category_id',$recipe->category_id)==$category->id)>{{ $category->name }}</option>
@endforeach
</select></label>
@error('category_id')<span role="alert">{{ $message }}</span>@enderror
<label>Naslov
<input required name="title" maxlength="120" value="{{ old('title',$recipe->title) }}"></label>
@error('title')<span role="alert">{{ $message }}</span>@enderror
<label>Čas priprave (minute)
<input required name="minutes" type="number" min="1" max="10080" value="{{ old('minutes',$recipe->minutes) }}"></label>
@error('minutes')<span role="alert">{{ $message }}</span>@enderror
<label>Število porcij
<input required name="servings" type="number" min="1" max="100" value="{{ old('servings',$recipe->servings) }}"></label>
@error('servings')<span role="alert">{{ $message }}</span>@enderror
<label>Sestavine
<textarea required name="ingredients" rows="5" maxlength="10000">{{ old('ingredients',$recipe->ingredients) }}</textarea></label>
@error('ingredients')<span role="alert">{{ $message }}</span>@enderror
<label>Postopek priprave
<textarea required name="instructions" rows="5" maxlength="10000">{{ old('instructions',$recipe->instructions) }}</textarea></label>
@error('instructions')<span role="alert">{{ $message }}</span>@enderror
<button>Shrani</button> <a href="{{ route('recipes.index') }}">Prekliči</a>
</form>
@endif
@endsection
