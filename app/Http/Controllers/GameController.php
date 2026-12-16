<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Contracts\View\View;

class GameController extends Controller
{
    public function index(): View
    {
        $games = Game::query()
            ->orderBy('time')
            ->orderBy('field')
            ->get();

        $schoolName = auth()->user()->name;

        return view('dashboard', [
            'games' => $games,
            'schoolGames' => $games->filter(
                fn (Game $game): bool => str_contains(
                    mb_strtolower($game->opponents),
                    mb_strtolower($schoolName),
                ),
            )->values(),
        ]);
    }
}
