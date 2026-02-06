<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Podcast;
use App\Models\Payment;
use App\Models\PodcastPurchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PodcastController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            $artistProfile = $user->artistProfile;

            if (!$artistProfile) {
                return response()->json([
                    'success' => false,
                    'message' => 'You need to create an artist profile first.',
                ], 400);
            }

            $podcasts = $artistProfile->podcasts()
                ->with(['artist', 'category'])
                ->latest()
                ->paginate($request->get('per_page', 20));

            // Check if artist has no podcasts
            if ($podcasts->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have not uploaded any podcasts yet.',
                    'data' => $podcasts,
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $podcasts,
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching artist podcasts: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $request->user()?->id,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching podcasts.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function all(Request $request)
    {
        try {
            $query = Podcast::where('is_public', true)
                ->with(['artist', 'category']);

            // Search functionality
            if ($request->has('search') && $request->search) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhereHas('artist', function($artistQuery) use ($search) {
                          $artistQuery->where('artist_name', 'like', "%{$search}%");
                      });
                });
            }

            // Sort functionality
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');

            $allowedSortFields = ['title', 'created_at', 'release_date', 'price'];
            if (in_array($sortBy, $allowedSortFields)) {
                $query->orderBy($sortBy, $sortOrder);
            } else {
                $query->orderBy('created_at', 'desc');
            }

            $podcasts = $query->paginate($request->get('per_page', 20));

            // Get authenticated user
            $user = $request->user();
            // dd($user);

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
                'data' => $podcasts,
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching all podcasts: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $request->user()?->id,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching podcasts.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function show(Request $request, Podcast $podcast)
    {
        try {
            $user = $request->user();

            // Load relationships
            $podcast->load(['artist', 'category']);

            // Check if user is the owner of this podcast
            $isOwner = false;
            if ($user && $user->artistProfile) {
                $isOwner = $podcast->artist_id === $user->artistProfile->id;
            }

            // Check if podcast is public OR user is the owner
            if (!$podcast->is_public && !$isOwner) {
                return response()->json([
                    'success' => false,
                    'message' => 'Podcast not found',
                ], 404);
            }

            // Get likes count
            $likesCount = $podcast->likesCount();

            // Check if user has liked this podcast
            $isLiked = false;
            if ($user) {
                $isLiked = $user->isLikingPodcast($podcast);
            }

            // Check purchase status - owners always have access
            $isPurchased = false;
            if ($isOwner) {
                $isPurchased = true; // Owners always have access to their own podcasts
            } elseif ($podcast->price > 0) {
                if ($user) {
                    $isPurchased = $podcast->isPurchasedBy($user);
                }
            } else {
                $isPurchased = true; // Free podcasts are always accessible
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'podcast' => $podcast,
                    'is_liked' => $isLiked,
                    'likes_count' => $likesCount,
                    'is_purchased' => $isPurchased,
                    'is_owner' => $isOwner,
                    'purchase_status' => $isOwner ? 'owner' : ($podcast->price > 0 ? ($isPurchased ? 'purchased' : 'not_purchased') : 'free'),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching podcast details: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $request->user()?->id,
                'podcast_id' => $podcast->id ?? null,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching podcast details.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            // Check if user is authenticated and has artist profile
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            $artistProfile = $user->artistProfile;
            if (!$artistProfile) {
                return response()->json([
                    'success' => false,
                    'message' => 'You need to have an artist profile to upload podcasts.',
                ], 403);
            }

            // Validate request data
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'artist_id' => 'nullable|exists:artist_profiles,id',
                'video_file' => 'nullable|file|mimes:mp4,avi,mov,wmv,flv,webm,mp3,wav,m4a,flac,ogg', // Audio and video formats
                'description' => 'nullable|string',
                'category_id' => 'required|exists:categories,id',
                'price' => 'nullable|numeric|min:0',
                'image' => 'nullable|image',
                'is_public' => 'nullable|boolean',
                'label' => 'nullable|string|max:255',
                'release_date' => 'nullable|date',
                'release_time' => 'nullable',
            ]);

            // Validate category is active
            if (isset($validated['category_id'])) {
                $category = \App\Models\Category::find($validated['category_id']);

                if (!$category || !$category->is_active) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Validation failed',
                        'errors' => ['category_id' => ['The selected category is not active.']],
                    ], 422);
                }
            }

            // Use authenticated user's artist profile ID
            $validated['artist_id'] = $artistProfile->id;

            // Handle video file upload
            if ($request->hasFile('video_file')) {
                $validated['video_file'] = $request->file('video_file')->store('podcasts/videos', 'public');
            } else {
                $validated['video_file'] = null;
            }

            // Handle image upload
            if ($request->hasFile('image')) {
                $validated['image'] = $request->file('image')->store('podcasts/images', 'public');
            } else {
                $validated['image'] = null;
            }

            // Set default values
            $validated['price'] = $validated['price'] ?? 0;
            $validated['is_public'] = $validated['is_public'] ?? false;

            // Create podcast
            $podcast = Podcast::create($validated);

            // Load relationships for response
            $podcast->load(['artist', 'category']);

            return response()->json([
                'success' => true,
                'message' => 'Podcast uploaded successfully!',
                'data' => $podcast,
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload podcast. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function update(Request $request, $podcastId)
    {
        try {
            // Check if user is authenticated and has artist profile
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated',
                ], 401);
            }

            $artistProfile = $user->artistProfile;
            if (!$artistProfile) {
                return response()->json([
                    'success' => false,
                    'message' => 'You need to have an artist profile to update podcasts.',
                ], 403);
            }

            // Get podcast by ID
            $podcast = Podcast::findOrFail($podcastId);

            // Verify ownership - podcast must belong to the artist
            if ($podcast->artist_id !== $artistProfile->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You can only edit your own podcasts.',
                ], 403);
            }

            // Get all input data
            $input = $request->all();

            // Return error if no data provided
            if (empty($input)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No data provided to update.',
                ], 422);
            }

            // Prepare validation rules based on provided fields (PATCH - only validate what's sent)
            $rules = [];

            if (isset($input['title'])) {
                $rules['title'] = 'required|string|max:255|min:1';
            }
            if (isset($input['description'])) {
                $rules['description'] = 'nullable|string';
            }
            if (isset($input['category_id'])) {
                $rules['category_id'] = 'required|exists:categories,id';
            }
            if (isset($input['price'])) {
                $rules['price'] = 'nullable|numeric|min:0';
            }
            if (isset($input['video_file'])) {
                $rules['video_file'] = 'nullable|file|mimes:mp4,avi,mov,wmv,flv,webm';
            }
            if (isset($input['image'])) {
                $rules['image'] = 'nullable|image';
            }
            if (isset($input['is_public'])) {
                $rules['is_public'] = 'nullable|boolean';
            }
            if (isset($input['label'])) {
                $rules['label'] = 'nullable|string|max:255';
            }
            if (isset($input['release_date'])) {
                $rules['release_date'] = 'nullable|date';
            }
            if (isset($input['release_time'])) {
                $rules['release_time'] = 'nullable';
            }

            // Convert boolean strings
            if (isset($input['is_public'])) {
                $request->merge(['is_public' => $this->convertToBoolean($input['is_public'])]);
            }

            $validated = $request->validate($rules);

            // Validate category is active if category_id is being updated
            if (isset($validated['category_id'])) {
                $category = \App\Models\Category::find($validated['category_id']);

                if (!$category || !$category->is_active) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Validation failed',
                        'errors' => ['category_id' => ['The selected category is not active.']],
                    ], 422);
                }
            }

            $updateData = [];

            // Handle video file upload
            if ($request->hasFile('video_file')) {
                // Delete old video file if exists
                if ($podcast->video_file) {
                    Storage::disk('public')->delete($podcast->video_file);
                }
                $updateData['video_file'] = $request->file('video_file')->store('podcasts/videos', 'public');
            }

            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($podcast->image) {
                    Storage::disk('public')->delete($podcast->image);
                }
                $updateData['image'] = $request->file('image')->store('podcasts/images', 'public');
            }

            // Handle simple fields (only if present in validated)
            $simpleFields = [
                'title', 'description', 'category_id', 'price',
                'is_public', 'label', 'release_date', 'release_time'
            ];

            foreach ($simpleFields as $field) {
                if (array_key_exists($field, $validated)) {
                    $updateData[$field] = $validated[$field];
                }
            }

            // Update podcast
            $podcast->update($updateData);

            // Load relationships for response
            $podcast->load(['artist', 'category']);

            return response()->json([
                'success' => true,
                'message' => 'Podcast updated successfully!',
                'data' => $podcast,
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Podcast not found.',
            ], 404);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);

        } catch (\Exception $e) {
            Log::error('Error updating podcast: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $request->user()?->id,
                'podcast_id' => $podcastId ?? null,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update podcast. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    private function convertToBoolean($value)
    {
        if (is_bool($value)) {
            return $value;
        }
        if (is_string($value)) {
            return in_array(strtolower($value), ['1', 'true', 'yes', 'on']);
        }
        return (bool) $value;
    }

    public function toggleLike(Request $request, Podcast $podcast)
    {
        try {
            $user = $request->user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 401);
            }

            // Check if podcast exists
            if (!$podcast) {
                return response()->json([
                    'success' => false,
                    'message' => 'Podcast not found',
                ], 404);
            }

            // Check if podcast is public (optional validation - adjust based on your requirements)
            if (!$podcast->is_public) {
                return response()->json([
                    'success' => false,
                    'message' => 'Podcast not found',
                ], 404);
            }

            // Check if already liked using direct query to be sure
            $existingLike = DB::table('podcast_user')
                ->where('podcast_id', $podcast->id)
                ->where('user_id', $user->id)
                ->exists();

            if ($existingLike) {
                // Unlike the podcast
                DB::table('podcast_user')
                    ->where('podcast_id', $podcast->id)
                    ->where('user_id', $user->id)
                    ->delete();
                $message = 'Podcast unliked';
                $isLiked = false;
            } else {
                // Like the podcast - insert directly with error handling for unique constraint
                try {
                    DB::table('podcast_user')->insert([
                        'podcast_id' => $podcast->id,
                        'user_id' => $user->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $message = 'Podcast liked';
                    $isLiked = true;
                } catch (\Illuminate\Database\QueryException $e) {
                    // If duplicate entry (race condition), check again
                    if ($e->getCode() == 23000) { // Integrity constraint violation
                        $existingLike = DB::table('podcast_user')
                            ->where('podcast_id', $podcast->id)
                            ->where('user_id', $user->id)
                            ->exists();
                        if ($existingLike) {
                            $message = 'Podcast already liked';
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
            $likesCount = DB::table('podcast_user')->where('podcast_id', $podcast->id)->count();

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

    public function likedPodcasts(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 401);
            }

            $perPage = $request->get('per_page', 20);
            $search = $request->get('search');

            // Get user's liked podcasts with pivot data
            $query = $user->likedPodcasts()
                ->with(['artist', 'category'])
                ->where('is_public', true)
                ->withPivot('created_at', 'updated_at');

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

            // Sort by most recently liked (pivot created_at)
            $podcasts = $query->orderByPivot('created_at', 'desc')
                          ->paginate($perPage);

            // Transform the collection to include additional data
            $podcasts->getCollection()->transform(function($podcast) use ($user) {
                $podcast->is_liked = true; // All podcasts in this list are liked
                $podcast->likes_count = $podcast->likesCount();
                $podcast->liked_at = $podcast->pivot->created_at ?? null;

                // Add purchase status
                if ($podcast->price > 0) {
                    // Paid podcast - check if user has purchased
                    $podcast->is_purchased = $podcast->isPurchasedBy($user);
                    $podcast->purchase_status = $podcast->is_purchased ? 'purchased' : 'not_purchased';
                } else {
                    // Free podcast
                    $podcast->is_purchased = true; // Free podcasts are always "purchased" (accessible)
                    $podcast->purchase_status = 'free';
                }

                return $podcast;
            });

            return response()->json([
                'success' => true,
                'data' => $podcasts,
                'meta' => [
                    'total_liked_podcasts' => $user->likedPodcasts()->count(),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching liked podcasts: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $request->user()?->id,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching liked podcasts.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function purchasedPodcasts(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 401);
            }

            $perPage = $request->get('per_page', 20);
            $search = $request->get('search');

            // Get user's purchased podcasts with pivot data
            $query = $user->purchasedPodcasts()
                ->with(['artist', 'category'])
                ->where('is_public', true)
                ->withPivot('payment_id', 'amount_paid', 'currency', 'purchased_at');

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

            // Sort by most recently purchased (pivot purchased_at)
            $podcasts = $query->orderByPivot('purchased_at', 'desc')
                          ->paginate($perPage);

            // Transform the collection to include additional data
            $podcasts->getCollection()->transform(function($podcast) use ($user) {
                $podcast->is_liked = $user->isLikingPodcast($podcast);
                $podcast->likes_count = $podcast->likesCount();
                $podcast->is_purchased = true; // All podcasts in this list are purchased
                $podcast->purchase_status = 'purchased';

                // Add purchase details from pivot
                $podcast->purchased_at = $podcast->pivot->purchased_at ?? null;
                $podcast->amount_paid = $podcast->pivot->amount_paid ?? null;
                $podcast->currency = $podcast->pivot->currency ?? 'usd';
                $podcast->payment_id = $podcast->pivot->payment_id ?? null;
                $podcast->invoice_url = $podcast->pivot->payment_id
                    ? route('invoice.show', ['payment' => $podcast->pivot->payment_id])
                    : null;

                return $podcast;
            });

            return response()->json([
                'success' => true,
                'data' => $podcasts,
                'meta' => [
                    'total_purchased_podcasts' => $user->purchasedPodcasts()->count(),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching purchased podcasts: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $request->user()?->id,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching purchased podcasts.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function purchase(Request $request, Podcast $podcast)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized',
                ], 401);
            }

            // Check if podcast exists
            if (!$podcast) {
                return response()->json([
                    'success' => false,
                    'message' => 'Podcast not found',
                ], 404);
            }

            // Check if podcast has a price
            if (!$podcast->price || $podcast->price <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'This podcast is free and does not require purchase.',
                ], 400);
            }

            // Check if user already purchased this podcast
            $existingPurchase = PodcastPurchase::where('user_id', $user->id)
                ->where('podcast_id', $podcast->id)
                ->first();

            if ($existingPurchase) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have already purchased this podcast.',
                    'data' => [
                        'purchase' => $existingPurchase->load(['podcast.artist', 'podcast.category', 'payment']),
                    ],
                ], 400);
            }

            // Create payment record (without Stripe)
            $payment = Payment::create([
                'user_id' => $user->id,
                'podcast_id' => $podcast->id,
                'stripe_payment_intent_id' => null, // No Stripe integration
                'stripe_customer_id' => null,
                'amount' => $podcast->price,
                'currency' => 'usd',
                'status' => 'succeeded', // Direct purchase, no payment processing needed
                'description' => "Podcast Purchase: {$podcast->title}",
                'paid_at' => now(),
                'metadata' => [
                    'user_id' => $user->id,
                    'podcast_id' => $podcast->id,
                    'type' => 'podcast_purchase',
                    'payment_method' => 'direct',
                ],
            ]);

            // Create purchase record
            $purchase = PodcastPurchase::create([
                'user_id' => $user->id,
                'podcast_id' => $podcast->id,
                'payment_id' => $payment->id,
                'amount_paid' => $podcast->price,
                'currency' => 'usd',
                'purchased_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Podcast purchased successfully!',
                'data' => [
                    'purchase' => $purchase->load(['podcast.artist', 'podcast.category', 'payment']),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Error in podcast purchase: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $request->user()?->id,
                'podcast_id' => $podcast->id ?? null,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing the purchase.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function share(Request $request, Podcast $podcast)
    {
        try {
            // Check if podcast is public
            if (!$podcast->is_public) {
                return response()->json([
                    'success' => false,
                    'message' => 'Podcast not found',
                ], 404);
            }

            // Generate share URL using the podcast's ID
            $shareUrl = url("/podcasts/{$podcast->id}");

            return response()->json([
                'success' => true,
                'message' => 'Share link generated!',
                'data' => [
                    'share_url' => $shareUrl,
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Error generating podcast share link: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $request->user()?->id,
                'podcast_id' => $podcast->id ?? null,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while generating share link.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

}
