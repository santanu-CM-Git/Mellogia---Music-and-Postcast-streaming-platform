@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'Artist Dashboard')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold mb-2">Artist Dashboard</h1>
            <p class="text-gray-400">Manage your music and albums</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('artist-dashboard.songs.create') }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition">
                Upload Song
            </a>
            <a href="{{ route('artist-dashboard.albums.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition">
                Create Album
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-gray-800 p-6 rounded-lg">
            <div class="text-gray-400 text-sm mb-2">Total Songs</div>
            <div class="text-3xl font-bold">{{ $stats['songs_count'] }}</div>
        </div>
        <div class="bg-gray-800 p-6 rounded-lg">
            <div class="text-gray-400 text-sm mb-2">Total Albums</div>
            <div class="text-3xl font-bold">{{ $stats['albums_count'] }}</div>
        </div>
        <div class="bg-gray-800 p-6 rounded-lg">
            <div class="text-gray-400 text-sm mb-2">Total Plays</div>
            <div class="text-3xl font-bold">{{ number_format($stats['total_plays']) }}</div>
        </div>
        <div class="bg-gray-800 p-6 rounded-lg">
            <div class="text-gray-400 text-sm mb-2">Public Songs</div>
            <div class="text-3xl font-bold">{{ $stats['public_songs'] }}</div>
        </div>
    </div>

    <!-- Recent Songs -->
    <div class="bg-gray-800 rounded-lg p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Recent Songs</h2>
            <a href="{{ route('artist-dashboard.songs') }}" class="text-green-500 hover:text-green-400 text-sm">View All</a>
        </div>
        @if($recentSongs->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-700 text-left text-gray-400 text-sm">
                        <th class="pb-3">Title</th>
                        <th class="pb-3">Album</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3">Plays</th>
                        <th class="pb-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentSongs as $song)
                    <tr class="border-b border-gray-700 hover:bg-gray-700 transition">
                        <td class="py-3">
                            <div class="flex items-center gap-3">
                                @if($song->cover_image)
                                <img src="{{ Storage::url($song->cover_image) }}" alt="{{ $song->title }}" class="w-10 h-10 rounded object-cover">
                                @else
                                <div class="w-10 h-10 rounded bg-gray-700 flex items-center justify-center">
                                    <span class="text-gray-500">♪</span>
                                </div>
                                @endif
                                <div>
                                    <div class="font-medium">{{ $song->title }}</div>
                                    <div class="text-sm text-gray-400">{{ $artist->name }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 text-gray-400">{{ $song->album?->title ?? '-' }}</td>
                        <td class="py-3">
                            @if($song->is_public)
                            <span class="px-2 py-1 bg-green-500/20 text-green-500 rounded text-xs">Public</span>
                            @else
                            <span class="px-2 py-1 bg-gray-500/20 text-gray-400 rounded text-xs">Private</span>
                            @endif
                        </td>
                        <td class="py-3 text-gray-400">{{ number_format($song->plays_count) }}</td>
                        <td class="py-3">
                            <div class="flex gap-2">
                                <a href="{{ route('artist-dashboard.songs.edit', $song) }}" class="text-blue-400 hover:text-blue-300 text-sm">Edit</a>
                                <form action="{{ route('artist-dashboard.songs.destroy', $song) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 text-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p class="text-gray-400 text-center py-8">No songs yet. <a href="{{ route('artist-dashboard.songs.create') }}" class="text-green-500 hover:text-green-400">Upload your first song</a></p>
        @endif
    </div>

    <!-- Recent Albums -->
    <div class="bg-gray-800 rounded-lg p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Recent Albums</h2>
            <a href="{{ route('artist-dashboard.albums') }}" class="text-green-500 hover:text-green-400 text-sm">View All</a>
        </div>
        @if($recentAlbums->count() > 0)
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
            @foreach($recentAlbums as $album)
            <a href="{{ route('artist-dashboard.albums.edit', $album) }}" class="bg-gray-700 p-4 rounded-lg hover:bg-gray-600 transition group">
                <div class="relative mb-3">
                    <img src="{{ $album->cover_image ? Storage::url($album->cover_image) : 'https://via.placeholder.com/300' }}" 
                         alt="{{ $album->title }}" 
                         class="w-full aspect-square object-cover rounded">
                </div>
                <h3 class="font-medium truncate">{{ $album->title }}</h3>
                <p class="text-sm text-gray-400">{{ $album->songs()->count() }} songs</p>
            </a>
            @endforeach
        </div>
        @else
        <p class="text-gray-400 text-center py-8">No albums yet. <a href="{{ route('artist-dashboard.albums.create') }}" class="text-green-500 hover:text-green-400">Create your first album</a></p>
        @endif
    </div>
</div>
@endsection

