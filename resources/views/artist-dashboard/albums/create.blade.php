@extends('layouts.app')

@section('title', 'Create Album')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <h1 class="text-3xl font-bold mb-2">Create New Album</h1>
        <p class="text-gray-400">Organize your music into albums</p>
    </div>

    <div class="bg-gray-800 rounded-lg p-6">
        <form action="{{ route('artist-dashboard.albums.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-medium mb-2">Album Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" required
                       class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 focus:outline-none focus:border-green-500">
                @error('title')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Description (Optional)</label>
                <textarea name="description" rows="4"
                          class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 focus:outline-none focus:border-green-500">{{ old('description') }}</textarea>
                @error('description')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Cover Image (Optional)</label>
                <input type="file" name="cover_image" accept="image/*"
                       class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 focus:outline-none focus:border-green-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-green-500 file:text-white file:cursor-pointer">
                @error('cover_image')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Release Date (Optional)</label>
                <input type="date" name="release_date" value="{{ old('release_date') }}"
                       class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 focus:outline-none focus:border-green-500">
                @error('release_date')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            @php
                $isPrime = auth()->user()->isPrimeArtist();
            @endphp
            <div class="flex items-center space-x-2">
                <input type="checkbox" name="is_public" value="1" {{ old('is_public', false) ? 'checked' : '' }}
                       class="w-4 h-4 bg-gray-700 border-gray-600 rounded focus:ring-green-500" id="is_public">
                <label for="is_public" class="text-sm">
                    @if($isPrime)
                        Make this album public (Will be automatically approved)
                    @else
                        Request admin approval to make this album public
                    @endif
                </label>
            </div>
            @if(!$isPrime)
            <p class="text-yellow-400 text-xs ml-6">Your album will be reviewed by admin before becoming public.</p>
            @endif

            <div class="flex gap-3">
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg transition">
                    Create Album
                </button>
                <a href="{{ route('artist-dashboard.albums') }}" class="bg-gray-700 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

