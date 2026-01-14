<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ArtistProfile;
use Illuminate\Http\Request;

class ArtistController extends Controller
{
    public function index(Request $request)
    {
        $query = ArtistProfile::where('status', 'approved')->withCount(['songs', 'followers']);

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where('artist_name', 'like', "%{$search}%");
        }

        // Sort functionality
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');

        $allowedSortFields = ['artist_name', 'created_at'];
        if (in_array($sortBy, $allowedSortFields)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $artists = $query->paginate($request->get('per_page', 20));

        return response()->json([
            'success' => true,
            'data' => $artists,
        ]);
    }

    public function popular(Request $request)
    {
        // Build query similar to index but ordered by followers count
        $query = ArtistProfile::where('status', 'approved')->withCount([
            'songs' => function($query) {
                $query->where('is_public', true)->where('approval_status', 'approved');
            },
            'albums' => function($query) {
                $query->where('is_public', true)->where('approval_status', 'approved');
            },
            'followers'
        ]);

        // Search functionality (same as index)
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where('artist_name', 'like', "%{$search}%");
        }

        // Order by followers count (descending) - using subquery for reliable ordering
        $query->orderByRaw('(SELECT COUNT(*) FROM artist_user WHERE artist_user.artist_id = artist_profiles.id) DESC')
              ->orderBy('created_at', 'desc'); // Secondary sort for consistency

        $artists = $query->paginate($request->get('per_page', 20));

        // Get authenticated user (works on public routes if token is provided)
        $user = auth('sanctum')->user();
        $followedArtistIds = [];

        // Get followed artist IDs if user is authenticated
        if ($user) {
            // Use a more efficient query to get all followed artist IDs at once
            $followedArtistIds = $user->followedArtists()->get()->pluck('id')->toArray();
        }

        // Transform the collection to add follow status
        $artists->getCollection()->transform(function($artist) use ($followedArtistIds) {
            // Check if this artist is in the followed list
            $artist->is_following = in_array($artist->id, $followedArtistIds);
            return $artist;
        });

        return response()->json([
            'success' => true,
            'data' => $artists,
            'meta' => [
                'sorted_by' => 'followers_count',
            ],
        ]);
    }

    public function show(Request $request, ArtistProfile $artist)
    {
        $user = $request->user();
        $artist->load(['songs.album', 'albums']);

        // Show approved public songs, or all songs if artist is viewing their own profile
        if ($user && $user->isArtist() && $artist->user_id === $user->id) {
            $popularSongs = $artist->songs()->orderBy('plays_count', 'desc')->take(10)->get();
        } else {
            $popularSongs = $artist->songs()
                ->where('is_public', true)
                ->where('approval_status', 'approved')
                ->orderBy('plays_count', 'desc')
                ->take(10)
                ->get();
        }

        // Load user's playlists with song relationships if authenticated
        $userPlaylists = null;
        if ($user) {
            $userPlaylists = $user->playlists()->with(['songs' => function($query) {
                $query->select('songs.id');
            }])->get();

            // Add playlist information to each song
            $popularSongs->transform(function($song) use ($userPlaylists) {
                $song->in_playlists = $userPlaylists->filter(function($playlist) use ($song) {
                    return $playlist->songs->contains('id', $song->id);
                })->map(function($playlist) {
                    return [
                        'id' => $playlist->id,
                        'name' => $playlist->name,
                    ];
                })->values();
                $song->available_playlists = $userPlaylists->filter(function($playlist) use ($song) {
                    return !$playlist->songs->contains('id', $song->id);
                })->map(function($playlist) {
                    return [
                        'id' => $playlist->id,
                        'name' => $playlist->name,
                    ];
                })->values();
                return $song;
            });
        }

        $isFollowing = $user ? $user->isFollowingArtist($artist) : false;

        return response()->json([
            'success' => true,
            'data' => [
                'artist' => $artist,
                'popular_songs' => $popularSongs,
                'is_following' => $isFollowing,
                'followers_count' => $artist->followersCount(),
            ],
            'meta' => [
                'user_playlists' => $user ? $userPlaylists->map(function($playlist) {
                    return [
                        'id' => $playlist->id,
                        'name' => $playlist->name,
                    ];
                })->values() : null,
            ],
        ]);
    }

    public function follow(Request $request, ArtistProfile $artist)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Please login to follow artists.',
                ], 401);
            }

            // Check if user is trying to follow themselves (if they are an artist)
            if ($user->isArtist() && $artist->user_id === $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You cannot follow yourself.',
                ], 400);
            }

            if (!$user->isFollowingArtist($artist)) {
                $user->followedArtists()->attach($artist->id);

                // Refresh to get updated followers count
                $artist->refresh();

                return response()->json([
                    'success' => true,
                    'message' => 'You are now following ' . $artist->artist_name,
                    'data' => [
                        'artist' => [
                            'id' => $artist->id,
                            'name' => $artist->name,
                            'image' => $artist->image,
                        ],
                        'is_following' => true,
                        'followers_count' => $artist->followersCount(),
                    ],
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'You are already following this artist',
                'data' => [
                    'is_following' => true,
                    'followers_count' => $artist->followersCount(),
                ],
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while following the artist.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function unfollow(Request $request, ArtistProfile $artist)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Please login to unfollow artists.',
                ], 401);
            }

            if ($user->isFollowingArtist($artist)) {
                $user->followedArtists()->detach($artist->id);

                // Refresh to get updated followers count
                $artist->refresh();

                return response()->json([
                    'success' => true,
                    'message' => 'You unfollowed ' . $artist->artist_name,
                    'data' => [
                        'artist' => [
                            'id' => $artist->id,
                            'name' => $artist->name,
                            'image' => $artist->image,
                        ],
                        'is_following' => false,
                        'followers_count' => $artist->followersCount(),
                    ],
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'You are not following this artist',
                'data' => [
                    'is_following' => false,
                    'followers_count' => $artist->followersCount(),
                ],
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while unfollowing the artist.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function toggleFollow(Request $request, ArtistProfile $artist)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Please login to follow/unfollow artists.',
                ], 401);
            }

            // Check if user is trying to follow themselves (if they are an artist)
            if ($user->isArtist() && $artist->user_id === $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You cannot follow yourself.',
                ], 400);
            }

            $isFollowing = $user->isFollowingArtist($artist);

            if ($isFollowing) {
                $user->followedArtists()->detach($artist->id);
                $message = 'You unfollowed ' . $artist->artist_name;
                $isFollowing = false;
            } else {
                $user->followedArtists()->attach($artist->id);
                $message = 'You are now following ' . $artist->artist_name;
                $isFollowing = true;
            }

            // Refresh to get updated followers count
            $artist->refresh();

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'artist' => [
                        'id' => $artist->id,
                        'name' => $artist->artist_name,
                        'image' => $artist->image,
                    ],
                    'is_following' => $isFollowing,
                    'followers_count' => $artist->followersCount(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while toggling follow status.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function following(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Please login to view your following list.',
                ], 401);
            }

            // Get the user's followed artists with counts
            $query = $user->followedArtists()
                ->withCount(['songs', 'followers']);

            // Search functionality
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where('artist_name', 'like', "%{$search}%");
            }

            // Sort functionality
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');

            $allowedSortFields = ['artist_name', 'created_at'];
            if (in_array($sortBy, $allowedSortFields)) {
                $query->orderBy($sortBy, $sortOrder);
            } else {
                $query->orderBy('created_at', 'desc');
            }

            $artists = $query->paginate($request->get('per_page', 20));

            // Add is_following flag (always true since these are followed artists)
            $artists->getCollection()->transform(function($artist) {
                $artist->is_following = true;
                return $artist;
            });

            return response()->json([
                'success' => true,
                'data' => $artists,
                'meta' => [
                    'total_following' => $user->followedArtists()->count(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching your following list.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function artistDetails(Request $request, ArtistProfile $artist)
    {
        // dd($artist);
        try {
            $user = $request->user();

            // Check if artist is approved
            if ($artist->status !== 'approved') {
                return response()->json([
                    'success' => false,
                    'message' => 'Artist not found',
                ], 404);
            }

            // Get pagination parameters
            $songsPerPage = $request->get('songs_per_page', 20);
            $albumsPerPage = $request->get('albums_per_page', 20);
            $search = $request->get('search');

            // Determine if user can see all songs or only public/approved ones
            $canSeeAllSongs = $user && $user->isArtist() && $artist->user_id === $user->id;

            // Query for songs
            $songsQuery = $artist->songs();
            if (!$canSeeAllSongs) {
                $songsQuery->where('is_public', true)
                          ->where('approval_status', 'approved');
            }

            // Search functionality for songs
            if ($search) {
                $songsQuery->where(function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhereHas('album', function($albumQuery) use ($search) {
                          $albumQuery->where('title', 'like', "%{$search}%");
                      });
                });
            }

            $songs = $songsQuery->with(['artist', 'album'])
                               ->orderBy('created_at', 'desc')
                               ->paginate($songsPerPage, ['*'], 'songs_page');

            // Query for albums
            $albumsQuery = $artist->albums();
            if (!$canSeeAllSongs) {
                $albumsQuery->where('is_public', true)
                           ->where('approval_status', 'approved');
            }

            // Search functionality for albums
            if ($search) {
                $albumsQuery->where('title', 'like', "%{$search}%");
            }

            $albums = $albumsQuery->with(['artist', 'songs'])
                                 ->orderBy('created_at', 'desc')
                                 ->paginate($albumsPerPage, ['*'], 'albums_page');

            // Load user's playlists and liked items if authenticated
            $userPlaylists = null;
            $likedSongIds = [];
            $likedAlbumIds = [];
            if ($user) {
                $userPlaylists = $user->playlists()->with(['songs' => function($query) {
                    $query->select('songs.id');
                }])->get();
                $likedSongIds = $user->likedSongs()->get()->pluck('id')->toArray();
                $likedAlbumIds = $user->likedAlbums()->get()->pluck('id')->toArray();
            }

            // Transform songs to include user-specific data
            $songs->getCollection()->transform(function($song) use ($userPlaylists, $likedSongIds, $user) {
                // Check if song is in user's playlists
                $song->in_playlists = [];
                if ($userPlaylists) {
                    $song->in_playlists = $userPlaylists->filter(function($playlist) use ($song) {
                        return $playlist->songs->contains('id', $song->id);
                    })->pluck('id')->toArray();
                }

                // Available playlists (where song is not added)
                $song->available_playlists = [];
                if ($userPlaylists) {
                    $song->available_playlists = $userPlaylists->filter(function($playlist) use ($song) {
                        return !$playlist->songs->contains('id', $song->id);
                    })->map(function($playlist) {
                        return [
                            'id' => $playlist->id,
                            'name' => $playlist->name,
                        ];
                    })->values();
                }

                // Check if song is liked
                $song->is_liked = $user ? in_array($song->id, $likedSongIds) : false;
                $song->likes_count = $song->likesCount();

                return $song;
            });

            // Transform albums to include user-specific data
            $albums->getCollection()->transform(function($album) use ($likedAlbumIds, $user) {
                // Check if album is liked
                $album->is_liked = $user ? in_array($album->id, $likedAlbumIds) : false;
                $album->likes_count = $album->likesCount();
                $album->songs_count = $album->songs->count();
                return $album;
            });

            // Get follow status
            $isFollowing = $user ? $user->isFollowingArtist($artist) : false;

            // Get statistics
            $stats = [
                'total_songs' => $canSeeAllSongs
                    ? $artist->songs()->count()
                    : $artist->songs()->where('is_public', true)->where('approval_status', 'approved')->count(),
                'total_albums' => $canSeeAllSongs
                    ? $artist->albums()->count()
                    : $artist->albums()->where('is_public', true)->where('approval_status', 'approved')->count(),
                'total_followers' => $artist->followersCount(),
            ];

            return response()->json([
                'success' => true,
                'data' => [
                    'artist' => [
                        'id' => $artist->id,
                        'artist_name' => $artist->artist_name,
                        'name' => $artist->artist_name, // Alias for compatibility
                        'bio' => $artist->bio,
                        'image' => $artist->image,
                        'artist_type' => $artist->artist_type,
                        'status' => $artist->status,
                    ],
                    'is_following' => $isFollowing,
                    'statistics' => $stats,
                    'songs' => $songs,
                    'albums' => $albums,
                ],
                'meta' => [
                    'user_playlists' => $user ? $userPlaylists->map(function($playlist) {
                        return [
                            'id' => $playlist->id,
                            'name' => $playlist->name,
                        ];
                    })->values() : null,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching artist details.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}

