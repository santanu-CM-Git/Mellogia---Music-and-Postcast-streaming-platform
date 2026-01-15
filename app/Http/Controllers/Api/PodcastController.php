<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Podcast;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PodcastController extends Controller
{
    public function store(Request $request)
    {
        try {
            // Check if user is authenticated and has artist profile
            $user = $request->user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            $artistProfile = $user->artistProfile;
            if (!$artistProfile) {
                return response()->json([
                    'success' => false,
                    'message' => 'You need to have an artist profile to upload podcasts.',
                ], 403);
            }

            // Validate request data
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'artist_id' => 'nullable|exists:artist_profiles,id',
                'video_file' => 'nullable|file|mimes:mp4,avi,mov,wmv,flv,webm|max:102400', // 100MB max
                'description' => 'nullable|string',
                'price' => 'nullable|numeric|min:0',
                'image' => 'nullable|image',
                'is_public' => 'nullable|boolean',
                'label' => 'nullable|string|max:255',
                'release_date' => 'nullable|date',
                'release_time' => 'nullable|date_format:H:i:s',
            ]);

            // Use authenticated user's artist profile ID
            $validated['artist_id'] = $artistProfile->id;

            // Handle video file upload
            if ($request->hasFile('video_file')) {
                $validated['video_file'] = $request->file('video_file')->store('podcasts/videos', 'public');
            } else {
                $validated['video_file'] = null;
            }

            // Handle image upload
            if ($request->hasFile('image')) {
                $validated['image'] = $request->file('image')->store('podcasts/images', 'public');
            } else {
                $validated['image'] = null;
            }

            // Set default values
            $validated['price'] = $validated['price'] ?? 0;
            $validated['is_public'] = $validated['is_public'] ?? false;

            // Create podcast
            $podcast = Podcast::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Podcast uploaded successfully!',
                'data' => $podcast,
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload podcast. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
