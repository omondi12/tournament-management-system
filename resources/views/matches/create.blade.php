@extends('layouts.app')

@section('title', 'Create Match - Tournament System')

@section('content')
<div class="mb-6">
    <a href="{{ route('matches.index') }}" class="text-indigo-600 hover:text-indigo-800">
        <i class="fas fa-arrow-left mr-2"></i>Back to Matches
    </a>
</div>

<div class="max-w-3xl mx-auto bg-white rounded-lg shadow-md p-8">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Create New Match</h1>

    @if($teams->count() < 2)
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
        <div class="flex">
            <i class="fas fa-exclamation-triangle text-yellow-500 mt-1 mr-3"></i>
            <div class="text-sm text-yellow-700">
                <p class="font-semibold mb-1">Not enough teams!</p>
                <p>You need at least 2 teams with 5 members each to create a match.</p>
                <a href="{{ route('teams.create') }}" class="text-yellow-800 underline">Create a team</a>
            </div>
        </div>
    </div>
    @else
    <form action="{{ route('matches.store') }}" method="POST">
        @csrf
        
        <!-- Team 1 Selection -->
        <div class="mb-6">
            <label for="team1_id" class="block text-sm font-medium text-gray-700 mb-2">
                Team 1 <span class="text-red-500">*</span>
            </label>
            <select name="team1_id" 
                    id="team1_id" 
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 @error('team1_id') border-red-500 @enderror">
                <option value="">Select Team 1</option>
                @foreach($teams as $team)
                <option value="{{ $team->id }}" {{ old('team1_id') == $team->id ? 'selected' : '' }}>
                    {{ $team->name }} ({{ $team->points }} pts)
                </option>
                @endforeach
            </select>
            @error('team1_id')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Team 1 Player Selection -->
        <div class="mb-6">
            <label for="team1_player_id" class="block text-sm font-medium text-gray-700 mb-2">
                Team 1 Player <span class="text-red-500">*</span>
            </label>
            <select name="team1_player_id" 
                    id="team1_player_id" 
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 @error('team1_player_id') border-red-500 @enderror">
                <option value="">Select a team first</option>
            </select>
            @error('team1_player_id')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="border-t border-gray-200 my-6"></div>

        <!-- Team 2 Selection -->
        <div class="mb-6">
            <label for="team2_id" class="block text-sm font-medium text-gray-700 mb-2">
                Team 2 <span class="text-red-500">*</span>
            </label>
            <select name="team2_id" 
                    id="team2_id" 
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 @error('team2_id') border-red-500 @enderror">
                <option value="">Select Team 2</option>
                @foreach($teams as $team)
                <option value="{{ $team->id }}" {{ old('team2_id') == $team->id ? 'selected' : '' }}>
                    {{ $team->name }} ({{ $team->points }} pts)
                </option>
                @endforeach
            </select>
            @error('team2_id')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Team 2 Player Selection -->
        <div class="mb-6">
            <label for="team2_player_id" class="block text-sm font-medium text-gray-700 mb-2">
                Team 2 Player <span class="text-red-500">*</span>
            </label>
            <select name="team2_player_id" 
                    id="team2_player_id" 
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 @error('team2_player_id') border-red-500 @enderror">
                <option value="">Select a team first</option>
            </select>
            @error('team2_player_id')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="border-t border-gray-200 my-6"></div>

        <!-- Match Date -->
        <div class="mb-6">
            <label for="match_date" class="block text-sm font-medium text-gray-700 mb-2">
                Match Date & Time
            </label>
            <input type="datetime-local" 
                   name="match_date" 
                   id="match_date"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
                   value="{{ old('match_date', now()->format('Y-m-d\TH:i')) }}">
        </div>

        <!-- Notes -->
        <div class="mb-6">
            <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                Notes
            </label>
            <textarea name="notes" 
                      id="notes" 
                      rows="3"
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
                      placeholder="Additional match notes (optional)">{{ old('notes') }}</textarea>
        </div>

        <div class="flex space-x-4">
            <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-medium">
                <i class="fas fa-save mr-2"></i>Create Match
            </button>
            <a href="{{ route('matches.index') }}" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-700 px-6 py-3 rounded-lg font-medium text-center">
                <i class="fas fa-times mr-2"></i>Cancel
            </a>
        </div>
    </form>
    @endif
</div>

@endsection

@section('scripts')
<script>
    // Load team members when team is selected
    document.getElementById('team1_id').addEventListener('change', function() {
        loadTeamMembers(this.value, 'team1_player_id');
    });

    document.getElementById('team2_id').addEventListener('change', function() {
        loadTeamMembers(this.value, 'team2_player_id');
    });

    function loadTeamMembers(teamId, selectId) {
        const select = document.getElementById(selectId);
        select.innerHTML = '<option value="">Loading...</option>';

        if (!teamId) {
            select.innerHTML = '<option value="">Select a team first</option>';
            return;
        }

        fetch(`/api/team-members/${teamId}`)
            .then(response => response.json())
            .then(members => {
                select.innerHTML = '<option value="">Select Player</option>';
                members.forEach(member => {
                    const option = document.createElement('option');
                    option.value = member.id;
                    option.textContent = `${member.name} (${member.points} pts)`;
                    if (member.is_team_leader) {
                        option.textContent += ' 👑';
                    }
                    select.appendChild(option);
                });
            })
            .catch(error => {
                console.error('Error:', error);
                select.innerHTML = '<option value="">Error loading members</option>';
            });
    }
</script>
@endsection
