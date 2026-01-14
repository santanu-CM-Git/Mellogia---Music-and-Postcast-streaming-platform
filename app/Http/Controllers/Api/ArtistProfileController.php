<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ArtistProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
                'cover_photo' => 'nullable|image|max:2048',
            ]);

            // Create artist profile
            $artistProfile = ArtistProfile::create([
                'user_id' => $user->id,
                'artist_name' => $validated['artist_name'],
                'bio' => $validated['bio'] ?? null,
                'image' => $request->hasFile('image') ? $request->file('image')->store('artist-profiles', 'public') : null,
                'cover_photo' => $request->hasFile('cover_photo') ? $request->file('cover_photo')->store('artist-profiles/cover-photos', 'public') : null,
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

    public function update(Request $request)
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
            $artistProfile = $user->artistProfile;
            if (!$artistProfile) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have not created an artist profile yet.',
                ], 404);
            }

            // Handle form-data with PUT/PATCH - PHP doesn't populate $_POST for PUT/PATCH
            // So Laravel's $request->all() will be empty, we need to parse manually
            $input = $request->all();

            // If input is empty and this is a PUT/PATCH request, manually parse form-data
            if (empty($input) && in_array($request->method(), ['PUT', 'PATCH'])) {
                $contentType = $request->header('Content-Type', '');

                if (str_contains($contentType, 'multipart/form-data')) {
                    // Parse multipart/form-data manually
                    $rawContent = file_get_contents('php://input');

                    // Extract boundary from Content-Type header
                    if (preg_match('/boundary=(.*)$/i', $contentType, $matches)) {
                        $boundary = '--' . trim($matches[1]);
                        $parts = explode($boundary, $rawContent);

                        $parsedData = [];
                        foreach ($parts as $part) {
                            $part = trim($part);

                            // Skip empty parts and closing boundary
                            if (empty($part) || $part === '--') {
                                continue;
                            }

                            // Extract field name
                            if (preg_match('/name="([^"]+)"/', $part, $nameMatch)) {
                                $fieldName = $nameMatch[1];

                                // Skip file fields (they're handled by hasFile())
                                if (preg_match('/filename="([^"]+)"/', $part)) {
                                    continue;
                                }

                                // Extract field value (content after headers)
                                // Headers end with \r\n\r\n, value is before the next boundary or end
                                if (preg_match('/\r\n\r\n(.*?)(?:\r\n--|$)/s', $part, $valueMatch)) {
                                    $parsedData[$fieldName] = trim($valueMatch[1]);
                                }
                            }
                        }

                        // Merge parsed data into request
                        if (!empty($parsedData)) {
                            $request->merge($parsedData);
                            $input = array_merge($input, $parsedData);
                        }
                    }
                }
            }

            // Check for files separately
            $hasImage = $request->hasFile('image');
            $hasCoverPhoto = $request->hasFile('cover_photo');

            // Get field values - check multiple ways for form-data compatibility
            $artistName = $input['artist_name'] ?? $request->input('artist_name') ?? $request->get('artist_name') ?? null;
            $bio = $input['bio'] ?? $request->input('bio') ?? $request->get('bio') ?? null;

            // Check if we have any data (text fields or files)
            $hasTextData = !empty($artistName) || ($bio !== null && $bio !== '');
            $hasAnyData = $hasTextData || $hasImage || $hasCoverPhoto;

            // Return error if no data provided
            if (!$hasAnyData) {
                return response()->json([
                    'success' => false,
                    'message' => 'No data provided to update.',
                ], 422);
            }

            // Build validation rules dynamically based on provided fields
            $rules = [];

            if (!empty($artistName)) {
                $rules['artist_name'] = 'required|string|max:255';
            }

            if ($bio !== null) {
                $rules['bio'] = 'nullable|string|max:2000';
            }

            if ($hasImage) {
                $rules['image'] = 'nullable|image|max:2048';
            }
            if ($hasCoverPhoto) {
                $rules['cover_photo'] = 'nullable|image|max:2048';
            }

            // Validate only if rules exist
            $validated = [];
            if (!empty($rules)) {
                $validated = $request->validate($rules);
            }

            // Prepare update data
            $updateData = [];

            // Handle artist_name - get from validated first, then from our extracted value
            if (isset($validated['artist_name'])) {
                $updateData['artist_name'] = $validated['artist_name'];
            } elseif (!empty($artistName)) {
                $updateData['artist_name'] = $artistName;
            }

            // Handle bio - get from validated first, then from our extracted value
            if (isset($validated['bio'])) {
                $updateData['bio'] = $validated['bio'];
            } elseif ($bio !== null) {
                $updateData['bio'] = $bio !== '' ? $bio : null;
            }

            // Handle image upload
            if ($request->hasFile('image')) {
                try {
                    // Delete old image if exists
                    $oldImage = $artistProfile->getRawOriginal('image');
                    if ($oldImage) {
                        Storage::disk('public')->delete($oldImage);
                    }
                    $updateData['image'] = $request->file('image')->store('artist-profiles', 'public');
                } catch (\Exception $e) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to upload image.',
                        'error' => config('app.debug') ? $e->getMessage() : null,
                    ], 500);
                }
            }

            // Handle cover photo upload
            if ($request->hasFile('cover_photo')) {
                try {
                    // Delete old cover photo if exists
                    $oldCoverPhoto = $artistProfile->getRawOriginal('cover_photo');
                    if ($oldCoverPhoto) {
                        Storage::disk('public')->delete($oldCoverPhoto);
                    }
                    $updateData['cover_photo'] = $request->file('cover_photo')->store('artist-profiles/cover-photos', 'public');
                } catch (\Exception $e) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to upload cover photo.',
                        'error' => config('app.debug') ? $e->getMessage() : null,
                    ], 500);
                }
            }

            // Update artist profile only if there's data to update
            if (!empty($updateData)) {
                $artistProfile->update($updateData);
                $artistProfile->refresh();
            }

            return response()->json([
                'success' => true,
                'message' => 'Artist profile updated successfully.',
                'data' => $artistProfile,
            ]);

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
                'message' => 'Failed to update artist profile. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : 'An error occurred while updating artist profile.',
            ], 500);
        }
    }
}

