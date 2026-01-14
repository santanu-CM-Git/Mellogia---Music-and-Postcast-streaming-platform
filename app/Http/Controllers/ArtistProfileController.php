<?php

namespace App\Http\Controllers;

use App\Models\ArtistProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ArtistProfileController extends Controller
{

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

        return redirect()->route('artist-profile.show')
            ->with('success', 'Your artist profile application has been submitted. Please wait for admin approval.');
    }

    public function show()
    {
        $user = Auth::user();
        
        if (!$user->artistProfile) {
            return redirect()->route('artist-profile.create');
        }

        return view('artist-profile.show', compact('user'));
    }
}
