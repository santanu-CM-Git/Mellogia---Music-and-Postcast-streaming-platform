<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ArtistProfile;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ArtistProfileController extends Controller
{
    public function create(Request $request)
    {
        try {
            // Check if user is authenticated
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            // Check if user already has an artist profile
            if ($user->artistProfile) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have already applied for an artist account.',
                    'data' => $user->artistProfile,
                ], 400);
            }

            // Check if user is already an approved artist
            if ($user->isArtist()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are already an approved artist.',
                ], 400);
            }

            return response()->json([
                'success' => true,
                'message' => 'You can create an artist profile',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to check artist profile status. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : 'An error occurred.',
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            // Check if user is authenticated
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            // Check if user already has an artist profile
            if ($user->artistProfile) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have already applied for an artist account.',
                    'data' => $user->artistProfile,
                ], 400);
            }

            // Validate request data
            $validated = $request->validate([
                'artist_name' => 'required|string|max:255',
                'bio' => 'nullable|string|max:2000',
                'image' => 'nullable|image|max:2048',
            ]);

            // Create artist profile
            $artistProfile = ArtistProfile::create([
                'user_id' => $user->id,
                'artist_name' => $validated['artist_name'],
                'bio' => $validated['bio'] ?? null,
                'image' => $request->hasFile('image') ? $request->file('image')->store('artist-profiles', 'public') : null,
                'status' => 'pending',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Your artist profile application has been submitted. Please wait for admin approval.',
                'data' => $artistProfile,
            ], 201);

        } catch (ValidationException $e) {
            // Handle validation errors
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);

        } catch (\Exception $e) {
            // Handle any other exceptions (database errors, file upload failures, etc.)
            return response()->json([
                'success' => false,
                'message' => 'Failed to create artist profile. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : 'An error occurred while creating artist profile.',
            ], 500);
        }
    }

    public function show(Request $request)
    {
        try {
            // Check if user is authenticated
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            // Check if user has an artist profile
            if (!$user->artistProfile) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have not created an artist profile yet.',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'artist_profile' => $user->artistProfile,
                ],
            ]);

        } catch (\Exception $e) {
            // Handle any exceptions (database errors, etc.)
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve artist profile. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : 'An error occurred while retrieving artist profile.',
            ], 500);
        }
    }
}

