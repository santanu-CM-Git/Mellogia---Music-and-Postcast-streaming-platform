@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('title', $album->title . ' - ' . \App\Models\SiteSetting::getAppName())

@section('content')
<div class="space-y-8">
    @if(session('success'))
        <div style="background-color: #1DB954; color: white; padding: 1rem; border-radius: 4px;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Album Header -->
    <div class="flex items-end space-x-6 pb-6">
        <img src="{{ $album->cover_image ? Storage::url($album->cover_image) : 'https://via.placeholder.com/300' }}" 
             alt="{{ $album->title }}" 
             class="w-64 h-64 rounded object-cover shadow-lg">
        <div class="flex-1">
            <p class="text-sm uppercase tracking-wider mb-2">Album</p>
            <h1 class="text-5xl font-bold mb-2">{{ $album->title }}</h1>
            <a href="{{ route('artists.show', $album->artist) }}" class="text-gray-400 hover:text-white transition">
                {{ $album->artist->name }}
            </a>
            @if($album->release_date)
            <p class="text-gray-400 mt-2">{{ $album->release_date->format('F Y') }}</p>
            @endif
            @if($album->description)
            <p class="text-gray-400 mt-4">{{ $album->description }}</p>
            @endif
        </div>
    </div>

    <!-- Album Songs -->
    @if($album->songs->count() > 0)
    <section>
        <h2 class="text-2xl font-bold mb-4">Songs</h2>
        <div class="space-y-2">
            @foreach($album->songs as $index => $song)
            <div class="flex items-center space-x-4 p-3 rounded hover:bg-gray-800 transition group cursor-pointer"
                 onclick="@php $subscriptionRequired = \App\Models\SiteSetting::isSubscriptionRequired(); @endphp @if(!$subscriptionRequired) playSong({{ $song->id }}, '{{ addslashes($song->title) }}', '{{ addslashes($album->artist->name) }}', '{{ $song->cover_image ? Storage::url($song->cover_image) : ($album->cover_image ? Storage::url($album->cover_image) : '') }}') @else @auth @if(auth()->user()->hasActiveSubscription()) playSong({{ $song->id }}, '{{ addslashes($song->title) }}', '{{ addslashes($album->artist->name) }}', '{{ $song->cover_image ? Storage::url($song->cover_image) : ($album->cover_image ? Storage::url($album->cover_image) : '') }}') @else window.location.href='{{ route('subscriptions.index') }}' @endif @else window.location.href='{{ route('login') }}' @endauth @endif">
                <span class="text-gray-400 w-8 text-center group-hover:hidden">{{ $index + 1 }}</span>
                <button class="text-white hidden group-hover:block w-8 text-center">▶</button>
                <img src="{{ $song->cover_image ? Storage::url($song->cover_image) : ($album->cover_image ? Storage::url($album->cover_image) : 'https://via.placeholder.com/50') }}" 
                     alt="{{ $song->title }}" 
                     class="w-12 h-12 rounded object-cover">
                <div class="flex-1">
                    <h3 class="font-medium">{{ $song->title }}</h3>
                    <p class="text-sm text-gray-400">{{ gmdate('i:s', $song->duration) }}</p>
                </div>
                @auth
                <div class="flex gap-2 items-center">
                    @if(isset($userPlaylists) && $userPlaylists->count() > 0)
                    <select onchange="handlePlaylistAction({{ $song->id }}, this.value, this)" 
                            onclick="event.stopPropagation();"
                            class="text-xs bg-gray-700 text-white border-none rounded px-2 py-1 cursor-pointer">
                        <option value="">Playlist</option>
                        @foreach($userPlaylists as $playlist)
                            @php
                                $songInPlaylist = $playlist->songs->contains('id', $song->id);
                            @endphp
                            @if($songInPlaylist)
                                <option value="remove_{{ $playlist->id }}" style="color: #ef4444;">✓ Remove from {{ $playlist->name }}</option>
                            @else
                                <option value="add_{{ $playlist->id }}">+ Add to {{ $playlist->name }}</option>
                            @endif
                        @endforeach
                    </select>
                    @elseif(auth()->user()->playlists->count() > 0)
                    <select onchange="addToPlaylist({{ $song->id }}, this.value)" 
                            onclick="event.stopPropagation();"
                            class="text-xs bg-gray-700 text-white border-none rounded px-2 py-1 cursor-pointer">
                        <option value="">Add to Playlist</option>
                        @foreach(auth()->user()->playlists as $playlist)
                        <option value="{{ $playlist->id }}">{{ $playlist->name }}</option>
                        @endforeach
                    </select>
                    @endif
                </div>
                @endauth
            </div>
            @endforeach
        </div>
    </section>
    @else
    <p class="text-gray-400">This album has no songs yet.</p>
    @endif
</div>
@endsection

