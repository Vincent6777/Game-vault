@extends('layouts.app')

@section('title', $game['Name'])

@section('content')
    <article class="detail-card">
        <p class="eyebrow">{{ $game['Genre'] }}</p>
        <h1>{{ $game['Name'] }}</h1>
        <p class="price">{{ number_format($game['Price'], 2) }}</p>
        <p>{{ $game['Description'] }}</p>
        <a class="text-link" href="{{ route('games.index') }}">Back to the collection</a>
    </article>
@endsection
