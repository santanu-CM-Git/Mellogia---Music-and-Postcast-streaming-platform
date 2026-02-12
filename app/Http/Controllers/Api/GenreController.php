<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GenreController extends Controller
{
    public function index(Request $request)
    {
        // Get active genres ordered by sort_order and name, limited to 12
        $genres = Genre::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit(12)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $genres,
        ]);
    }

    public function trendingByGenre(Request $request)
    {
        try {
            $user = $request->user();
            $limit = $request->get('limit', 10); // Number of songs per genre

            // Get all active genres
            $genres = Genre::where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();

            $result = [];

            foreach ($genres as $genre) {
                // Get trending songs for this genre
                $songs = Song::where('genre_id', $genre->id)
                    ->where('is_public', true)
                    ->where('approval_status', 'approved')
                    ->with(['artist', 'album'])
                    ->withCount('likedBy')
                    ->select('songs.*')
                    ->selectRaw('
                        (
                            (plays_count * 1.0) +
                            (COALESCE((SELECT COUNT(*) FROM song_user WHERE song_user.song_id = songs.id), 0) * 2.0) +
                            (CASE
                                WHEN release_date >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 10
                                WHEN release_date >= DATE_SUB(NOW(), INTERVAL 90 DAY) THEN 5
                                ELSE 0
                            END)
                        ) as trending_score
                    ')
                    ->orderByDesc('trending_score')
                    ->orderByDesc('plays_count')
                    ->orderByDesc('created_at')
                    ->limit($limit)
                    ->get();

                // Transform songs to include like information if user is authenticated
                $songs->transform(function($song) use ($user) {
                    $song->is_liked = $user ? $user->isLikingSong($song) : false;
                    $song->likes_count = $song->liked_by_count ?? 0;
                    // Remove the temporary count attribute
                    unset($song->liked_by_count);
                    return $song;
                });

                $result[] = [
                    'genre' => [
                        'id' => $genre->id,
                        'name' => $genre->name,
                        'slug' => $genre->slug,
                        'description' => $genre->description,
                        'image' => $genre->image,
                    ],
                    'songs' => $songs,
                    'total_songs' => $songs->count(),
                ];
            }

            return response()->json([
                'success' => true,
                'data' => $result,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching trending songs by genre.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function likedGenres(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            // Get all genres liked by the user
            $likedGenres = $user->likedGenres()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $likedGenres,
                'count' => $likedGenres->count(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching liked genres.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function toggleLike(Request $request, Genre $genre)
    {
        try {
            $user = $request->user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 401);
            }

            // Check if genre exists
            if (!$genre) {
                return response()->json([
                    'success' => false,
                    'message' => 'Genre not found',
                ], 404);
            }

            // Check if already liked using direct query to be sure
            $existingLike = DB::table('genre_user')
                ->where('genre_id', $genre->id)
                ->where('user_id', $user->id)
                ->exists();

            if ($existingLike) {
                // Unlike the genre
                DB::table('genre_user')
                    ->where('genre_id', $genre->id)
                    ->where('user_id', $user->id)
                    ->delete();
                $message = 'Genre unliked';
                $isLiked = false;
            } else {
                // Like the genre - insert directly with error handling for unique constraint
                try {
                    DB::table('genre_user')->insert([
                        'genre_id' => $genre->id,
                        'user_id' => $user->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $message = 'Genre liked';
                    $isLiked = true;
                } catch (\Illuminate\Database\QueryException $e) {
                    // If duplicate entry (race condition), check again
                    if ($e->getCode() == 23000) { // Integrity constraint violation
                        $existingLike = DB::table('genre_user')
                            ->where('genre_id', $genre->id)
                            ->where('user_id', $user->id)
                            ->exists();
                        if ($existingLike) {
                            $message = 'Genre already liked';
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
            $likesCount = DB::table('genre_user')->where('genre_id', $genre->id)->count();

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
}

