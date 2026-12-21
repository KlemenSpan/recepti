@extends('layouts.app')
@section('title', 'Kategorije')
@section('content')
<p><a class="btn" href="{{ route('categories.create') }}">Nova kategorija</a></p>
<div class="overflow-auto">
    <table>
        <thead>
            <tr><th>Ime kategorije</th><th>Število receptov</th><th>Dejanja</th></tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <th scope="row"><a href="{{ route('categories.show', $category) }}">{{ $category->name }}</a></th>
                    <td>{{ $category->recipes_count }}</td>
                    <td><a href="{{ route('categories.edit', $category) }}">Uredi</a></td>
                </tr>
            @empty
                <tr><td colspan="3">Kategorij še ni.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
