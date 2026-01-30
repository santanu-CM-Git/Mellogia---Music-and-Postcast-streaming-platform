<?php

namespace App\Http\Controllers;

use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LanguageController extends Controller
{
    public function show()
    {
        return view('frontend.language');
    }

    public function store(Request $request)
    {
        $request->validate([
            'languages' => 'required|array|min:3',
            'languages.*' => 'exists:languages,id',
        ], [
            'languages.required' => 'Please select at least 3 languages.',
            'languages.min' => 'Please select at least 3 languages.',
        ]);

        $user = Auth::user();

        // Sync user's liked languages
        $user->likedLanguages()->sync($request->languages);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Your favorite languages have been saved!',
            ]);
        }

        return redirect()->route('artist.show')->with('success', 'Your favorite languages have been saved!');
    }
}
