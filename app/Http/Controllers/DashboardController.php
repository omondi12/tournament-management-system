<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\User;
use App\Models\GameMatch;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalTeams = Team::count();
        $totalPlayers = User::where('role', '!=', 'admin')->count();
        $totalMatches = GameMatch::count();
        $pendingMatches = GameMatch::where('result', 'pending')->count();

        // Top teams by points
        $topTeams = Team::orderBy('points', 'desc')->take(5)->get();

        // Top players by points
        $topPlayers = User::where('role', '!=', 'admin')
            ->orderBy('points', 'desc')
            ->take(5)
            ->get();

        // Recent matches
        $recentMatches = GameMatch::with(['team1', 'team2', 'team1Player', 'team2Player'])
            ->orderBy('match_date', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalTeams',
            'totalPlayers',
            'totalMatches',
            'pendingMatches',
            'topTeams',
            'topPlayers',
            'recentMatches'
        ));
    }
}
