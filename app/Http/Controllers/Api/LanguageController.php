<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LanguageController extends Controller
{
    public function index(Request $request)
    {
        // Get active languages ordered by sort_order and name, limited to 10
        $languages = Language::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $languages,
        ]);
    }

    public function likedLanguages(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            // Get all languages liked by the user
            $likedLanguages = $user->likedLanguages()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $likedLanguages,
                'count' => $likedLanguages->count(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching liked languages.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function toggleLike(Request $request, Language $language)
    {
        try {
            $user = $request->user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 401);
            }

            // Check if language exists
            if (!$language) {
                return response()->json([
                    'success' => false,
                    'message' => 'Language not found',
                ], 404);
            }

            // Check if already liked using direct query to be sure
            $existingLike = DB::table('language_user')
                ->where('language_id', $language->id)
                ->where('user_id', $user->id)
                ->exists();

            if ($existingLike) {
                // Unlike the language
                DB::table('language_user')
                    ->where('language_id', $language->id)
                    ->where('user_id', $user->id)
                    ->delete();
                $message = 'Language unliked';
                $isLiked = false;
            } else {
                // Like the language - insert directly with error handling for unique constraint
                try {
                    DB::table('language_user')->insert([
                        'language_id' => $language->id,
                        'user_id' => $user->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $message = 'Language liked';
                    $isLiked = true;
                } catch (\Illuminate\Database\QueryException $e) {
                    // If duplicate entry (race condition), check again
                    if ($e->getCode() == 23000) { // Integrity constraint violation
                        $existingLike = DB::table('language_user')
                            ->where('language_id', $language->id)
                            ->where('user_id', $user->id)
                            ->exists();
                        if ($existingLike) {
                            $message = 'Language already liked';
                            $isLiked = true;
                        } else {
                            throw $e;
                        }
                    } else {
                        throw $e;
                    }
                }
            }

            // Get fresh likes count
            $likesCount = DB::table('language_user')->where('language_id', $language->id)->count();

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'is_liked' => $isLiked,
                    'likes_count' => $likesCount,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while toggling like status.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}

