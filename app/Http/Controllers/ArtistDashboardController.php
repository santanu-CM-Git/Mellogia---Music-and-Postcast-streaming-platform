<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\ArtistProfile;
use App\Models\Podcast;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

        return view('frontend.artist-dashboard', [
            'profile' => $artist,
            'stats' => $stats,
        ]);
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

        $artist = $user->artist;
        $albums = $artist->albums()->get();
        $languages = \App\Models\Language::getActive();
        $song->load('languages');

        return view('artist-dashboard.songs.edit', compact('song', 'artist', 'albums', 'languages'));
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
            'album_id' => 'nullable|exists:albums,id',
            'file_path' => 'nullable|file|mimes:mp3,wav,ogg,mpeg|max:10240',
            'cover_image' => 'nullable|image|max:2048',
            'duration' => 'nullable|integer|min:0',
            'lyrics' => 'nullable|string|max:10000',
            'details' => 'nullable|string|max:2000',
            'language' => 'nullable|string|max:100',
            'languages' => 'nullable|array',
            'languages.*' => 'exists:languages,id',
            'tags' => 'nullable|string|max:500',
            'category' => 'nullable|string|max:100',
            'is_public' => 'boolean',
        ]);

        // Convert tags from comma-separated string to array
        if (!empty($validated['tags'])) {
            $validated['tags'] = array_map('trim', explode(',', $validated['tags']));
            $validated['tags'] = array_filter($validated['tags']); // Remove empty values
        } else {
            $validated['tags'] = null;
        }

        // Verify album belongs to artist if provided
        if ($validated['album_id']) {
            $album = Album::find($validated['album_id']);
            if ($album->user_id !== $user->id) {
                return back()->withErrors(['album_id' => 'This album does not belong to you.'])->withInput();
            }
        }

        if ($request->hasFile('file_path')) {
            // Delete old file
            if ($song->file_path) {
                Storage::disk('public')->delete($song->file_path);
            }
            $validated['file_path'] = $request->file('file_path')->store('songs', 'public');
        }

        if ($request->hasFile('cover_image')) {
            // Delete old cover
            if ($song->cover_image) {
                Storage::disk('public')->delete($song->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('song-covers', 'public');
        }

        // Check if any actual content has changed (not just is_public)
        $newAlbumId = $validated['album_id'] ?? null;
        $oldAlbumId = $song->album_id;
        $newDuration = $validated['duration'] ?? 0;

        $contentChanged = $song->title !== $validated['title'] ||
                         $oldAlbumId != $newAlbumId ||
                         $request->hasFile('file_path') ||
                         $request->hasFile('cover_image') ||
                         $song->duration != $newDuration ||
                         ($song->lyrics ?? '') !== ($validated['lyrics'] ?? '') ||
                         ($song->details ?? '') !== ($validated['details'] ?? '') ||
                         ($song->language ?? '') !== ($validated['language'] ?? '') ||
                         ($song->category ?? '') !== ($validated['category'] ?? '') ||
                         json_encode($song->tags ?? []) !== json_encode($validated['tags'] ?? []);

        $isPublic = $validated['is_public'] ?? false;
        $wasPublic = $song->is_public;

        // If content changed and song was approved, reset approval status
        if ($contentChanged && $song->approval_status === 'approved') {
            if ($isPublic || $wasPublic) {
                // If making public or was public, need approval again
                if ($user->isPrimeArtist()) {
                    $validated['approval_status'] = 'approved';
                } else {
                    $validated['approval_status'] = 'pending';
                }
            }
        }
        // If only is_public changed and song is approved, keep it approved
        elseif (!$contentChanged && $song->approval_status === 'approved') {
            // Don't change approval status, just update is_public
            unset($validated['approval_status']);
        }
        // If song is not approved yet, handle approval status
        elseif ($isPublic && ($song->approval_status === 'pending' || $song->approval_status === 'rejected')) {
            if ($user->isPrimeArtist()) {
                $validated['approval_status'] = 'approved';
            } else {
                $validated['approval_status'] = 'pending';
            }
        } elseif (!$isPublic) {
            // If making private, don't change approval status
            unset($validated['approval_status']);
        }

        $song->update($validated);

        // Sync languages if provided
        if (isset($validated['languages'])) {
            $song->languages()->sync($validated['languages']);
        }

        $message = isset($validated['approval_status']) && $validated['approval_status'] === 'approved'
            ? 'Song updated and approved successfully!'
            : 'Song updated successfully!';

        return redirect()->route('artist-dashboard.songs')->with('success', $message);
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
            $song->update([
                'is_public' => $isPublic,
            ]);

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
            // Making private - just update is_public, keep approval status
            $song->update([
                'is_public' => false,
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

        // Get songs that can be added to this album (artist's songs not in any album, or in this album)
        $availableSongs = $artist->songs()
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
     * Get comprehensive artist statistics
     */
    private function getArtistStats($artist)
    {
        $songs = $artist->songs();
        $albums = $artist->albums();
        $podcasts = $artist->podcasts();

        // Paid podcast sales: count of purchases for this artist's podcasts
        $paid_podcast_sales = 0;
        if (class_exists(\App\Models\PodcastPurchase::class)) {
            $paid_podcast_sales = \App\Models\PodcastPurchase::whereIn('podcast_id', $podcasts->pluck('id'))->count();
        }

        return [
            'songs_count' => $songs->count(),
            'albums_count' => $albums->count(),
            'total_plays' => $songs->sum('plays_count'),
            'public_songs' => $songs->where('is_public', true)->where('approval_status', 'approved')->count(),
            'pending_songs' => $songs->where('approval_status', 'pending')->count(),
            'rejected_songs' => $songs->where('approval_status', 'rejected')->count(),
            'private_songs' => $songs->where('is_public', false)->count(),
            'public_albums' => $albums->where('is_public', true)->where('approval_status', 'approved')->count(),
            'pending_albums' => $albums->where('approval_status', 'pending')->count(),
            'total_likes' => $songs->withCount('likedBy')->get()->sum('liked_by_count'),
            'total_followers' => $artist->followersCount(),
            'average_plays_per_song' => $songs->count() > 0 ? round($songs->sum('plays_count') / $songs->count(), 2) : 0,
            'earnings_this_month' => 0, // Placeholder until earnings tracking is implemented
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
}

