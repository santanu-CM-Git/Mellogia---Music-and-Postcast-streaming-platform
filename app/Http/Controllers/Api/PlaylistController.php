<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Playlist;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PlaylistController extends Controller
{
    public function index(Request $request)
    {
        $query = Playlist::where('is_public', true)
            ->with(['user', 'songs']);

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Sort functionality
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');

        $allowedSortFields = ['name', 'created_at'];
        if (in_array($sortBy, $allowedSortFields)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $playlists = $query->paginate($request->get('per_page', 20));

        // Transform playlists to ensure cover_image is full URL
        $playlists->getCollection()->transform(function($playlist) {
            $playlistArray = $playlist->toArray();
            $playlistArray['cover_image'] = $playlist->cover_image;
            return $playlistArray;
        });

        return response()->json([
            'success' => true,
            'data' => $playlists,
        ]);
    }

    public function myPlaylists(Request $request)
    {
        $user = $request->user();
        $playlists = $user->playlists()->withCount('songs')->latest()->get();
        $savedPlaylists = $user->savedPlaylists()->withCount('songs')->latest()->get();

        return response()->json([
            'success' => true,
            'data' => [
                'playlists' => $playlists,
                'saved_playlists' => $savedPlaylists,
            ],
        ]);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'cover_image' => 'nullable|image',
                'is_public' => 'nullable|boolean',
            ]);

            $playlist = Playlist::create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'cover_image' => $request->hasFile('cover_image') ? $request->file('cover_image')->store('playlists', 'public') : null,
                'is_public' => $validated['is_public'] ?? false,
                'user_id' => $request->user()->id,
                'share_token' => Str::random(32),
            ]);

            $playlist->loadCount('songs');

            // Ensure cover_image is full URL
            $playlistData = $playlist->toArray();

            return response()->json([
                'success' => true,
                'message' => 'Playlist created successfully!',
                'data' => $playlistData,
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
                'message' => 'Failed to create playlist. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function show(Request $request, Playlist $playlist)
    {
        $playlist->load(['user', 'songs.artist', 'songs.album']);
        $isOwner = $request->user() && $playlist->user_id === $request->user()->id;
        $isSaved = $request->user() && $request->user()->savedPlaylists()->where('playlist_id', $playlist->id)->exists();

        return response()->json([
            'success' => true,
            'data' => [
                'playlist' => $playlist,
                'is_owner' => $isOwner,
                'is_saved' => $isSaved,
            ],
        ]);
    }

    public function playlistDetails(Request $request, Playlist $playlist)
    {
        try {
            $user = $request->user();

            // Check if playlist is accessible
            // User can view their own playlists or public playlists
            if (!$playlist->is_public && (!$user || $playlist->user_id !== $user->id)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Playlist not found or not accessible',
                ], 404);
            }

            // Load relationships
            $playlist->load([
                'user:id,name,email',
                'songs' => function($query) {
                    $query->with([
                        'artist:id,artist_name,image',
                        'album:id,title,cover_image'
                    ])->orderBy('playlist_song.order');
                }
            ]);

            // Get additional info
            $isOwner = $user && $playlist->user_id === $user->id;
            $isSaved = $user && $user->savedPlaylists()->where('playlist_id', $playlist->id)->exists();
            $songsCount = $playlist->songs()->count();

            // Get user's liked song IDs for efficient checking
            $likedSongIds = $user ? $user->likedSongs()->pluck('songs.id')->toArray() : [];

            // Get cover_image URL - access attribute to trigger accessor
            $coverImageUrl = $playlist->cover_image;

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $playlist->id,
                    'name' => $playlist->name,
                    'description' => $playlist->description,
                    'cover_image' => $coverImageUrl,
                    'is_public' => $playlist->is_public,
                    'songs_count' => $songsCount,
                    'created_at' => $playlist->created_at,
                    'updated_at' => $playlist->updated_at,
                    'user' => [
                        'id' => $playlist->user->id,
                        'name' => $playlist->user->name,
                        'email' => $playlist->user->email,
                    ],
                    'songs' => $playlist->songs->map(function($song) use ($user, $likedSongIds) {
                        $isLiked = $user ? in_array($song->id, $likedSongIds) : false;
                        $likesCount = $song->likesCount();

                        return [
                            'id' => $song->id,
                            'title' => $song->title,
                            'file_path' => $song->file_path,
                            'cover_image' => $song->cover_image,
                            'duration' => $song->duration,
                            'plays_count' => $song->plays_count,
                            'is_liked' => $isLiked,
                            'likes_count' => $likesCount,
                            'artist' => $song->artist ? [
                                'id' => $song->artist->id,
                                'artist_name' => $song->artist->artist_name,
                                'image' => $song->artist->image,
                            ] : null,
                            'album' => $song->album ? [
                                'id' => $song->album->id,
                                'title' => $song->album->title,
                                'cover_image' => $song->album->cover_image,
                            ] : null,
                        ];
                    }),
                    'is_owner' => $isOwner,
                    'is_saved' => $isSaved,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching playlist details.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function publicShow(Request $request, Playlist $playlist)
    {
        if (!$playlist->is_public) {
            return response()->json([
                'success' => false,
                'message' => 'Playlist not found',
            ], 404);
        }

        $playlist->load(['user', 'songs.artist', 'songs.album']);

        return response()->json([
            'success' => true,
            'data' => $playlist,
        ]);
    }

    public function update(Request $request, Playlist $playlist)
    {
        // Ensure user owns the playlist
        if ($playlist->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image',
            'is_public' => 'boolean',
        ]);

        if ($request->hasFile('cover_image')) {
            $oldCoverImage = $playlist->getRawOriginal('cover_image');
            if ($oldCoverImage) {
                Storage::disk('public')->delete($oldCoverImage);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('playlists', 'public');
        }

        $playlist->update($validated);
        $playlist->refresh();

        // Ensure cover_image is full URL
        $playlistData = $playlist->toArray();
        $playlistData['cover_image'] = $playlist->cover_image;

        return response()->json([
            'success' => true,
            'message' => 'Playlist updated successfully!',
            'data' => $playlistData,
        ]);
    }

    public function destroy(Request $request, Playlist $playlist)
    {
        // dd($request->all());
        // Ensure user owns the playlist
        if ($playlist->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        if ($playlist->cover_image) {
            Storage::disk('public')->delete($playlist->cover_image);
        }

        $playlist->delete();

        return response()->json([
            'success' => true,
            'message' => 'Playlist deleted successfully!',
        ]);
    }

    public function addSong(Request $request, Playlist $playlist)
    {
        try {
            // Ensure user owns the playlist
            if ($playlist->user_id !== $request->user()->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. You can only modify your own playlists.',
                ], 403);
            }

            $validated = $request->validate([
                'song_id' => 'required|exists:songs,id',
            ]);

            $songId = $validated['song_id'];
            $songExists = $playlist->songs()->where('songs.id', $songId)->exists();

            if ($songExists) {
                // Remove song from playlist
                $playlist->songs()->detach($songId);

                $playlist->loadCount('songs');

                return response()->json([
                    'success' => true,
                    'message' => 'Song removed from playlist successfully!',
                    'data' => [
                        'playlist_id' => $playlist->id,
                        'playlist_name' => $playlist->name,
                        'song_id' => $songId,
                        'action' => 'removed',
                        'songs_count' => $playlist->songs_count,
                    ],
                ]);
            } else {
                // Add song to playlist
                $maxOrder = $playlist->songs()->max('playlist_song.order') ?? 0;
                $playlist->songs()->attach($songId, ['order' => $maxOrder + 1]);

                $playlist->loadCount('songs');

                return response()->json([
                    'success' => true,
                    'message' => 'Song added to playlist successfully!',
                    'data' => [
                        'playlist_id' => $playlist->id,
                        'playlist_name' => $playlist->name,
                        'song_id' => $songId,
                        'action' => 'added',
                        'songs_count' => $playlist->songs_count,
                    ],
                ]);
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while modifying the playlist.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function removeSong(Request $request, Playlist $playlist, Song $song)
    {
        // Ensure user owns the playlist
        if ($playlist->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        try {
            $playlist->songs()->detach($song->id);

            return response()->json([
                'success' => true,
                'message' => 'Song removed from playlist!',
                'data' => [
                    'playlist_id' => $playlist->id,
                    'song_id' => $song->id,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while removing the song',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error',
            ], 500);
        }
    }

    public function savePlaylist(Request $request, Playlist $playlist)
    {
        $user = $request->user();

        // Don't allow saving own playlists
        if ($playlist->user_id === $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot save your own playlist.',
            ], 400);
        }

        // Check if already saved
        if (!$user->savedPlaylists()->where('playlist_id', $playlist->id)->exists()) {
            $user->savedPlaylists()->attach($playlist->id);
        }

        return response()->json([
            'success' => true,
            'message' => 'Playlist saved!',
        ]);
    }

    public function unsavePlaylist(Request $request, Playlist $playlist)
    {
        $request->user()->savedPlaylists()->detach($playlist->id);

        return response()->json([
            'success' => true,
            'message' => 'Playlist removed from saved!',
        ]);
    }

    public function share(Request $request, Playlist $playlist)
    {
        $playlist->generateShareToken();

        $shareUrl = url('/api/playlists/shared/' . $playlist->share_token);

        return response()->json([
            'success' => true,
            'message' => 'Share link generated!',
            'data' => [
                'share_url' => $shareUrl,
            ],
        ]);
    }

    public function shared(Request $request, $token)
    {
        $playlist = Playlist::where('share_token', $token)->firstOrFail();

        $playlist->load(['user', 'songs.artist', 'songs.album']);
        $isSaved = $request->user() && $request->user()->savedPlaylists()->where('playlist_id', $playlist->id)->exists();

        return response()->json([
            'success' => true,
            'data' => [
                'playlist' => $playlist,
                'is_saved' => $isSaved,
            ],
        ]);
    }

    public function shareSong(Request $request, Song $song)
    {
        $shareUrl = url('/api/songs/' . $song->id . '/shared');

        return response()->json([
            'success' => true,
            'message' => 'Share link generated!',
            'data' => [
                'share_url' => $shareUrl,
            ],
        ]);
    }

    public function sharedSong(Request $request, Song $song)
    {
        $song->load(['artist', 'album']);
        $relatedSongs = Song::where('artist_id', $song->artist_id)
            ->where('id', '!=', $song->id)
            ->take(10)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'song' => $song,
                'related_songs' => $relatedSongs,
            ],
        ]);
    }

    public function togglePublic(Request $request, Playlist $playlist)
    {
        // Ensure user owns the playlist
        if ($playlist->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        try {
            $playlist->update([
                'is_public' => !$playlist->is_public,
            ]);

            return response()->json([
                'success' => true,
                'message' => $playlist->is_public ? 'Playlist is now public.' : 'Playlist is now private.',
                'data' => [
                    'playlist_id' => $playlist->id,
                    'is_public' => $playlist->is_public,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while toggling playlist visibility',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error',
            ], 500);
        }
    }
}

