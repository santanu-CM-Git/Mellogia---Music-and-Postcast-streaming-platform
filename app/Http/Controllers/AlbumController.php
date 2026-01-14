<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;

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

    public function show(Album $album)
    {
        if (!$album->is_public || $album->approval_status !== 'approved') {
            abort(404);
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
        
        return view('albums.show', compact('album', 'userPlaylists'));
    }
}

