<?php
use App\Http\Controllers\Gamecontroller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/games', [Gamecontroller::class, 'index'])->name('games.index');
Route::get('/games/{id}', [Gamecontroller::class, 'show'])
    ->whereNumber('id')
    ->name('games.show');
Route::get('/discover', [Gamecontroller::class, 'discover'])->name('games.discover');
