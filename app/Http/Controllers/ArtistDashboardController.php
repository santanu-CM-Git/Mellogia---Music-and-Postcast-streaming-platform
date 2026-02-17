<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\ArtistProfile;
use App\Models\Podcast;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ArtistDashboardController extends Controller
{
    //

    public function index()
    {
        $user = Auth::user();
        $artist = $user->artistProfile;

        // If user has no artist profile at all, redirect to application page
        if (!$artist) {
            return redirect()->route('artist.account-application')
                ->with('error', 'You need to create an artist profile first.');
        }

        // If user has artist profile but it's not approved yet, redirect to pending status page
        if ($artist->status !== 'approved') {
            return redirect()->route('artist.pending-status')
                ->with('info', 'Your artist profile is pending admin approval. You can access the dashboard once approved.');
        }

        $artist->loadCount(['followers', 'podcasts']);
        $stats = $this->getArtistStats($artist);

        $chartDays = (int) request('chart_days', 30);
        if (!in_array($chartDays, [7, 30, 90])) {
            $chartDays = 30;
        }
        $chartData = $this->getPerformanceChartData($artist, $chartDays);

        // Return JSON for AJAX chart period requests
        if (request()->ajax()) {
            return response()->json($chartData);
        }

        return view('frontend.artist-dashboard', [
            'profile' => $artist,
            'stats' => $stats,
            'chartData' => $chartData,
        ]);
    }

    /**
     * Artist Earnings Page
     */
    public function earnings(Request $request)
    {
        $user = Auth::user();
        $artist = $user->artistProfile;

        if (!$artist) {
            return redirect()->route('artist.account-application')
                ->with('error', 'You need to create an artist profile first.');
        }

        if ($artist->status !== 'approved') {
            return redirect()->route('artist.pending-status');
        }

        $artist->loadCount(['followers', 'podcasts']);
        $stats = $this->getArtistStats($artist);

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

        // Earnings chart data (last 12 months)
        $earningsChartData = $this->getEarningsChartData($podcastIds);

        // Recent transactions (paginated)
        $transactions = \App\Models\PodcastPurchase::whereIn('podcast_id', $podcastIds)
            ->with(['podcast', 'user'])
            ->latest('purchased_at')
            ->paginate(15);

        // Top selling podcasts
        $topPodcasts = \App\Models\PodcastPurchase::whereIn('podcast_id', $podcastIds)
            ->select('podcast_id')
            ->selectRaw('COUNT(*) as sales_count')
            ->selectRaw('SUM(amount_paid) as total_revenue')
            ->groupBy('podcast_id')
            ->orderByDesc('total_revenue')
            ->limit(10)
            ->with('podcast')
            ->get();

        // Current subscription
        $subscription = $user->subscription;

        return view('frontend.artist.earnings', compact(
            'artist',
            'stats',
            'totalEarnings',
            'earningsThisMonth',
            'earningsLastMonth',
            'totalSales',
            'salesThisMonth',
            'earningsChartData',
            'transactions',
            'topPodcasts',
            'subscription'
        ));
    }

    /**
     * Get monthly earnings chart data for the last 12 months
     */
    private function getEarningsChartData($podcastIds)
    {
        $labels = [];
        $earnings = [];
        $sales = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $labels[] = $date->format('M Y');

            $monthEarnings = \App\Models\PodcastPurchase::whereIn('podcast_id', $podcastIds)
                ->whereMonth('purchased_at', $date->month)
                ->whereYear('purchased_at', $date->year)
                ->sum('amount_paid');

            $monthSales = \App\Models\PodcastPurchase::whereIn('podcast_id', $podcastIds)
                ->whereMonth('purchased_at', $date->month)
                ->whereYear('purchased_at', $date->year)
                ->count();

            $earnings[] = (float) $monthEarnings;
            $sales[] = $monthSales;
        }

        return [
            'labels' => $labels,
            'earnings' => $earnings,
            'sales' => $sales,
        ];
    }

    // Songs Management
    public function songs()
    {
        $user = Auth::user();
        $artist = $user->artistProfile;

        if (!$artist) {
            return redirect()->route('artist.account-application')
                ->with('error', 'You need to create an artist profile first.');
        }

        $songs = $artist->songs()->with(['album', 'language', 'genre'])->latest()->paginate(20);
        $stats = $this->getArtistStats($artist);

        return view('frontend.artist.my-songs', compact('songs', 'artist', 'stats'));
    }

    public function createSong()
    {
        $user = Auth::user();
        $artist = $user->artist;
        $albums = $artist->albums()->get();
        $languages = \App\Models\Language::getActive();

        return view('artist-dashboard.songs.create', compact('artist', 'albums', 'languages'));
    }

    public function storeSong(Request $request)
    {
        dd($request->all());
        try {
            $user = Auth::user();
            $artist = $user->artist;

            if (!$artist) {
                return back()->withErrors(['error' => 'Artist profile not found.'])->withInput();
            }

            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'artist_name' => 'nullable|string|max:255', // Optional: override artist name
                'featured_artists' => 'nullable|array',
                'featured_artists.*' => 'exists:artists,id',
                'album_id' => 'nullable|exists:albums,id',
                'song_file' => 'required|file|mimes:mp3,wav,ogg,mpeg|max:10240',
                'thumbnail' => 'nullable|image|max:2048',
                'duration' => 'nullable|integer|min:0',
                'lyrics' => 'nullable|string|max:10000',
                'language' => 'nullable|string|max:100',
                'languages' => 'nullable|array',
                'languages.*' => 'exists:languages,id',
                'genre' => 'nullable|exists:genres,id',
                'genre_id' => 'nullable|exists:genres,id', // Alternative field name
                'explicit' => 'nullable|boolean',
                'is_explicit' => 'nullable|boolean', // Alternative field name
                'tags' => 'nullable|array',
                'tags.*' => 'string|max:50',
                'is_public' => 'nullable|boolean',
            ]);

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
                    return back()->withErrors(['album_id' => 'Album not found.'])->withInput();
                }
                if ($album->user_id !== $user->id) {
                    return back()->withErrors(['album_id' => 'This album does not belong to you.'])->withInput();
                }
            }

            // Determine approval status based on artist type
            $isPublic = $validated['is_public'] ?? true;
            $approvalStatus = 'pending';

            // Prime artists: auto-approve if making public
            if ($user->isPrimeArtist() && $isPublic) {
                $approvalStatus = 'approved';
            }
            // Normal artists: always pending for admin approval
            else {
                $approvalStatus = 'pending';
            }

            // Handle genre - support both 'genre' and 'genre_id' field names
            $genreId = $validated['genre_id'] ?? $validated['genre'] ?? null;

            // Handle explicit - support both 'explicit' and 'is_explicit' field names
            $isExplicit = $validated['is_explicit'] ?? $validated['explicit'] ?? false;

            // Handle file uploads - support both old and new field names
            $songFile = $request->hasFile('song_file') ? $request->file('song_file') : $request->file('file_path');
            $thumbnail = $request->hasFile('thumbnail') ? $request->file('thumbnail') : $request->file('cover_image');

            if (!$songFile) {
                return back()->withErrors(['song_file' => 'Song file is required.'])->withInput();
            }

            // Store files
            $filePath = null;
            $coverImagePath = null;

            try {
                $filePath = $songFile->store('songs', 'public');
                if ($thumbnail) {
                    $coverImagePath = $thumbnail->store('song-covers', 'public');
                }
            } catch (\Exception $e) {
                return back()->withErrors(['error' => 'Failed to upload files: ' . $e->getMessage()])->withInput();
            }

            // Create song record
            $song = Song::create([
                'title' => $validated['title'],
                'artist_id' => $artist->id,
                'album_id' => $validated['album_id'] ?? null,
                'user_id' => $user->id,
                'file_path' => $filePath,
                'cover_image' => $coverImagePath,
                'duration' => $validated['duration'] ?? 0,
                'lyrics' => $validated['lyrics'] ?? null,
                'language' => $validated['language'] ?? null,
                'tags' => $validated['tags'],
                'genre_id' => $genreId,
                'is_explicit' => $isExplicit,
                'is_public' => $isPublic,
                'approval_status' => $approvalStatus,
                'plays_count' => 0,
            ]);

            // Sync languages if provided
            if (!empty($validated['languages'])) {
                try {
                    $song->languages()->sync($validated['languages']);
                } catch (\Exception $e) {
                    // Log error but don't fail the entire operation
                    Log::warning('Failed to sync languages for song: ' . $e->getMessage());
                }
            }

            // Sync featured artists if provided
            if (!empty($validated['featured_artists'])) {
                try {
                    // Ensure main artist is not in featured artists
                    $featuredArtists = array_filter($validated['featured_artists'], function($id) use ($artist) {
                        return $id != $artist->id;
                    });
                    if (!empty($featuredArtists)) {
                        $song->featuredArtists()->sync($featuredArtists);
                    }
                } catch (\Exception $e) {
                    // Log error but don't fail the entire operation
                    Log::warning('Failed to sync featured artists for song: ' . $e->getMessage());
                }
            }

            $message = $approvalStatus === 'approved'
                ? 'Song uploaded and approved successfully! It is now public.'
                : 'Song uploaded successfully! It will be reviewed by admin before going public.';

            return redirect()->route('artist-dashboard.songs')->with('success', $message);

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Validation errors are automatically handled by Laravel
            throw $e;
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Error uploading song: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id(),
            ]);

            return back()->withErrors(['error' => 'An error occurred while uploading the song. Please try again.'])->withInput();
        }
    }

    public function editSong(Song $song)
    {
        $user = Auth::user();

        // Ensure song belongs to artist
        if ($song->user_id !== $user->id) {
            abort(403, 'You can only edit your own songs.');
        }

        $artistProfile = $user->artistProfile;
        $languages = \App\Models\Language::orderBy('name')->get();
        $genres = \App\Models\Genre::orderBy('name')->get();

        // Decode collaborator JSON fields into arrays
        $contributors = $song->contributors ? (is_string($song->contributors) ? json_decode($song->contributors, true) : $song->contributors) : [];
        $songWriters = $song->song_writers ? (is_string($song->song_writers) ? json_decode($song->song_writers, true) : $song->song_writers) : [];
        $musicians = $song->musicians ? (is_string($song->musicians) ? json_decode($song->musicians, true) : $song->musicians) : [];

        return view('frontend.artist.edit-song', compact(
            'song', 'artistProfile', 'languages', 'genres',
            'contributors', 'songWriters', 'musicians'
        ));
    }

    public function updateSong(Request $request, Song $song)
    {
        $user = Auth::user();

        // Ensure song belongs to artist
        if ($song->user_id !== $user->id) {
            abort(403, 'You can only edit your own songs.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'is_explicit' => 'required|boolean',
            'language_id' => 'required|exists:languages,id',
            'genre_id' => 'required|exists:genres,id',
            'lyrics' => 'nullable|string|max:10000',
            'cover_image' => 'nullable|file',
            'audio_file' => 'nullable|file',
            'duration' => 'nullable',
            'has_collaborator' => 'nullable|boolean',
            'contributors' => 'nullable|array',
            'contributors.*' => 'nullable|string|max:255',
            'song_writers' => 'nullable|array',
            'song_writers.*' => 'nullable|string|max:255',
            'musicians' => 'nullable|array',
            'musicians.*' => 'nullable|string|max:255',
        ]);

        try {
            Log::info('SONG UPDATE - Starting update for song ID: ' . $song->id);

            // Build the API request
            $apiRequest = new Request();
            $apiRequest->setUserResolver(fn() => $user);

            $mergeData = [
                'title' => $validated['title'],
                'language_id' => $validated['language_id'],
                'genre_id' => $validated['genre_id'],
                'is_explicit' => $validated['is_explicit'],
                'lyrics' => $validated['lyrics'] ?? null,
            ];

            // Handle collaborator fields — filter out empty values
            $contributors = array_values(array_filter($validated['contributors'] ?? [], fn($v) => !empty(trim($v))));
            $songWriters = array_values(array_filter($validated['song_writers'] ?? [], fn($v) => !empty(trim($v))));
            $musicians = array_values(array_filter($validated['musicians'] ?? [], fn($v) => !empty(trim($v))));

            $mergeData['contributors'] = $contributors;
            $mergeData['song_writers'] = $songWriters;
            $mergeData['musicians'] = $musicians;

            // Handle file uploads
            if ($request->hasFile('audio_file')) {
                $apiRequest->files->set('song_file', $request->file('audio_file'));

                // Convert duration (seconds from JS) to H:i:s and pass to API
                $durationSeconds = (int) $request->input('duration', 0);
                if ($durationSeconds > 0) {
                    $mergeData['duration'] = gmdate('H:i:s', $durationSeconds);
                    Log::info('SONG UPDATE - New duration: ' . $mergeData['duration']);
                }
            }
            if ($request->hasFile('cover_image')) {
                $apiRequest->files->set('thumbnail', $request->file('cover_image'));
            }

            $apiRequest->merge($mergeData);

            $apiController = new \App\Http\Controllers\Api\ArtistDashboardController();
            $response = $apiController->updateSong($apiRequest, $song->id);
            $responseData = json_decode($response->getContent(), true);

            Log::info('SONG UPDATE - API Response', ['status' => $response->getStatusCode(), 'data' => $responseData]);

            if ($response->getStatusCode() === 200 && ($responseData['success'] ?? false)) {
                return redirect()->route('artist-dashboard.songs')->with('success', $responseData['message'] ?? 'Song updated successfully!');
            }

            $error = $responseData['message'] ?? 'Update failed.';
            if (isset($responseData['errors'])) {
                $error .= ' ' . collect($responseData['errors'])->flatten()->implode(' ');
            }
            return back()->with('error', $error)->withInput();

        } catch (\Exception $e) {
            Log::error('SONG UPDATE - Exception: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    public function destroySong(Song $song)
    {
        $user = Auth::user();

        // Ensure song belongs to artist
        if ($song->user_id !== $user->id) {
            abort(403, 'You can only delete your own songs.');
        }

        // Delete files
        if ($song->file_path) {
            Storage::disk('public')->delete($song->file_path);
        }
        if ($song->cover_image) {
            Storage::disk('public')->delete($song->cover_image);
        }

        $song->delete();

        return redirect()->route('artist-dashboard.songs')->with('success', 'Song deleted successfully!');
    }

    public function toggleSongPublic(Song $song)
    {
        $user = Auth::user();

        // Ensure song belongs to artist
        if ($song->user_id !== $user->id) {
            abort(403, 'You can only toggle your own songs.');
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
    public function albums()
    {
        $user = Auth::user();
        $artist = $user->artistProfile;

        if (!$artist) {
            return redirect()->route('artist.account-application')
                ->with('error', 'You need to create an artist profile first.');
        }

        $albums = $artist->albums()->withCount('songs')->with('songs')->latest()->paginate(20);
        $stats = $this->getArtistStats($artist);

        return view('frontend.artist.my-albums', compact('albums', 'artist', 'stats'));
    }

    public function showAlbum(Album $album)
    {
        $user = Auth::user();

        // Ensure album belongs to artist
        if ($album->user_id !== $user->id) {
            abort(403, 'You can only view your own albums.');
        }

        $album->load(['songs', 'artist']);

        return view('artist-dashboard.albums.show', compact('album'));
    }

    public function createAlbum()
    {
        $user = Auth::user();
        $artist = $user->artist;

        return view('artist-dashboard.albums.create', compact('artist'));
    }

    public function storeAlbum(Request $request)
    {
        $user = Auth::user();
        $artist = $user->artist;

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'cover_image' => 'nullable|image|max:2048',
            'release_date' => 'nullable|date',
            'is_public' => 'boolean',
        ]);

        // Determine approval status based on artist type
        $isPublic = $validated['is_public'] ?? false;
        $approvalStatus = 'pending';

        // Prime artists: auto-approve if making public
        if ($user->isPrimeArtist() && $isPublic) {
            $approvalStatus = 'approved';
        } else {
            $approvalStatus = 'pending';
        }

        $album = Album::create([
            'title' => $validated['title'],
            'artist_id' => $artist->id,
            'user_id' => $user->id,
            'description' => $validated['description'] ?? null,
            'cover_image' => $request->hasFile('cover_image') ? $request->file('cover_image')->store('albums', 'public') : null,
            'release_date' => $validated['release_date'] ?? null,
            'is_public' => $isPublic,
            'approval_status' => $approvalStatus,
        ]);

        $message = $approvalStatus === 'approved'
            ? 'Album created and approved successfully! It is now public.'
            : 'Album created successfully! It will be reviewed by admin before going public.';

        return redirect()->route('artist-dashboard.albums')->with('success', $message);
    }

    public function editAlbum(Album $album)
    {
        $user = Auth::user();

        // Ensure album belongs to artist
        if ($album->user_id !== $user->id) {
            abort(403, 'You can only edit your own albums.');
        }

        $artist = $user->artistProfile;

        if (!$artist) {
            return redirect()->route('artist.account-application')
                ->with('error', 'You need to create an artist profile first.');
        }

        // Load album with songs
        $album->load('songs');

        // Get songs that can be added to this album (artist's approved songs not in any album, or already in this album)
        $availableSongs = $artist->songs()
            ->where('approval_status', 'approved')
            ->where(function($query) use ($album) {
                $query->whereNull('album_id')
                      ->orWhere('album_id', $album->id);
            })
            ->with(['language', 'genre'])
            ->latest()
            ->get();

        return view('frontend.artist.edit-album', compact('album', 'artist', 'availableSongs'));
    }

    public function updateAlbum(Request $request, Album $album)
    {
        $user = Auth::user();

        // Ensure album belongs to artist
        if ($album->user_id !== $user->id) {
            abort(403, 'You can only edit your own albums.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'cover_image' => 'nullable|image|max:2048',
            'release_date' => 'nullable|date',
            'is_public' => 'boolean',
        ]);

        if ($request->hasFile('cover_image')) {
            // Delete old cover
            if ($album->cover_image) {
                Storage::disk('public')->delete($album->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('albums', 'public');
        }

        // Check if any actual content has changed (not just is_public)
        $newReleaseDate = $validated['release_date'] ?? null;
        $oldReleaseDate = $album->release_date ? $album->release_date->format('Y-m-d') : null;

        $contentChanged = $album->title !== $validated['title'] ||
                         ($album->description ?? '') !== ($validated['description'] ?? '') ||
                         $request->hasFile('cover_image') ||
                         $oldReleaseDate !== $newReleaseDate;

        $isPublic = $validated['is_public'] ?? false;
        $wasPublic = $album->is_public;

        // If content changed and album was approved, reset approval status
        if ($contentChanged && $album->approval_status === 'approved') {
            if ($isPublic || $wasPublic) {
                // If making public or was public, need approval again
                if ($user->isPrimeArtist()) {
                    $validated['approval_status'] = 'approved';
                } else {
                    $validated['approval_status'] = 'pending';
                }
            }
        }
        // If only is_public changed and album is approved, keep it approved
        elseif (!$contentChanged && $album->approval_status === 'approved') {
            // Don't change approval status, just update is_public
            unset($validated['approval_status']);
        }
        // If album is not approved yet, handle approval status
        elseif ($isPublic && ($album->approval_status === 'pending' || $album->approval_status === 'rejected')) {
            if ($user->isPrimeArtist()) {
                $validated['approval_status'] = 'approved';
            } else {
                $validated['approval_status'] = 'pending';
            }
        } elseif (!$isPublic) {
            // If making private, don't change approval status
            unset($validated['approval_status']);
        }

        $album->update($validated);

        $message = isset($validated['approval_status']) && $validated['approval_status'] === 'approved'
            ? 'Album updated and approved successfully!'
            : 'Album updated successfully!';

        return redirect()->route('artist-dashboard.albums.edit', $album)->with('success', $message);
    }

    public function destroyAlbum(Album $album)
    {
        $user = Auth::user();

        // Ensure album belongs to artist
        if ($album->user_id !== $user->id) {
            abort(403, 'You can only delete your own albums.');
        }

        // Free songs from album (set album_id to null)
        Song::where('album_id', $album->id)->update(['album_id' => null]);

        // Delete cover image
        if ($album->cover_image) {
            Storage::disk('public')->delete($album->cover_image);
        }

        $album->delete();

        return redirect()->route('artist-dashboard.albums')->with('success', 'Album deleted successfully!');
    }

    public function toggleAlbumPublic(Album $album)
    {
        $user = Auth::user();

        // Ensure album belongs to artist
        if ($album->user_id !== $user->id) {
            abort(403, 'You can only toggle your own albums.');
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

    public function unlinkSongFromAlbum(Album $album, Song $song)
    {
        $user = Auth::user();

        if ($album->user_id !== $user->id) {
            abort(403, 'You can only manage your own albums.');
        }

        if ($song->album_id !== $album->id) {
            return redirect()->route('artist-dashboard.albums.edit', $album)
                ->with('error', 'This song does not belong to this album.');
        }

        $song->album_id = null;
        $song->save();

        return redirect()->route('artist-dashboard.albums.edit', $album)
            ->with('success', 'Song removed from album successfully!');
    }

    public function addSongToAlbum(Request $request, Album $album)
    {
        $user = Auth::user();

        if ($album->user_id !== $user->id) {
            abort(403, 'You can only manage your own albums.');
        }

        $request->validate([
            'song_id' => 'required|exists:songs,id',
        ]);

        $song = Song::where('id', $request->song_id)
            ->where('user_id', $user->id)
            ->whereNull('album_id')
            ->where('approval_status', 'approved')
            ->first();

        if (!$song) {
            return redirect()->route('artist-dashboard.albums.edit', $album)
                ->with('error', 'Song not found or not available to add.');
        }

        $song->album_id = $album->id;
        $song->save();

        return redirect()->route('artist-dashboard.albums.edit', $album)
            ->with('success', 'Song added to album successfully!');
    }

    // Podcasts Management
    public function podcasts()
    {
        $user = Auth::user();
        $artist = $user->artistProfile;

        if (!$artist) {
            return redirect()->route('artist.account-application')
                ->with('error', 'You need to create an artist profile first.');
        }

        $podcasts = $artist->podcasts()->with('category')->latest()->paginate(20);
        $stats = $this->getArtistStats($artist);

        return view('frontend.artist.my-podcasts', compact('podcasts', 'artist', 'stats'));
    }

    /**
     * Edit podcast form
     */
    public function editPodcast(\App\Models\Podcast $podcast)
    {
        $user = Auth::user();
        $artist = $user->artistProfile;

        // Ensure podcast belongs to artist
        if ($podcast->artist_id !== $artist->id) {
            abort(403, 'You can only edit your own podcasts.');
        }

        $categories = \App\Models\Category::orderBy('name')->get();

        return view('frontend.artist.edit-podcast', compact('podcast', 'artist', 'categories'));
    }

    /**
     * Update podcast
     */
    public function updatePodcast(Request $request, \App\Models\Podcast $podcast)
    {
        $user = Auth::user();
        $artist = $user->artistProfile;

        // Ensure podcast belongs to artist
        if ($podcast->artist_id !== $artist->id) {
            abort(403, 'You can only edit your own podcasts.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string|max:5000',
            'price' => 'nullable|numeric|min:0',
            'label' => 'nullable|string|max:255',
            'release_date' => 'nullable|date',
            'release_time' => 'nullable',
            'is_public' => 'nullable|boolean',
            'video_file' => 'nullable|file|mimes:mp4,m4v,mov,webm|max:512000',
            'cover_image' => 'nullable|image|max:5120',
        ]);

        try {
            $updateData = [
                'title' => $validated['title'],
                'category_id' => $validated['category_id'],
                'description' => $validated['description'] ?? null,
                'price' => $validated['price'] ?? 0,
                'label' => $validated['label'] ?? null,
                'release_date' => $validated['release_date'] ?? null,
                'release_time' => $validated['release_time'] ?? null,
                'is_public' => $request->has('is_public') ? true : false,
            ];

            // Handle video file upload
            if ($request->hasFile('video_file')) {
                // Delete old video
                $oldVideo = $podcast->getRawOriginal('video_file');
                if ($oldVideo) {
                    Storage::disk('public')->delete($oldVideo);
                }
                $updateData['video_file'] = $request->file('video_file')->store('podcasts/videos', 'public');
            }

            // Handle cover image upload
            if ($request->hasFile('cover_image')) {
                // Delete old image
                $oldImage = $podcast->getRawOriginal('image');
                if ($oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
                $updateData['image'] = $request->file('cover_image')->store('podcasts/covers', 'public');
            }

            $podcast->update($updateData);

            return redirect()->route('artist-dashboard.podcasts')
                ->with('success', 'Podcast updated successfully!');

        } catch (\Exception $e) {
            Log::error('PODCAST UPDATE - Exception: ' . $e->getMessage());
            return back()->with('error', 'Error updating podcast: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Toggle podcast public/private status
     */
    public function togglePodcastPublic(\App\Models\Podcast $podcast)
    {
        $user = Auth::user();
        $artist = $user->artistProfile;

        // Ensure podcast belongs to artist
        if ($podcast->artist_id !== $artist->id) {
            return response()->json([
                'success' => false,
                'message' => 'You can only toggle your own podcasts.'
            ], 403);
        }

        $isPublic = !$podcast->is_public;
        $podcast->update(['is_public' => $isPublic]);

        return response()->json([
            'success' => true,
            'is_public' => $podcast->is_public,
            'message' => $isPublic ? 'Podcast is now public.' : 'Podcast is now private.'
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
            'earnings_this_month' => \App\Models\PodcastPurchase::whereIn('podcast_id', $podcastIds)
                ->whereMonth('purchased_at', now()->month)
                ->whereYear('purchased_at', now()->year)
                ->sum('amount_paid'),
            'paid_podcast_sales' => $paid_podcast_sales,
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
}

