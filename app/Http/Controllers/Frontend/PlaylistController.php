<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Playlist;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PlaylistController extends Controller
{
    public function myPlaylists()
    {
        $user = Auth::user();
        $playlists = $user->playlists()->withCount('songs')->latest()->get();
        $savedPlaylists = $user->savedPlaylists()->withCount('songs')->latest()->get();
        
        return view('playlists.my-playlists', compact('playlists', 'savedPlaylists'));
    }

    public function create()
    {
        return view('playlists.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'cover_image' => 'nullable|image|max:2048',
            'is_public' => 'boolean',
        ]);

        $playlist = Playlist::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'cover_image' => $request->hasFile('cover_image') ? $request->file('cover_image')->store('playlists', 'public') : null,
            'is_public' => $validated['is_public'] ?? false,
            'user_id' => Auth::id(),
            'share_token' => Str::random(32),
        ]);

        return redirect()->route('playlists.my')->with('success', 'Playlist created successfully!');
    }

    public function show(Playlist $playlist)
    {
        $playlist->load(['user', 'songs.artist', 'songs.album']);
        $isOwner = Auth::check() && $playlist->user_id === Auth::id();
        $isSaved = Auth::check() && Auth::user()->savedPlaylists()->where('playlist_id', $playlist->id)->exists();
        
        return view('playlists.show', compact('playlist', 'isOwner', 'isSaved'));
    }

    public function edit(Playlist $playlist)
    {
        // Ensure user owns the playlist
        if ($playlist->user_id !== Auth::id()) {
            abort(403);
        }

        return view('playlists.edit', compact('playlist'));
    }

    public function update(Request $request, Playlist $playlist)
    {
        // Ensure user owns the playlist
        if ($playlist->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'cover_image' => 'nullable|image|max:2048',
            'is_public' => 'boolean',
        ]);

        if ($request->hasFile('cover_image')) {
            if ($playlist->cover_image) {
                Storage::disk('public')->delete($playlist->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('playlists', 'public');
        }

        $playlist->update($validated);

        return redirect()->route('playlists.show', $playlist)->with('success', 'Playlist updated successfully!');
    }

    public function destroy(Playlist $playlist)
    {
        // Ensure user owns the playlist
        if ($playlist->user_id !== Auth::id()) {
            abort(403);
        }

        if ($playlist->cover_image) {
            Storage::disk('public')->delete($playlist->cover_image);
        }

        $playlist->delete();

        return redirect()->route('playlists.my')->with('success', 'Playlist deleted successfully!');
    }

    public function addSong(Request $request, Playlist $playlist)
    {
        // Ensure user owns the playlist
        if ($playlist->user_id !== Auth::id()) {
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
            abort(403);
        }

        try {
            $validated = $request->validate([
                'song_id' => 'required|exists:songs,id',
            ]);

            // Check if song already in playlist
            if (!$playlist->songs()->where('songs.id', $validated['song_id'])->exists()) {
                $maxOrder = $playlist->songs()->max('playlist_song.order') ?? 0;
                $playlist->songs()->attach($validated['song_id'], ['order' => $maxOrder + 1]);
                
                if ($request->expectsJson() || $request->wantsJson()) {
                    return response()->json(['success' => true, 'message' => 'Song added to playlist!']);
                }
                return redirect()->back()->with('success', 'Song added to playlist!');
            }

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Song already in playlist']);
            }
            return redirect()->back()->with('info', 'Song already in playlist');
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        }
    }

    public function removeSong(Request $request, Playlist $playlist, Song $song)
    {
        // Ensure user owns the playlist
        if ($playlist->user_id !== Auth::id()) {
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }
            abort(403);
        }

        $playlist->songs()->detach($song->id);

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Song removed from playlist!',
            ]);
        }

        return redirect()->back()->with('success', 'Song removed from playlist!');
    }

    public function savePlaylist(Playlist $playlist)
    {
        $user = Auth::user();

        // Don't allow saving own playlists
        if ($playlist->user_id === $user->id) {
            return redirect()->back()->with('error', 'You cannot save your own playlist.');
        }

        // Check if already saved
        if (!$user->savedPlaylists()->where('playlist_id', $playlist->id)->exists()) {
            $user->savedPlaylists()->attach($playlist->id);
        }

        return redirect()->back()->with('success', 'Playlist saved!');
    }

    public function unsavePlaylist(Playlist $playlist)
    {
        Auth::user()->savedPlaylists()->detach($playlist->id);

        return redirect()->back()->with('success', 'Playlist removed from saved!');
    }

    public function share(Playlist $playlist)
    {
        $playlist->generateShareToken();
        
        $shareUrl = route('playlists.shared', ['token' => $playlist->share_token]);

        return redirect()->back()->with('share_url', $shareUrl)->with('success', 'Share link generated!');
    }

    public function shared($token)
    {
        $playlist = Playlist::where('share_token', $token)->firstOrFail();
        
        $playlist->load(['user', 'songs.artist', 'songs.album']);
        $isSaved = Auth::check() && Auth::user()->savedPlaylists()->where('playlist_id', $playlist->id)->exists();

        return view('playlists.shared', compact('playlist', 'isSaved'));
    }

    public function shareSong(Song $song)
    {
        $shareUrl = route('songs.shared', ['song' => $song->id]);

        return redirect()->back()->with('share_url', $shareUrl)->with('success', 'Share link generated!');
    }

    public function sharedSong(Song $song)
    {
        $song->load(['artist', 'album']);
        $relatedSongs = Song::where('artist_id', $song->artist_id)
            ->where('id', '!=', $song->id)
            ->take(10)
            ->get();

        return view('songs.shared', compact('song', 'relatedSongs'));
    }

    public function togglePublic(Request $request, Playlist $playlist)
    {
        // Ensure user owns the playlist
        if ($playlist->user_id !== Auth::id()) {
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 403);
            }
            abort(403);
        }

        $playlist->update([
            'is_public' => !$playlist->is_public,
        ]);

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'is_public' => $playlist->is_public,
                'message' => $playlist->is_public ? 'Playlist is now public.' : 'Playlist is now private.',
            ]);
        }

        return redirect()->back()->with('success', $playlist->is_public ? 'Playlist is now public.' : 'Playlist is now private.');
    }
}
