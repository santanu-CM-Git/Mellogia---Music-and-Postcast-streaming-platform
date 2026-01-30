<?php

namespace App\Http\Controllers;

use App\Models\ArtistProfile;
use Illuminate\Http\Request;

class ArtistController extends Controller
{
    public function index(Request $request)
    {
        // Check if this is a frontend request
        $isFrontend = !$request->expectsJson() && !$request->ajax() && !str_contains($request->path(), 'admin');

        if ($isFrontend) {
            return view('frontend.artists.index');
        }

        // Backend view logic
        $query = ArtistProfile::where('status', 'approved')->withCount('songs');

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

        return view('artists.index', compact('artists'));
    }

    public function show(Request $request, $slug)
    {
        $artist = null;

        // Try to find by ID first (for backward compatibility)
        if (is_numeric($slug)) {
            $artist = ArtistProfile::where('id', $slug)
                ->where('status', 'approved')
                ->first();
        }

        // If not found by ID, find by slug (generated from artist_name)
        if (!$artist) {
            $artists = ArtistProfile::where('status', 'approved')->get();
            $artist = $artists->first(function($a) use ($slug) {
                return \Illuminate\Support\Str::slug($a->artist_name) === $slug || \Illuminate\Support\Str::slug($a->artist_name) === strtolower($slug);
            });
        }

        if (!$artist) {
            abort(404);
        }

        $artistId = $artist->id;

        // Check if this is a frontend request (check if request wants JSON or if it's an API call)
        $isFrontend = !$request->expectsJson() && !$request->ajax() && !str_contains($request->path(), 'admin');

        if ($isFrontend) {
            return view('frontend.artists.show', compact('artist', 'artistId'));
        }

        // Original backend view logic
        $user = auth()->user();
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

        // Add like status to songs
        if ($user) {
            $popularSongs->transform(function($song) use ($user) {
                $song->is_liked = $user->isLikingSong($song);
                $song->likes_count = $song->likesCount();
                return $song;
            });
        }

        // Load user's playlists with song relationships if authenticated
        $userPlaylists = null;
        if ($user) {
            $userPlaylists = $user->playlists()->with(['songs' => function($query) {
                $query->select('songs.id');
            }])->get();
        }

        $isFollowing = $user ? $user->isFollowingArtist($artist) : false;

        return view('artists.show', compact('artist', 'popularSongs', 'userPlaylists', 'isFollowing'));
    }

    public function follow(ArtistProfile $artist)
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (!$user->isFollowingArtist($artist)) {
            $user->followedArtists()->attach($artist->id);
            return redirect()->back()->with('success', 'You are now following ' . $artist->artist_name);
        }

        return redirect()->back()->with('info', 'You are already following this artist');
    }

    public function unfollow(ArtistProfile $artist)
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->isFollowingArtist($artist)) {
            $user->followedArtists()->detach($artist->id);
            return redirect()->back()->with('success', 'You unfollowed ' . $artist->artist_name);
        }

        return redirect()->back()->with('info', 'You are not following this artist');
    }
}
