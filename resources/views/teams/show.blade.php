@extends('layouts.app')

@section('title', $team->name . ' - Tournament System')

@section('content')
<div class="mb-6">
    <a href="{{ route('teams.index') }}" class="text-indigo-600 hover:text-indigo-800">
        <i class="fas fa-arrow-left mr-2"></i>Back to Teams
    </a>
</div>

<div class="bg-white rounded-lg shadow-md p-8 mb-6">
    <div class="flex justify-between items-start mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $team->name }}</h1>
            <p class="text-gray-600 mt-2">{{ $team->description }}</p>
        </div>
        <div class="text-right">
            <div class="bg-indigo-100 text-indigo-800 px-4 py-2 rounded-lg inline-block mb-2">
                <span class="text-2xl font-bold">{{ $team->points }}</span>
                <span class="text-sm ml-1">points</span>
            </div>
            <div class="text-sm text-gray-600">
                {{ $team->wins }}W - {{ $team->draws }}D - {{ $team->losses }}L
            </div>
        </div>
    </div>

    <div class="border-t pt-6">
        <h2 class="text-xl font-bold text-gray-900 mb-4">
            Team Members 
            <span class="text-sm font-normal {{ $team->members->count() >= 5 ? 'text-green-600' : 'text-yellow-600' }}">
                ({{ $team->members->count() }}/5)
            </span>
        </h2>

        @if($team->members->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            @foreach($team->members as $member)
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-user text-indigo-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">
                            {{ $member->name }}
                            @if($member->is_team_leader)
                            <i class="fas fa-crown text-yellow-500 ml-2" title="Team Leader"></i>
                            @endif
                        </p>
                        <p class="text-sm text-gray-500">{{ $member->email }}</p>
                        <p class="text-sm text-gray-600 mt-1">
                            <i class="fas fa-star text-yellow-500 mr-1"></i>{{ $member->points }} points
                        </p>
                    </div>
                </div>
                <form action="{{ route('teams.remove-member', [$team, $member]) }}" method="POST" onsubmit="return confirm('Remove this member from the team?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-800">
                        <i class="fas fa-times-circle text-xl"></i>
                    </button>
                </form>
            </div>
            @endforeach
        </div>
        @else
        <div class="bg-gray-50 rounded-lg p-8 text-center mb-6">
            <i class="fas fa-user-friends text-4xl text-gray-300 mb-3"></i>
            <p class="text-gray-500">No members yet. Add members below.</p>
        </div>
        @endif

        @if($team->members->count() < 5)
        <div class="border-t pt-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Add New Member</h3>
            
            <form action="{{ route('teams.add-member', $team) }}" method="POST" class="space-y-6">
                @csrf

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                    <p class="text-sm text-blue-700">
                        <i class="fas fa-info-circle mr-2"></i>
                        You can either select an existing user or create a new one.
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Select Existing User
                    </label>
                    <select name="user_id" id="user_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        <option value="">-- Or create new user below --</option>
                        @foreach($availableUsers as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="new_user_name" class="block text-sm font-medium text-gray-700 mb-2">
                            Or New User Name
                        </label>
                        <input type="text" 
                               name="new_user_name" 
                               id="new_user_name"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
                               placeholder="Enter name">
                    </div>
                    <div>
                        <label for="new_user_email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email
                        </label>
                        <input type="email" 
                               name="new_user_email" 
                               id="new_user_email"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
                               placeholder="Enter email">
                    </div>
                </div>

                @if(!$team->hasLeader())
                <div class="flex items-center">
                    <input type="checkbox" 
                           name="is_leader" 
                           id="is_leader" 
                           value="1"
                           class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                    <label for="is_leader" class="ml-2 block text-sm text-gray-700">
                        Make this member the team leader
                        <i class="fas fa-crown text-yellow-500 ml-1"></i>
                    </label>
                </div>
                @endif

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-medium">
                    <i class="fas fa-user-plus mr-2"></i>Add Member
                </button>
            </form>
        </div>
        @else
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-500 text-xl mr-3"></i>
                <p class="text-green-700 font-semibold">
                    Team is complete with 5 members!
                </p>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
