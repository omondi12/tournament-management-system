<?php

namespace App\Http\Controllers;

use App\Models\GameMatch;
use App\Models\Team;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    public function index()
    {
        $matches = GameMatch::with(['team1', 'team2', 'team1Player', 'team2Player'])
            ->orderBy('match_date', 'desc')
            ->get();
        
        return view('matches.index', compact('matches'));
    }

    public function create()
    {
        $teams = Team::has('members', '>=', 5)->get();
        return view('matches.create', compact('teams'));
    }

    public function getTeamMembers($teamId)
    {
        $members = User::where('team_id', $teamId)->get();
        return response()->json($members);
    }

    public function store(Request $request)
    {
        $request->validate([
            'team1_id' => 'required|exists:teams,id|different:team2_id',
            'team2_id' => 'required|exists:teams,id',
            'team1_player_id' => 'required|exists:users,id',
            'team2_player_id' => 'required|exists:users,id',
            'match_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $match = GameMatch::create([
            'team1_id' => $request->team1_id,
            'team2_id' => $request->team2_id,
            'team1_player_id' => $request->team1_player_id,
            'team2_player_id' => $request->team2_player_id,
            'match_date' => $request->match_date ?? now(),
            'notes' => $request->notes,
            'result' => 'pending',
        ]);

        return redirect()->route('matches.show', $match)
            ->with('success', 'Match created successfully!');
    }

    public function show(GameMatch $match)
    {
        $match->load(['team1', 'team2', 'team1Player', 'team2Player']);
        $autoAllocate = Setting::get('auto_allocate_points', 0);
        
        return view('matches.show', compact('match', 'autoAllocate'));
    }

    public function updateResult(Request $request, GameMatch $match)
    {
        $request->validate([
            'result' => 'required|in:team1_win,team2_win,draw',
            'team1_score' => 'nullable|integer|min:0',
            'team2_score' => 'nullable|integer|min:0',
        ]);

        $match->update([
            'result' => $request->result,
            'team1_score' => $request->team1_score ?? 0,
            'team2_score' => $request->team2_score ?? 0,
        ]);

        $autoAllocate = Setting::get('auto_allocate_points', 0);
        
        if ($autoAllocate == 1) {
            $this->allocatePoints($match);
        }

        return back()->with('success', 'Match result updated successfully!');
    }

    public function allocatePoints(GameMatch $match)
    {
        if ($match->result === 'pending') {
            return back()->with('error', 'Cannot allocate points for pending matches.');
        }

        $winPoints = (int) Setting::get('points_for_win', 3);
        $drawPoints = (int) Setting::get('points_for_draw', 1);

        $team1 = $match->team1;
        $team2 = $match->team2;
        $player1 = $match->team1Player;
        $player2 = $match->team2Player;

        if ($match->result === 'team1_win') {
            $team1->increment('points', $winPoints);
            $team1->increment('wins');
            $player1->increment('points', $winPoints);
            $team2->increment('losses');
        } elseif ($match->result === 'team2_win') {
            $team2->increment('points', $winPoints);
            $team2->increment('wins');
            $player2->increment('points', $winPoints);
            $team1->increment('losses');
        } elseif ($match->result === 'draw') {
            $team1->increment('points', $drawPoints);
            $team1->increment('draws');
            $player1->increment('points', $drawPoints);
            $team2->increment('points', $drawPoints);
            $team2->increment('draws');
            $player2->increment('points', $drawPoints);
        }

        return back()->with('success', 'Points allocated successfully!');
    }

    public function destroy(GameMatch $match)
    {
        $match->delete();
        return redirect()->route('matches.index')
            ->with('success', 'Match deleted successfully!');
    }
}
