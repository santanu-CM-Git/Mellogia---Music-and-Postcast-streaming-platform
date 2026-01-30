<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Podcast;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        // Get active categories ordered by sort_order and name
        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }

    public function podcasts(Request $request, $categoryId)
    {
        try {
            // Get category
            $category = Category::where('id', $categoryId)
                ->where('is_active', true)
                ->first();

            if (!$category) {
                return response()->json([
                    'success' => false,
                    'message' => 'Category not found or not active',
                ], 404);
            }

            $perPage = $request->get('per_page', 20);
            $search = $request->get('search');

            // Get podcasts for this category
            $query = Podcast::where('category_id', $category->id)
                ->where('is_public', true)
                ->with(['artist', 'category']);

            // Search functionality
            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhereHas('artist', function($artistQuery) use ($search) {
                          $artistQuery->where('artist_name', 'like', "%{$search}%");
                      });
                });
            }

            // Sort by latest
            $podcasts = $query->latest()
                ->paginate($perPage);

            // Get authenticated user
            $user = $request->user();

            // Transform the collection to include additional data
            $podcasts->getCollection()->transform(function($podcast) use ($user) {
                $podcast->likes_count = $podcast->likesCount();

                // Add like status (only for authenticated users)
                if ($user) {
                    $podcast->is_liked = $user->isLikingPodcast($podcast);
                } else {
                    $podcast->is_liked = false;
                }

                // Add purchase status
                if ($podcast->price > 0) {
                    // Paid podcast - check if user has purchased
                    if ($user) {
                        $podcast->is_purchased = $podcast->isPurchasedBy($user);
                        $podcast->purchase_status = $podcast->is_purchased ? 'purchased' : 'not_purchased';
                    } else {
                        // Not authenticated - can't have purchased
                        $podcast->is_purchased = false;
                        $podcast->purchase_status = 'not_purchased';
                    }
                } else {
                    // Free podcast
                    $podcast->is_purchased = true; // Free podcasts are always "purchased" (accessible)
                    $podcast->purchase_status = 'free';
                }

                return $podcast;
            });

            return response()->json([
                'success' => true,
                'data' => [
                    'category' => [
                        'id' => $category->id,
                        'name' => $category->name,
                        'slug' => $category->slug,
                        'description' => $category->description,
                    ],
                    'podcasts' => $podcasts,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching podcasts by category.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
