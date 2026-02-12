<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlbumController extends Controller
{
    public function index(Request $request)
    {
        $query = Album::where('is_public', true)
            ->where('approval_status', 'approved')
            ->with(['artist', 'songs']);

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('artist', function($artistQuery) use ($search) {
                      $artistQuery->where('artist_name', 'like', "%{$search}%");
                  });
            });
        }

        // Sort functionality
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');

        $allowedSortFields = ['title', 'created_at', 'release_date'];
        if (in_array($sortBy, $allowedSortFields)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $albums = $query->paginate($request->get('per_page', 20));

        // Load user's liked albums if authenticated
        $user = $request->user();
        $likedAlbumIds = [];
        if ($user) {
            $likedAlbumIds = $user->likedAlbums()->get()->pluck('id')->toArray();
        }

        // Add like information to each album
        $albums->getCollection()->transform(function($album) use ($user, $likedAlbumIds) {
            $album->is_liked = $user ? in_array($album->id, $likedAlbumIds) : false;
            $album->likes_count = $album->likesCount();
            return $album;
        });

        return response()->json([
            'success' => true,
            'data' => $albums,
        ]);
    }

    public function biggestHits(Request $request)
    {
        try {
            $user = $request->user();
            $perPage = $request->get('per_page', 20);
            $search = $request->get('search');

            // Base query for approved and public albums
            $query = Album::where('is_public', true)
                ->where('approval_status', 'approved');

            // If user is an artist, also show their own albums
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
                          $artistQuery->where('artist_name', 'like', "%{$search}%");
                      });
                });
            }

            // Calculate total plays for each album by summing plays_count from songs
            // Order by total plays (biggest hits first)
            $query->withSum(['songs' => function($songQuery) {
                $songQuery->where('is_public', true)
                         ->where('approval_status', 'approved');
            }], 'plays_count')
            ->orderByDesc('songs_sum_plays_count')
            ->orderBy('created_at', 'desc'); // Secondary sort

            $albums = $query->with(['artist', 'songs' => function($songQuery) {
                $songQuery->where('is_public', true)
                         ->where('approval_status', 'approved');
            }])
            ->paginate($perPage);

            // Load user's playlists and liked songs/albums if authenticated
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

            // Transform the collection to include user-specific data
            $albums->getCollection()->transform(function($album) use ($userPlaylists, $likedSongIds, $likedAlbumIds, $user) {
                // Calculate total plays count
                $album->total_plays = $album->songs_sum_plays_count ?? $album->songs->sum('plays_count');
                $album->songs_count = $album->songs->count();

                // Check if album is liked
                $album->is_liked = $user ? in_array($album->id, $likedAlbumIds) : false;
                $album->likes_count = $album->likesCount();

                // Transform songs in the album
                $album->songs->transform(function($song) use ($userPlaylists, $likedSongIds) {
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

                    return $song;
                });

                return $album;
            });

            return response()->json([
                'success' => true,
                'data' => $albums,
                'meta' => [
                    'user_playlists' => $userPlaylists ? $userPlaylists->map(function($playlist) {
                        return [
                            'id' => $playlist->id,
                            'name' => $playlist->name,
                        ];
                    })->values() : null,
                    'sorted_by' => 'total_plays',
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching biggest hit albums.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function show(Request $request, Album $album)
    {
        if (!$album->is_public || $album->approval_status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Album not found',
            ], 404);
        }

        $album->load(['artist', 'songs.artist']);

        // Load user's playlists with song relationships if authenticated
        $user = $request->user();
        $userPlaylists = null;
        if ($user) {
            $userPlaylists = $user->playlists()->with(['songs' => function($query) {
                $query->select('songs.id');
            }])->get();

            // Add playlist information to each song in the album
            $album->songs->transform(function($song) use ($userPlaylists, $user) {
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
                // Check if song is liked
                $song->is_liked = $user->isLikingSong($song);
                $song->likes_count = $song->likesCount();
                return $song;
            });

            // Add like information for the album
            $album->is_liked = $user->isLikingAlbum($album);
            $album->likes_count = $album->likesCount();
        } else {
            $album->is_liked = false;
            $album->likes_count = $album->likesCount();
        }

        return response()->json([
            'success' => true,
            'data' => $album,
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

    public function toggleLike(Request $request, Album $album)
    {
        try {
            $user = $request->user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 401);
            }

            // Check if album exists
            if (!$album) {
                return response()->json([
                    'success' => false,
                    'message' => 'Album not found',
                ], 404);
            }

            // Check if album is public and approved
            if (!$album->is_public || $album->approval_status !== 'approved') {
                return response()->json([
                    'success' => false,
                    'message' => 'Album not found',
                ], 404);
            }

            // Check if already liked using direct query to be sure
            $existingLike = DB::table('album_user')
                ->where('album_id', $album->id)
                ->where('user_id', $user->id)
                ->exists();

            if ($existingLike) {
                // Unlike the album
                DB::table('album_user')
                    ->where('album_id', $album->id)
                    ->where('user_id', $user->id)
                    ->delete();
                $message = 'Album unliked';
                $isLiked = false;
            } else {
                // Like the album - insert directly with error handling for unique constraint
                try {
                    DB::table('album_user')->insert([
                        'album_id' => $album->id,
                        'user_id' => $user->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $message = 'Album liked';
                    $isLiked = true;
                } catch (\Illuminate\Database\QueryException $e) {
                    // If duplicate entry (race condition), check again
                    if ($e->getCode() == 23000) { // Integrity constraint violation
                        $existingLike = DB::table('album_user')
                            ->where('album_id', $album->id)
                            ->where('user_id', $user->id)
                            ->exists();
                        if ($existingLike) {
                            $message = 'Album already liked';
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
            $likesCount = DB::table('album_user')->where('album_id', $album->id)->count();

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

    public function likedAlbums(Request $request)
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

            // Get user's liked albums with pivot data
            $query = $user->likedAlbums()
                ->with(['artist', 'songs'])
                ->where('is_public', true)
                ->where('approval_status', 'approved')
                ->withPivot('created_at', 'updated_at');

            // Search functionality
            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhereHas('artist', function($artistQuery) use ($search) {
                          $artistQuery->where('artist_name', 'like', "%{$search}%");
                      });
                });
            }

            // Sort by most recently liked (pivot created_at)
            $albums = $query->orderByPivot('created_at', 'desc')
                          ->paginate($perPage);

            // Transform the collection to include additional data
            $albums->getCollection()->transform(function($album) use ($user) {
                $album->is_liked = true; // All albums in this list are liked
                $album->likes_count = $album->likesCount();
                $album->liked_at = $album->pivot->created_at ?? null;
                $album->songs_count = $album->songs->count();
                // Calculate total plays from songs
                $album->total_plays = $album->songs->sum('plays_count');
                return $album;
            });

            return response()->json([
                'success' => true,
                'data' => $albums,
                'meta' => [
                    'total_liked_albums' => $user->likedAlbums()->count(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching liked albums.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function albumDetails(Request $request, Album $album)
    {
        try {
            $user = $request->user();

            // Check if album is public and approved (or user owns it)
            $canSeeAlbum = false;
            if ($user && $user->isArtist() && $album->user_id === $user->id) {
                $canSeeAlbum = true;
            } elseif ($album->is_public && $album->approval_status === 'approved') {
                $canSeeAlbum = true;
            }

            if (!$canSeeAlbum) {
                return response()->json([
                    'success' => false,
                    'message' => 'Album not found',
                ], 404);
            }

            // Load relationships
            $album->load(['artist', 'songs.artist', 'songs.album']);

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
            $album->songs->transform(function($song) use ($userPlaylists, $likedSongIds, $user) {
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

            // Add like information for the album
            $album->is_liked = $user ? in_array($album->id, $likedAlbumIds) : false;
            $album->likes_count = $album->likesCount();
            $album->songs_count = $album->songs->count();

            // Get statistics
            $totalSeconds = $album->songs->sum(function ($song) {
                $dur = $song->getRawOriginal('duration') ?? '00:00:00';
                if (is_numeric($dur)) return (int) $dur;
                $parts = explode(':', $dur);
                return count($parts) === 3 ? ((int)$parts[0] * 3600) + ((int)$parts[1] * 60) + (int)$parts[2] : 0;
            });
            $stats = [
                'total_songs' => $album->songs->count(),
                'total_likes' => $album->likesCount(),
                'total_duration' => gmdate('H:i:s', $totalSeconds),
            ];

            return response()->json([
                'success' => true,
                'data' => [
                    'album' => [
                        'id' => $album->id,
                        'title' => $album->title,
                        'description' => $album->description,
                        'cover_image' => $album->cover_image,
                        'release_date' => $album->release_date,
                        'release_time' => $album->release_time,
                        'copyright_info' => $album->copyright_info,
                        'is_public' => $album->is_public,
                        'approval_status' => $album->approval_status,
                        'artist' => $album->artist,
                    ],
                    'is_liked' => $album->is_liked,
                    'likes_count' => $album->likes_count,
                    'statistics' => $stats,
                    'songs' => $album->songs,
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
                'message' => 'An error occurred while fetching album details.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function share(Request $request, Album $album)
    {
        try {
            // Check if album is public and approved (or user owns it)
            $user = $request->user();
            $canSeeAlbum = false;
            if ($user && $user->isArtist() && $album->user_id === $user->id) {
                $canSeeAlbum = true;
            } elseif ($album->is_public && $album->approval_status === 'approved') {
                $canSeeAlbum = true;
            }

            if (!$canSeeAlbum) {
                return response()->json([
                    'success' => false,
                    'message' => 'Album not found',
                ], 404);
            }

            // Generate share URL using the album's ID and slug
            $slug = \Illuminate\Support\Str::slug($album->title);
            $shareUrl = url("/albums/{$album->id}/{$slug}");

            return response()->json([
                'success' => true,
                'message' => 'Share link generated!',
                'data' => [
                    'share_url' => $shareUrl,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while generating share link.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}

