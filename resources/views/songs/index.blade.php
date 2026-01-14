@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'Songs - ' . \App\Models\SiteSetting::getAppName())

@section('content')
<div class="space-y-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-4xl font-bold">Songs</h1>
        
        <!-- Search and Sort -->
        <div class="flex gap-4 items-center">
            <form method="GET" action="{{ route('songs.index') }}" class="flex gap-2">
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       placeholder="Search songs..." 
                       class="px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-green-500">
                <button type="submit" 
                        class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg transition">
                    Search
                </button>
                @if(request('search'))
                <a href="{{ route('songs.index') }}" 
                   class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-lg transition">
                    Clear
                </a>
                @endif
            </form>
            
            <form method="GET" action="{{ route('songs.index') }}" class="flex gap-2">
                @if(request('search'))
                <input type="hidden" name="search" value="{{ request('search') }}">
                @endif
                <select name="sort_by" 
                        onchange="this.form.submit()" 
                        class="px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-green-500">
                    <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Newest</option>
                    <option value="title" {{ request('sort_by') == 'title' ? 'selected' : '' }}>Title</option>
                    <option value="plays_count" {{ request('sort_by') == 'plays_count' ? 'selected' : '' }}>Most Played</option>
                </select>
                <select name="sort_order" 
                        onchange="this.form.submit()" 
                        class="px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-green-500">
                    <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>Descending</option>
                    <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>Ascending</option>
                </select>
            </form>
        </div>
    </div>

    @if($songs->count() > 0)
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
        @foreach($songs as $song)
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
            @if($song->album)
            <p class="text-xs text-gray-500 truncate">{{ $song->album->title }}</p>
            @endif
            @auth
            <div class="mt-2 flex gap-1 text-xs flex-wrap">
                <a href="{{ route('songs.share', $song) }}" 
                   onclick="event.stopPropagation(); this.closest('form')?.submit(); return false;"
                   class="text-gray-400 hover:text-white">Share</a>
                @if(isset($userPlaylists) && $userPlaylists->count() > 0)
                <span class="text-gray-600">|</span>
                <select onchange="handlePlaylistAction({{ $song->id }}, this.value, this)" 
                        onclick="event.stopPropagation();"
                        class="bg-transparent text-gray-400 hover:text-white border-none cursor-pointer">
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
                        class="bg-transparent text-gray-400 hover:text-white border-none cursor-pointer">
                    <option value="">Add to Playlist</option>
                    @foreach(auth()->user()->playlists as $playlist)
                    <option value="{{ $playlist->id }}">{{ $playlist->name }}</option>
                    @endforeach
                </select>
                @else
                <span class="text-gray-600">|</span>
                <a href="{{ route('playlists.create') }}" class="text-gray-400 hover:text-white">Create Playlist</a>
                @endif
            </div>
            @endauth
        </div>
        @endforeach
    </div>
    
    <div class="mt-6">
        {{ $songs->links() }}
    </div>
    @else
    <div class="text-center py-12">
        <p class="text-gray-400 text-lg">No songs found.</p>
        @if(request('search'))
        <p class="text-gray-500 mt-2">Try adjusting your search criteria.</p>
        @endif
    </div>
    @endif
</div>
@endsection

