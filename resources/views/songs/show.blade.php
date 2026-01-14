@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('title', $song->title . ' - ' . \App\Models\SiteSetting::getAppName())

@section('content')
<div class="space-y-8">
    <!-- Song Header -->
    <div class="flex items-end space-x-6 pb-6">
        <img src="{{ $song->cover_image ? Storage::url($song->cover_image) : 'https://via.placeholder.com/300' }}" 
             alt="{{ $song->title }}" 
             class="w-64 h-64 rounded object-cover shadow-lg">
        <div class="flex-1">
            <p class="text-sm uppercase tracking-wider mb-2">Song</p>
            <h1 class="text-5xl font-bold mb-2">{{ $song->title }}</h1>
            <a href="{{ route('artists.show', $song->artist) }}" class="text-gray-400 hover:text-white transition">
                {{ $song->artist->name }}
            </a>
            @if($song->album)
            <a href="{{ route('albums.show', $song->album) }}" class="text-gray-400 hover:text-white transition block mt-1">
                {{ $song->album->title }}
            </a>
            @endif
            <p class="text-gray-400 mt-2">{{ gmdate('i:s', $song->duration) }}</p>
            @if($song->plays_count)
            <p class="text-gray-400">{{ $song->plays_count }} plays</p>
            @endif
            @auth
            <div class="mt-4 flex gap-2">
                <button onclick="@php $subscriptionRequired = \App\Models\SiteSetting::isSubscriptionRequired(); @endphp @if(!$subscriptionRequired) playSong({{ $song->id }}, '{{ addslashes($song->title) }}', '{{ addslashes($song->artist->name) }}', '{{ $song->cover_image ? Storage::url($song->cover_image) : '' }}') @else @auth @if(auth()->user()->hasActiveSubscription()) playSong({{ $song->id }}, '{{ addslashes($song->title) }}', '{{ addslashes($song->artist->name) }}', '{{ $song->cover_image ? Storage::url($song->cover_image) : '' }}') @else window.location.href='{{ route('subscriptions.index') }}' @endif @else window.location.href='{{ route('login') }}' @endauth @endif"
                        style="padding: 0.5rem 1rem; background-color: #1DB954; color: white; border-radius: 4px; font-weight: bold; cursor: pointer; border: none;">
                    Play
                </button>
                <a href="{{ route('songs.share', $song) }}" 
                   style="padding: 0.5rem 1rem; background-color: #3b82f6; color: white; border-radius: 4px; text-decoration: none; font-weight: bold;">
                    Share
                </a>
                @if(isset($userPlaylists) && $userPlaylists->count() > 0)
                <select onchange="handlePlaylistAction({{ $song->id }}, this.value, this)" 
                        class="px-4 py-2 bg-gray-700 text-white border-none rounded cursor-pointer">
                    <option value="">Add to Playlist</option>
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
                @endif
            </div>
            @endauth
        </div>
    </div>

    @if($song->lyrics)
    <section>
        <h2 class="text-2xl font-bold mb-4">Lyrics</h2>
        <div class="text-gray-400 whitespace-pre-line">{{ $song->lyrics }}</div>
    </section>
    @endif

    @if($song->details)
    <section>
        <h2 class="text-2xl font-bold mb-4">Details</h2>
        <div class="text-gray-400">{{ $song->details }}</div>
    </section>
    @endif

    <!-- Related Songs -->
    @if($relatedSongs->count() > 0)
    <section>
        <h2 class="text-2xl font-bold mb-4">More from {{ $song->artist->name }}</h2>
        <div class="space-y-2">
            @foreach($relatedSongs as $index => $relatedSong)
            <div class="flex items-center space-x-4 p-3 rounded hover:bg-gray-800 transition group cursor-pointer"
                 onclick="@php $subscriptionRequired = \App\Models\SiteSetting::isSubscriptionRequired(); @endphp @if(!$subscriptionRequired) playSong({{ $relatedSong->id }}, '{{ addslashes($relatedSong->title) }}', '{{ addslashes($relatedSong->artist->name) }}', '{{ $relatedSong->cover_image ? Storage::url($relatedSong->cover_image) : '' }}') @else @auth @if(auth()->user()->hasActiveSubscription()) playSong({{ $relatedSong->id }}, '{{ addslashes($relatedSong->title) }}', '{{ addslashes($relatedSong->artist->name) }}', '{{ $relatedSong->cover_image ? Storage::url($relatedSong->cover_image) : '' }}') @else window.location.href='{{ route('subscriptions.index') }}' @endif @else window.location.href='{{ route('login') }}' @endauth @endif">
                <span class="text-gray-400 w-8 text-center group-hover:hidden">{{ $index + 1 }}</span>
                <button class="text-white hidden group-hover:block w-8 text-center">▶</button>
                <img src="{{ $relatedSong->cover_image ? Storage::url($relatedSong->cover_image) : 'https://via.placeholder.com/50' }}" 
                     alt="{{ $relatedSong->title }}" 
                     class="w-12 h-12 rounded object-cover">
                <div class="flex-1">
                    <h3 class="font-medium">{{ $relatedSong->title }}</h3>
                    <p class="text-sm text-gray-400">{{ gmdate('i:s', $relatedSong->duration) }}</p>
                </div>
                @auth
                @if(isset($userPlaylists) && $userPlaylists->count() > 0)
                <div class="flex gap-2 items-center" onclick="event.stopPropagation();">
                    <select onchange="handlePlaylistAction({{ $relatedSong->id }}, this.value, this)" 
                            class="text-xs bg-gray-700 text-white border-none rounded px-2 py-1 cursor-pointer">
                        <option value="">Playlist</option>
                        @foreach($userPlaylists as $playlist)
                            @php
                                $songInPlaylist = $playlist->songs->contains('id', $relatedSong->id);
                            @endphp
                            @if($songInPlaylist)
                                <option value="remove_{{ $playlist->id }}" style="color: #ef4444;">✓ Remove from {{ $playlist->name }}</option>
                            @else
                                <option value="add_{{ $playlist->id }}">+ Add to {{ $playlist->name }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                @endif
                @endauth
            </div>
            @endforeach
        </div>
    </section>
    @endif
</div>
@endsection

