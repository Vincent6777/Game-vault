@extends('layouts.app')

@section('title', 'Discover games')

@section('content')
    <h1>Discover games</h1>
    <p>Find recent free games.</p>

    <form action="{{ route('games.discover') }}" method="GET">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search games">
        <button type="submit">Search</button>
    </form>

    @if($error)
        <p>{{ $error }}</p>
    @elseif($games->isEmpty())
        <p>No games found.</p>
    @else
        <div class="game-grid">
            @foreach($games as $game)
                <article class="Gamecard">
                    <h2>{{ $game['title'] ?? 'Unknown game' }}</h2>
                    <p>Genre: {{ $game['genre'] ?? 'Not listed' }}</p>
                    <p>{{ $game['short_description'] ?? 'No description available.' }}</p>
                    @if(!empty($game['game_url']))
                        <a href="{{ $game['game_url'] }}" target="_blank" rel="noopener noreferrer">
                            More information
                        </a>
                    @endif
                </article>
            @endforeach
        </div>
    @endif
@endsection
