@extends('layouts.app')
@section('title', $category->exists ? 'Uredi kategorijo' : 'Dodaj kategorijo')
@section('content')
<form method="post" action="{{ $category->exists ? route('categories.update',$category) : route('categories.store') }}">
@csrf
@if($category->exists)
@method('PUT')
@endif
<label>Ime kategorije
<input required name="name" maxlength="60" value="{{ old('name',$category->name) }}"></label>
@error('name')<span role="alert">{{ $message }}</span>@enderror
<button>Shrani</button> <a href="{{ route('categories.index') }}">Prekliči</a>
</form>
@endsection
