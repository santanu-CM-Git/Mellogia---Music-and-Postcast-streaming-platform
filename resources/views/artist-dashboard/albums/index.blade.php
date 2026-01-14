@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'My Albums')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold mb-2">My Albums</h1>
            <p class="text-gray-400">Manage your albums</p>
        </div>
        <a href="{{ route('artist-dashboard.albums.create') }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition">
            Create New Album
        </a>
    </div>

    @if(session('success'))
    <div class="bg-green-500/20 border border-green-500 text-green-500 px-4 py-3 rounded-lg">
        {{ session('success') }}
    </div>
    @endif

    @if($albums->count() > 0)
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
        @foreach($albums as $album)
        <div class="bg-gray-800 rounded-lg overflow-hidden hover:bg-gray-700 transition group">
            <a href="{{ route('artist-dashboard.albums.edit', $album) }}" class="block">
                <div class="relative">
                    <img src="{{ $album->cover_image ? Storage::url($album->cover_image) : 'https://via.placeholder.com/300' }}" 
                         alt="{{ $album->title }}" 
                         class="w-full aspect-square object-cover">
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 transition flex items-center justify-center">
                        <span class="opacity-0 group-hover:opacity-100 text-white text-xl">Edit</span>
                    </div>
                </div>
                <div class="p-4">
                    <h3 class="font-medium truncate mb-1">{{ $album->title }}</h3>
                    <p class="text-sm text-gray-400">{{ $album->songs_count ?? 0 }} songs</p>
                    <div class="mt-2 flex flex-wrap gap-1">
                        @if(isset($album->approval_status))
                            @if($album->approval_status === 'approved')
                            <span class="px-2 py-1 bg-green-500/20 text-green-500 rounded text-xs">Approved</span>
                            @elseif($album->approval_status === 'pending')
                            <span class="px-2 py-1 bg-yellow-500/20 text-yellow-500 rounded text-xs">Pending</span>
                            @elseif($album->approval_status === 'rejected')
                            <span class="px-2 py-1 bg-red-500/20 text-red-500 rounded text-xs">Rejected</span>
                            @endif
                            @if(($album->is_public ?? false) && $album->approval_status === 'approved')
                            <span class="px-2 py-1 bg-blue-500/20 text-blue-500 rounded text-xs">Public</span>
                            @else
                            <span class="px-2 py-1 bg-gray-500/20 text-gray-400 rounded text-xs">Private</span>
                            @endif
                        @endif
                    </div>
                    @if($album->release_date)
                    <p class="text-xs text-gray-500 mt-1">{{ \Carbon\Carbon::parse($album->release_date)->format('M Y') }}</p>
                    @endif
                </div>
            </a>
            <div class="px-4 pb-4 space-y-2">
                <div class="flex items-center justify-between">
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" 
                               class="sr-only peer" 
                               data-album-id="{{ $album->id }}"
                               data-toggle-url="{{ route('artist-dashboard.albums.toggle-public', $album) }}"
                               {{ ($album->is_public ?? false) ? 'checked' : '' }}
                               onchange="toggleAlbumPublic(this, {{ $album->id }})">
                        <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-green-500 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                        <span class="ml-2 text-sm text-gray-300">{{ ($album->is_public ?? false) ? 'Public' : 'Private' }}</span>
                    </label>
                </div>
                <div class="flex gap-2 pt-2 border-t border-gray-700">
                    <a href="{{ route('artist-dashboard.albums.edit', $album) }}" class="text-blue-400 hover:text-blue-300 text-sm">Edit</a>
                    <span class="text-gray-600">|</span>
                    <form action="{{ route('artist-dashboard.albums.destroy', $album) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this album?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-400 hover:text-red-300 text-sm">Delete</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-4">
        {{ $albums->links() }}
    </div>
    @else
    <div class="bg-gray-800 rounded-lg p-12 text-center">
        <div class="text-gray-500 text-6xl mb-4">📀</div>
        <h3 class="text-xl font-bold mb-2">No albums yet</h3>
        <p class="text-gray-400 mb-6">Create your first album to organize your music!</p>
        <a href="{{ route('artist-dashboard.albums.create') }}" class="inline-block bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg transition">
            Create Your First Album
        </a>
    </div>
    @endif
</div>

<script>
function toggleAlbumPublic(checkbox, albumId) {
    const url = checkbox.getAttribute('data-toggle-url');
    const isChecked = checkbox.checked;
    
    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            _method: 'POST'
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show notification
            showNotification(data.message, 'success');
            
            // Reload page to update status badges
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            checkbox.checked = !isChecked; // Revert checkbox
            showNotification('Failed to update album status', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        checkbox.checked = !isChecked; // Revert checkbox
        showNotification('An error occurred', 'error');
    });
}

function showNotification(message, type) {
    const bgColor = type === 'success' ? 'bg-green-500/20 border-green-500 text-green-500' : 'bg-red-500/20 border-red-500 text-red-500';
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 ${bgColor} border px-4 py-3 rounded-lg z-50`;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}
</script>
@endsection

