<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class Gamecontroller extends Controller
{
    private $games = [
        1 => [
            "id" => 1,
            "Name" => "GTA 6",
            "Price" => 159.99,
            "Genre" => "Action",
            "Description" => "GTA 6 is the greatest game OAT, buy now.",
        ],
        2 => [
            "id" => 2,
            "Name" => "Minecraft",
            "Price" => 18.99,
            "Genre" => "Sandbox",
            "Description" => "A game like no other and much better than gta 6 trust."
        ],
        3 => [
            "id" => 3,
            "Name" => "Fortnite",
            "Price" => 19.99,
            "Genre" => "Battle royale",
            "Description" => "A battle royale game where you kill people to win the game."
        ],
        4 => [
            "id" => 4,
            "Name" => "Microsoft flight simulator",
            "Price" => 69.99,
            "Genre" => "Open world",
            "Description" => "A game where you can fly planes, see the world from different days and fly into 2 similar looking buildings."
        ],
        5. => [
            "id" => 5,
            "Name" => "GTA 5",
            "Price" => 29.99,
            "Genre" => "Action",
            "Description" => "Predessesor of GTA 6, shoot some people, rob some banks and buy GTA 6.",
        ],
    ];

    public function index(): View
    {
        return view('games', ['games' => $this->games]);
    }

    public function show(int $id): View
    {
        if (! array_key_exists($id, $this->games)) {
            abort(404);
        }

        return view('games.show', ['game' => $this->games[$id]]);
    }

    public function discover(Request $request): View
    {
        $search = trim((string) ($request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ])['search'] ?? ''));
        $error = null;
        $games = collect();

        try {
            $games = Http::acceptJson()
                ->timeout(10)
                ->get('https://www.freetogame.com/api/games?sort-by=release-date')
                ->throw()
                ->collect()
                ->filter(function (mixed $game) use ($search): bool {
                    if (! is_array($game)) {
                        return false;
                    }

                    if ($search === '') {
                        return true;
                    }

                    $searchableText = implode(' ', array_filter([
                        $game['title'] ?? null,
                        $game['genre'] ?? null,
                        $game['short_description'] ?? null,
                        $game['developer'] ?? null,
                    ], 'is_string'));

                    return str_contains(strtolower($searchableText), strtolower($search));
                })
                ->take(24)
                ->values();
        } catch (ConnectionException|RequestException) {
            $error = 'Game discovery is currently unavailable. Please try again later.';
        }

        return view('games.discover', compact('games', 'search', 'error'));
    }
}
