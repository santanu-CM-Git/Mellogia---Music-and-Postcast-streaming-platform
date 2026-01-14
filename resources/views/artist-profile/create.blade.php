@extends('layouts.app')

@section('title', 'Apply for Artist Account - ' . \App\Models\SiteSetting::getAppName())

@section('content')
<div style="max-width: 800px; margin: 0 auto; padding: 2rem; background-color: #1a1a1a; border-radius: 8px;">
    <h2 class="text-4xl font-bold mb-6 text-center">Apply for Artist Account</h2>

    @if(session('success'))
        <div style="background-color: #1DB954; color: white; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background-color: #ef4444; color: white; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('artist-profile.store') }}" enctype="multipart/form-data">
        @csrf

        <div style="margin-bottom: 1.5rem;">
            <label for="artist_name" style="display: block; margin-bottom: 0.5rem; color: #e5e5e5; font-weight: 500;">Artist Name *</label>
            <input type="text" id="artist_name" name="artist_name" value="{{ old('artist_name') }}" required 
                   style="width: 100%; padding: 0.75rem; border-radius: 4px; border: 1px solid #404040; background-color: #282828; color: white;"
                   placeholder="Enter your artist name">
            @error('artist_name')
                <span style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="bio" style="display: block; margin-bottom: 0.5rem; color: #e5e5e5; font-weight: 500;">Bio</label>
            <textarea id="bio" name="bio" rows="5" 
                      style="width: 100%; padding: 0.75rem; border-radius: 4px; border: 1px solid #404040; background-color: #282828; color: white; resize: vertical;"
                      placeholder="Tell us about yourself and your music...">{{ old('bio') }}</textarea>
            @error('bio')
                <span style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label for="image" style="display: block; margin-bottom: 0.5rem; color: #e5e5e5; font-weight: 500;">Profile Image</label>
            <input type="file" id="image" name="image" accept="image/*" 
                   style="width: 100%; padding: 0.75rem; border-radius: 4px; border: 1px solid #404040; background-color: #282828; color: white;">
            @error('image')
                <span style="color: #ef4444; font-size: 0.875rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
            @enderror
            <p style="color: #a3a3a3; font-size: 0.875rem; margin-top: 0.25rem;">Maximum file size: 2MB</p>
        </div>

        <div style="background-color: #2a2a2a; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem;">
            <p style="color: #e5e5e5; font-size: 0.9rem;">
                <strong style="color: #1DB954;">Note:</strong> After submitting your application, our admin team will review it. 
                You'll be notified once your artist account is approved. Once approved, you'll be able to:
            </p>
            <ul style="color: #a3a3a3; font-size: 0.9rem; margin-top: 0.5rem; padding-left: 1.5rem;">
                <li>Upload your own songs</li>
                <li>Set songs as private or public</li>
                <li>Manage your music catalog</li>
                <li>Listen to other artists' songs (subscription required)</li>
            </ul>
        </div>

        <button type="submit" 
                style="width: 100%; padding: 0.75rem; background-color: #1DB954; color: white; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; font-size: 1rem;">
            Submit Application
        </button>
    </form>

    <div style="text-align: center; margin-top: 1.5rem;">
        <a href="{{ route('home') }}" style="color: #1DB954; text-decoration: none;">← Back to Home</a>
    </div>
</div>
@endsection

