@extends('layouts.app')

@section('title', 'Dashboard - Tournament System')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
    <p class="text-gray-600 mt-1">Welcome to the Tournament Management System</p>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                <i class="fas fa-users text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-gray-600 text-sm">Total Teams</p>
                <p class="text-2xl font-bold text-gray-900">{{ $totalTeams }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-100 text-green-600">
                <i class="fas fa-user text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-gray-600 text-sm">Total Players</p>
                <p class="text-2xl font-bold text-gray-900">{{ $totalPlayers }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                <i class="fas fa-gamepad text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-gray-600 text-sm">Total Matches</p>
                <p class="text-2xl font-bold text-gray-900">{{ $totalMatches }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                <i class="fas fa-clock text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-gray-600 text-sm">Pending Matches</p>
                <p class="text-2xl font-bold text-gray-900">{{ $pendingMatches }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Top Teams and Players -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Top Teams -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">
            <i class="fas fa-trophy text-yellow-500 mr-2"></i>Top Teams
        </h2>
        <div class="space-y-3">
            @forelse($topTeams as $index => $team)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-gray-400 mr-3">#{{ $index + 1 }}</span>
                    <div>
                        <p class="font-semibold text-gray-900">{{ $team->name }}</p>
                        <p class="text-sm text-gray-500">W: {{ $team->wins }} | D: {{ $team->draws }} | L: {{ $team->losses }}</p>
                    </div>
                </div>
                <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm font-semibold">
                    {{ $team->points }} pts
                </span>
            </div>
            @empty
            <p class="text-gray-500 text-center py-4">No teams yet</p>
            @endforelse
        </div>
    </div>

    <!-- Top Players -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">
            <i class="fas fa-star text-yellow-500 mr-2"></i>Top Players
        </h2>
        <div class="space-y-3">
            @forelse($topPlayers as $index => $player)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-gray-400 mr-3">#{{ $index + 1 }}</span>
                    <div>
                        <p class="font-semibold text-gray-900">{{ $player->name }}</p>
                        <p class="text-sm text-gray-500">
                            {{ $player->team ? $player->team->name : 'No Team' }}
                            @if($player->is_team_leader)
                            <span class="text-yellow-600"><i class="fas fa-crown text-xs"></i> Leader</span>
                            @endif
                        </p>
                    </div>
                </div>
                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">
                    {{ $player->points }} pts
                </span>
            </div>
            @empty
            <p class="text-gray-500 text-center py-4">No players yet</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Recent Matches -->
<div class="bg-white rounded-lg shadow-md p-6">
    <h2 class="text-xl font-bold text-gray-900 mb-4">
        <i class="fas fa-history text-indigo-600 mr-2"></i>Recent Matches
    </h2>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Match</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Players</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Score</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Result</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($recentMatches as $match)
                <tr>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ $match->team1->name }} vs {{ $match->team2->name }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-900">
                            {{ $match->team1Player->name }} vs {{ $match->team2Player->name }}
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-900">{{ $match->team1_score }} - {{ $match->team2_score }}</div>
                    </td>
                    <td class="px-6 py-4">
                        @if($match->result === 'pending')
                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                            Pending
                        </span>
                        @elseif($match->result === 'team1_win')
                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                            {{ $match->team1->name }}
                        </span>
                        @elseif($match->result === 'team2_win')
                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                            {{ $match->team2->name }}
                        </span>
                        @else
                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                            Draw
                        </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ $match->match_date->format('M d, Y') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">No matches yet</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
