<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\ArtistProfile;
use App\Models\Playlist;
use App\Models\Podcast;
use App\Models\Song;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $search = $request->get('q', '');
        $type = $request->get('type', 'all'); // all, songs, artists, albums, playlists, podcasts
        $sortBy = $request->get('sort_by', 'relevance');
        $sortOrder = $request->get('sort_order', 'desc');
        $perPage = $request->get('per_page', 20);

        $user = $request->user();
        $results = [];

        if (empty($search)) {
            return response()->json([
                'success' => true,
                'data' => [
                    'songs' => [],
                    'artists' => [],
                    'albums' => [],
                    'playlists' => [],
                    'podcasts' => [],
                ],
                'message' => 'Please provide a search query',
            ]);
        }

        // Search Songs
        if ($type === 'all' || $type === 'songs') {
            $songsQuery = Song::query();
            
            if ($user && $user->isArtist()) {
                $songsQuery->where(function($q) use ($user) {
                    $q->where(function($subQ) {
                        $subQ->where('is_public', true)
                             ->where('approval_status', 'approved');
                    })->orWhere('user_id', $user->id);
                });
            } else {
                $songsQuery->where('is_public', true)
                          ->where('approval_status', 'approved');
            }

            $songsQuery->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('artist', function($artistQuery) use ($search) {
                      $artistQuery->where('artist_name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('album', function($albumQuery) use ($search) {
                      $albumQuery->where('title', 'like', "%{$search}%");
                  });
            });

            if ($sortBy === 'plays') {
                $songsQuery->orderBy('plays_count', $sortOrder);
            } elseif ($sortBy === 'title') {
                $songsQuery->orderBy('title', $sortOrder);
            } else {
                $songsQuery->orderBy('created_at', $sortOrder);
            }

            $results['songs'] = $songsQuery->with(['artist', 'album'])->paginate($perPage, ['*'], 'songs_page');
        }

        // Search Artists
        if ($type === 'all' || $type === 'artists') {
            $artistsQuery = ArtistProfile::where('status', 'approved')->where('artist_name', 'like', "%{$search}%");
            
            if ($sortBy === 'name') {
                $artistsQuery->orderBy('artist_name', $sortOrder);
            } else {
                $artistsQuery->orderBy('created_at', $sortOrder);
            }

            $results['artists'] = $artistsQuery->withCount('songs')->paginate($perPage, ['*'], 'artists_page');
        }

        // Search Albums
        if ($type === 'all' || $type === 'albums') {
            $albumsQuery = Album::where('is_public', true)
                ->where('approval_status', 'approved')
                ->where(function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhereHas('artist', function($artistQuery) use ($search) {
                          $artistQuery->where('artist_name', 'like', "%{$search}%");
                      });
                });

            if ($sortBy === 'title') {
                $albumsQuery->orderBy('title', $sortOrder);
            } elseif ($sortBy === 'release_date') {
                $albumsQuery->orderBy('release_date', $sortOrder);
            } else {
                $albumsQuery->orderBy('created_at', $sortOrder);
            }

            $results['albums'] = $albumsQuery->with(['artist', 'songs'])->paginate($perPage, ['*'], 'albums_page');
        }

        // Search Playlists
        if ($type === 'all' || $type === 'playlists') {
            $playlistsQuery = Playlist::where('is_public', true)
                ->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhereHas('user', function($userQuery) use ($search) {
                          $userQuery->where('name', 'like', "%{$search}%");
                      });
                });

            if ($sortBy === 'name') {
                $playlistsQuery->orderBy('name', $sortOrder);
            } else {
                $playlistsQuery->orderBy('created_at', $sortOrder);
            }

            $results['playlists'] = $playlistsQuery->with(['user', 'songs'])->paginate($perPage, ['*'], 'playlists_page');
        }

        // Search Podcasts
        if ($type === 'all' || $type === 'podcasts') {
            $podcastsQuery = Podcast::where('is_public', true)
                ->where(function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhereHas('artist', function($artistQuery) use ($search) {
                          $artistQuery->where('artist_name', 'like', "%{$search}%");
                      })
                      ->orWhereHas('category', function($categoryQuery) use ($search) {
                          $categoryQuery->where('name', 'like', "%{$search}%");
                      });
                });

            if ($sortBy === 'title') {
                $podcastsQuery->orderBy('title', $sortOrder);
            } elseif ($sortBy === 'release_date') {
                $podcastsQuery->orderBy('release_date', $sortOrder);
            } elseif ($sortBy === 'price') {
                $podcastsQuery->orderBy('price', $sortOrder);
            } else {
                $podcastsQuery->orderBy('created_at', $sortOrder);
            }

            $results['podcasts'] = $podcastsQuery->with(['artist', 'category'])->paginate($perPage, ['*'], 'podcasts_page');
        }

        return response()->json([
            'success' => true,
            'data' => $results,
            'query' => $search,
            'type' => $type,
        ]);
    }
}

