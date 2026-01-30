<?php

namespace App\Http\Controllers;

use App\Models\ArtistProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArtistSelectionController extends Controller
{
    public function show()
    {
        return view('frontend.artist');
    }

    public function store(Request $request)
    {
        $request->validate([
            'artists' => 'required|array|min:3',
            'artists.*' => 'exists:artist_profiles,id',
        ], [
            'artists.required' => 'Please select at least 3 artists.',
            'artists.min' => 'Please select at least 3 artists.',
        ]);

        $user = Auth::user();

        // Sync user's followed artists
        $user->followedArtists()->sync($request->artists);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Your favorite artists have been saved!',
            ]);
        }

        return redirect()->route('home')->with('success', 'Your favorite artists have been saved!');
    }
}
