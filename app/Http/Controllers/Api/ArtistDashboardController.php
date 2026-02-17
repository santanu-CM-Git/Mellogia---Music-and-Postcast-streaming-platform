<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\ArtistProfile;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ArtistDashboardController extends Controller
{
        public function index(Request $request)
    {
        $user = $request->user();
        $artist = $user->artistProfile;

        if (!$artist) {
            return response()->json([
                'success' => false,
                'message' => 'You need to create an artist profile first.',
            ], 400);
        }

        // If artist profile is not approved yet
        if ($artist->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Your artist profile is pending admin approval. You can access the dashboard once approved.',
                'status' => $artist->status,
            ], 403);
        }

        $artist->loadCount(['followers', 'podcasts']);
        $stats = $this->getArtistStats($artist);

        // Chart data with configurable days
        $chartDays = (int) $request->get('chart_days', 30);
        if (!in_array($chartDays, [7, 30, 90])) {
            $chartDays = 30;
        }
        $chartData = $this->getPerformanceChartData($artist, $chartDays);

        return response()->json([
            'success' => true,
            'data' => [
                'artist' => $artist,
                'stats' => $stats,
                'chart_data' => $chartData,
                'chart_days' => $chartDays,
            ],
        ]);
    }

    /**
     * Artist Earnings API
     */
    public function earnings(Request $request)
    {
        try {
            $user = $request->user();
            $artist = $user->artistProfile;

            if (!$artist) {
                return response()->json([
                    'success' => false,
                    'message' => 'Artist profile not found.',
                ], 404);
            }

            $podcastIds = $artist->podcasts()->pluck('id');

            // Earnings summary
            $totalEarnings = \App\Models\PodcastPurchase::whereIn('podcast_id', $podcastIds)
                ->sum('amount_paid');

            $earningsThisMonth = \App\Models\PodcastPurchase::whereIn('podcast_id', $podcastIds)
                ->whereMonth('purchased_at', now()->month)
                ->whereYear('purchased_at', now()->year)
                ->sum('amount_paid');

            $earningsLastMonth = \App\Models\PodcastPurchase::whereIn('podcast_id', $podcastIds)
                ->whereMonth('purchased_at', now()->subMonth()->month)
                ->whereYear('purchased_at', now()->subMonth()->year)
                ->sum('amount_paid');

            $totalSales = \App\Models\PodcastPurchase::whereIn('podcast_id', $podcastIds)->count();

            $salesThisMonth = \App\Models\PodcastPurchase::whereIn('podcast_id', $podcastIds)
                ->whereMonth('purchased_at', now()->month)
                ->whereYear('purchased_at', now()->year)
                ->count();

            // Monthly chart data (last 12 months)
            $chartLabels = [];
            $chartEarnings = [];
            $chartSales = [];

            for ($i = 11; $i >= 0; $i--) {
                $date = now()->subMonths($i);
                $chartLabels[] = $date->format('M Y');

                $chartEarnings[] = (float) \App\Models\PodcastPurchase::whereIn('podcast_id', $podcastIds)
                    ->whereMonth('purchased_at', $date->month)
                    ->whereYear('purchased_at', $date->year)
                    ->sum('amount_paid');

                $chartSales[] = \App\Models\PodcastPurchase::whereIn('podcast_id', $podcastIds)
                    ->whereMonth('purchased_at', $date->month)
                    ->whereYear('purchased_at', $date->year)
                    ->count();
            }

            // Recent transactions (paginated)
            $transactions = \App\Models\PodcastPurchase::whereIn('podcast_id', $podcastIds)
                ->with(['podcast:id,title,image,price', 'user:id,name,email'])
                ->latest('purchased_at')
                ->paginate($request->get('per_page', 15));

            // Top selling podcasts
            $topPodcasts = \App\Models\PodcastPurchase::whereIn('podcast_id', $podcastIds)
                ->select('podcast_id')
                ->selectRaw('COUNT(*) as sales_count')
                ->selectRaw('SUM(amount_paid) as total_revenue')
                ->groupBy('podcast_id')
                ->orderByDesc('total_revenue')
                ->limit(5)
                ->with('podcast:id,title,image,price')
                ->get();

            // Current subscription info
            $subscription = $user->subscription;
            $subscriptionData = null;
            if ($subscription) {
                $subscriptionData = [
                    'id' => $subscription->id,
                    'name' => $subscription->name,
                    'price' => (float) $subscription->price,
                    'duration' => $subscription->duration,
                    'songs_limit' => $subscription->songs_limit,
                    'listen_limit_label' => $subscription->listen_limit_label,
                    'features' => $subscription->features,
                    'expires_at' => $user->subscription_expires_at,
                ];
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'summary' => [
                        'total_earnings' => (float) $totalEarnings,
                        'earnings_this_month' => (float) $earningsThisMonth,
                        'earnings_last_month' => (float) $earningsLastMonth,
                        'total_sales' => $totalSales,
                        'sales_this_month' => $salesThisMonth,
                    ],
                    'chart' => [
                        'labels' => $chartLabels,
                        'earnings' => $chartEarnings,
                        'sales' => $chartSales,
                    ],
                    'subscription' => $subscriptionData,
                    'top_podcasts' => $topPodcasts,
                    'transactions' => $transactions,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching artist earnings: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $request->user()?->id,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching earnings.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    // Songs Management
    public function songs(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            $artist = $user->artistProfile;

            if (!$artist) {
                return response()->json([
                    'success' => false,
                    'message' => 'You need to create an artist profile first.',
                ], 400);
            }

            $songs = $artist->songs()->with(['album', 'languages'])->latest()->paginate(20);

            // Check if artist has no songs
            if ($songs->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have not uploaded any songs yet.',
                    'data' => $songs,
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $songs,
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching artist songs: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $request->user()?->id,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching songs.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function songsWithoutAlbum(Request $request)
    {
        try {
            $user = $request->user();
            $artist = $user->artistProfile;

            if (!$artist) {
                return response()->json([
                    'success' => false,
                    'message' => 'Artist profile not found. Please create an artist profile first.',
                ], 400);
            }

            // Get songs that are not in any album (album_id is null)
            $songs = $artist->songs()
                ->whereNull('album_id')
                ->with(['album', 'languages', 'language', 'genre', 'artist'])
                ->latest()
                ->paginate($request->get('per_page', 20));

            return response()->json([
                'success' => true,
                'data' => $songs,
                'message' => 'Songs without album retrieved successfully.',
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching songs without album: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $request->user()?->id,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching songs.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function showSongWithoutAlbum(Request $request, $songId)
    {
        try {
            $user = $request->user();
            $artist = $user->artistProfile;

            if (!$artist) {
                return response()->json([
                    'success' => false,
                    'message' => 'Artist profile not found. Please create an artist profile first.',
                ], 400);
            }

            // Get song that is not in any album and belongs to the artist
            $song = $artist->songs()
                ->whereNull('album_id')
                ->findOrFail($songId);

            $song->load(['album', 'languages', 'language', 'genre', 'artist']);

            return response()->json([
                'success' => true,
                'data' => $song,
                'message' => 'Song details retrieved successfully.',
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Song not found or song is part of an album.',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error fetching song without album: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $request->user()?->id,
                'song_id' => $songId ?? null,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching the song.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function showSong(Request $request, Song $song)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            $artist = $user->artistProfile;

            if (!$artist) {
                return response()->json([
                    'success' => false,
                    'message' => 'You need to create an artist profile first.',
                ], 400);
            }

            // Check if song exists
            if (!$song) {
                return response()->json([
                    'success' => false,
                    'message' => 'Song not found.',
                ], 404);
            }

            // Ensure song belongs to the artist
            if ($song->artist_id !== $artist->id || $song->user_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Song not found or you do not have permission to view this song.',
                ], 404);
            }

            $song->load(['album', 'languages', 'language', 'genre', 'artist']);

            return response()->json([
                'success' => true,
                'data' => $song,
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Song not found.',
            ], 404);
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Error fetching song: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $request->user()?->id,
                'song_id' => $song->id ?? null,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching the song. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function storeSong(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            $artist = $user->artistProfile;

            if (!$artist) {
                return response()->json([
                    'success' => false,
                    'message' => 'Artist profile not found. Please create an artist profile first.',
                ], 400);
            }

            // Convert string booleans to actual booleans before validation
            $request->merge([
                'explicit' => $this->convertToBoolean($request->input('explicit')),
                'is_explicit' => $this->convertToBoolean($request->input('is_explicit')),
                'is_public' => $this->convertToBoolean($request->input('is_public')),
            ]);

            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'artist_name' => 'nullable|string|max:255', // Optional: override artist name
                'contributors' => 'nullable|array',
                'contributors.*' => 'nullable|string|max:255',
                'song_writers' => 'nullable|array',
                'song_writers.*' => 'nullable|string|max:255',
                'musicians' => 'nullable|array',
                'musicians.*' => 'nullable|string|max:255',
                'album_id' => 'nullable|exists:albums,id',
                'song_file' => 'nullable|file', // Removed mimes - will validate by extension
                'file_path' => 'nullable|file', // Removed mimes - will validate by extension
                'thumbnail' => 'nullable|file', // Removed image - will validate by extension
                'cover_image' => 'nullable|file', // Removed image - will validate by extension
                'duration' => 'nullable',
                'lyrics' => 'nullable|string',
                'details' => 'nullable|string',
                'language' => 'nullable', // Will be converted to language_id
                'language_id' => 'nullable', // Will be validated after conversion
                'languages' => 'nullable|array',
                'languages.*' => 'exists:languages,id',
                'genre' => 'nullable',
                'genre_id' => 'nullable', // Will be validated after conversion
                'explicit' => 'nullable|boolean',
                'is_explicit' => 'nullable|boolean', // Alternative field name
                'tags' => 'nullable',
                'category' => 'nullable|string',
                'copyright_info' => 'nullable|string',
                'release_date' => 'nullable|date',
                'release_time' => 'nullable', // Removed strict date_format
                'is_public' => 'nullable|boolean',
            ]);

            // Validate audio file by extension (more reliable on servers than MIME)
            $songFile = $request->hasFile('song_file') ? $request->file('song_file') : $request->file('file_path');
            if ($songFile) {
                $allowedAudioExt = ['mp3', 'wav', 'm4a', 'flac', 'ogg', 'aac', 'mpeg'];
                $audioExt = strtolower($songFile->getClientOriginalExtension());
                if (!in_array($audioExt, $allowedAudioExt)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Validation failed.',
                        'errors' => ['song_file' => ['Audio file must be: ' . implode(', ', $allowedAudioExt)]],
                    ], 422);
                }
            }

            // Validate thumbnail by extension
            $thumbnail = $request->hasFile('thumbnail') ? $request->file('thumbnail') : $request->file('cover_image');
            if ($thumbnail) {
                $allowedImageExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
                $imageExt = strtolower($thumbnail->getClientOriginalExtension());
                if (!in_array($imageExt, $allowedImageExt)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Validation failed.',
                        'errors' => ['thumbnail' => ['Image must be: ' . implode(', ', $allowedImageExt)]],
                    ], 422);
                }
            }

            // Handle genre - convert name to ID if needed
            $genreInput = $validated['genre'] ?? $validated['genre_id'] ?? null;
            $genreId = null;

            if ($genreInput) {
                if (is_numeric($genreInput)) {
                    // It's already an ID, validate it exists
                    $genre = \App\Models\Genre::find($genreInput);
                    if (!$genre) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Validation failed.',
                            'errors' => ['genre' => ['The selected genre is invalid.']],
                        ], 422);
                    }
                    $genreId = $genre->id;
                } else {
                    // Try to find genre by name
                    $genre = \App\Models\Genre::where('name', $genreInput)->first();
                    if (!$genre) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Validation failed.',
                            'errors' => ['genre' => ['The selected genre is invalid.']],
                        ], 422);
                    }
                    $genreId = $genre->id;
                }
            }

            // Handle language - convert name to ID if needed
            $languageInput = $validated['language'] ?? $validated['language_id'] ?? null;
            $languageId = null;

            if ($languageInput) {
                if (is_numeric($languageInput)) {
                    // It's already an ID, validate it exists
                    $language = \App\Models\Language::find($languageInput);
                    if (!$language) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Validation failed.',
                            'errors' => ['language' => ['The selected language is invalid.']],
                        ], 422);
                    }
                    $languageId = $language->id;
                } else {
                    // Try to find language by name
                    $language = \App\Models\Language::where('name', $languageInput)->first();
                    if (!$language) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Validation failed.',
                            'errors' => ['language' => ['The selected language is invalid.']],
                        ], 422);
                    }
                    $languageId = $language->id;
                }
            }

            // Ensure at least one song file is provided (songFile already set above)
            if (!$songFile) {
                return response()->json([
                    'success' => false,
                    'message' => 'Song file is required.',
                ], 422);
            }

            // Handle tags - can be array or comma-separated string
            if (isset($validated['tags'])) {
                if (is_string($validated['tags'])) {
                    $validated['tags'] = array_map('trim', explode(',', $validated['tags']));
                }
                $validated['tags'] = array_filter($validated['tags']); // Remove empty values
                if (empty($validated['tags'])) {
                    $validated['tags'] = null;
                }
            } else {
                $validated['tags'] = null;
            }

            // Verify album belongs to artist
            if (isset($validated['album_id']) && $validated['album_id']) {
                $album = Album::find($validated['album_id']);
                if (!$album) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Album not found.',
                    ], 404);
                }
                if ($album->user_id !== $user->id) {
                    return response()->json([
                        'success' => false,
                        'message' => 'This album does not belong to you.',
                    ], 403);
                }
            }

            // Determine approval status based on artist type
            $isPublic = $validated['is_public'] ?? true;
            $approvalStatus = 'pending';

            // Prime artists: auto-approve if making public
            if ($user->isPrimeArtist() && $isPublic) {
                $approvalStatus = 'approved';
            }

            // Genre ID is already set from validation above

            // Handle explicit - support both 'explicit' and 'is_explicit' field names
            $isExplicit = $validated['is_explicit'] ?? $validated['explicit'] ?? false;

            // Convert arrays to JSON strings for storage (if they're arrays)
            $contributors = isset($validated['contributors']) ?
                (is_array($validated['contributors']) ? json_encode($validated['contributors']) : $validated['contributors']) :
                null;
            $songWriters = isset($validated['song_writers']) ?
                (is_array($validated['song_writers']) ? json_encode($validated['song_writers']) : $validated['song_writers']) :
                null;
            $musicians = isset($validated['musicians']) ?
                (is_array($validated['musicians']) ? json_encode($validated['musicians']) : $validated['musicians']) :
                null;

            // Auto-determine has_collaborator based on contributor fields
            $hasCollaborator = !empty($contributors) ||
                             !empty($songWriters) ||
                             !empty($musicians);

            // Handle file uploads - support both old and new field names
            $thumbnail = $request->hasFile('thumbnail') ? $request->file('thumbnail') : $request->file('cover_image');

            // Store files with error handling
            $filePath = null;
            $coverImagePath = null;

            try {
                $filePath = $songFile->store('songs', 'public');
                if ($thumbnail) {
                    $coverImagePath = $thumbnail->store('song-covers', 'public');
                }
            } catch (\Exception $e) {
                Log::error('File upload failed: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to upload files. Please try again.',
                    'error' => config('app.debug') ? $e->getMessage() : null,
                ], 500);
            }

            // Create song record
            $song = Song::create([
                'title' => $validated['title'],
                'artist_id' => $artist->id,
                'album_id' => $validated['album_id'] ?? null,
                'user_id' => $user->id,
                'file_path' => $filePath,
                'cover_image' => $coverImagePath,
                'duration' => $validated['duration'] ?? '00:00:00',
                'lyrics' => $validated['lyrics'] ?? null,
                'details' => $validated['details'] ?? null,
                'language_id' => $languageId,
                'tags' => $validated['tags'],
                'category' => $validated['category'] ?? null,
                'genre_id' => $genreId,
                'is_explicit' => $isExplicit,
                'has_collaborator' => $hasCollaborator,
                'contributors' => $contributors,
                'song_writers' => $songWriters,
                'musicians' => $musicians,
                'copyright_info' => $validated['copyright_info'] ?? null,
                'release_date' => $validated['release_date'] ?? null,
                'release_time' => $validated['release_time'] ?? null,
                'is_public' => $isPublic,
                'approval_status' => $approvalStatus,
                'plays_count' => 0,
            ]);

            // Sync languages if provided
            if (!empty($validated['languages'])) {
                try {
                    $song->languages()->sync($validated['languages']);
                } catch (\Exception $e) {
                    Log::warning('Failed to sync languages for song: ' . $e->getMessage());
                }
            }

            // Load relationships for response
            $song->load(['languages', 'language', 'genre', 'artist', 'album']);

            $message = $approvalStatus === 'approved'
                ? 'Song uploaded and approved successfully! It is now public.'
                : 'Song uploaded successfully! It will be reviewed by admin before going public.';

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => $song,
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Validation errors are automatically handled by Laravel
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Error uploading song: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $request->user()?->id,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while uploading the song. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function updateSong(Request $request, $songId)
    {
        try {
            $user = $request->user();

            // Get song by ID (explicit handling for route model binding issues)
            $song = Song::findOrFail($songId);

            // Verify ownership
            if ($song->user_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You can only edit your own songs.',
                ], 403);
            }

            // Get all input data
            $input = $request->all();

            // Return error if no data provided
            if (empty($input)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No data provided to update.',
                ], 422);
            }

            // Prepare validation rules based on provided fields (PATCH - only validate what's sent)
            $rules = [];

            if (isset($input['title'])) {
                $rules['title'] = 'required|string|max:255|min:1';
            }
            if (isset($input['album_id'])) {
                $rules['album_id'] = 'nullable|exists:albums,id';
            }
            if (isset($input['duration'])) {
                $rules['duration'] = 'nullable';
            }
            if (isset($input['lyrics'])) {
                $rules['lyrics'] = 'nullable|string';
            }
            if (isset($input['details'])) {
                $rules['details'] = 'nullable|string';
            }
            // Handle both 'language' and 'language_id' like storeSong
            if (isset($input['language']) || isset($input['language_id'])) {
                $rules['language'] = 'nullable';
                $rules['language_id'] = 'nullable';
            }
            // Handle both 'genre' and 'genre_id' like storeSong
            if (isset($input['genre']) || isset($input['genre_id'])) {
                $rules['genre'] = 'nullable';
                $rules['genre_id'] = 'nullable';
            }
            if (isset($input['category'])) {
                $rules['category'] = 'nullable|string';
            }
            if (isset($input['copyright_info'])) {
                $rules['copyright_info'] = 'nullable|string';
            }
            if (isset($input['release_date'])) {
                $rules['release_date'] = 'nullable|date';
            }
            if (isset($input['release_time'])) {
                $rules['release_time'] = 'nullable|date_format:H:i:s';
            }
            if (isset($input['is_public'])) {
                $rules['is_public'] = 'nullable|boolean';
            }
            if (isset($input['is_explicit'])) {
                $rules['is_explicit'] = 'nullable|boolean';
            }
            if (isset($input['contributors'])) {
                $rules['contributors'] = 'nullable|array';
                $rules['contributors.*'] = 'nullable|string|max:255';
            }
            if (isset($input['song_writers'])) {
                $rules['song_writers'] = 'nullable|array';
                $rules['song_writers.*'] = 'nullable|string|max:255';
            }
            if (isset($input['musicians'])) {
                $rules['musicians'] = 'nullable|array';
                $rules['musicians.*'] = 'nullable|string|max:255';
            }
            if (isset($input['tags'])) {
                $rules['tags'] = 'nullable';
            }
            if ($request->hasFile('song_file')) {
                $rules['song_file'] = 'nullable|file';
            }
            // Handle both 'thumbnail' and 'cover_image' like storeSong
            if ($request->hasFile('thumbnail') || $request->hasFile('cover_image')) {
                $rules['thumbnail'] = 'nullable|image';
                $rules['cover_image'] = 'nullable|image';
            }
            if (isset($input['languages'])) {
                $rules['languages'] = 'nullable|array';
                $rules['languages.*'] = 'exists:languages,id';
            }

            // Convert boolean strings
            if (isset($input['is_public'])) {
                $request->merge(['is_public' => $this->convertToBoolean($input['is_public'])]);
            }
            if (isset($input['is_explicit'])) {
                $request->merge(['is_explicit' => $this->convertToBoolean($input['is_explicit'])]);
            }

            $validated = $request->validate($rules);

            // Handle genre - convert name to ID if needed (like storeSong)
            $genreId = null;
            if (isset($validated['genre']) || isset($validated['genre_id'])) {
                $genreInput = $validated['genre'] ?? $validated['genre_id'] ?? null;

                if ($genreInput) {
                    if (is_numeric($genreInput)) {
                        // It's already an ID, validate it exists
                        $genre = \App\Models\Genre::find($genreInput);
                        if (!$genre) {
                            return response()->json([
                                'success' => false,
                                'message' => 'Validation failed.',
                                'errors' => ['genre' => ['The selected genre is invalid.']],
                            ], 422);
                        }
                        $genreId = $genre->id;
                    } else {
                        // Try to find genre by name
                        $genre = \App\Models\Genre::where('name', $genreInput)->first();
                        if (!$genre) {
                            return response()->json([
                                'success' => false,
                                'message' => 'Validation failed.',
                                'errors' => ['genre' => ['The selected genre is invalid.']],
                            ], 422);
                        }
                        $genreId = $genre->id;
                    }
                }
            }

            // Handle language - convert name to ID if needed (like storeSong)
            $languageId = null;
            if (isset($validated['language']) || isset($validated['language_id'])) {
                $languageInput = $validated['language'] ?? $validated['language_id'] ?? null;

                if ($languageInput) {
                    if (is_numeric($languageInput)) {
                        // It's already an ID, validate it exists
                        $language = \App\Models\Language::find($languageInput);
                        if (!$language) {
                            return response()->json([
                                'success' => false,
                                'message' => 'Validation failed.',
                                'errors' => ['language' => ['The selected language is invalid.']],
                            ], 422);
                        }
                        $languageId = $language->id;
                    } else {
                        // Try to find language by name
                        $language = \App\Models\Language::where('name', $languageInput)->first();
                        if (!$language) {
                            return response()->json([
                                'success' => false,
                                'message' => 'Validation failed.',
                                'errors' => ['language' => ['The selected language is invalid.']],
                            ], 422);
                        }
                        $languageId = $language->id;
                    }
                }
            }

            // Prepare update data - only include fields that are actually in the request
            $updateData = [];

            // Handle album_id with ownership check
            if (isset($validated['album_id'])) {
                if ($validated['album_id']) {
                    $album = Album::find($validated['album_id']);
                    if (!$album || $album->user_id !== $user->id) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Invalid album or album does not belong to you.',
                        ], 422);
                    }
                }
                $updateData['album_id'] = $validated['album_id'];
            }

            // Handle simple fields (only if present in validated)
            $simpleFields = [
                'title', 'duration', 'lyrics', 'details',
                'category', 'copyright_info', 'release_date',
                'release_time', 'is_public', 'is_explicit'
            ];

            foreach ($simpleFields as $field) {
                if (array_key_exists($field, $validated)) {
                    $updateData[$field] = $validated[$field];
                }
            }

            // Add genre_id and language_id if they were converted
            if ($genreId !== null) {
                $updateData['genre_id'] = $genreId;
            } elseif (isset($validated['genre']) && $validated['genre'] === null) {
                // Allow clearing genre by passing null
                $updateData['genre_id'] = null;
            } elseif (isset($validated['genre_id']) && $validated['genre_id'] === null) {
                $updateData['genre_id'] = null;
            }

            if ($languageId !== null) {
                $updateData['language_id'] = $languageId;
            } elseif (isset($validated['language']) && $validated['language'] === null) {
                // Allow clearing language by passing null
                $updateData['language_id'] = null;
            } elseif (isset($validated['language_id']) && $validated['language_id'] === null) {
                $updateData['language_id'] = null;
            }

            // Handle tags
            if (isset($validated['tags'])) {
                $tags = $validated['tags'];
                if (is_string($tags)) {
                    $tags = array_map('trim', explode(',', $tags));
                }
                $tags = is_array($tags) ? array_filter($tags) : null;
                $updateData['tags'] = !empty($tags) ? $tags : null;
            }

            // Handle collaborator fields - Auto-determine has_collaborator based on provided fields
            // Get current values if not provided in request
            $contributors = isset($validated['contributors']) ?
                (is_array($validated['contributors']) ? json_encode($validated['contributors']) : $validated['contributors']) :
                $song->contributors;
            $songWriters = isset($validated['song_writers']) ?
                (is_array($validated['song_writers']) ? json_encode($validated['song_writers']) : $validated['song_writers']) :
                $song->song_writers;
            $musicians = isset($validated['musicians']) ?
                (is_array($validated['musicians']) ? json_encode($validated['musicians']) : $validated['musicians']) :
                $song->musicians;

            // Update collaborator fields if provided in request
            if (isset($validated['contributors'])) {
                $updateData['contributors'] = $contributors;
            }
            if (isset($validated['song_writers'])) {
                $updateData['song_writers'] = $songWriters;
            }
            if (isset($validated['musicians'])) {
                $updateData['musicians'] = $musicians;
            }

            // Auto-determine has_collaborator based on final values
            $hasCollaborator = !empty($contributors) || !empty($songWriters) || !empty($musicians);

            // Always update has_collaborator based on actual data
            if (isset($validated['contributors']) || isset($validated['song_writers']) || isset($validated['musicians'])) {
                $updateData['has_collaborator'] = $hasCollaborator;

                // If has_collaborator is false, clear all collaborator fields
                if (!$hasCollaborator) {
                    $updateData['contributors'] = null;
                    $updateData['song_writers'] = null;
                    $updateData['musicians'] = null;
                }
            }

            // Handle file uploads
            if ($request->hasFile('song_file')) {
                try {
                    if ($song->file_path) {
                        Storage::disk('public')->delete($song->file_path);
                    }
                    $updateData['file_path'] = $request->file('song_file')->store('songs', 'public');
                } catch (\Exception $e) {
                    Log::error('Song file upload failed: ' . $e->getMessage());
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to upload song file.',
                        'error' => config('app.debug') ? $e->getMessage() : null,
                    ], 500);
                }
            }

            // Handle file uploads - support both 'thumbnail' and 'cover_image' like storeSong
            $thumbnail = $request->hasFile('thumbnail') ? $request->file('thumbnail') : ($request->hasFile('cover_image') ? $request->file('cover_image') : null);

            if ($thumbnail) {
                try {
                    if ($song->cover_image) {
                        Storage::disk('public')->delete($song->cover_image);
                    }
                    $updateData['cover_image'] = $thumbnail->store('song-covers', 'public');
                } catch (\Exception $e) {
                    Log::error('Cover image/thumbnail upload failed: ' . $e->getMessage());
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to upload cover image/thumbnail.',
                        'error' => config('app.debug') ? $e->getMessage() : null,
                    ], 500);
                }
            }

            // If song is being made private or non-approved, remove from album
            if (isset($updateData['is_public']) && $updateData['is_public'] === false) {
                $updateData['album_id'] = null;
            }

            // Update the song
            if (!empty($updateData)) {
                $song->update($updateData);
            }

            // Sync languages if provided
            if (isset($validated['languages'])) {
                $song->languages()->sync($validated['languages']);
            }

            // Load relationships
            $song->load(['languages', 'language', 'genre', 'artist', 'album']);

            return response()->json([
                'success' => true,
                'message' => 'Song updated successfully!',
                'data' => $song->fresh(['languages', 'language', 'genre', 'artist', 'album']),
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Song not found.',
            ], 404);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error updating song: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $request->user()?->id,
                'song_id' => $songId ?? null,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating the song.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function destroySong(Request $request, $songId)
    {
        try {
            $user = $request->user();

            // Get song by ID
            $song = Song::findOrFail($songId);

            // Ensure song belongs to artist
            if ($song->user_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You can only delete your own songs.',
                ], 403);
            }

            // Check if already soft deleted
            if ($song->trashed()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Song is already deleted.',
                ], 404);
            }

            // Soft delete the song (files are kept for potential restore)
            $song->delete();

            return response()->json([
                'success' => true,
                'message' => 'Song deleted successfully!',
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Song not found.',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error deleting song: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $request->user()?->id,
                'song_id' => $songId ?? null,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while deleting the song.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function toggleSongPublic(Request $request, Song $song)
    {
        $user = $request->user();

        // Ensure song belongs to artist
        if ($song->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You can only toggle your own songs.',
            ], 403);
        }

        $isPublic = !$song->is_public;

        // If song is already approved, just toggle public/private without changing approval
        if ($song->approval_status === 'approved') {
            $updateData = ['is_public' => $isPublic];
            if (!$isPublic) {
                $updateData['album_id'] = null; // Remove from album when making private
            }
            $song->update($updateData);

            return response()->json([
                'success' => true,
                'is_public' => $song->is_public,
                'approval_status' => $song->approval_status,
                'message' => $isPublic ? 'Song is now public.' : 'Song is now private.'
            ]);
        }

        // Handle approval status when making public (for non-approved songs)
        if ($isPublic) {
            // If making public, check if prime artist
            if ($user->isPrimeArtist()) {
                $song->update([
                    'is_public' => true,
                    'approval_status' => 'approved',
                ]);
            } else {
                // Normal artist: set to pending
                $song->update([
                    'is_public' => true,
                    'approval_status' => 'pending',
                ]);
            }
        } else {
            // Making private - remove from album and update is_public
            $song->update([
                'is_public' => false,
                'album_id' => null,
            ]);
        }

        return response()->json([
            'success' => true,
            'is_public' => $song->is_public,
            'approval_status' => $song->approval_status,
            'message' => $isPublic
                ? ($user->isPrimeArtist() ? 'Song is now public and approved!' : 'Song is now public, pending admin approval.')
                : 'Song is now private.'
        ]);
    }

    // Albums Management
    public function albums(Request $request)
    {
        $user = $request->user();
        $artist = $user->artistProfile;
        $albums = $artist->albums()->withCount('songs')->latest()->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $albums,
        ]);
    }

    public function showAlbum(Request $request, Album $album)
    {
        $user = $request->user();

        // Ensure album belongs to artist
        if ($album->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You can only view your own albums.',
            ], 403);
        }

        $album->load(['songs', 'artist']);

        return response()->json([
            'success' => true,
            'data' => $album,
        ]);
    }

    public function storeAlbum(Request $request)
    {
        try {
            $user = $request->user();
            $artist = $user->artistProfile;

            if (!$artist) {
                return response()->json([
                    'success' => false,
                    'message' => 'Artist profile not found. Please create an artist profile first.',
                ], 400);
            }

            // Convert string boolean to actual boolean
            $request->merge([
                'is_public' => $this->convertToBoolean($request->input('is_public')),
            ]);

            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'cover_image' => 'nullable|image',
                'release_date' => 'nullable|date',
                'is_public' => 'nullable|boolean',
                'song_ids' => 'nullable|array',
                'song_ids.*' => 'integer|exists:songs,id',
            ]);

            // Determine approval status - auto-approve all albums
            $isPublic = $validated['is_public'] ?? true; // Default to true like songs
            $approvalStatus = 'approved'; // Auto-approve all albums

            // Handle file upload with error handling
            $coverImagePath = null;
            if ($request->hasFile('cover_image')) {
                try {
                    $coverImagePath = $request->file('cover_image')->store('albums', 'public');
                } catch (\Exception $e) {
                    Log::error('Album cover image upload failed: ' . $e->getMessage());
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to upload cover image. Please try again.',
                        'error' => config('app.debug') ? $e->getMessage() : null,
                    ], 500);
                }
            }

            // Create album record
            $album = Album::create([
                'title' => $validated['title'],
                'artist_id' => $artist->id,
                'user_id' => $user->id,
                'description' => $validated['description'] ?? null,
                'cover_image' => $coverImagePath,
                'release_date' => $validated['release_date'] ?? null,
                'is_public' => $isPublic,
                'approval_status' => $approvalStatus,
            ]);

            // Handle linking existing songs (song_ids)
            if (!empty($validated['song_ids'])) {
                $songIds = $validated['song_ids'];

                // Verify all songs belong to the artist
                $songs = Song::whereIn('id', $songIds)
                    ->where('user_id', $user->id)
                    ->get();

                if ($songs->count() !== count($songIds)) {
                    // Rollback album creation
                    $album->delete();
                    return response()->json([
                        'success' => false,
                        'message' => 'Some songs do not belong to you or do not exist.',
                    ], 403);
                }

                // Update album_id for existing songs
                Song::whereIn('id', $songIds)
                    ->where('user_id', $user->id)
                    ->update(['album_id' => $album->id]);
            }

            // Load relationships for response
            $album->load(['artist', 'user', 'songs']);

            $message = 'Album created and approved successfully! It is now public.';

            $songsCount = $album->songs()->count();
            if ($songsCount > 0) {
                $message .= ' ' . $songsCount . ' song(s) added to album.';
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => $album->load(['artist', 'user', 'songs' => function($query) {
                    $query->with(['album', 'languages', 'language', 'genre', 'artist']);
                }]),
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Validation errors are automatically handled by Laravel
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Illuminate\Database\QueryException $e) {
            // Database errors
            Log::error('Database error creating album: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $request->user()?->id,
                'input' => $request->except(['cover_image']),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Database error occurred while creating the album.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Error creating album: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $request->user()?->id,
                'input' => $request->except(['cover_image']),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while creating the album. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function updateAlbum(Request $request, $albumId)
    {
        try {
            $user = $request->user();

            // Get album by ID (explicit handling for route model binding issues)
            $album = Album::findOrFail($albumId);

            // Verify ownership
            if ($album->user_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You can only edit your own albums.',
                ], 403);
            }

            // Get all input data
            $input = $request->all();

            // Return error if no data provided
            if (empty($input)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No data provided to update.',
                ], 422);
            }

            // Prepare validation rules based on provided fields (PATCH - only validate what's sent)
            $rules = [];

            if (isset($input['title'])) {
                $rules['title'] = 'required|string|max:255|min:1';
            }
            if (isset($input['description'])) {
                $rules['description'] = 'nullable|string';
            }
            if (isset($input['release_date'])) {
                $rules['release_date'] = 'nullable|date';
            }
            if (isset($input['is_public'])) {
                $rules['is_public'] = 'nullable|boolean';
            }
            if ($request->hasFile('cover_image')) {
                $rules['cover_image'] = 'nullable|image';
            }
            if (isset($input['song_ids'])) {
                $rules['song_ids'] = 'nullable|array';
                $rules['song_ids.*'] = 'integer|exists:songs,id';
            }

            // Convert boolean strings
            if (isset($input['is_public'])) {
                $request->merge(['is_public' => $this->convertToBoolean($input['is_public'])]);
            }

            $validated = $request->validate($rules);

            // Prepare update data - only include fields that are actually in the request
            $updateData = [];

            // Handle simple fields (only if present in validated)
            $simpleFields = ['title', 'description', 'release_date', 'is_public'];

            foreach ($simpleFields as $field) {
                if (array_key_exists($field, $validated)) {
                    $updateData[$field] = $validated[$field];
                }
            }

            // Handle file upload
            if ($request->hasFile('cover_image')) {
                try {
                    // Delete old cover
                    if ($album->cover_image) {
                        Storage::disk('public')->delete($album->cover_image);
                    }
                    $updateData['cover_image'] = $request->file('cover_image')->store('albums', 'public');
                } catch (\Exception $e) {
                    Log::error('Cover image upload failed: ' . $e->getMessage());
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to upload cover image.',
                        'error' => config('app.debug') ? $e->getMessage() : null,
                    ], 500);
                }
            }

            // Always set approval status to approved when updating
            $updateData['approval_status'] = 'approved';

            // Update the album
            if (!empty($updateData)) {
                $album->update($updateData);
            }

            // Handle song_ids update - replace all songs in album with new list
            if (isset($validated['song_ids'])) {
                $songIds = $validated['song_ids'] ?? [];

                // If song_ids array is provided (even if empty), update the songs
                if (!empty($songIds)) {
                    // Verify all songs belong to the artist
                    $songs = Song::whereIn('id', $songIds)
                        ->where('user_id', $user->id)
                        ->get();

                    if ($songs->count() !== count($songIds)) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Some songs do not belong to you or do not exist.',
                        ], 403);
                    }
                }

                // Remove all current songs from this album (set album_id to null)
                Song::where('album_id', $album->id)
                    ->where('user_id', $user->id)
                    ->update(['album_id' => null]);

                // Add new songs to the album
                if (!empty($songIds)) {
                    Song::whereIn('id', $songIds)
                        ->where('user_id', $user->id)
                        ->update(['album_id' => $album->id]);
                }
            }

            // Load relationships including songs
            $album->load(['artist', 'user', 'songs' => function($query) {
                $query->with(['album', 'languages', 'language', 'genre', 'artist']);
            }]);

            $message = 'Album updated successfully!';
            if (isset($validated['song_ids'])) {
                $songsCount = $album->songs()->count();
                $message .= ' ' . $songsCount . ' song(s) in album.';
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => $album->fresh(['artist', 'user', 'songs' => function($query) {
                    $query->with(['album', 'languages', 'language', 'genre', 'artist']);
                }]),
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Album not found.',
            ], 404);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error updating album: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $request->user()?->id,
                'album_id' => $albumId ?? null,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating the album.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function addSongsToAlbum(Request $request, $albumId)
    {
        try {
            $user = $request->user();
            $artist = $user->artistProfile;

            if (!$artist) {
                return response()->json([
                    'success' => false,
                    'message' => 'Artist profile not found. Please create an artist profile first.',
                ], 400);
            }

            // Get album and verify ownership
            $album = Album::findOrFail($albumId);

            if ($album->user_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You can only add songs to your own albums.',
                ], 403);
            }

            // Validate request
            $validated = $request->validate([
                'song_ids' => 'required|array|min:1',
                'song_ids.*' => 'required|integer|exists:songs,id',
            ]);

            $songIds = $validated['song_ids'];

            // Verify all songs belong to the artist
            $songs = Song::whereIn('id', $songIds)
                ->where('user_id', $user->id)
                ->get();

            if ($songs->count() !== count($songIds)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Some songs do not belong to you or do not exist.',
                ], 403);
            }

            // Update album_id for all songs
            $updatedCount = Song::whereIn('id', $songIds)
                ->where('user_id', $user->id)
                ->update(['album_id' => $albumId]);

            // Reload songs with relationships
            $updatedSongs = Song::whereIn('id', $songIds)
                ->with(['album', 'languages', 'language', 'genre', 'artist'])
                ->get();

            return response()->json([
                'success' => true,
                'message' => $updatedCount . ' song(s) added to album successfully!',
                'data' => [
                    'album_id' => $albumId,
                    'album_title' => $album->title,
                    'songs_added' => $updatedCount,
                    'songs' => $updatedSongs,
                ],
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Album not found.',
            ], 404);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error adding songs to album: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $request->user()?->id,
                'album_id' => $albumId ?? null,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while adding songs to album.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function destroyAlbum(Request $request, $albumId)
    {
        try {
            $user = $request->user();

            // Get album by ID
            $album = Album::findOrFail($albumId);

            // Verify ownership
            if ($album->user_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You can only delete your own albums.',
                ], 403);
            }

            // Check if already soft deleted
            if ($album->trashed()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Album is already deleted.',
                ], 404);
            }

            // Free songs from album (set album_id to null)
            Song::where('album_id', $album->id)->update(['album_id' => null]);

            // Soft delete the album (cover image is kept for potential restore)
            $album->delete();

            return response()->json([
                'success' => true,
                'message' => 'Album deleted successfully!',
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Album not found.',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error deleting album: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $request->user()?->id,
                'album_id' => $albumId ?? null,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while deleting the album.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function toggleAlbumPublic(Request $request, Album $album)
    {
        $user = $request->user();

        // Ensure album belongs to artist
        if ($album->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You can only toggle your own albums.',
            ], 403);
        }

        $isPublic = !$album->is_public;

        // If album is already approved, just toggle public/private without changing approval
        if ($album->approval_status === 'approved') {
            $album->update([
                'is_public' => $isPublic,
            ]);

            return response()->json([
                'success' => true,
                'is_public' => $album->is_public,
                'approval_status' => $album->approval_status,
                'message' => $isPublic ? 'Album is now public.' : 'Album is now private.'
            ]);
        }

        // Handle approval status when making public (for non-approved albums)
        if ($isPublic) {
            // If making public, check if prime artist
            if ($user->isPrimeArtist()) {
                $album->update([
                    'is_public' => true,
                ]);
            } else {
                // Normal artist: set to pending
                $album->update([
                    'is_public' => true,
                ]);
            }
        } else {
            // Making private - just update is_public, keep approval status
            $album->update([
                'is_public' => false,
            ]);
        }

        return response()->json([
            'success' => true,
            'is_public' => $album->is_public,
            'approval_status' => $album->approval_status,
            'message' => $isPublic
                ? ($user->isPrimeArtist() ? 'Album is now public and approved!' : 'Album is now public, pending admin approval.')
                : 'Album is now private.'
        ]);
    }

    /**
     * Get comprehensive artist statistics
     */
    private function getArtistStats($artist)
    {
        // Use collections instead of query builders to avoid where-clause stacking
        $songs = $artist->songs()->withCount('likedBy')->get();
        $albums = $artist->albums()->get();
        $podcastIds = $artist->podcasts()->pluck('id');

        // Paid podcast sales: count of purchases for this artist's podcasts
        $paid_podcast_sales = 0;
        if (class_exists(\App\Models\PodcastPurchase::class)) {
            $paid_podcast_sales = \App\Models\PodcastPurchase::whereIn('podcast_id', $podcastIds)->count();
        }

        $songsCount = $songs->count();
        $totalPlays = $songs->sum('plays_count');

        return [
            'songs_count' => $songsCount,
            'albums_count' => $albums->count(),
            'total_plays' => $totalPlays,
            'public_songs' => $songs->where('is_public', true)->where('approval_status', 'approved')->count(),
            'pending_songs' => $songs->where('approval_status', 'pending')->count(),
            'rejected_songs' => $songs->where('approval_status', 'rejected')->count(),
            'private_songs' => $songs->where('is_public', false)->count(),
            'public_albums' => $albums->where('is_public', true)->where('approval_status', 'approved')->count(),
            'pending_albums' => $albums->where('approval_status', 'pending')->count(),
            'total_likes' => $songs->sum('liked_by_count'),
            'total_followers' => $artist->followersCount(),
            'average_plays_per_song' => $songsCount > 0 ? round($totalPlays / $songsCount, 2) : 0,
            'earnings_this_month' => (float) \App\Models\PodcastPurchase::whereIn('podcast_id', $podcastIds)
                ->whereMonth('purchased_at', now()->month)
                ->whereYear('purchased_at', now()->year)
                ->sum('amount_paid'),
            'paid_podcast_sales' => $paid_podcast_sales,
        ];
    }

    /**
     * Get detailed artist analytics
     */
    private function getArtistAnalytics($artist)
    {
        $songs = $artist->songs()->with(['album', 'languages'])->get();

        // Top performing songs
        $topSongs = $songs->sortByDesc('plays_count')->take(10)->map(function($song) {
            return [
                'id' => $song->id,
                'title' => $song->title,
                'plays_count' => $song->plays_count,
                'likes_count' => $song->likesCount(),
                'album' => $song->album ? $song->album->title : null,
                'is_public' => $song->is_public,
                'approval_status' => $song->approval_status,
            ];
        })->values();

        // Most liked songs
        $mostLikedSongs = $songs->map(function($song) {
            return [
                'id' => $song->id,
                'title' => $song->title,
                'likes_count' => $song->likesCount(),
                'plays_count' => $song->plays_count,
            ];
        })->sortByDesc('likes_count')->take(10)->values();

        // Songs by status
        $songsByStatus = [
            'approved' => $songs->where('approval_status', 'approved')->count(),
            'pending' => $songs->where('approval_status', 'pending')->count(),
            'rejected' => $songs->where('approval_status', 'rejected')->count(),
        ];

        // Songs by language
        $songsByLanguage = [];
        foreach ($songs as $song) {
            foreach ($song->languages as $language) {
                if (!isset($songsByLanguage[$language->name])) {
                    $songsByLanguage[$language->name] = 0;
                }
                $songsByLanguage[$language->name]++;
            }
        }
        arsort($songsByLanguage);

        // Recent activity (last 30 days)
        $recentSongs = $songs->where('created_at', '>=', now()->subDays(30))->count();
        $recentPlays = $songs->sum(function($song) {
            // This is a simplified calculation - in a real app you'd track plays with timestamps
            return $song->plays_count;
        });

        // Albums analytics
        $albums = $artist->albums()->with('songs')->get();
        $albumsWithStats = $albums->map(function($album) {
            return [
                'id' => $album->id,
                'title' => $album->title,
                'songs_count' => $album->songs()->count(),
                'total_plays' => $album->songs()->sum('plays_count'),
                'is_public' => $album->is_public,
                'approval_status' => $album->approval_status,
            ];
        })->sortByDesc('total_plays')->values();

        return [
            'top_songs' => $topSongs,
            'most_liked_songs' => $mostLikedSongs,
            'songs_by_status' => $songsByStatus,
            'songs_by_language' => $songsByLanguage,
            'recent_activity' => [
                'songs_uploaded_last_30_days' => $recentSongs,
                'total_plays' => $recentPlays,
            ],
            'albums_analytics' => $albumsWithStats,
            'engagement' => [
                'total_followers' => $artist->followersCount(),
                'total_likes' => $songs->sum(function($song) {
                    return $song->likesCount();
                }),
                'total_plays' => $songs->sum('plays_count'),
                'average_plays_per_song' => $songs->count() > 0 ? round($songs->sum('plays_count') / $songs->count(), 2) : 0,
            ],
        ];
    }

    /**
     * Get performance chart data for the dashboard graph
     */
    private function getPerformanceChartData($artist, $days = 30)
    {
        $songIds = $artist->songs()->pluck('id');
        $startDate = now()->subDays($days - 1)->startOfDay();

        // Daily plays from song_play_history
        $playsData = DB::table('song_play_history')
            ->whereIn('song_id', $songIds)
            ->where('played_at', '>=', $startDate)
            ->selectRaw('DATE(played_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();

        // Daily likes from song_user (pivot)
        $likesData = DB::table('song_user')
            ->whereIn('song_id', $songIds)
            ->where('created_at', '>=', $startDate)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();

        // Daily new followers
        $followersData = DB::table('artist_user')
            ->where('artist_id', $artist->id)
            ->where('created_at', '>=', $startDate)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();

        // Build labels and data arrays for each day
        $labels = [];
        $plays = [];
        $likes = [];
        $followers = [];

        for ($i = 0; $i < $days; $i++) {
            $date = now()->subDays($days - 1 - $i)->format('Y-m-d');
            $labels[] = now()->subDays($days - 1 - $i)->format('M d');
            $plays[] = $playsData[$date] ?? 0;
            $likes[] = $likesData[$date] ?? 0;
            $followers[] = $followersData[$date] ?? 0;
        }

        return [
            'labels' => $labels,
            'plays' => $plays,
            'likes' => $likes,
            'followers' => $followers,
        ];
    }

    /**
     * Convert string boolean values to actual boolean
     */
    private function convertToBoolean($value)
    {
        if ($value === null) {
            return null;
        }

        if (is_bool($value)) {
            return $value;
        }

        if (is_string($value)) {
            $value = strtolower(trim($value));
            return in_array($value, ['true', '1', 'yes', 'on'], true);
        }

        if (is_numeric($value)) {
            return (bool) $value;
        }

        return (bool) $value;
    }

    public function followers(Request $request)
    {
        try {
            $user = $request->user();
            $artist = $user->artistProfile;

            if (!$artist) {
                return response()->json([
                    'success' => false,
                    'message' => 'Artist profile not found.',
                ], 404);
            }

            // Get the artist's followers with pagination
            $query = $artist->followers();

            // Search functionality
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }

            // Sort functionality
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');

            $allowedSortFields = ['name', 'email', 'created_at'];
            if (in_array($sortBy, $allowedSortFields)) {
                $query->orderBy($sortBy, $sortOrder);
            } else {
                $query->orderBy('artist_user.created_at', 'desc');
            }

            $followers = $query->paginate($request->get('per_page', 20));

            // Transform the data to include only necessary fields
            $followers->getCollection()->transform(function($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'followed_at' => $user->pivot->created_at ?? null,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $followers,
                'meta' => [
                    'total_followers' => $artist->followersCount(),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching followers: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $request->user()?->id,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching followers.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}


