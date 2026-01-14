@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('title', $playlist->name . ' - ' . \App\Models\SiteSetting::getAppName())

@section('content')
<div class="space-y-8">
    @if(session('success'))
        <div style="background-color: #1DB954; color: white; padding: 1rem; border-radius: 4px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('share_url'))
        <div style="background-color: #3b82f6; color: white; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">
            <strong>Share Link:</strong> 
            <input type="text" value="{{ session('share_url') }}" readonly 
                   style="width: 100%; margin-top: 0.5rem; padding: 0.5rem; background: rgba(0,0,0,0.3); border: none; border-radius: 4px; color: white;"
                   id="shareUrl">
            <button onclick="copyShareUrl()" style="margin-top: 0.5rem; padding: 0.5rem 1rem; background: white; color: #3b82f6; border: none; border-radius: 4px; cursor: pointer;">Copy</button>
        </div>
    @endif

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
                @if($isOwner)
                    <a href="{{ route('playlists.edit', $playlist) }}" 
                       style="padding: 0.5rem 1rem; background-color: #3b82f6; color: white; border-radius: 4px; text-decoration: none; font-weight: bold;">
                        Edit
                    </a>
                    <form method="POST" action="{{ route('playlists.toggle-public', $playlist) }}" style="display: inline;" id="toggle-public-form">
                        @csrf
                        <button type="submit" 
                                style="padding: 0.5rem 1rem; background-color: {{ $playlist->is_public ? '#ef4444' : '#1DB954' }}; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;">
                            {{ $playlist->is_public ? 'Make Private' : 'Make Public' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('playlists.share', $playlist) }}" style="display: inline;">
                        @csrf
                        <button type="submit" 
                                style="padding: 0.5rem 1rem; background-color: #1DB954; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer;">
                            Share
                        </button>
                    </form>
                @else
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
                @endif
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
                @if($isOwner)
                <form method="POST" action="{{ route('playlists.remove-song', [$playlist, $song]) }}" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-400 hover:text-red-300" title="Remove from playlist">×</button>
                </form>
                @endif
            </div>
            @endforeach
        </div>
    </section>
    @else
    <p class="text-gray-400">This playlist is empty.</p>
    @endif
</div>

<script>
function copyShareUrl() {
    const input = document.getElementById('shareUrl');
    input.select();
    document.execCommand('copy');
    alert('Share link copied to clipboard!');
}
</script>
@endsection
