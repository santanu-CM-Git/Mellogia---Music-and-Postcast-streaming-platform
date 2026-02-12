<?php

namespace App\Http\Controllers;

use App\Models\Podcast;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PodcastController extends Controller
{
    public function index(Request $request)
    {
        // Check if this is a frontend request
        $isFrontend = !$request->expectsJson() && !$request->ajax() && !str_contains($request->path(), 'admin');

        if ($isFrontend) {
            return view('frontend.podcasts.index');
        }

        // Backend view logic can be added here if needed
        // For now, just return frontend view for all requests
        return view('frontend.podcasts.index');
    }

    public function liked()
    {
        return view('frontend.podcasts.liked');
    }

    public function show(Request $request, $id)
    {
        // Check if this is a frontend request
        $isFrontend = !$request->expectsJson() && !$request->ajax() && !str_contains($request->path(), 'admin');

        if ($isFrontend) {
            // Find podcast by ID (for frontend, we'll use ID from route)
            $podcast = Podcast::with(['artist', 'category'])->find($id);

            if (!$podcast) {
                abort(404, 'Podcast not found');
            }

            // Check if podcast is public OR if user is the owner
            $isOwner = false;
            $user = Auth::user();

            if ($user && $user->artistProfile) {
                $isOwner = $podcast->artist_id === $user->artistProfile->id;
            }

            // If podcast is not public and user is not the owner, deny access
            if (!$podcast->is_public && !$isOwner) {
                abort(404, 'Podcast not found');
            }

            return view('frontend.podcasts.show', compact('podcast', 'id', 'isOwner'));
        }

        // Backend view logic can be added here if needed
        abort(404);
    }
}
