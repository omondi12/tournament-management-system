@extends('layouts.app')

@section('title', 'Teams - Tournament System')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Teams</h1>
        <p class="text-gray-600 mt-1">Manage tournament teams</p>
    </div>
    <a href="{{ route('teams.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg inline-flex items-center">
        <i class="fas fa-plus mr-2"></i>Create Team
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($teams as $team)
    <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h3 class="text-xl font-bold text-gray-900">{{ $team->name }}</h3>
                <p class="text-sm text-gray-500 mt-1">{{ $team->description }}</p>
            </div>
            <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm font-semibold">
                {{ $team->points }} pts
            </span>
        </div>

        <div class="space-y-2 mb-4">
            <div class="flex justify-between text-sm">
                <span class="text-gray-600">Members:</span>
                <span class="font-semibold {{ $team->members_count >= 5 ? 'text-green-600' : 'text-yellow-600' }}">
                    {{ $team->members_count }}/5
                </span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-gray-600">Record:</span>
                <span class="font-semibold text-gray-900">
                    {{ $team->wins }}W - {{ $team->draws }}D - {{ $team->losses }}L
                </span>
            </div>
            @if($team->leader)
            <div class="flex items-center text-sm mt-2">
                <i class="fas fa-crown text-yellow-500 mr-2"></i>
                <span class="text-gray-600">Leader:</span>
                <span class="ml-2 font-semibold text-gray-900">{{ $team->leader->name }}</span>
            </div>
            @endif
        </div>

        <div class="flex space-x-2">
            <a href="{{ route('teams.show', $team) }}" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded text-center text-sm">
                <i class="fas fa-eye mr-1"></i>View
            </a>
            <form action="{{ route('teams.destroy', $team) }}" method="POST" class="flex-1" onsubmit="return confirm('Are you sure you want to delete this team?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm">
                    <i class="fas fa-trash mr-1"></i>Delete
                </button>
            </form>
        </div>
    </div>
    @empty
    <div class="col-span-full">
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <i class="fas fa-users text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No Teams Yet</h3>
            <p class="text-gray-500 mb-6">Create your first team to get started</p>
            <a href="{{ route('teams.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg inline-flex items-center">
                <i class="fas fa-plus mr-2"></i>Create Team
            </a>
        </div>
    </div>
    @endforelse
</div>
@endsection
