<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GamePagesTest extends TestCase
{
    public function test_it_shows_the_existing_games_and_game_details(): void
    {
        $this->get('/games')
            ->assertOk()
            ->assertSee('GTA 6')
            ->assertSee('Minecraft')
            ->assertSee('Fortnite')
            ->assertSee('Microsoft flight simulator')
            ->assertSee('GTA 5')
            ->assertSee('Discover');

        $this->get('/games/1')
            ->assertOk()
            ->assertSee('GTA 6')
            ->assertSee('GTA 6 is the greatest game OAT, buy now.')
            ->assertSee('Back to the collection');

        $this->get('/games/999')->assertNotFound();
    }

    public function test_it_searches_discovered_games_from_the_api(): void
    {
        Http::fake([
            'www.freetogame.com/api/games*' => Http::response([
                [
                    'title' => 'Space Adventure',
                    'genre' => 'Shooter',
                    'short_description' => 'Explore the stars.',
                ],
                [
                    'title' => 'Farm Life',
                    'genre' => 'Simulation',
                    'short_description' => 'Grow a garden.',
                ],
            ]),
        ]);

        $this->get('/discover?search=space')
            ->assertOk()
            ->assertSee('Space Adventure')
            ->assertDontSee('Farm Life');

        Http::assertSent(fn (Request $request): bool => str_contains($request->url(), 'sort-by=release-date'));
    }

    public function test_it_shows_a_message_when_the_games_api_is_unavailable(): void
    {
        Http::fake([
            'www.freetogame.com/api/games*' => Http::response([], 503),
        ]);

        $this->get('/discover')
            ->assertOk()
            ->assertSee('Game discovery is currently unavailable. Please try again later.');
    }
}
