@extends('layouts.app')

@php
use Illuminate\Support\Facades\Storage;
@endphp

@section('title', 'My Artist Profile - ' . \App\Models\SiteSetting::getAppName())

@section('content')
<div style="max-width: 800px; margin: 0 auto; padding: 2rem; background-color: #1a1a1a; border-radius: 8px;">
    <h2 class="text-4xl font-bold mb-6 text-center">My Artist Profile</h2>

    @if(session('success'))
        <div style="background-color: #1DB954; color: white; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('info'))
        <div style="background-color: #3b82f6; color: white; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">
            {{ session('info') }}
        </div>
    @endif

    @php
        $profile = $user->artistProfile;
    @endphp

    @if($profile)
        <div style="background-color: #2a2a2a; padding: 2rem; border-radius: 8px; margin-bottom: 2rem;">
            @if($profile->image)
                <div style="text-align: center; margin-bottom: 1.5rem;">
                    <img src="{{ Storage::url($profile->image) }}" alt="{{ $profile->artist_name }}"
                         style="width: 200px; height: 200px; border-radius: 50%; object-fit: cover; border: 3px solid #1DB954;">
                </div>
            @endif

            <h3 style="font-size: 2rem; font-weight: bold; margin-bottom: 0.5rem; text-align: center;">{{ $profile->artist_name }}</h3>

            @if($profile->bio)
                <p style="color: #e5e5e5; margin-bottom: 1.5rem; text-align: center;">{{ $profile->bio }}</p>
            @endif

            <div style="text-align: center; margin-top: 1.5rem;">
                @if($profile->status === 'pending')
                    <div style="background-color: #f59e0b; color: white; padding: 1rem; border-radius: 4px; display: inline-block;">
                        <strong>⏳ Status: Pending Approval</strong>
                        <p style="margin-top: 0.5rem; font-size: 0.9rem;">Your application is under review. Please wait for admin approval.</p>
                    </div>
                @elseif($profile->status === 'approved')
                    <div style="background-color: #1DB954; color: white; padding: 1rem; border-radius: 4px; display: inline-block;">
                        <strong>✅ Status: Approved</strong>
                        <p style="margin-top: 0.5rem; font-size: 0.9rem;">Congratulations! You are now an approved artist. You can now upload your songs.</p>
                    </div>
                @elseif($profile->status === 'rejected')
                    <div style="background-color: #ef4444; color: white; padding: 1rem; border-radius: 4px; display: inline-block;">
                        <strong>❌ Status: Rejected</strong>
                        @if($profile->rejection_reason)
                            <p style="margin-top: 0.5rem; font-size: 0.9rem;"><strong>Reason:</strong> {{ $profile->rejection_reason }}</p>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        @if($profile->status === 'approved' && $user->isArtist())
            <div style="text-align: center; margin-top: 2rem; display: flex; gap: 1rem; justify-content: center;">
                <a href="/admin/albums/create" style="display: inline-block; padding: 0.75rem 2rem; background-color: #3b82f6; color: white; border-radius: 4px; text-decoration: none; font-weight: bold;">
                    Create Album
                </a>
                <a href="/admin/songs/create" style="display: inline-block; padding: 0.75rem 2rem; background-color: #1DB954; color: white; border-radius: 4px; text-decoration: none; font-weight: bold;">
                    Upload New Song
                </a>
            </div>
        @endif
    @else
        <div style="text-align: center; padding: 2rem;">
            <p style="color: #e5e5e5; margin-bottom: 1.5rem;">You haven't applied for an artist account yet.</p>
            <a href="{{ route('artist-profile.create') }}"
               style="display: inline-block; padding: 0.75rem 2rem; background-color: #1DB954; color: white; border-radius: 4px; text-decoration: none; font-weight: bold;">
                Apply Now
            </a>
        </div>
    @endif

    <div style="text-align: center; margin-top: 2rem;">
        <a href="{{ route('home') }}" style="color: #1DB954; text-decoration: none;">← Back to Home</a>
    </div>
</div>

@if(session('success'))
<script>
    alert({{ json_encode(session('success')) }});
</script>
@endif
@endsection

