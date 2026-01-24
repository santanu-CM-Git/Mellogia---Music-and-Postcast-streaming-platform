<?php

namespace App\Http\Controllers;

use App\Models\Podcast;
use Illuminate\Http\Request;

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

    public function show(Request $request, $id)
    {
        // Check if this is a frontend request
        $isFrontend = !$request->expectsJson() && !$request->ajax() && !str_contains($request->path(), 'admin');

        if ($isFrontend) {
            // Find podcast by ID (for frontend, we'll use ID from route)
            $podcast = Podcast::find($id);

            if (!$podcast || !$podcast->is_public) {
                abort(404, 'Podcast not found');
            }

            return view('frontend.podcasts.show', compact('podcast', 'id'));
        }

        // Backend view logic can be added here if needed
        abort(404);
    }
}
