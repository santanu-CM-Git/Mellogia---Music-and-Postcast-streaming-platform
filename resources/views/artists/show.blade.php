@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('title', $artist->name . ' - Mellogia')

@section('content')
<div class="space-y-8">
    <!-- Artist Header -->
    <div class="flex items-end space-x-6 pb-6">
        <img src="{{ $artist->image ? Storage::url($artist->image) : 'https://via.placeholder.com/300' }}" 
             alt="{{ $artist->name }}" 
             class="w-64 h-64 rounded-full object-cover shadow-lg">
        <div class="flex-1">
            <h1 class="text-5xl font-bold mb-2">{{ $artist->name }}</h1>
            <p class="text-gray-400">{{ $artist->songs->count() }} songs</p>
            @if(isset($isFollowing))
            <div class="mt-4">
                @if($isFollowing)
                <form method="POST" action="{{ route('artists.unfollow', $artist) }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-red-500 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-red-600">
                        <span>✓ Following</span>
                    </button>
                </form>
                @else
                <form method="POST" action="{{ route('artists.follow', $artist) }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-green-500 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-green-600">
                        <span>+ Follow</span>
                    </button>
                </form>
                @endif
            </div>
            @endif
        </div>
    </div>

    @if($artist->bio)
    <div>
        <h2 class="text-xl font-bold mb-2">About</h2>
        <p class="text-gray-400">{{ $artist->bio }}</p>
    </div>
    @endif

    <!-- Popular Songs -->
    @if($popularSongs->count() > 0)
    <section>
        <h2 class="text-2xl font-bold mb-4">Popular Songs</h2>
        <div class="space-y-2">
            @foreach($popularSongs as $index => $song)
            <div class="flex items-center space-x-4 p-3 rounded hover:bg-gray-800 transition group cursor-pointer"
                 onclick="@php $subscriptionRequired = \App\Models\SiteSetting::isSubscriptionRequired(); @endphp @if(!$subscriptionRequired) playSong({{ $song->id }}, '{{ addslashes($song->title) }}', '{{ addslashes($artist->name) }}', '{{ $song->cover_image ? Storage::url($song->cover_image) : '' }}') @else @auth @if(auth()->user()->hasActiveSubscription()) playSong({{ $song->id }}, '{{ addslashes($song->title) }}', '{{ addslashes($artist->name) }}', '{{ $song->cover_image ? Storage::url($song->cover_image) : '' }}') @else window.location.href='{{ route('subscriptions.index') }}' @endif @else window.location.href='{{ route('login') }}' @endauth @endif">
                <span class="text-gray-400 w-8 text-center group-hover:hidden">{{ $index + 1 }}</span>
                <button class="text-white hidden group-hover:block w-8 text-center">▶</button>
                <img src="{{ $song->cover_image ? Storage::url($song->cover_image) : 'https://via.placeholder.com/50' }}" 
                     alt="{{ $song->title }}" 
                     class="w-12 h-12 rounded object-cover">
                <div class="flex-1">
                    <h3 class="font-medium">{{ $song->title }}</h3>
                    <p class="text-sm text-gray-400">{{ gmdate('i:s', $song->duration) }}</p>
                </div>
                <span class="text-sm text-gray-400">{{ $song->plays_count }} plays</span>
                @auth
                @php
                    $isLiked = isset($song->is_liked) ? $song->is_liked : auth()->user()->isLikingSong($song);
                    $likesCount = isset($song->likes_count) ? $song->likes_count : $song->likesCount();
                @endphp
                <div class="flex gap-2 items-center" onclick="event.stopPropagation();">
                    @if($isLiked)
                    <form method="POST" action="{{ route('songs.unlike', $song) }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="text-xs text-red-400 hover:text-red-300">❤️ ({{ $likesCount }})</button>
                    </form>
                    @else
                    <form method="POST" action="{{ route('songs.like', $song) }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="text-xs text-gray-400 hover:text-white">🤍 ({{ $likesCount }})</button>
                    </form>
                    @endif
                </div>
                @if(isset($userPlaylists) && $userPlaylists->count() > 0)
                <div class="flex gap-2 items-center" onclick="event.stopPropagation();">
                    <select onchange="handlePlaylistAction({{ $song->id }}, this.value, this)" 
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
