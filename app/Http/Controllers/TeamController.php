<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::withCount('members')->with('leader')->get();
        return view('teams.index', compact('teams'));
    }

    public function create()
    {
        return view('teams.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:teams|max:255',
            'description' => 'nullable|string',
        ]);

        $team = Team::create($request->only('name', 'description'));

        return redirect()->route('teams.show', $team)
            ->with('success', 'Team created successfully!');
    }

    public function show(Team $team)
    {
        $team->load('members', 'leader');
        $availableUsers = User::whereNull('team_id')->where('role', '!=', 'admin')->get();
        
        return view('teams.show', compact('team', 'availableUsers'));
    }

    public function addMember(Request $request, Team $team)
    {
        $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'new_user_name' => 'nullable|required_without:user_id|string|max:255',
            'new_user_email' => 'nullable|required_without:user_id|email|unique:users,email',
            'is_leader' => 'boolean',
        ]);

        if ($team->isFull()) {
            return back()->with('error', 'Team is already full (5 members maximum).');
        }

        if ($request->is_leader && $team->hasLeader()) {
            return back()->with('error', 'Team already has a leader.');
        }

        if ($request->user_id) {
            $user = User::find($request->user_id);
        } else {
            $user = User::create([
                'name' => $request->new_user_name,
                'email' => $request->new_user_email,
                'password' => Hash::make('password123'),
                'role' => 'member',
            ]);
        }

        $user->update([
            'team_id' => $team->id,
            'is_team_leader' => $request->is_leader ?? false,
        ]);

        return back()->with('success', 'Member added to team successfully!');
    }

    public function removeMember(Team $team, User $user)
    {
        $user->update([
            'team_id' => null,
            'is_team_leader' => false,
        ]);

        return back()->with('success', 'Member removed from team successfully!');
    }

    public function destroy(Team $team)
    {
        $team->members()->update(['team_id' => null, 'is_team_leader' => false]);
        $team->delete();

        return redirect()->route('teams.index')
            ->with('success', 'Team deleted successfully!');
    }
}
