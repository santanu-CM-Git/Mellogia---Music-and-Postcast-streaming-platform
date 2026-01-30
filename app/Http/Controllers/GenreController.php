<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GenreController extends Controller
{
    public function show()
    {
        return view('frontend.genre');
    }

    public function store(Request $request)
    {
        $request->validate([
            'genres' => 'required|array|min:3',
            'genres.*' => 'exists:genres,id',
        ], [
            'genres.required' => 'Please select at least 3 genres.',
            'genres.min' => 'Please select at least 3 genres.',
        ]);

        $user = Auth::user();

        // Sync user's liked genres
        $user->likedGenres()->sync($request->genres);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Your favorite genres have been saved!',
            ]);
        }

        return redirect()->route('language.show')->with('success', 'Your favorite genres have been saved!');
    }
}
