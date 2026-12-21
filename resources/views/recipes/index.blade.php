@extends('layouts.app')
@section('title', 'Recepti')
@section('content')
<p><a class="btn" href="{{ route('recipes.create') }}">Nov recept</a></p>
<div class="overflow-auto">
    <table>
        <thead>
            <tr><th>Naslov</th><th>Kategorija</th><th>Čas priprave</th><th>Porcije</th><th>Dejanja</th></tr>
        </thead>
        <tbody>
            @forelse ($recipes as $recipe)
                <tr>
                    <th scope="row"><a href="{{ route('recipes.show', $recipe) }}">{{ $recipe->title }}</a></th>
                    <td>{{ $recipe->category->name }}</td>
                    <td>{{ $recipe->minutes }} min</td>
                    <td>{{ $recipe->servings }}</td>
                    <td><a href="{{ route('recipes.edit', $recipe) }}">Uredi</a></td>
                </tr>
            @empty
                <tr><td colspan="5">Receptov še ni.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
