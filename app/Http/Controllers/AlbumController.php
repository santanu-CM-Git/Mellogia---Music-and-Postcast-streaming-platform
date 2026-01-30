<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    public function index(Request $request)
    {
        // Check if this is a frontend request
        $isFrontend = !$request->expectsJson() && !$request->ajax() && !str_contains($request->path(), 'admin');

        if ($isFrontend) {
            return view('frontend.albums.index');
        }

        // Backend view logic
        $query = Album::where('is_public', true)
            ->where('approval_status', 'approved')
            ->with(['artist', 'songs']);

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('artist', function($artistQuery) use ($search) {
                      $artistQuery->where('name', 'like', "%{$search}%");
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

        return view('albums.index', compact('albums'));
    }

    public function show(Request $request, $id, $slug = null)
    {
        // Find album by ID
        $album = Album::where('id', $id)
            ->where('is_public', true)
            ->where('approval_status', 'approved')
            ->first();

        if (!$album) {
            abort(404);
        }

        // Optional: Verify slug matches (for SEO purposes, but not required)
        if ($slug) {
            $expectedSlug = \Illuminate\Support\Str::slug($album->title);
            if ($expectedSlug !== $slug && strtolower($expectedSlug) !== strtolower($slug)) {
                // Redirect to correct URL if slug doesn't match
                return redirect()->route('albums.show', ['id' => $album->id, 'slug' => $expectedSlug], 301);
            }
        }

        $album->load(['artist', 'songs.artist']);

        // Load user's playlists with song relationships if authenticated
        $user = auth()->user();
        $userPlaylists = null;
        if ($user) {
            $userPlaylists = $user->playlists()->with(['songs' => function($query) {
                $query->select('songs.id');
            }])->get();
        }

        // Use frontend view for album details page matching latest-albums.html design
        return view('albums.show', compact('album', 'userPlaylists'));
    }

    public function liked(Request $request)
    {
        // Check if this is a frontend request
        $isFrontend = !$request->expectsJson() && !$request->ajax() && !str_contains($request->path(), 'admin');

        if ($isFrontend) {
            return view('frontend.albums.liked');
        }

        // Backend view logic can be added here if needed
        return view('frontend.albums.liked');
    }
}

