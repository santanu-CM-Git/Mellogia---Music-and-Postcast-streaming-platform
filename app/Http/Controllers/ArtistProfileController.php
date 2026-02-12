<?php

namespace App\Http\Controllers;

use App\Models\ArtistProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ArtistProfileController extends Controller
{
    /**
     * Show the pending status page when artist profile status is pending (from API/DB).
     */
    public function showPendingStatus()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (!$user->artistProfile) {
            return redirect()->route('artist.account-application');
        }

        if ($user->artistProfile->status !== 'pending') {
            return redirect()->route('artist-profile.show');
        }

        return view('frontend.artist-account-application-pending-status');
    }

    /**
     * Show the artist account application page (public, used from "Create a free account").
     */
    public function showApplication()
    {
        $user = Auth::user();

        if ($user && $user->artistProfile) {
            if ($user->artistProfile->status === 'pending') {
                return redirect()->route('artist.pending-status');
            }
            return redirect()->route('artist-profile.show')
                ->with('info', 'You have already applied for an artist account.');
        }

        if ($user && $user->isArtist()) {
            return redirect()->route('home')
                ->with('info', 'You are already an approved artist.');
        }

        return view('frontend.artist-account-application');
    }

    public function create()
    {
        $user = Auth::user();

        // Check if user already has an artist profile
        if ($user->artistProfile) {
            return redirect()->route('artist-profile.show')
                ->with('info', 'You have already applied for an artist account.');
        }

        // Check if user is already an approved artist
        if ($user->isArtist()) {
            return redirect()->route('home')
                ->with('info', 'You are already an approved artist.');
        }

        return view('artist-profile.create');
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        // Check if user already has an artist profile
        if ($user->artistProfile) {
            return redirect()->route('artist-profile.show')
                ->with('error', 'You have already applied for an artist account.');
        }

        $validated = $request->validate([
            'artist_name' => 'required|string|max:255',
            'bio' => 'nullable|string|max:2000',
            'image' => 'nullable|image|max:2048',
        ]);

        $artistProfile = ArtistProfile::create([
            'user_id' => $user->id,
            'artist_name' => $validated['artist_name'],
            'bio' => $validated['bio'] ?? null,
            'image' => $request->hasFile('image') ? $request->file('image')->store('artist-profiles', 'public') : null,
            'status' => 'pending',
        ]);

        return redirect()->route('artist.pending-status')
            ->with('success', 'Your artist profile application has been submitted. Please wait for admin approval.');
    }

    public function show()
    {
        $user = Auth::user();

        if (!$user->artistProfile) {
            return redirect()->route('artist.account-application');
        }

        // If status is pending, show pending status page instead of profile page
        if ($user->artistProfile->status === 'pending') {
            return redirect()->route('artist.pending-status');
        }

        $profile = $user->artistProfile()
            ->with(['songs', 'albums', 'podcasts'])
            ->withCount('followers')
            ->first();

        return view('frontend.artist-profile', [
            'profile' => $profile,
            'user' => $user,
        ]);
    }

    public function edit()
    {
        $user = Auth::user();

        if (!$user->artistProfile) {
            return redirect()->route('artist.account-application');
        }

        if ($user->artistProfile->status === 'pending') {
            return redirect()->route('artist.pending-status');
        }

        $profile = $user->artistProfile;

        return view('frontend.artist-profile-edit', [
            'profile' => $profile,
            'user' => $user,
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        if (!$user->artistProfile) {
            return redirect()->route('artist.account-application');
        }

        $validated = $request->validate([
            'artist_name' => 'required|string|max:255',
            'bio' => 'nullable|string|max:5000',
            'image' => 'nullable|image|max:2048',
            'cover_photo' => 'nullable|image|max:4096',
        ]);

        $profile = $user->artistProfile;
        $updateData = [
            'artist_name' => $validated['artist_name'],
            'bio' => $validated['bio'] ?? null,
        ];

        // Handle profile image upload
        if ($request->hasFile('image')) {
            $oldImage = $profile->getRawOriginal('image');
            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
            $updateData['image'] = $request->file('image')->store('artist-profiles', 'public');
        }

        // Handle cover photo upload
        if ($request->hasFile('cover_photo')) {
            $oldCover = $profile->getRawOriginal('cover_photo');
            if ($oldCover) {
                Storage::disk('public')->delete($oldCover);
            }
            $updateData['cover_photo'] = $request->file('cover_photo')->store('artist-profiles/cover-photos', 'public');
        }

        $profile->update($updateData);

        return redirect()->route('artist-profile.show')
            ->with('success', 'Profile updated successfully!');
    }
}
