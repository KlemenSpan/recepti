<!doctype html>
<html lang="sl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title') | Spletni recepti</title>
<link rel="stylesheet" href="{{ asset('style.css') . '?v=3' }}">
</head>
<body>
<nav><strong>Spletni recepti</strong><a href="{{ route('recipes.index') }}">Recepti</a><a href="{{ route('categories.index') }}">Kategorije</a></nav>
<main>
@if(session('success'))<p role="status">{{ session('success') }}</p>@endif
@error('category')<p role="alert">{{ $message }}</p>@enderror
<h1>@yield('title')</h1>
@yield('content')
</main>
</body>
</html>
