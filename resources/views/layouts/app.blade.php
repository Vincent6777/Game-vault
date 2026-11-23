<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'The Game Vault') | The Game Vault</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <a class="brand" href="{{ url('/') }}">The Game Vault</a>
        <nav aria-label="Main navigation">
            <a href="{{ route('games.index') }}">Collection</a>
            <a href="{{ route('games.discover') }}">Discover</a>
        </nav>
    </header>

    <main class="container">
        @yield('content')
    </main>
</body>
</html>
