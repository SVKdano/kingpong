<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\CTeam;
use Illuminate\Http\Request;

class LeagueController extends Controller
{
    public function index($league)
    {
        $teams = CTeam::where('league', $league)
            ->orderBy("position", "asc")
            ->get();

        //dd($teams->toArray());

        return view('components.league.index', [
            'teams' => $teams,
            'league' => $league
        ]);
    }
}
