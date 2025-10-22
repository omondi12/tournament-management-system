@extends('layouts.app')

@section('title', 'Settings - Tournament System')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Settings</h1>
    <p class="text-gray-600 mt-1">Configure tournament system settings</p>
</div>

<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-8">
        <form action="{{ route('settings.update') }}" method="POST">
            @csrf

            <!-- Auto Allocate Points -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Auto-Allocate Points</h3>
                        <p class="text-sm text-gray-600 mt-1">Automatically allocate points when match results are updated</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="hidden" name="auto_allocate_points" value="0">
                        <input type="checkbox" 
                               name="auto_allocate_points" 
                               value="1" 
                               {{ $autoAllocate == 1 ? 'checked' : '' }}
                               class="sr-only peer">
                        <div class="w-14 h-7 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-indigo-600"></div>
                    </label>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex">
                        <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
                        <div class="text-sm text-blue-700">
                            <p class="font-semibold mb-1">How Auto-Allocation Works:</p>
                            <ul class="list-disc list-inside space-y-1">
                                <li><strong>Enabled:</strong> Points are automatically allocated when you update match results</li>
                                <li><strong>Disabled:</strong> You must manually allocate points after updating results</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t pt-8 mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-6">Points Configuration</h3>

                <!-- Points for Win -->
                <div class="mb-6">
                    <label for="points_for_win" class="block text-sm font-medium text-gray-700 mb-2">
                        Points for Win <span class="text-red-500">*</span>
                    </label>
                    <input type="number" 
                           name="points_for_win" 
                           id="points_for_win" 
                           min="1"
                           required
                           value="{{ old('points_for_win', $pointsForWin) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 @error('points_for_win') border-red-500 @enderror">
                    <p class="text-sm text-gray-500 mt-1">
                        <i class="fas fa-trophy text-yellow-500 mr-1"></i>
                        Points awarded to both the winning team and player
                    </p>
                    @error('points_for_win')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Points for Draw -->
                <div class="mb-6">
                    <label for="points_for_draw" class="block text-sm font-medium text-gray-700 mb-2">
                        Points for Draw <span class="text-red-500">*</span>
                    </label>
                    <input type="number" 
                           name="points_for_draw" 
                           id="points_for_draw" 
                           min="0"
                           required
                           value="{{ old('points_for_draw', $pointsForDraw) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 @error('points_for_draw') border-red-500 @enderror">
                    <p class="text-sm text-gray-500 mt-1">
                        <i class="fas fa-handshake text-blue-500 mr-1"></i>
                        Points awarded to both teams and both players when a match is drawn
                    </p>
                    @error('points_for_draw')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Points Breakdown Example -->
            <div class="bg-gray-50 rounded-lg p-6 mb-8">
                <h4 class="font-semibold text-gray-900 mb-3">
                    <i class="fas fa-chart-bar mr-2"></i>Points Breakdown Example
                </h4>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between items-center p-2 bg-white rounded">
                        <span class="text-gray-700">
                            <i class="fas fa-trophy text-green-500 mr-2"></i>Team/Player Wins
                        </span>
                        <span class="font-bold text-green-600">+<span id="win-points-display">{{ $pointsForWin }}</span> points</span>
                    </div>
                    <div class="flex justify-between items-center p-2 bg-white rounded">
                        <span class="text-gray-700">
                            <i class="fas fa-handshake text-blue-500 mr-2"></i>Match Draws (both sides)
                        </span>
                        <span class="font-bold text-blue-600">+<span id="draw-points-display">{{ $pointsForDraw }}</span> points each</span>
                    </div>
                    <div class="flex justify-between items-center p-2 bg-white rounded">
                        <span class="text-gray-700">
                            <i class="fas fa-times text-red-500 mr-2"></i>Team/Player Loses
                        </span>
                        <span class="font-bold text-red-600">0 points</span>
                    </div>
                </div>
            </div>

            <!-- Save Button -->
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-medium">
                <i class="fas fa-save mr-2"></i>Save Settings
            </button>
        </form>
    </div>

    <!-- Additional Info -->
    <div class="mt-6 bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
            <i class="fas fa-question-circle text-indigo-600 mr-2"></i>About Points System
        </h3>
        <div class="space-y-3 text-sm text-gray-700">
            <p>
                <strong>How Points Work:</strong> When a match is completed, points are awarded to both the team and the individual player who participated in the match.
            </p>
            <p>
                <strong>Wins:</strong> The winning team and player each receive the full amount of win points.
            </p>
            <p>
                <strong>Draws:</strong> Both teams and both players receive draw points.
            </p>
            <p>
                <strong>Losses:</strong> No points are awarded to the losing team or player, but match statistics are still tracked.
            </p>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Update points display in real-time
    document.getElementById('points_for_win').addEventListener('input', function() {
        document.getElementById('win-points-display').textContent = this.value;
    });

    document.getElementById('points_for_draw').addEventListener('input', function() {
        document.getElementById('draw-points-display').textContent = this.value;
    });
</script>
@endsection
