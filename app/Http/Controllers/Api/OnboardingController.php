<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ArtistProfile;
use App\Models\Category;
use App\Models\UserPreference;
use Illuminate\Http\Request;

class OnboardingController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated',
            ], 401);
        }
        
        // If user already completed onboarding, return status
        if ($user->preference && $user->preference->onboarding_completed) {
            return response()->json([
                'success' => true,
                'completed' => true,
                'message' => 'Onboarding already completed',
            ]);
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

        return response()->json([
            'success' => true,
            'completed' => false,
            'data' => [
                'artists' => $artists->map(function($artist) {
                    return [
                        'id' => $artist->id,
                        'name' => $artist->artist_name,
                        'image' => $artist->image ? \Illuminate\Support\Facades\Storage::url($artist->image) : null,
                        'songs_count' => $artist->songs_count,
                    ];
                }),
                'categories' => $categories->map(function($category) {
                    return [
                        'id' => $category->id,
                        'name' => $category->name,
                        'slug' => $category->slug,
                    ];
                }),
                'languages' => $languages,
            ],
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated',
            ], 401);
        }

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

        return response()->json([
            'success' => true,
            'message' => 'Welcome! Your preferences have been saved.',
            'data' => [
                'preference' => [
                    'preferred_languages' => $preference->preferred_languages,
                    'preferred_categories' => $preference->preferred_categories,
                    'onboarding_completed' => $preference->onboarding_completed,
                ],
                'followed_artists_count' => $user->followedArtists()->count(),
            ],
        ]);
    }
}
