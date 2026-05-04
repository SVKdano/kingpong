<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CPlayer;

class PlayerController extends Controller
{
    public function index(Request $request)
    {
        // Get distinct main teams
        $teams = CPlayer::select('main_team')->distinct()->pluck('main_team');

        // Check if user selected a team
        $selectedTeam = $request->get('team');

        // Get players (filter by selected team if provided)
        $players = CPlayer::when($selectedTeam, function ($query, $selectedTeam) {
            $query->where('main_team', $selectedTeam);
        })->get();

        return view('components.players.index', compact('teams', 'players', 'selectedTeam'));
    }
}
