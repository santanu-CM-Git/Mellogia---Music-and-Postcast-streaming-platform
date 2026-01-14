<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\ArtistProfile;
use App\Models\Playlist;
use App\Models\Song;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Base query for approved and public songs
        $baseQuery = Song::where('is_public', true)
            ->where('approval_status', 'approved');
        
        // If user is an artist, include their own songs
        if ($user && $user->isArtist()) {
            $baseQuery->where(function($query) use ($user) {
                $query->where(function($q) {
                    $q->where('is_public', true)
                      ->where('approval_status', 'approved');
                })->orWhere('user_id', $user->id);
            });
        }
        
        // Get user preferences once
        $followedArtistIds = $user ? $user->followedArtists()->get()->pluck('id') : collect();
        $preferredLanguages = $user ? $user->getPreferredLanguages() : [];
        $preferredCategories = $user ? $user->getPreferredCategories() : [];
        
        // If user is logged in, use preferences to prioritize songs
        if ($user) {
            // Get songs from followed artists first
            $followedSongs = collect();
            if ($followedArtistIds->isNotEmpty()) {
                $followedSongs = (clone $baseQuery)
                    ->whereIn('artist_id', $followedArtistIds)
                    ->with(['artist', 'playlists'])
                    ->latest()
                    ->get();
            }
            
            // If no preferred languages from preferences, use languages from followed artists' songs
            if (empty($preferredLanguages) && $followedSongs->isNotEmpty()) {
                $preferredLanguages = $followedSongs->pluck('language')->filter()->unique()->toArray();
            }
            
            // Get other songs, prioritizing preferred languages and categories
            $otherSongs = (clone $baseQuery)
                ->when($followedArtistIds->isNotEmpty(), function($query) use ($followedArtistIds) {
                    $query->whereNotIn('artist_id', $followedArtistIds);
                })
                ->with(['artist', 'playlists'])
                ->when(!empty($preferredLanguages), function($query) use ($preferredLanguages) {
                    // Order by: preferred language first
                    $query->orderByRaw("CASE WHEN language IN ('" . implode("','", array_map('addslashes', $preferredLanguages)) . "') THEN 0 ELSE 1 END");
                })
                ->when(!empty($preferredCategories), function($query) use ($preferredCategories) {
                    // Then by preferred category
                    $query->orderByRaw("CASE WHEN category IN ('" . implode("','", array_map('addslashes', $preferredCategories)) . "') THEN 0 ELSE 1 END");
                })
                ->orderBy('created_at', 'desc')
                ->take(10 - $followedSongs->count())
                ->get();
            
            // Combine: followed artists' songs first, then others
            $featuredSongs = $followedSongs->merge($otherSongs)->take(10);
        } else {
            // No user, just show latest songs
            $featuredSongs = $baseQuery
                ->with(['artist', 'playlists'])
                ->latest()
                ->take(10)
                ->get();
        }
        
        // Prioritize artists based on onboarding preferences
        if ($user && ($followedArtistIds->isNotEmpty() || !empty($preferredLanguages) || !empty($preferredCategories))) {
            // Get followed artists first
            $followedArtists = collect();
            if ($followedArtistIds->isNotEmpty()) {
                $followedArtists = ArtistProfile::where('status', 'approved')->whereIn('id', $followedArtistIds)
                    ->withCount('songs')
                    ->latest()
                    ->get();
            }
            
            // Get other artists, prioritizing those with songs matching preferences
            $otherArtistsQuery = ArtistProfile::where('status', 'approved')->when($followedArtistIds->isNotEmpty(), function($query) use ($followedArtistIds) {
                    $query->whereNotIn('id', $followedArtistIds);
                });
            
            // If we have preferences, prioritize artists with matching songs
            if (!empty($preferredLanguages) || !empty($preferredCategories)) {
                $otherArtistsQuery->whereHas('songs', function($query) use ($preferredLanguages, $preferredCategories) {
                    $query->where('is_public', true)
                          ->where('approval_status', 'approved');
                    if (!empty($preferredLanguages)) {
                        $query->whereIn('language', $preferredLanguages);
                    }
                    if (!empty($preferredCategories)) {
                        $query->orWhereIn('category', $preferredCategories);
                    }
                });
            }
            
            $otherArtists = $otherArtistsQuery
                ->withCount('songs')
                ->latest()
                ->take(6 - $followedArtists->count())
                ->get();
            
            $featuredArtists = $followedArtists->merge($otherArtists)->take(6);
        } else {
            $featuredArtists = ArtistProfile::where('status', 'approved')->withCount('songs')->latest()->take(6)->get();
        }
        
        // Show only approved and public albums, or user's own albums if they're an artist
        // Prioritize albums from followed artists
        if ($user) {
            $baseAlbumQuery = Album::where('is_public', true)
                ->where('approval_status', 'approved');
            
            if ($user->isArtist()) {
                $baseAlbumQuery = Album::where(function($query) use ($user) {
                    $query->where(function($q) {
                        $q->where('is_public', true)
                          ->where('approval_status', 'approved');
                    })->orWhere('user_id', $user->id);
                });
            }
            
            // Get albums from followed artists first
            $followedAlbums = collect();
            if ($followedArtistIds->isNotEmpty()) {
                $followedAlbums = (clone $baseAlbumQuery)
                    ->whereIn('artist_id', $followedArtistIds)
                    ->with('artist')
                    ->latest()
                    ->get();
            }
            
            // Get other albums, prioritizing those matching preferences
            $otherAlbumsQuery = (clone $baseAlbumQuery)
                ->when($followedArtistIds->isNotEmpty(), function($query) use ($followedArtistIds) {
                    $query->whereNotIn('artist_id', $followedArtistIds);
                });
            
            if (!empty($preferredLanguages) || !empty($preferredCategories)) {
                $otherAlbumsQuery->whereHas('songs', function($q) use ($preferredLanguages, $preferredCategories) {
                    $q->where('is_public', true)
                      ->where('approval_status', 'approved');
                    if (!empty($preferredLanguages)) {
                        $q->whereIn('language', $preferredLanguages);
                    }
                    if (!empty($preferredCategories)) {
                        $q->orWhereIn('category', $preferredCategories);
                    }
                });
            }
            
            $otherAlbums = $otherAlbumsQuery
                ->with('artist')
                ->latest()
                ->take(6 - $followedAlbums->count())
                ->get();
            
            $featuredAlbums = $followedAlbums->merge($otherAlbums)->take(6);
        } else {
            $featuredAlbums = Album::where('is_public', true)
                ->where('approval_status', 'approved')
                ->with('artist')
                ->latest()
                ->take(6)
                ->get();
        }
        
        // Prioritize playlists based on onboarding preferences
        if ($user && ($followedArtistIds->isNotEmpty() || !empty($preferredLanguages) || !empty($preferredCategories))) {
            // Get playlists with songs from followed artists first
            $followedPlaylists = collect();
            if ($followedArtistIds->isNotEmpty()) {
                $followedPlaylists = Playlist::where('is_public', true)
                    ->whereHas('songs', function($query) use ($followedArtistIds) {
                        $query->whereIn('artist_id', $followedArtistIds)
                              ->where('is_public', true)
                              ->where('approval_status', 'approved');
                    })
                    ->with('user')
                    ->latest()
                    ->take(6)
                    ->get();
            }
            
            // Get playlists with songs matching preferred languages/categories
            $preferredPlaylists = collect();
            if (!empty($preferredLanguages) || !empty($preferredCategories)) {
                $preferredPlaylists = Playlist::where('is_public', true)
                    ->when($followedPlaylists->isNotEmpty(), function($query) use ($followedPlaylists) {
                        $query->whereNotIn('id', $followedPlaylists->pluck('id'));
                    })
                    ->whereHas('songs', function($query) use ($preferredLanguages, $preferredCategories) {
                        $query->where('is_public', true)
                              ->where('approval_status', 'approved');
                        if (!empty($preferredLanguages)) {
                            $query->whereIn('language', $preferredLanguages);
                        }
                        if (!empty($preferredCategories)) {
                            $query->orWhereIn('category', $preferredCategories);
                        }
                    })
                    ->with('user')
                    ->latest()
                    ->take(6 - $followedPlaylists->count())
                    ->get();
            }
            
            // Get other playlists
            $excludedIds = $followedPlaylists->pluck('id')->merge($preferredPlaylists->pluck('id'));
            $otherPlaylists = Playlist::where('is_public', true)
                ->when($excludedIds->isNotEmpty(), function($query) use ($excludedIds) {
                    $query->whereNotIn('id', $excludedIds);
                })
                ->with('user')
                ->latest()
                ->take(6 - $followedPlaylists->count() - $preferredPlaylists->count())
                ->get();
            
            $recentPlaylists = $followedPlaylists->merge($preferredPlaylists)->merge($otherPlaylists)->take(6);
        } else {
            $recentPlaylists = Playlist::where('is_public', true)
                ->with('user')
                ->latest()
                ->take(6)
                ->get();
        }
        
        // Get recent songs (latest songs, not prioritized by preferences)
        $recentSongsQuery = Song::where('is_public', true)
            ->where('approval_status', 'approved');
        
        if ($user && $user->isArtist()) {
            $recentSongsQuery->where(function($query) use ($user) {
                $query->where(function($q) {
                    $q->where('is_public', true)
                      ->where('approval_status', 'approved');
                })->orWhere('user_id', $user->id);
            });
        }
        
        $recentSongs = $recentSongsQuery
            ->with(['artist', 'playlists'])
            ->latest()
            ->take(10)
            ->get();
        
        // Load user's playlists with song relationships if authenticated
        $userPlaylists = null;
        if ($user) {
            $userPlaylists = $user->playlists()->with(['songs' => function($query) {
                $query->select('songs.id');
            }])->get();
            
            // Add playlist and like information to each featured song
            $featuredSongs->transform(function($song) use ($userPlaylists, $user) {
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
            
            // Add playlist and like information to each recent song
            $recentSongs->transform(function($song) use ($userPlaylists, $user) {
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
            
            // Add playlist information to each recent song
            $recentSongs->transform(function($song) use ($userPlaylists) {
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
                return $song;
            });
        }

        return view('home', compact('featuredSongs', 'recentSongs', 'featuredArtists', 'featuredAlbums', 'recentPlaylists', 'userPlaylists'));
    }
}
