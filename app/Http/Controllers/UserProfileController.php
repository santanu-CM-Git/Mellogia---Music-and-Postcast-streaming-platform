<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class UserProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();

        $user->loadCount([
            'likedSongs',
            'likedAlbums',
            'likedPodcasts',
            'playlists',
            'followedArtists',
        ]);

        // Get recent liked songs (limit 5)
        $likedSongs = $user->likedSongs()
            ->with('artist')
            ->latest('song_user.created_at')
            ->limit(5)
            ->get();

        // Get recent liked albums (limit 6)
        $likedAlbums = $user->likedAlbums()
            ->with('artist')
            ->latest('album_user.created_at')
            ->limit(6)
            ->get();

        // Get playlists (limit 6)
        $playlists = $user->playlists()
            ->withCount('songs')
            ->latest()
            ->limit(6)
            ->get();

        // Get followed artists (limit 6)
        $followedArtists = $user->followedArtists()
            ->limit(6)
            ->get();

        // Get purchased podcasts (limit 6)
        $purchasedPodcasts = $user->purchasedPodcasts()
            ->with('artist')
            ->latest('podcast_purchases.created_at')
            ->limit(6)
            ->get();

        return view('frontend.user-profile', compact(
            'user',
            'likedSongs',
            'likedAlbums',
            'playlists',
            'followedArtists',
            'purchasedPodcasts'
        ));
    }

    public function transactions()
    {
        $user = Auth::user();

        // All payments (subscriptions + podcast purchases)
        $payments = $user->payments()
            ->with(['subscription', 'podcast'])
            ->where('status', 'succeeded')
            ->latest('paid_at')
            ->paginate(15);

        // Summary stats
        $totalSpent = $user->payments()->where('status', 'succeeded')->sum('amount');
        $subscriptionSpent = $user->payments()->where('status', 'succeeded')->whereNotNull('subscription_id')->sum('amount');
        $podcastSpent = $user->payments()->where('status', 'succeeded')->whereNotNull('podcast_id')->sum('amount');
        $totalTransactions = $user->payments()->where('status', 'succeeded')->count();

        return view('frontend.user-transactions', compact(
            'user',
            'payments',
            'totalSpent',
            'subscriptionSpent',
            'podcastSpent',
            'totalTransactions'
        ));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('frontend.user-profile-edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'profile_pic' => 'nullable|image|mimes:jpeg,png,webp|max:2048',
            'cover_photo' => 'nullable|image|mimes:jpeg,png,webp|max:4096',
        ]);

        $user->name = $validated['name'];

        if ($request->hasFile('profile_pic')) {
            // Delete old profile pic
            $oldPic = $user->getRawOriginal('profile_pic');
            if ($oldPic && Storage::disk('public')->exists($oldPic)) {
                Storage::disk('public')->delete($oldPic);
            }
            $user->profile_pic = $request->file('profile_pic')->store('profile_pics', 'public');
        }

        if ($request->hasFile('cover_photo')) {
            // Delete old cover photo
            $oldCover = $user->getRawOriginal('cover_photo');
            if ($oldCover && Storage::disk('public')->exists($oldCover)) {
                Storage::disk('public')->delete($oldCover);
            }
            $user->cover_photo = $request->file('cover_photo')->store('cover_photos', 'public');
        }

        $user->save();

        return redirect()->route('my-profile.show')->with('success', 'Profile updated successfully!');
    }
}
