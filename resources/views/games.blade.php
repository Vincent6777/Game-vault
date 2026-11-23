@extends('layouts.app')

@section('title', 'Collection')

@section('content')
    <div class="page-heading">
        <p class="eyebrow">The games Victor sells</p>
        <h1>Our collection</h1>
    </div>

    <div class="game-grid">
        @foreach($games as $id => $game)
            <article class="Gamecard">
                <h2>
                    <a href="{{ route('games.show', $id) }}">{{ $game['Name'] }}</a>
                </h2>
                <p><strong>Genre:</strong> {{ $game['Genre'] }}</p>
                <p><strong>Price:</strong> {{ number_format($game['Price'], 2) }}</p>
                <p>{{ $game['Description'] }}</p>
            </article>
        @endforeach
    </div>
@endsection
