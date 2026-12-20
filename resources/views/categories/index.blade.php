@extends('layouts.app')
@section('title', 'Kategorije')
@section('content')
<a class="btn" href="{{ route('categories.create') }}">+ Dodaj kategorijo</a>
<section>
@forelse($categories as $category)
<a class="card" href="{{ route('categories.show', $category) }}">

<b>{{ $category->name }}</b>
Št. receptov {{ $category->recipes_count }}
</a>
@empty
<p>Ni še kategorij.</p>
@endforelse
</section>
@endsection
