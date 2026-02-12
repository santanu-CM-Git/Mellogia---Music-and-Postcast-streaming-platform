<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Song;
use App\Models\Album;
use App\Models\Playlist;
use App\Models\ArtistProfile;
use App\Models\Podcast;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function index()
    {
        // Get statistics
        $stats = [
            'total_users' => User::count(),
            'total_artists' => ArtistProfile::count(),
            'total_songs' => Song::count(),
            'total_albums' => Album::count(),
            'total_playlists' => Playlist::count(),
            'total_podcasts' => Podcast::count(),
            'pending_songs' => Song::where('approval_status', 'pending')->count(),
            'approved_songs' => Song::where('approval_status', 'approved')->count(),
            'rejected_songs' => Song::where('approval_status', 'rejected')->count(),
        ];

        // Recent users
        $recentUsers = User::latest()->take(10)->get();

        // Recent songs pending approval
        $pendingSongs = Song::where('approval_status', 'pending')
            ->with(['artist', 'genre'])
            ->latest()
            ->take(10)
            ->get();

        // Recent artists
        $recentArtists = ArtistProfile::with('user')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard.index', compact('stats', 'recentUsers', 'pendingSongs', 'recentArtists'));
    }
}
