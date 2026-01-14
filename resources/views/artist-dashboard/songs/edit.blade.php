@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'Edit Song')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <h1 class="text-3xl font-bold mb-2">Edit Song</h1>
        <p class="text-gray-400">Update your song information</p>
    </div>

    <div class="bg-gray-800 rounded-lg p-6">
        <form action="{{ route('artist-dashboard.songs.update', $song) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium mb-2">Song Title *</label>
                <input type="text" name="title" value="{{ old('title', $song->title) }}" required
                       class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 focus:outline-none focus:border-green-500">
                @error('title')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Album (Optional)</label>
                <select name="album_id" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 focus:outline-none focus:border-green-500">
                    <option value="">No Album</option>
                    @foreach($albums as $album)
                    <option value="{{ $album->id }}" {{ old('album_id', $song->album_id) == $album->id ? 'selected' : '' }}>{{ $album->title }}</option>
                    @endforeach
                </select>
                @error('album_id')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Audio File (Leave empty to keep current)</label>
                <input type="file" name="file_path" accept="audio/mpeg,audio/mp3,audio/wav,audio/ogg"
                       class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 focus:outline-none focus:border-green-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-green-500 file:text-white file:cursor-pointer">
                @if($song->file_path)
                <p class="text-gray-400 text-sm mt-1">Current: {{ basename($song->file_path) }}</p>
                @endif
                @error('file_path')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Cover Image (Leave empty to keep current)</label>
                @if($song->cover_image)
                <div class="mb-2">
                    <img src="{{ Storage::url($song->cover_image) }}" alt="Current cover" class="w-32 h-32 object-cover rounded">
                </div>
                @endif
                <input type="file" name="cover_image" accept="image/*"
                       class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 focus:outline-none focus:border-green-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-green-500 file:text-white file:cursor-pointer">
                @error('cover_image')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Duration (seconds, Optional)</label>
                <input type="number" name="duration" value="{{ old('duration', $song->duration) }}" min="0"
                       class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 focus:outline-none focus:border-green-500">
                @error('duration')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Lyrics (Optional)</label>
                <textarea name="lyrics" rows="8"
                          class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 focus:outline-none focus:border-green-500">{{ old('lyrics', $song->lyrics) }}</textarea>
                @error('lyrics')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Details/Description (Optional)</label>
                <textarea name="details" rows="4"
                          class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 focus:outline-none focus:border-green-500">{{ old('details', $song->details) }}</textarea>
                @error('details')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Languages (Optional)</label>
                <select name="languages[]" multiple class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 focus:outline-none focus:border-green-500" style="min-height: 100px;">
                    @foreach($languages as $lang)
                    <option value="{{ $lang->id }}" {{ in_array($lang->id, old('languages', $song->languages->pluck('id')->toArray())) ? 'selected' : '' }}>{{ $lang->name }}</option>
                    @endforeach
                </select>
                <p class="text-gray-400 text-xs mt-1">Hold Ctrl/Cmd to select multiple languages</p>
                @error('languages')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Tags (Optional)</label>
                <input type="text" name="tags" value="{{ old('tags', is_array($song->tags) ? implode(', ', $song->tags) : '') }}" placeholder="e.g., new, best, 2025 (comma separated)"
                       class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 focus:outline-none focus:border-green-500">
                <p class="text-gray-400 text-xs mt-1">Enter tags separated by commas (e.g., new, best, 2025, trending)</p>
                @error('tags')
                <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Language (Legacy, Optional)</label>
                    <input type="text" name="language" value="{{ old('language', $song->language) }}" placeholder="e.g., English, Spanish"
                           class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 focus:outline-none focus:border-green-500">
                    @error('language')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Category (Optional)</label>
                    <select name="category" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-2 focus:outline-none focus:border-green-500">
                        <option value="">Select Category</option>
                        @foreach(\App\Models\Category::getActive() as $cat)
                        <option value="{{ $cat->name }}" {{ old('category', $song->category) == $cat->name ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            @php
                $isPrime = auth()->user()->isPrimeArtist();
            @endphp
            <div class="flex items-center space-x-2">
                <input type="checkbox" name="is_public" value="1" {{ old('is_public', $song->is_public) ? 'checked' : '' }}
                       class="w-4 h-4 bg-gray-700 border-gray-600 rounded focus:ring-green-500" id="is_public">
                <label for="is_public" class="text-sm">
                    @if($isPrime)
                        Make this song public (Will be automatically approved)
                    @else
                        Request admin approval to make this song public
                    @endif
                </label>
            </div>
            @if(!$isPrime && $song->approval_status === 'pending')
            <p class="text-yellow-400 text-xs ml-6">Your song is pending admin approval.</p>
            @elseif(!$isPrime)
            <p class="text-yellow-400 text-xs ml-6">Your song will be reviewed by admin before becoming public.</p>
            @endif
            @if($song->approval_status === 'approved' && $song->is_public)
            <p class="text-green-400 text-xs ml-6">✓ Your song is approved and public.</p>
            @elseif($song->approval_status === 'rejected')
            <p class="text-red-400 text-xs ml-6">✗ Your song was rejected. Please check with admin or update and resubmit.</p>
            @endif

            <div class="flex gap-3">
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg transition">
                    Update Song
                </button>
                <a href="{{ route('artist-dashboard.songs') }}" class="bg-gray-700 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

