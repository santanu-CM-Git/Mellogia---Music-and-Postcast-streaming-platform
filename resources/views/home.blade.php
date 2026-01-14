@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@php
    $appName = \App\Models\SiteSetting::getAppName();
@endphp
@section('title', 'Home - ' . $appName)

@section('content')
<div class="space-y-8">
    <!-- Hero Section -->
    <div class="mb-8">
        @php
            $appName = \App\Models\SiteSetting::getAppName();
        @endphp
        <h1 class="text-4xl font-bold mb-2">Welcome to {{ $appName }}</h1>
        <p class="text-gray-400">Discover new music and artists</p>
    </div>

    <!-- Featured Songs -->
    @if($featuredSongs->count() > 0)
    <section>
        <h2 class="text-2xl font-bold mb-4">
            Featured Songs
            @auth
                @if(auth()->user()->followedArtists()->exists())
                    <span class="text-sm text-gray-400 font-normal">(Prioritized from artists you follow)</span>
                @endif
            @endauth
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            @foreach($featuredSongs as $song)
            <div class="bg-gray-800 p-4 rounded-lg hover:bg-gray-700 transition group relative">
                <div class="relative mb-3 cursor-pointer"
                     onclick="@php $subscriptionRequired = \App\Models\SiteSetting::isSubscriptionRequired(); @endphp @if(!$subscriptionRequired) playSong({{ $song->id }}, '{{ addslashes($song->title) }}', '{{ addslashes($song->artist->name) }}', '{{ $song->cover_image ? Storage::url($song->cover_image) : '' }}') @else @auth @if(auth()->user()->hasActiveSubscription()) playSong({{ $song->id }}, '{{ addslashes($song->title) }}', '{{ addslashes($song->artist->name) }}', '{{ $song->cover_image ? Storage::url($song->cover_image) : '' }}') @else window.location.href='{{ route('subscriptions.index') }}' @endif @else window.location.href='{{ route('login') }}' @endauth @endif">
                    <img src="{{ $song->cover_image ? Storage::url($song->cover_image) : 'https://via.placeholder.com/300' }}" 
                         alt="{{ $song->title }}" 
                         class="w-full aspect-square object-cover rounded">
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 rounded transition flex items-center justify-center">
                        <button class="opacity-0 group-hover:opacity-100 bg-green-500 rounded-full p-3 hover:scale-110 transition">
                            <span class="text-black font-bold">▶</span>
                        </button>
                    </div>
                </div>
                <h3 class="font-medium truncate">{{ $song->title }}</h3>
                <p class="text-sm text-gray-400 truncate">{{ $song->artist->name }}</p>
                @auth
                <div class="mt-2 flex gap-1 flex-wrap">
                    @php
                        $isLiked = isset($song->is_liked) ? $song->is_liked : auth()->user()->isLikingSong($song);
                        $likesCount = isset($song->likes_count) ? $song->likes_count : $song->likesCount();
                    @endphp
                    @if($isLiked)
                    <form method="POST" action="{{ route('songs.unlike', $song) }}" style="display: inline;" onclick="event.stopPropagation();">
                        @csrf
                        <button type="submit" class="text-xs text-red-400 hover:text-red-300">❤️ Unlike ({{ $likesCount }})</button>
                    </form>
                    @else
                    <form method="POST" action="{{ route('songs.like', $song) }}" style="display: inline;" onclick="event.stopPropagation();">
                        @csrf
                        <button type="submit" class="text-xs text-gray-400 hover:text-white">🤍 Like ({{ $likesCount }})</button>
                    </form>
                    @endif
                    <span class="text-gray-600">|</span>
                    <a href="{{ route('songs.share', $song) }}" 
                       onclick="event.stopPropagation(); this.closest('form')?.submit(); return false;"
                       class="text-xs text-gray-400 hover:text-white">Share</a>
                    @if(isset($userPlaylists) && $userPlaylists->count() > 0)
                    <span class="text-gray-600">|</span>
                    <select onchange="handlePlaylistAction({{ $song->id }}, this.value, this)" 
                            onclick="event.stopPropagation();"
                            class="text-xs bg-transparent text-gray-400 hover:text-white border-none cursor-pointer">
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
                    <span class="text-gray-600">|</span>
                    <select onchange="addToPlaylist({{ $song->id }}, this.value)" 
                            onclick="event.stopPropagation();"
                            class="text-xs bg-transparent text-gray-400 hover:text-white border-none cursor-pointer">
                        <option value="">Add to Playlist</option>
                        @foreach(auth()->user()->playlists as $playlist)
                        <option value="{{ $playlist->id }}">{{ $playlist->name }}</option>
                        @endforeach
                    </select>
                    @else
                    <span class="text-gray-600">|</span>
                    <a href="{{ route('playlists.create') }}" class="text-xs text-gray-400 hover:text-white">Create Playlist</a>
                    @endif
                </div>
                @endauth
            </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Recent Songs -->
    @if(isset($recentSongs) && $recentSongs->count() > 0)
    <section>
        <h2 class="text-2xl font-bold mb-4">Recent Songs</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            @foreach($recentSongs as $song)
            <div class="bg-gray-800 p-4 rounded-lg hover:bg-gray-700 transition group relative">
                <div class="relative mb-3 cursor-pointer"
                     onclick="@php $subscriptionRequired = \App\Models\SiteSetting::isSubscriptionRequired(); @endphp @if(!$subscriptionRequired) playSong({{ $song->id }}, '{{ addslashes($song->title) }}', '{{ addslashes($song->artist->name) }}', '{{ $song->cover_image ? Storage::url($song->cover_image) : '' }}') @else @auth @if(auth()->user()->hasActiveSubscription()) playSong({{ $song->id }}, '{{ addslashes($song->title) }}', '{{ addslashes($song->artist->name) }}', '{{ $song->cover_image ? Storage::url($song->cover_image) : '' }}') @else window.location.href='{{ route('subscriptions.index') }}' @endif @else window.location.href='{{ route('login') }}' @endauth @endif">
                    <img src="{{ $song->cover_image ? Storage::url($song->cover_image) : 'https://via.placeholder.com/300' }}" 
                         alt="{{ $song->title }}" 
                         class="w-full aspect-square object-cover rounded">
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 rounded transition flex items-center justify-center">
                        <button class="opacity-0 group-hover:opacity-100 bg-green-500 rounded-full p-3 hover:scale-110 transition">
                            <span class="text-black font-bold">▶</span>
                        </button>
                    </div>
                </div>
                <h3 class="font-medium truncate">{{ $song->title }}</h3>
                <p class="text-sm text-gray-400 truncate">{{ $song->artist->name }}</p>
                @auth
                <div class="mt-2 flex gap-1 flex-wrap">
                    @php
                        $isLiked = isset($song->is_liked) ? $song->is_liked : auth()->user()->isLikingSong($song);
                        $likesCount = isset($song->likes_count) ? $song->likes_count : $song->likesCount();
                    @endphp
                    @if($isLiked)
                    <form method="POST" action="{{ route('songs.unlike', $song) }}" style="display: inline;" onclick="event.stopPropagation();">
                        @csrf
                        <button type="submit" class="text-xs text-red-400 hover:text-red-300">❤️ Unlike ({{ $likesCount }})</button>
                    </form>
                    @else
                    <form method="POST" action="{{ route('songs.like', $song) }}" style="display: inline;" onclick="event.stopPropagation();">
                        @csrf
                        <button type="submit" class="text-xs text-gray-400 hover:text-white">🤍 Like ({{ $likesCount }})</button>
                    </form>
                    @endif
                    <span class="text-gray-600">|</span>
                    <a href="{{ route('songs.share', $song) }}" 
                       onclick="event.stopPropagation(); this.closest('form')?.submit(); return false;"
                       class="text-xs text-gray-400 hover:text-white">Share</a>
                    @if(isset($userPlaylists) && $userPlaylists->count() > 0)
                    <span class="text-gray-600">|</span>
                    <select onchange="handlePlaylistAction({{ $song->id }}, this.value, this)" 
                            onclick="event.stopPropagation();"
                            class="text-xs bg-transparent text-gray-400 hover:text-white border-none cursor-pointer">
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
                    <span class="text-gray-600">|</span>
                    <select onchange="addToPlaylist({{ $song->id }}, this.value)" 
                            onclick="event.stopPropagation();"
                            class="text-xs bg-transparent text-gray-400 hover:text-white border-none cursor-pointer">
                        <option value="">Add to Playlist</option>
                        @foreach(auth()->user()->playlists as $playlist)
                        <option value="{{ $playlist->id }}">{{ $playlist->name }}</option>
                        @endforeach
                    </select>
                    @else
                    <span class="text-gray-600">|</span>
                    <a href="{{ route('playlists.create') }}" class="text-xs text-gray-400 hover:text-white">Create Playlist</a>
                    @endif
                </div>
                @endauth
            </div>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Featured Albums -->
    @if(isset($featuredAlbums) && $featuredAlbums->count() > 0)
    <section>
        <h2 class="text-2xl font-bold mb-4">Featured Albums</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            @foreach($featuredAlbums as $album)
            <a href="{{ route('albums.show', $album) }}" class="bg-gray-800 p-4 rounded-lg hover:bg-gray-700 transition group">
                <div class="relative mb-3">
                    <img src="{{ $album->cover_image ? Storage::url($album->cover_image) : 'https://via.placeholder.com/300' }}" 
                         alt="{{ $album->title }}" 
                         class="w-full aspect-square object-cover rounded">
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 rounded transition flex items-center justify-center">
                        <button class="opacity-0 group-hover:opacity-100 bg-green-500 rounded-full p-3 hover:scale-110 transition">
                            <span class="text-black font-bold">▶</span>
                        </button>
                    </div>
                </div>
                <h3 class="font-medium truncate">{{ $album->title }}</h3>
                <p class="text-sm text-gray-400 truncate">{{ $album->artist->name }}</p>
            </a>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Featured Artists -->
    @if($featuredArtists->count() > 0)
    <section>
        <h2 class="text-2xl font-bold mb-4">Popular Artists</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach($featuredArtists as $artist)
            <a href="{{ route('artists.show', $artist) }}" class="bg-gray-800 p-4 rounded-lg hover:bg-gray-700 transition text-center group">
                <div class="relative mb-3">
                    <img src="{{ $artist->image ? Storage::url($artist->image) : 'https://via.placeholder.com/300' }}" 
                         alt="{{ $artist->name }}" 
                         class="w-full aspect-square object-cover rounded-full">
                </div>
                <h3 class="font-medium truncate">{{ $artist->name }}</h3>
                <p class="text-sm text-gray-400">{{ $artist->songs_count }} songs</p>
            </a>
            @endforeach
        </div>
    </section>
    @endif

    <!-- Recent Playlists -->
    @if($recentPlaylists->count() > 0)
    <section>
        <h2 class="text-2xl font-bold mb-4">Public Playlists</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            @foreach($recentPlaylists as $playlist)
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
    </section>
    @endif
</div>
@endsection
