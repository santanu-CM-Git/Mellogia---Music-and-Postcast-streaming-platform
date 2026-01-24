@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'Albums - ' . \App\Models\SiteSetting::getAppName())

@section('content')
<div class="space-y-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-4xl font-bold">Albums</h1>

        <!-- Search and Sort -->
        <div class="flex gap-4 items-center">
            <form method="GET" action="{{ route('albums.index') }}" class="flex gap-2">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search albums..."
                       class="px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-green-500">
                <button type="submit"
                        class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg transition">
                    Search
                </button>
                @if(request('search'))
                <a href="{{ route('albums.index') }}"
                   class="px-4 py-2 bg-gray-700 hover:bg-gray-600 text-white rounded-lg transition">
                    Clear
                </a>
                @endif
            </form>

            <form method="GET" action="{{ route('albums.index') }}" class="flex gap-2">
                @if(request('search'))
                <input type="hidden" name="search" value="{{ request('search') }}">
                @endif
                <select name="sort_by"
                        onchange="this.form.submit()"
                        class="px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:border-green-500">
                    <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Newest</option>
                    <option value="title" {{ request('sort_by') == 'title' ? 'selected' : '' }}>Title</option>
                    <option value="release_date" {{ request('sort_by') == 'release_date' ? 'selected' : '' }}>Release Date</option>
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

    @if($albums->count() > 0)
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
        @foreach($albums as $album)
        <a href="{{ route('albums.show', ['id' => $album->id, 'slug' => \Illuminate\Support\Str::slug($album->title)]) }}" class="bg-gray-800 p-4 rounded-lg hover:bg-gray-700 transition group">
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
            @if($album->release_date)
            <p class="text-xs text-gray-500 mt-1">{{ $album->release_date->format('Y') }}</p>
            @endif
        </a>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $albums->links() }}
    </div>
    @else
    <div class="text-center py-12">
        <p class="text-gray-400 text-lg">No albums found.</p>
        @if(request('search'))
        <p class="text-gray-500 mt-2">Try adjusting your search criteria.</p>
        @endif
    </div>
    @endif
</div>
@endsection

