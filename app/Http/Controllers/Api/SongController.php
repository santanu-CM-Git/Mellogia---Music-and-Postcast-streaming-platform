<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Song;
use App\Models\Subscription;
use App\Models\UserSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SongController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Song::query();

        // Show only approved and public songs, or user's own songs if they're an artist
        if ($user && $user->isArtist()) {
            $query->where(function($q) use ($user) {
                $q->where(function($subQ) {
                    $subQ->where('is_public', true)
                         ->where('approval_status', 'approved');
                })->orWhere('user_id', $user->id);
            });
        } else {
            $query->where('is_public', true)
                  ->where('approval_status', 'approved');
        }

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('artist', function($artistQuery) use ($search) {
                      $artistQuery->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('album', function($albumQuery) use ($search) {
                      $albumQuery->where('title', 'like', "%{$search}%");
                  });
            });
        }

        // Sort functionality
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');

        $allowedSortFields = ['title', 'created_at', 'plays_count'];
        if (in_array($sortBy, $allowedSortFields)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $songs = $query->with(['artist', 'album'])->paginate($request->get('per_page', 20));

        // Load user's playlists with song relationships if authenticated
        $userPlaylists = null;
        if ($user) {
            $userPlaylists = $user->playlists()->with(['songs' => function($query) {
                $query->select('songs.id');
            }])->get();

            // Add playlist and like information to each song
            $songs->getCollection()->transform(function($song) use ($userPlaylists, $user) {
                $song->in_playlists = $userPlaylists->filter(function($playlist) use ($song) {
                    return $playlist->songs->contains('id', $song->id);
                })->pluck('id')->toArray();
                $song->available_playlists = $userPlaylists->filter(function($playlist) use ($song) {
                    return !$playlist->songs->contains('id', $song->id);
                })->map(function($playlist) {
                    return [
                        'id' => $playlist->id,
                        'name' => $playlist->name,
                    ];
                })->values();
                $song->is_liked = $user->isLikingSong($song);
                $song->likes_count = $song->likesCount();
                return $song;
            });
        }

        return response()->json([
            'success' => true,
            'data' => $songs,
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

    public function play(Request $request, Song $song)
    {
        $user = $request->user();

        // Admins can play any song (for verification purposes)
        if ($user && $user->isAdmin()) {
            // Admin can always play any song
        }
        // Artists can play their own songs (public or private) without subscription
        elseif ($user && $user->isArtist() && $song->user_id === $user->id) {
            // Owner can always play their own songs
        } else {
            // For other users, check if song is public and approved
            if (!$song->is_public || $song->approval_status !== 'approved') {
                return response()->json([
                    'success' => false,
                    'message' => 'This song is not available.',
                ], 403);
            }

            // Check if subscription is required via site settings
            $subscriptionRequired = \App\Models\SiteSetting::isSubscriptionRequired();

            // If subscription is required, check user subscription
            if ($subscriptionRequired) {
                if (!$user || !$user->hasActiveSubscription()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'You need an active subscription to play songs.',
                    ], 403);
                }
            }
        }

        // Generate secure streaming token
        $token = \Illuminate\Support\Str::random(64);
        $expiresAt = now()->addHour();

        // Store token in cache
        \Illuminate\Support\Facades\Cache::put("stream_token_{$token}", [
            'song_id' => $song->id,
            'user_id' => $user ? $user->id : null,
            'expires_at' => $expiresAt,
        ], $expiresAt);

        $streamUrl = route('secure.stream', ['token' => $token]);

        return response()->json([
            'success' => true,
            'data' => [
                'song' => $song,
                'stream_url' => $streamUrl,
                'token' => $token,
                'expires_at' => $expiresAt->toIso8601String(),
                'plays_count' => $song->plays_count,
            ],
        ]);
    }

    public function show(Request $request, Song $song)
    {
        // Only show approved songs publicly (or own songs for artists)
        $user = $request->user();
        if (!$user || !($user->isArtist() && $song->user_id === $user->id)) {
            if ($song->approval_status !== 'approved' || !$song->is_public) {
                return response()->json([
                    'success' => false,
                    'message' => 'Song not found',
                ], 404);
            }
        }

        $song->load(['artist', 'album', 'user']);
        $relatedSongs = Song::where('artist_id', $song->artist_id)
            ->where('id', '!=', $song->id)
            ->where('is_public', true)
            ->where('approval_status', 'approved')
            ->take(10)
            ->get();

        // Load user's playlists with song relationships if authenticated
        $userPlaylists = null;
        $songInPlaylists = [];
        $availablePlaylists = [];

        if ($user) {
            $userPlaylists = $user->playlists()->with(['songs' => function($query) {
                $query->select('songs.id');
            }])->get();

            $songInPlaylists = $userPlaylists->filter(function($playlist) use ($song) {
                return $playlist->songs->contains('id', $song->id);
            })->map(function($playlist) {
                return [
                    'id' => $playlist->id,
                    'name' => $playlist->name,
                ];
            })->values();

            $availablePlaylists = $userPlaylists->filter(function($playlist) use ($song) {
                return !$playlist->songs->contains('id', $song->id);
            })->map(function($playlist) {
                return [
                    'id' => $playlist->id,
                    'name' => $playlist->name,
                ];
            })->values();
        }

        $isLiked = $user ? $user->isLikingSong($song) : false;
        $likesCount = $song->likesCount();

        return response()->json([
            'success' => true,
            'data' => [
                'song' => $song,
                'related_songs' => $relatedSongs,
                'playlist_info' => [
                    'in_playlists' => $songInPlaylists,
                    'available_playlists' => $availablePlaylists,
                ],
                'like_info' => [
                    'is_liked' => $isLiked,
                    'likes_count' => $likesCount,
                ],
            ],
        ]);
    }

    // public function like(Request $request, Song $song)
    // {
    //     $user = $request->user();

    //     if (!$user) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Unauthorized',
    //         ], 401);
    //     }

    //     if (!$user->isLikingSong($song)) {
    //         $user->likedSongs()->attach($song->id);
    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Song liked!',
    //             'data' => [
    //                 'is_liked' => true,
    //                 'likes_count' => $song->likesCount(),
    //             ],
    //         ]);
    //     }

    //     return response()->json([
    //         'success' => false,
    //         'message' => 'You already liked this song',
    //     ], 400);
    // }

    // public function unlike(Request $request, Song $song)
    // {
    //     $user = $request->user();

    //     if (!$user) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Unauthorized',
    //         ], 401);
    //     }

    //     if ($user->isLikingSong($song)) {
    //         $user->likedSongs()->detach($song->id);
    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Song unliked',
    //             'data' => [
    //                 'is_liked' => false,
    //                 'likes_count' => $song->likesCount(),
    //             ],
    //         ]);
    //     }

    //     return response()->json([
    //         'success' => false,
    //         'message' => 'You have not liked this song',
    //     ], 400);
    // }

    public function toggleLike(Request $request, Song $song)
    {
        try {
            $user = $request->user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 401);
            }

            // Check if song exists
            if (!$song) {
                return response()->json([
                    'success' => false,
                    'message' => 'Song not found',
                ], 404);
            }

            // Check if already liked using direct query to be sure
            $existingLike = DB::table('song_user')
                ->where('song_id', $song->id)
                ->where('user_id', $user->id)
                ->exists();

            if ($existingLike) {
                // Unlike the song
                DB::table('song_user')
                    ->where('song_id', $song->id)
                    ->where('user_id', $user->id)
                    ->delete();
                $message = 'Song unliked';
                $isLiked = false;
            } else {
                // Like the song - insert directly with error handling for unique constraint
                try {
                    DB::table('song_user')->insert([
                        'song_id' => $song->id,
                        'user_id' => $user->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $message = 'Song liked';
                    $isLiked = true;
                } catch (\Illuminate\Database\QueryException $e) {
                    // If duplicate entry (race condition), check again
                    if ($e->getCode() == 23000) { // Integrity constraint violation
                        $existingLike = DB::table('song_user')
                            ->where('song_id', $song->id)
                            ->where('user_id', $user->id)
                            ->exists();
                        if ($existingLike) {
                            $message = 'Song already liked';
                            $isLiked = true;
                        } else {
                            throw $e;
                        }
                    } else {
                        throw $e;
                    }
                }
            }

            // Get fresh likes count
            $likesCount = DB::table('song_user')->where('song_id', $song->id)->count();

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'is_liked' => $isLiked,
                    'likes_count' => $likesCount,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while toggling like status.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function recommended(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Please login to view recommended songs.',
                ], 401);
            }

            // Get user's followed artists
            $followedArtistIds = $user->followedArtists()->get()->pluck('id')->toArray();
            if (empty($followedArtistIds)) {
                return response()->json([
                    'success' => true,
                    'message' => 'Follow some artists to get personalized recommendations.',
                    'data' => [
                        'current_page' => 1,
                        'data' => [],
                        'per_page' => $request->get('per_page', 20),
                        'total' => 0,
                    ],
                    'meta' => [
                        'user_playlists' => null,
                    ],
                ]);
            }

            // Get songs from followed artists (approved and public)
            $query = Song::whereIn('artist_id', $followedArtistIds)
                ->where('is_public', true)
                ->where('approval_status', 'approved');

            // Search functionality (optional)
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhereHas('artist', function($artistQuery) use ($search) {
                          $artistQuery->where('name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('album', function($albumQuery) use ($search) {
                          $albumQuery->where('title', 'like', "%{$search}%");
                      });
                });
            }

            // Get total count before randomizing
            $totalSongs = $query->count();
            $perPage = $request->get('per_page', 20);

            // Randomize the songs
            $songs = $query->inRandomOrder()
                ->with(['artist', 'album'])
                ->paginate($perPage);

            // Load user's playlists with song relationships
            $userPlaylists = $user->playlists()->with(['songs' => function($query) {
                $query->select('songs.id');
            }])->get();

            // Add playlist and like information to each song
            $songs->getCollection()->transform(function($song) use ($userPlaylists, $user) {
                $song->in_playlists = $userPlaylists->filter(function($playlist) use ($song) {
                    return $playlist->songs->contains('id', $song->id);
                })->pluck('id')->toArray();
                $song->available_playlists = $userPlaylists->filter(function($playlist) use ($song) {
                    return !$playlist->songs->contains('id', $song->id);
                })->map(function($playlist) {
                    return [
                        'id' => $playlist->id,
                        'name' => $playlist->name,
                    ];
                })->values();
                $song->is_liked = $user->isLikingSong($song);
                $song->likes_count = $song->likesCount();
                return $song;
            });

            return response()->json([
                'success' => true,
                'data' => $songs,
                'meta' => [
                    'user_playlists' => $userPlaylists->map(function($playlist) {
                        return [
                            'id' => $playlist->id,
                            'name' => $playlist->name,
                        ];
                    })->values(),
                    'total_followed_artists' => count($followedArtistIds),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching recommended songs.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function likedSongs(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 401);
            }

            $perPage = $request->get('per_page', 20);
            $search = $request->get('search');

            // Get user's liked songs with pivot data
            $query = $user->likedSongs()
                ->with(['artist', 'album'])
                ->where('is_public', true)
                ->where('approval_status', 'approved')
                ->withPivot('created_at', 'updated_at');

            // Search functionality
            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhereHas('artist', function($artistQuery) use ($search) {
                          $artistQuery->where('name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('album', function($albumQuery) use ($search) {
                          $albumQuery->where('title', 'like', "%{$search}%");
                      });
                });
            }

            // Sort by most recently liked (pivot created_at)
            $songs = $query->orderByPivot('created_at', 'desc')
                          ->paginate($perPage);

            // Transform the collection to include additional data
            $songs->getCollection()->transform(function($song) use ($user) {
                $song->is_liked = true; // All songs in this list are liked
                $song->likes_count = $song->likesCount();
                $song->liked_at = $song->pivot->created_at ?? null;
                return $song;
            });

            return response()->json([
                'success' => true,
                'data' => $songs,
                'meta' => [
                    'total_liked_songs' => $user->likedSongs()->count(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching liked songs.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function latest(Request $request)
    {
        try {
            $user = $request->user();

            $perPage = $request->get('per_page', 20);
            $search = $request->get('search');

            // Base query for approved and public songs
            $query = Song::where('is_public', true)
                ->where('approval_status', 'approved');

            // If user is an artist, also show their own songs
            if ($user && $user->isArtist()) {
                $query->where(function($q) use ($user) {
                    $q->where(function($subQ) {
                        $subQ->where('is_public', true)
                             ->where('approval_status', 'approved');
                    })->orWhere('user_id', $user->id);
                });
            }

            // Search functionality
            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhereHas('artist', function($artistQuery) use ($search) {
                          $artistQuery->where('name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('album', function($albumQuery) use ($search) {
                          $albumQuery->where('title', 'like', "%{$search}%");
                      });
                });
            }

            // Get user's followed artists if authenticated
            $followedArtistIds = [];
            if ($user) {
                $followedArtistIds = $user->followedArtists()->get()->pluck('id')->toArray();
            }

            // If user has followed artists, prioritize their songs
            if (!empty($followedArtistIds)) {
                $query->orderByRaw("CASE WHEN artist_id IN (" . implode(',', $followedArtistIds) . ") THEN 0 ELSE 1 END")
                      ->orderBy('created_at', 'desc');
            } else {
                // Just sort by latest
                $query->orderBy('created_at', 'desc');
            }

            $songs = $query->with(['artist', 'album'])
                          ->paginate($perPage);

            // Load user's playlists and liked songs if authenticated
            $userPlaylists = null;
            $likedSongIds = [];
            if ($user) {
                $userPlaylists = $user->playlists()->with(['songs' => function($query) {
                    $query->select('songs.id');
                }])->get();
                $likedSongIds = $user->likedSongs()->get()->pluck('id')->toArray();
            }

            // Transform the collection to include user-specific data
            $songs->getCollection()->transform(function($song) use ($userPlaylists, $likedSongIds, $user, $followedArtistIds) {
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
                $song->is_liked = in_array($song->id, $likedSongIds);
                $song->likes_count = $song->likesCount();

                // Check if from followed artist
                $song->is_from_followed_artist = in_array($song->artist_id, $followedArtistIds);

                return $song;
            });

            return response()->json([
                'success' => true,
                'data' => $songs,
                'meta' => [
                    'user_playlists' => $userPlaylists ? $userPlaylists->map(function($playlist) {
                        return [
                            'id' => $playlist->id,
                            'name' => $playlist->name,
                        ];
                    })->values() : null,
                    'total_followed_artists' => count($followedArtistIds),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching latest songs.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function songDetails(Request $request, Song $song)
    {
        try {
            $user = $request->user();

            // Check if song is accessible
            $canSeeSong = false;
            if ($user && $user->isArtist() && $song->user_id === $user->id) {
                $canSeeSong = true;
            } elseif ($song->is_public && $song->approval_status === 'approved') {
                $canSeeSong = true;
            }

            if (!$canSeeSong) {
                return response()->json([
                    'success' => false,
                    'message' => 'Song not found',
                ], 404);
            }

            // Load relationships
            $song->load(['artist', 'album', 'genre', 'language']);

            // Get related songs from the same artist
            $relatedSongs = Song::where('artist_id', $song->artist_id)
                ->where('id', '!=', $song->id)
                ->where('is_public', true)
                ->where('approval_status', 'approved')
                ->with(['artist', 'album'])
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get();

            // Load user's playlists and liked items if authenticated
            $userPlaylists = null;
            $likedSongIds = [];
            if ($user) {
                $userPlaylists = $user->playlists()->with(['songs' => function($query) {
                    $query->select('songs.id');
                }])->get();
                $likedSongIds = $user->likedSongs()->get()->pluck('id')->toArray();
            }

            // Check if song is in user's playlists
            $songInPlaylists = [];
            $availablePlaylists = [];
            if ($userPlaylists) {
                $songInPlaylists = $userPlaylists->filter(function($playlist) use ($song) {
                    return $playlist->songs->contains('id', $song->id);
                })->map(function($playlist) {
                    return [
                        'id' => $playlist->id,
                        'name' => $playlist->name,
                    ];
                })->values();

                $availablePlaylists = $userPlaylists->filter(function($playlist) use ($song) {
                    return !$playlist->songs->contains('id', $song->id);
                })->map(function($playlist) {
                    return [
                        'id' => $playlist->id,
                        'name' => $playlist->name,
                    ];
                })->values();
            }

            // Add like and playlist info to related songs
            $relatedSongs->transform(function($relatedSong) use ($userPlaylists, $likedSongIds, $user) {
                if ($userPlaylists) {
                    $relatedSong->in_playlists = $userPlaylists->filter(function($playlist) use ($relatedSong) {
                        return $playlist->songs->contains('id', $relatedSong->id);
                    })->pluck('id')->toArray();
                } else {
                    $relatedSong->in_playlists = [];
                }
                $relatedSong->is_liked = $user ? in_array($relatedSong->id, $likedSongIds) : false;
                $relatedSong->likes_count = $relatedSong->likesCount();
                return $relatedSong;
            });

            // Get like information
            $isLiked = $user ? in_array($song->id, $likedSongIds) : false;
            $likesCount = $song->likesCount();

            // Get statistics
            $stats = [
                'plays_count' => $song->plays_count,
                'likes_count' => $likesCount,
                'duration' => $song->duration,
                'is_explicit' => $song->is_explicit,
                'has_collaborator' => $song->has_collaborator,
            ];

            return response()->json([
                'success' => true,
                'data' => [
                    'song' => [
                        'id' => $song->id,
                        'title' => $song->title,
                        'file_path' => $song->file_path,
                        'cover_image' => $song->cover_image,
                        'duration' => $song->duration,
                        'plays_count' => $song->plays_count,
                        'lyrics' => $song->lyrics,
                        'details' => $song->details,
                        'tags' => $song->tags,
                        'is_explicit' => $song->is_explicit,
                        'has_collaborator' => $song->has_collaborator,
                        'contributors' => $song->contributors,
                        'song_writers' => $song->song_writers,
                        'musicians' => $song->musicians,
                        'copyright_info' => $song->copyright_info,
                        'release_date' => $song->release_date,
                        'release_time' => $song->release_time,
                        'is_public' => $song->is_public,
                        'approval_status' => $song->approval_status,
                        'artist' => $song->artist,
                        'album' => $song->album,
                        'genre' => $song->genre,
                        'language' => $song->language,
                    ],
                    'is_liked' => $isLiked,
                    'likes_count' => $likesCount,
                    'statistics' => $stats,
                    'playlist_info' => [
                        'in_playlists' => $songInPlaylists,
                        'available_playlists' => $availablePlaylists,
                    ],
                    'related_songs' => $relatedSongs,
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
                'message' => 'An error occurred while fetching song details.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function recentlyPlayed(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 401);
            }

            $perPage = $request->get('per_page', 20);
            $limit = $request->get('limit', null); // Optional limit for total results

            // Get recently played songs with pagination
            $query = $user->playHistory()
                ->with(['artist', 'album'])
                ->where('is_public', true)
                ->where('approval_status', 'approved')
                ->withPivot('played_at')
                ->orderByPivot('played_at', 'desc');

            // If limit is specified, use it instead of pagination
            if ($limit) {
                $songs = $query->limit($limit)->get();

                // Load user's playlists and liked songs
                $userPlaylists = $user->playlists()->with(['songs' => function($query) {
                    $query->select('songs.id');
                }])->get();
                $likedSongIds = $user->likedSongs()->get()->pluck('id')->toArray();

                // Transform songs to include user-specific data
                $songs->transform(function($song) use ($userPlaylists, $likedSongIds, $user) {
                    // Check if song is in user's playlists
                    $song->in_playlists = $userPlaylists->filter(function($playlist) use ($song) {
                        return $playlist->songs->contains('id', $song->id);
                    })->pluck('id')->toArray();

                    // Available playlists (where song is not added)
                    $song->available_playlists = $userPlaylists->filter(function($playlist) use ($song) {
                        return !$playlist->songs->contains('id', $song->id);
                    })->map(function($playlist) {
                        return [
                            'id' => $playlist->id,
                            'name' => $playlist->name,
                        ];
                    })->values();

                    // Check if song is liked
                    $song->is_liked = in_array($song->id, $likedSongIds);
                    $song->likes_count = $song->likesCount();
                    $song->played_at = $song->pivot->played_at ?? null;
                    unset($song->pivot);
                    return $song;
                });

                return response()->json([
                    'success' => true,
                    'data' => $songs,
                    'meta' => [
                        'total' => $songs->count(),
                        'user_playlists' => $userPlaylists->map(function($playlist) {
                            return [
                                'id' => $playlist->id,
                                'name' => $playlist->name,
                            ];
                        })->values(),
                    ],
                ]);
            }

            // Use pagination if limit is not specified
            $songs = $query->paginate($perPage);

            // Load user's playlists and liked songs
            $userPlaylists = $user->playlists()->with(['songs' => function($query) {
                $query->select('songs.id');
            }])->get();
            $likedSongIds = $user->likedSongs()->get()->pluck('id')->toArray();

            // Transform songs to include user-specific data
            $songs->getCollection()->transform(function($song) use ($userPlaylists, $likedSongIds, $user) {
                // Check if song is in user's playlists
                $song->in_playlists = $userPlaylists->filter(function($playlist) use ($song) {
                    return $playlist->songs->contains('id', $song->id);
                })->pluck('id')->toArray();

                // Available playlists (where song is not added)
                $song->available_playlists = $userPlaylists->filter(function($playlist) use ($song) {
                    return !$playlist->songs->contains('id', $song->id);
                })->map(function($playlist) {
                    return [
                        'id' => $playlist->id,
                        'name' => $playlist->name,
                    ];
                })->values();

                // Check if song is liked
                $song->is_liked = in_array($song->id, $likedSongIds);
                $song->likes_count = $song->likesCount();
                $song->played_at = $song->pivot->played_at ?? null;
                unset($song->pivot);
                return $song;
            });

            return response()->json([
                'success' => true,
                'data' => $songs,
                'meta' => [
                    'user_playlists' => $userPlaylists->map(function($playlist) {
                        return [
                            'id' => $playlist->id,
                            'name' => $playlist->name,
                        ];
                    })->values(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching recently played songs.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function recordPlay(Request $request, Song $song)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 401);
            }

            // Check if song is accessible
            $canPlaySong = false;
            if ($user->isArtist() && $song->user_id === $user->id) {
                $canPlaySong = true;
            } elseif ($song->is_public && $song->approval_status === 'approved') {
                $canPlaySong = true;
            }

            if (!$canPlaySong) {
                return response()->json([
                    'success' => false,
                    'message' => 'Song not found or not accessible',
                ], 404);
            }

            // Always use latest active subscription for limit check (most recent purchase/period)
            $activeUserSub = UserSubscription::where('user_id', $user->id)
                ->active()
                ->orderByDesc('purchase_date')
                ->orderByDesc('id')
                ->first();
            $subscription = $user->subscription ?? Subscription::getFreePlan();

            // Track whether the user's paid subscription has expired (for gentle reminder)
            $isSubscriptionExpired = false;
            $expiredSubData = null;

            if ($activeUserSub) {
                $songsLimit = $activeUserSub->songs_limit !== null ? (int) $activeUserSub->songs_limit : null;
                $listensUsed = (int) $activeUserSub->listened_count;
            } else {
                // Check for last expired paid subscription — honour its limits
                $lastExpiredSub = UserSubscription::where('user_id', $user->id)
                    ->where('expires_at', '<=', now())
                    ->orderByDesc('expires_at')
                    ->first();

                if ($lastExpiredSub && $lastExpiredSub->price > 0) {
                    // Use the expired plan's limits so the user can keep listening
                    $isSubscriptionExpired = true;
                    $expiredSubData = [
                        'plan_name' => $lastExpiredSub->plan_name,
                        'expired_at' => $lastExpiredSub->expires_at->toDateString(),
                    ];
                    $songsLimit = $lastExpiredSub->songs_limit !== null ? (int) $lastExpiredSub->songs_limit : null;
                    $durationDays = (int) ($lastExpiredSub->duration_days ?? 30);
                    $periodStart = now()->subDays($durationDays > 0 ? $durationDays : 30);
                    $listensUsed = DB::table('song_play_history')
                        ->where('user_id', $user->id)
                        ->where('played_at', '>=', $periodStart)
                        ->count();
                } else {
                    // Fallback: no subscription at all (e.g. free plan) – use plan + period count
                    $songsLimit = $subscription ? ($subscription->songs_limit !== null ? (int) $subscription->songs_limit : null) : null;
                    $durationDays = $subscription ? (int) $subscription->duration : 30;
                    $periodStart = now()->subDays($durationDays > 0 ? $durationDays : 30);
                    $listensUsed = DB::table('song_play_history')
                        ->where('user_id', $user->id)
                        ->where('played_at', '>=', $periodStart)
                        ->count();
                }
            }

            // Enforce plan limit: if plan has a limit and user is at or over it, do not record
            if ($songsLimit !== null && $listensUsed >= $songsLimit) {
                return response()->json([
                    'success' => false,
                    'status' => 'listen_limit_exceeded',
                    'message' => 'You have reached your plan\'s listen limit (' . $songsLimit . ' songs).',
                    'data' => [
                        'songs_limit' => $songsLimit,
                        'listens_used' => $listensUsed,
                        'plan_name' => $activeUserSub?->plan_name ?? ($expiredSubData['plan_name'] ?? $subscription?->name),
                        'subscription_expired' => $isSubscriptionExpired,
                        'expired_plan' => $expiredSubData,
                    ],
                ], 403);
            }

            // Check if already recorded in last 10 seconds to avoid duplicates
            $recentPlay = DB::table('song_play_history')
                ->where('user_id', $user->id)
                ->where('song_id', $song->id)
                ->where('played_at', '>=', now()->subSeconds(10))
                ->exists();

            if (!$recentPlay) {
                // Record play history (only when under limit)
                DB::table('song_play_history')->insert([
                    'user_id' => $user->id,
                    'song_id' => $song->id,
                    'played_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Increment listen count on active user_subscription when present
                if ($activeUserSub) {
                    $activeUserSub->increment('listened_count');
                    $listensUsed = (int) $activeUserSub->fresh()->listened_count;
                } else {
                    $listensUsed += 1;
                }

                $song->incrementPlays();
            }

            $planName = $activeUserSub?->plan_name ?? ($expiredSubData['plan_name'] ?? $subscription?->name);
            $responseData = [
                'song_id' => $song->id,
                'plays_count' => $song->fresh()->plays_count,
                'songs_limit' => $songsLimit,
                'listens_used' => $listensUsed,
                'plan_name' => $planName,
            ];

            // Include expired flag so frontend can show a gentle renewal reminder
            if ($isSubscriptionExpired) {
                $responseData['subscription_expired'] = true;
                $responseData['expired_plan'] = $expiredSubData;
            }

            return response()->json([
                'success' => true,
                'message' => 'Play recorded successfully',
                'data' => $responseData,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while recording play.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}

