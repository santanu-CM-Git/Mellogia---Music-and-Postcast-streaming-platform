<?php

namespace App\Http\Controllers;

use App\Models\Song;
use Illuminate\Http\Request;

class SongController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        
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
        }

        return view('songs.index', compact('songs', 'userPlaylists'));
    }

    public function play(Song $song)
    {
        $user = auth()->user();
        
        // Check access permissions
        if (!$this->canAccessSong($song, $user)) {
            if (request()->wantsJson() || request()->ajax() || request()->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have access to this song.',
                ], 403);
            }
            abort(403, 'You do not have access to this song.');
        }

        // Generate secure token (expires in 15 minutes for better security)
        $token = \Illuminate\Support\Str::random(64);
        $expiresAt = now()->addMinutes(15);
        
        // Store token in cache with request limits
        \Illuminate\Support\Facades\Cache::put("stream_token_{$token}", [
            'song_id' => $song->id,
            'user_id' => $user ? $user->id : null,
            'expires_at' => $expiresAt,
            'request_count' => 0,
            'max_requests' => 100, // Limit requests per token
        ], $expiresAt);

        // Use HLS format for better security (m3u8 instead of direct MP3)
        $streamUrl = route('secure.stream', ['token' => $token, 'format' => 'hls']);

        // Always return JSON for API/AJAX requests, check multiple conditions
        $isAjax = request()->wantsJson() 
            || request()->ajax() 
            || request()->header('X-Requested-With') === 'XMLHttpRequest'
            || request()->header('Accept') === 'application/json'
            || str_contains(request()->header('Accept', ''), 'application/json');

        if ($isAjax) {
            return response()->json([
                'success' => true,
                'stream_url' => $streamUrl,
                'format' => 'hls', // HLS format for security
                'token' => $token,
                'expires_at' => $expiresAt->toIso8601String(),
            ]);
        }

        // Redirect for direct browser access (fallback)
        return redirect($streamUrl);
    }

    /**
     * Check if user can access the song
     */
    private function canAccessSong(Song $song, $user)
    {
        // Admins can access any song
        if ($user && $user->isAdmin()) {
            return true;
        }

        // Artists can access their own songs
        if ($user && $user->isArtist() && $song->user_id === $user->id) {
            return true;
        }

        // Check if song is public and approved
        if (!$song->is_public || $song->approval_status !== 'approved') {
            return false;
        }

        // Check subscription if required
        $subscriptionRequired = \App\Models\SiteSetting::isSubscriptionRequired();
        if ($subscriptionRequired) {
            if (!$user || !$user->hasActiveSubscription()) {
                return false;
            }
        }

        return true;
    }

    public function show(Song $song)
    {
        // Only show approved songs publicly (or own songs for artists)
        $user = auth()->user();
        if (!$user || !($user->isArtist() && $song->user_id === $user->id)) {
            if ($song->approval_status !== 'approved' || !$song->is_public) {
                abort(404);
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
        if ($user) {
            $userPlaylists = $user->playlists()->with(['songs' => function($query) {
                $query->select('songs.id');
            }])->get();
        }

        return view('songs.show', compact('song', 'relatedSongs', 'userPlaylists'));
    }

    public function like(Song $song)
    {
        $user = auth()->user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        if (!$user->isLikingSong($song)) {
            $user->likedSongs()->attach($song->id);
            return redirect()->back()->with('success', 'Song liked!');
        }

        return redirect()->back()->with('info', 'You already liked this song');
    }

    public function unlike(Song $song)
    {
        $user = auth()->user();
        
        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->isLikingSong($song)) {
            $user->likedSongs()->detach($song->id);
            return redirect()->back()->with('success', 'Song unliked');
        }

        return redirect()->back()->with('info', 'You have not liked this song');
    }
}
