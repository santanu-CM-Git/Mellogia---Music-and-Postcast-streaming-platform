@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'My Playlists - ' . \App\Models\SiteSetting::getAppName())

@section('content')
<div class="space-y-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold">My Playlists</h2>
        <a href="{{ route('playlists.create') }}" 
           style="padding: 0.75rem 1.5rem; background-color: #1DB954; color: white; border-radius: 4px; text-decoration: none; font-weight: bold;">
            Create Playlist
        </a>
    </div>

    @if(session('success'))
        <div style="background-color: #1DB954; color: white; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">
            {{ session('success') }}
        </div>
    @endif

    <!-- My Created Playlists -->
    @if($playlists->count() > 0)
    <section>
        <h3 class="text-2xl font-bold mb-4">Created Playlists</h3>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            @foreach($playlists as $playlist)
            <div class="bg-gray-800 p-4 rounded-lg hover:bg-gray-700 transition group">
                <a href="{{ route('playlists.show', $playlist) }}">
                    <div class="relative mb-3">
                        <img src="{{ $playlist->cover_image ? Storage::url($playlist->cover_image) : 'https://via.placeholder.com/300' }}" 
                             alt="{{ $playlist->name }}" 
                             class="w-full aspect-square object-cover rounded">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 rounded transition flex items-center justify-center">
                            <button class="opacity-0 group-hover:opacity-100 bg-green-500 rounded-full p-3 hover:scale-110 transition">
                                <span class="text-black font-bold">▶</span>
                            </button>
                        </div>
                    </div>
                    <h3 class="font-medium truncate">{{ $playlist->name }}</h3>
                    <p class="text-sm text-gray-400 truncate">{{ $playlist->songs_count }} songs</p>
                </a>
                <div class="mt-2 flex items-center justify-between gap-2">
                    @if($playlist->is_public)
                        <span class="text-xs bg-blue-500 px-2 py-1 rounded">Public</span>
                    @else
                        <span class="text-xs bg-gray-600 px-2 py-1 rounded">Private</span>
                    @endif
                    <form method="POST" action="{{ route('playlists.toggle-public', $playlist) }}" style="display: inline;" onclick="event.stopPropagation();">
                        @csrf
                        <button type="submit" 
                                class="text-xs px-2 py-1 rounded {{ $playlist->is_public ? 'bg-red-500 hover:bg-red-600' : 'bg-green-500 hover:bg-green-600' }} text-white transition"
                                title="{{ $playlist->is_public ? 'Make Private' : 'Make Public' }}">
                            {{ $playlist->is_public ? '🔒' : '🌐' }}
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Saved Playlists -->
    @if($savedPlaylists->count() > 0)
    <section>
        <h3 class="text-2xl font-bold mb-4">Saved Playlists</h3>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            @foreach($savedPlaylists as $playlist)
            <a href="{{ route('playlists.show', $playlist) }}" class="bg-gray-800 p-4 rounded-lg hover:bg-gray-700 transition group">
                <div class="relative mb-3">
                    <img src="{{ $playlist->cover_image ? Storage::url($playlist->cover_image) : 'https://via.placeholder.com/300' }}" 
                         alt="{{ $playlist->name }}" 
                         class="w-full aspect-square object-cover rounded">
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 rounded transition flex items-center justify-center">
                        <button class="opacity-0 group-hover:opacity-100 bg-green-500 rounded-full p-3 hover:scale-110 transition">
                            <span class="text-black font-bold">▶</span>
                        </button>
                    </div>
                </div>
                <h3 class="font-medium truncate">{{ $playlist->name }}</h3>
                <p class="text-sm text-gray-400 truncate">By {{ $playlist->user->name }} • {{ $playlist->songs_count }} songs</p>
            </a>
            @endforeach
        </div>
    </section>
    @endif

    @if($playlists->count() === 0 && $savedPlaylists->count() === 0)
    <div class="text-center py-12">
        <p class="text-gray-400 mb-4">You don't have any playlists yet.</p>
        <a href="{{ route('playlists.create') }}" 
           style="display: inline-block; padding: 0.75rem 2rem; background-color: #1DB954; color: white; border-radius: 4px; text-decoration: none; font-weight: bold;">
            Create Your First Playlist
        </a>
    </div>
    @endif
</div>
@endsection

