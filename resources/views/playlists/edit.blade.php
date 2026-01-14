@extends('layouts.app')

@section('title', 'Edit Playlist - ' . \App\Models\SiteSetting::getAppName())

@section('content')
<div style="max-width: 600px; margin: 0 auto; padding: 2rem; background-color: #1a1a1a; border-radius: 8px;">
    <h2 class="text-3xl font-bold mb-6 text-center">Edit Playlist</h2>

    @if(session('error'))
        <div style="background-color: #ef4444; color: white; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('playlists.update', $playlist) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 1.5rem;">
            <label for="name" style="display: block; margin-bottom: 0.5rem; color: #e5e5e5; font-weight: 500;">Playlist Name *</label>
            <input type="text" id="name" name="name" value="{{ old('name', $playlist->name) }}" required 
                   style="width: 100%; padding: 0.75rem; border-radius: 4px; border: 1px solid #404040; background-color: #282828; color: white;"
                   placeholder="My Awesome Playlist">
            @error('name')
                <span style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="description" style="display: block; margin-bottom: 0.5rem; color: #e5e5e5; font-weight: 500;">Description</label>
            <textarea id="description" name="description" rows="4" 
                      style="width: 100%; padding: 0.75rem; border-radius: 4px; border: 1px solid #404040; background-color: #282828; color: white; resize: vertical;"
                      placeholder="Describe your playlist...">{{ old('description', $playlist->description) }}</textarea>
            @error('description')
                <span style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
            @enderror
        </div>

        @if($playlist->cover_image)
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: #e5e5e5; font-weight: 500;">Current Cover</label>
            <img src="{{ \Illuminate\Support\Facades\Storage::url($playlist->cover_image) }}" alt="Cover" style="width: 200px; height: 200px; object-fit: cover; border-radius: 4px;">
        </div>
        @endif

        <div style="margin-bottom: 1.5rem;">
            <label for="cover_image" style="display: block; margin-bottom: 0.5rem; color: #e5e5e5; font-weight: 500;">New Cover Image</label>
            <input type="file" id="cover_image" name="cover_image" accept="image/*" 
                   style="width: 100%; padding: 0.75rem; border-radius: 4px; border: 1px solid #404040; background-color: #282828; color: white;">
            @error('cover_image')
                <span style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: flex; align-items: center; gap: 0.5rem; color: #e5e5e5;">
                <input type="checkbox" name="is_public" value="1" {{ old('is_public', $playlist->is_public) ? 'checked' : '' }}
                       style="width: 1.25rem; height: 1.25rem;">
                <span>Make this playlist public</span>
            </label>
        </div>

        <button type="submit" 
                style="width: 100%; padding: 0.75rem; background-color: #1DB954; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 1rem;">
            Update Playlist
        </button>
    </form>

    <div style="text-align: center; margin-top: 1.5rem;">
        <a href="{{ route('playlists.show', $playlist) }}" style="color: #1DB954; text-decoration: none;">← Back to Playlist</a>
    </div>
</div>
@endsection

