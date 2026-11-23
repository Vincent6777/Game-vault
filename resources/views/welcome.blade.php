@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
    <section class="hero">
        <p class="eyebrow">Welcome to</p>
        <h1>The Game Vault</h1>
        <p>Browse Victor's collection or discover games from around the web.</p>
        <div class="actions">
            <a class="button" href="{{ route('games.index') }}">Browse the collection</a>
            <a class="button button-secondary" href="{{ route('games.discover') }}">Discover games</a>
        </div>
    </section>
@endsection
