@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'Playlists - Mellogia')

@section('content')
<div class="space-y-8">
    <h1 class="text-4xl font-bold">Public Playlists</h1>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
        @foreach($playlists as $playlist)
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
            <p class="text-sm text-gray-400 truncate">By {{ $playlist->user->name }}</p>
        </a>
        @endforeach
    </div>
    {{ $playlists->links() }}
</div>
@endsection
