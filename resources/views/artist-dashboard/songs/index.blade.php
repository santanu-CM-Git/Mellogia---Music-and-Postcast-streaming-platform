@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'My Songs')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold mb-2">My Songs</h1>
            <p class="text-gray-400">Manage your uploaded songs</p>
        </div>
        <a href="{{ route('artist-dashboard.songs.create') }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition">
            Upload New Song
        </a>
    </div>

    @if(session('success'))
    <div class="bg-green-500/20 border border-green-500 text-green-500 px-4 py-3 rounded-lg">
        {{ session('success') }}
    </div>
    @endif

    @if($songs->count() > 0)
    <div class="bg-gray-800 rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-700 text-left text-gray-400 text-sm">
                        <th class="p-4">Title</th>
                        <th class="p-4">Album</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Plays</th>
                        <th class="p-4">Uploaded</th>
                        <th class="p-4">Public/Private</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($songs as $song)
                    <tr class="border-b border-gray-700 hover:bg-gray-700 transition">
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                @if($song->cover_image)
                                <img src="{{ Storage::url($song->cover_image) }}" alt="{{ $song->title }}" class="w-12 h-12 rounded object-cover">
                                @else
                                <div class="w-12 h-12 rounded bg-gray-700 flex items-center justify-center">
                                    <span class="text-gray-500 text-xl">♪</span>
                                </div>
                                @endif
                                <div>
                                    <div class="font-medium">{{ $song->title }}</div>
                                    <div class="text-sm text-gray-400">{{ $artist->name }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="p-4 text-gray-400">{{ $song->album?->title ?? '-' }}</td>
                        <td class="p-4">
                            <div class="flex flex-col gap-1">
                                @if($song->approval_status === 'approved')
                                <span class="px-2 py-1 bg-green-500/20 text-green-500 rounded text-xs">Approved</span>
                                @elseif($song->approval_status === 'pending')
                                <span class="px-2 py-1 bg-yellow-500/20 text-yellow-500 rounded text-xs">Pending</span>
                                @elseif($song->approval_status === 'rejected')
                                <span class="px-2 py-1 bg-red-500/20 text-red-500 rounded text-xs">Rejected</span>
                                @endif
                                @if($song->is_public && $song->approval_status === 'approved')
                                <span class="px-2 py-1 bg-blue-500/20 text-blue-500 rounded text-xs">Public</span>
                                @else
                                <span class="px-2 py-1 bg-gray-500/20 text-gray-400 rounded text-xs">Private</span>
                                @endif
                            </div>
                        </td>
                        <td class="p-4 text-gray-400">{{ number_format($song->plays_count) }}</td>
                        <td class="p-4 text-gray-400">{{ $song->created_at->format('M d, Y') }}</td>
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" 
                                           class="sr-only peer" 
                                           data-song-id="{{ $song->id }}"
                                           data-toggle-url="{{ route('artist-dashboard.songs.toggle-public', $song) }}"
                                           {{ $song->is_public ? 'checked' : '' }}
                                           onchange="toggleSongPublic(this, {{ $song->id }})">
                                    <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-green-500 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                                    <span class="ml-2 text-sm text-gray-300">{{ $song->is_public ? 'Public' : 'Private' }}</span>
                                </label>
                                <div class="flex gap-2 ml-4">
                                    <a href="{{ route('artist-dashboard.songs.edit', $song) }}" class="text-blue-400 hover:text-blue-300 text-sm">Edit</a>
                                    <span class="text-gray-600">|</span>
                                    <form action="{{ route('artist-dashboard.songs.destroy', $song) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this song?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-300 text-sm">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-700">
            {{ $songs->links() }}
        </div>
    </div>
    @else
    <div class="bg-gray-800 rounded-lg p-12 text-center">
        <div class="text-gray-500 text-6xl mb-4">♪</div>
        <h3 class="text-xl font-bold mb-2">No songs yet</h3>
        <p class="text-gray-400 mb-6">Start sharing your music with the world!</p>
        <a href="{{ route('artist-dashboard.songs.create') }}" class="inline-block bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg transition">
            Upload Your First Song
        </a>
    </div>
    @endif
</div>

<script>
function toggleSongPublic(checkbox, songId) {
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
            // Update the status badge
            const row = checkbox.closest('tr');
            const statusCell = row.querySelector('td:nth-child(3)');
            
            // Show notification
            showNotification(data.message, 'success');
            
            // Reload page to update status badges
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            checkbox.checked = !isChecked; // Revert checkbox
            showNotification('Failed to update song status', 'error');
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

