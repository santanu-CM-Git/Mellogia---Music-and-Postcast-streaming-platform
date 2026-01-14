@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('title', $playlist->name . ' - Shared Playlist - ' . \App\Models\SiteSetting::getAppName())

@section('content')
<div class="space-y-8">
    <div style="background-color: #3b82f6; color: white; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">
        <p><strong>🔗 Shared Playlist</strong> - This playlist has been shared with you!</p>
    </div>

    <!-- Playlist Header -->
    <div class="flex items-end space-x-6 pb-6">
        <img src="{{ $playlist->cover_image ? Storage::url($playlist->cover_image) : 'https://via.placeholder.com/300' }}" 
             alt="{{ $playlist->name }}" 
             class="w-64 h-64 rounded object-cover shadow-lg">
        <div class="flex-1">
            <p class="text-sm uppercase tracking-wider mb-2">Playlist</p>
            <h1 class="text-5xl font-bold mb-2">{{ $playlist->name }}</h1>
            <p class="text-gray-400">{{ $playlist->user->name }} • {{ $playlist->songs->count() }} songs</p>
            @if($playlist->description)
            <p class="text-gray-400 mt-2">{{ $playlist->description }}</p>
            @endif
            
            @auth
            <div class="flex gap-2 mt-4">
                @if($isSaved)
                    <form method="POST" action="{{ route('playlists.unsave', $playlist) }}" style="display: inline;">
                        @csrf
                        <button type="submit" 
                                style="padding: 0.5rem 1rem; background-color: #ef4444; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;">
                            Unsave
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('playlists.save', $playlist) }}" style="display: inline;">
                        @csrf
                        <button type="submit" 
                                style="padding: 0.5rem 1rem; background-color: #1DB954; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;">
                            Save Playlist
                        </button>
                    </form>
                @endif
            </div>
            @else
            <div class="mt-4">
                <a href="{{ route('login') }}" 
                   style="display: inline-block; padding: 0.5rem 1rem; background-color: #1DB954; color: white; border-radius: 4px; text-decoration: none; font-weight: bold;">
                    Login to Save This Playlist
                </a>
            </div>
            @endauth
        </div>
    </div>

    <!-- Playlist Songs -->
    @if($playlist->songs->count() > 0)
    <section>
        <div class="space-y-2">
            @foreach($playlist->songs as $index => $song)
            <div class="flex items-center space-x-4 p-3 rounded hover:bg-gray-800 transition group">
                <span class="text-gray-400 w-8 text-center group-hover:hidden">{{ $index + 1 }}</span>
                <button class="text-white hidden group-hover:block w-8 text-center cursor-pointer"
                        onclick="@php $subscriptionRequired = \App\Models\SiteSetting::isSubscriptionRequired(); @endphp @if(!$subscriptionRequired) playSong({{ $song->id }}, '{{ addslashes($song->title) }}', '{{ addslashes($song->artist->name) }}', '{{ $song->cover_image ? Storage::url($song->cover_image) : '' }}') @else @auth @if(auth()->user()->hasActiveSubscription()) playSong({{ $song->id }}, '{{ addslashes($song->title) }}', '{{ addslashes($song->artist->name) }}', '{{ $song->cover_image ? Storage::url($song->cover_image) : '' }}') @else window.location.href='{{ route('subscriptions.index') }}' @endif @else window.location.href='{{ route('login') }}' @endauth @endif">▶</button>
                <img src="{{ $song->cover_image ? Storage::url($song->cover_image) : 'https://via.placeholder.com/50' }}" 
                     alt="{{ $song->title }}" 
                     class="w-12 h-12 rounded object-cover">
                <div class="flex-1">
                    <h3 class="font-medium">{{ $song->title }}</h3>
                    <p class="text-sm text-gray-400">{{ $song->artist->name }}</p>
                </div>
                <span class="text-sm text-gray-400">{{ gmdate('i:s', $song->duration) }}</span>
            </div>
            @endforeach
        </div>
    </section>
    @else
    <p class="text-gray-400">This playlist is empty.</p>
    @endif
</div>
@endsection

