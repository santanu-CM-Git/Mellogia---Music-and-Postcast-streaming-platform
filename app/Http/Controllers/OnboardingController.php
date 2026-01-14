<?php

namespace App\Http\Controllers;

use App\Models\ArtistProfile;
use App\Models\Category;
use App\Models\UserPreference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OnboardingController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        
        // If user already completed onboarding, redirect to home
        if ($user->preference && $user->preference->onboarding_completed) {
            return redirect()->route('home');
        }

        // Get all artists for selection
        $artists = ArtistProfile::where('status', 'approved')->withCount('songs')
            ->orderBy('songs_count', 'desc')
            ->take(50)
            ->get();

        // Get all active categories
        $categories = Category::getActive();

        // Get active languages from Language model
        $languages = \App\Models\Language::getActive()->pluck('name');

        return view('onboarding.show', compact('artists', 'categories', 'languages'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'artists' => 'nullable|array',
            'artists.*' => 'exists:artist_profiles,id',
            'languages' => 'nullable|array',
            'languages.*' => 'string',
            'categories' => 'nullable|array',
            'categories.*' => 'string',
        ]);

        // Create or update user preferences
        $preference = UserPreference::updateOrCreate(
            ['user_id' => $user->id],
            [
                'preferred_languages' => $validated['languages'] ?? [],
                'preferred_categories' => $validated['categories'] ?? [],
                'onboarding_completed' => true,
            ]
        );

        // Follow selected artists
        if (!empty($validated['artists'])) {
            $user->followedArtists()->sync($validated['artists']);
        }

        return redirect()->route('home')->with('success', 'Welcome! Your preferences have been saved.');
    }
}
