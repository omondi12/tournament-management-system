@extends('layouts.app')

@section('title', 'Match Details - Tournament System')

@section('content')
<div class="mb-6">
    <a href="{{ route('matches.index') }}" class="text-indigo-600 hover:text-indigo-800">
        <i class="fas fa-arrow-left mr-2"></i>Back to Matches
    </a>
</div>

<div class="max-w-4xl mx-auto">
    <!-- Match Header -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-6">
        <div class="text-center mb-6">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Match Details</h1>
            <p class="text-gray-500">{{ $match->match_date->format('F d, Y - h:i A') }}</p>
        </div>

        <!-- Match Visualization -->
        <div class="grid grid-cols-3 gap-4 items-center mb-6">
            <!-- Team 1 -->
            <div class="text-center">
                <div class="bg-blue-100 rounded-lg p-6 mb-3">
                    <h2 class="text-2xl font-bold text-blue-800 mb-2">{{ $match->team1->name }}</h2>
                    <p class="text-sm text-blue-600">{{ $match->team1->points }} pts</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-sm text-gray-600 mb-1">Player</p>
                    <p class="font-semibold text-gray-900">{{ $match->team1Player->name }}</p>
                    <p class="text-xs text-gray-500">{{ $match->team1Player->points }} pts</p>
                </div>
            </div>

            <!-- VS and Score -->
            <div class="text-center">
                <div class="bg-gray-100 rounded-lg p-6">
                    <p class="text-gray-500 text-sm mb-2">Score</p>
                    <p class="text-4xl font-bold text-gray-900">
                        {{ $match->team1_score }} - {{ $match->team2_score }}
                    </p>
                    <p class="text-gray-400 text-xl mt-2">VS</p>
                </div>
            </div>

            <!-- Team 2 -->
            <div class="text-center">
                <div class="bg-red-100 rounded-lg p-6 mb-3">
                    <h2 class="text-2xl font-bold text-red-800 mb-2">{{ $match->team2->name }}</h2>
                    <p class="text-sm text-red-600">{{ $match->team2->points }} pts</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-sm text-gray-600 mb-1">Player</p>
                    <p class="font-semibold text-gray-900">{{ $match->team2Player->name }}</p>
                    <p class="text-xs text-gray-500">{{ $match->team2Player->points }} pts</p>
                </div>
            </div>
        </div>

        <!-- Current Result -->
        <div class="text-center mb-6">
            @if($match->result === 'pending')
            <span class="px-4 py-2 inline-flex text-sm leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                <i class="fas fa-clock mr-2"></i>Match Pending
            </span>
            @elseif($match->result === 'team1_win')
            <span class="px-4 py-2 inline-flex text-sm leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                <i class="fas fa-trophy mr-2"></i>Winner: {{ $match->team1->name }}
            </span>
            @elseif($match->result === 'team2_win')
            <span class="px-4 py-2 inline-flex text-sm leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                <i class="fas fa-trophy mr-2"></i>Winner: {{ $match->team2->name }}
            </span>
            @else
            <span class="px-4 py-2 inline-flex text-sm leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                <i class="fas fa-handshake mr-2"></i>Match Draw
            </span>
            @endif
        </div>

        @if($match->notes)
        <div class="bg-gray-50 rounded-lg p-4">
            <p class="text-sm text-gray-600 mb-1"><i class="fas fa-sticky-note mr-2"></i>Notes:</p>
            <p class="text-gray-800">{{ $match->notes }}</p>
        </div>
        @endif
    </div>

    <!-- Update Result Form -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-6">
        <h2 class="text-xl font-bold text-gray-900 mb-6">
            <i class="fas fa-edit mr-2"></i>Update Match Result
        </h2>

        <form action="{{ route('matches.update-result', $match) }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="team1_score" class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $match->team1->name }} Score
                    </label>
                    <input type="number" 
                           name="team1_score" 
                           id="team1_score" 
                           min="0"
                           value="{{ old('team1_score', $match->team1_score) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="team2_score" class="block text-sm font-medium text-gray-700 mb-2">
                        {{ $match->team2->name }} Score
                    </label>
                    <input type="number" 
                           name="team2_score" 
                           id="team2_score" 
                           min="0"
                           value="{{ old('team2_score', $match->team2_score) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="mb-6">
                <label for="result" class="block text-sm font-medium text-gray-700 mb-2">
                    Result <span class="text-red-500">*</span>
                </label>
                <select name="result" 
                        id="result" 
                        required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    <option value="">Select Result</option>
                    <option value="team1_win" {{ $match->result === 'team1_win' ? 'selected' : '' }}>
                        {{ $match->team1->name }} Wins
                    </option>
                    <option value="team2_win" {{ $match->result === 'team2_win' ? 'selected' : '' }}>
                        {{ $match->team2->name }} Wins
                    </option>
                    <option value="draw" {{ $match->result === 'draw' ? 'selected' : '' }}>
                        Draw
                    </option>
                </select>
            </div>

            @if($autoAllocate == 1)
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <div class="flex items-center">
                    <i class="fas fa-info-circle text-blue-500 mr-3"></i>
                    <p class="text-sm text-blue-700">
                        <strong>Auto-allocation is enabled.</strong> Points will be automatically allocated when you update the result.
                    </p>
                </div>
            </div>
            @endif

            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-medium">
                <i class="fas fa-save mr-2"></i>Update Result
            </button>
        </form>
    </div>

    <!-- Manual Point Allocation -->
    @if($autoAllocate == 0 && $match->result !== 'pending')
    <div class="bg-white rounded-lg shadow-md p-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">
            <i class="fas fa-coins mr-2"></i>Allocate Points
        </h2>

        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
            <div class="flex">
                <i class="fas fa-exclamation-triangle text-yellow-500 mt-1 mr-3"></i>
                <div class="text-sm text-yellow-700">
                    <p class="font-semibold mb-1">Manual Point Allocation</p>
                    <p>Auto-allocation is disabled. Click the button below to manually allocate points based on the match result.</p>
                </div>
            </div>
        </div>

        <form action="{{ route('matches.allocate-points', $match) }}" method="POST">
            @csrf
            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium">
                <i class="fas fa-hand-holding-usd mr-2"></i>Allocate Points Now
            </button>
        </form>
    </div>
    @endif
</div>
@endsection
