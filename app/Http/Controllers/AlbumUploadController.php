<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AlbumUploadController extends Controller
{
    /**
     * Step 1: Select Songs for Album
     */
    public function step1()
    {
        $user = Auth::user();
        $artist = $user->artistProfile;

        if (!$artist) {
            return redirect()->route('artist.account-application')
                ->with('error', 'You need to create an artist profile first.');
        }

        // Get only approved songs without album (available for album assignment)
        $songs = $artist->songs()
            ->whereNull('album_id')
            ->where('approval_status', 'approved')
            ->with(['language', 'genre'])
            ->latest()
            ->get();

        // Get previously saved data from session
        $albumData = session('upload_album_data', []);

        return view('frontend.artist.upload-album-step1', [
            'artistProfile' => $artist,
            'songs' => $songs,
            'albumData' => $albumData,
        ]);
    }

    /**
     * Store Step 1 data in session and move to Step 2
     */
    public function storeStep1(Request $request)
    {
        $validated = $request->validate([
            'song_ids' => 'required|array|min:1',
            'song_ids.*' => 'required|integer|exists:songs,id',
        ]);

        $user = Auth::user();
        $artist = $user->artistProfile;

        // Verify all songs belong to the artist
        $songs = Song::whereIn('id', $validated['song_ids'])
            ->where('user_id', $user->id)
            ->whereNull('album_id')
            ->get();

        if ($songs->count() !== count($validated['song_ids'])) {
            return redirect()->back()
                ->with('error', 'Some selected songs do not belong to you or are already in an album.');
        }

        // Get existing session data and merge with step 1 data
        $albumData = session('upload_album_data', []);

        // Store step 1 data in session
        $albumData = array_merge($albumData, [
            'song_ids' => $validated['song_ids'],
            'step1_completed' => true,
        ]);

        session(['upload_album_data' => $albumData]);

        return redirect()->route('artist-dashboard.upload-album.step2');
    }

    /**
     * Step 2: Album Information
     */
    public function step2()
    {
        $albumData = session('upload_album_data', []);

        if (empty($albumData['step1_completed'])) {
            return redirect()->route('artist-dashboard.upload-album.step1')
                ->with('error', 'Please complete step 1 first.');
        }

        $user = Auth::user();
        $artist = $user->artistProfile;

        return view('frontend.artist.upload-album-step2', [
            'artistProfile' => $artist,
            'albumData' => $albumData,
        ]);
    }

    /**
     * Store Step 2 data in session and move to Step 3
     */
    public function storeStep2(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'is_public' => 'required|boolean',
        ]);

        $albumData = session('upload_album_data', []);

        if (empty($albumData['step1_completed'])) {
            return redirect()->route('artist-dashboard.upload-album.step1')
                ->with('error', 'Please complete step 1 first.');
        }

        // Store step 2 data in session
        $albumData = array_merge($albumData, [
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'is_public' => $validated['is_public'],
            'step2_completed' => true,
        ]);

        session(['upload_album_data' => $albumData]);

        return redirect()->route('artist-dashboard.upload-album.step3');
    }

    /**
     * Step 3: Album Cover Image (Copyright)
     */
    public function step3()
    {
        $albumData = session('upload_album_data', []);

        if (empty($albumData['step1_completed'])) {
            return redirect()->route('artist-dashboard.upload-album.step1')
                ->with('error', 'Please complete step 1 first.');
        }

        if (empty($albumData['step2_completed'])) {
            return redirect()->route('artist-dashboard.upload-album.step2')
                ->with('error', 'Please complete step 2 first.');
        }

        return view('frontend.artist.upload-album-step3', [
            'albumData' => $albumData,
        ]);
    }

    /**
     * Store Step 3 data in session and move to Step 4
     */
    public function storeStep3(Request $request)
    {
        $validated = $request->validate([
            'cover_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:10240', // 10MB max
            'release_date' => 'nullable|date',
        ]);

        $albumData = session('upload_album_data', []);

        if (empty($albumData['step1_completed']) || empty($albumData['step2_completed'])) {
            return redirect()->route('artist-dashboard.upload-album.step1')
                ->with('error', 'Please complete all previous steps first.');
        }

        // Handle cover image upload to temporary location
        $coverPath = $request->file('cover_image')->store('temp/albums/covers', 'public');
        $coverFullPath = Storage::disk('public')->path($coverPath);

        // If there's an old cover image, delete it
        if (isset($albumData['cover_path']) && $albumData['cover_path'] !== $coverPath) {
            Storage::disk('public')->delete($albumData['cover_path']);
        }

        // Store step 3 data in session
        $albumData = array_merge($albumData, [
            'cover_path' => $coverPath,
            'cover_full_path' => $coverFullPath,
            'cover_original_name' => $request->file('cover_image')->getClientOriginalName(),
            'cover_mime_type' => $request->file('cover_image')->getMimeType(),
            'release_date' => $validated['release_date'] ?? null,
            'step3_completed' => true,
        ]);

        session(['upload_album_data' => $albumData]);

        return redirect()->route('artist-dashboard.upload-album.step4');
    }

    /**
     * Step 4: Review
     */
    public function step4()
    {
        $albumData = session('upload_album_data', []);

        if (empty($albumData['step1_completed'])) {
            return redirect()->route('artist-dashboard.upload-album.step1')
                ->with('error', 'Please complete step 1 first.');
        }

        if (empty($albumData['step2_completed'])) {
            return redirect()->route('artist-dashboard.upload-album.step2')
                ->with('error', 'Please complete step 2 first.');
        }

        if (empty($albumData['step3_completed'])) {
            return redirect()->route('artist-dashboard.upload-album.step3')
                ->with('error', 'Please complete step 3 first.');
        }

        $user = Auth::user();
        $artist = $user->artistProfile;

        // Get selected songs for display
        $songs = Song::whereIn('id', $albumData['song_ids'])
            ->with(['language', 'genre'])
            ->get();

        // Calculate total duration from H:i:s strings
        $totalSeconds = $songs->sum(function ($song) {
            $dur = $song->getRawOriginal('duration') ?? '00:00:00';
            if (is_numeric($dur)) return (int) $dur;
            $parts = explode(':', $dur);
            return count($parts) === 3
                ? ((int)$parts[0] * 3600) + ((int)$parts[1] * 60) + (int)$parts[2]
                : 0;
        });
        $totalDuration = gmdate('H:i:s', $totalSeconds);

        return view('frontend.artist.upload-album-step4', [
            'albumData' => $albumData,
            'artistProfile' => $artist,
            'songs' => $songs,
            'totalDuration' => $totalDuration,
        ]);
    }

    /**
     * Submit album via API - Save to database (Final Step)
     */
    public function submitAlbum(Request $request)
    {
        $validated = $request->validate([
            'confirmation' => 'required|accepted',
        ]);

        $albumData = session('upload_album_data', []);

        if (empty($albumData['step1_completed']) || empty($albumData['step2_completed']) || empty($albumData['step3_completed'])) {
            return redirect()->route('artist-dashboard.upload-album.step1')
                ->with('error', 'Please complete all steps first.');
        }

        $user = Auth::user();

        try {
            // Prepare the data for API
            $apiRequest = new Request();

            // Set up cover image file for the API request
            $coverFile = null;

            if (!empty($albumData['cover_path']) && Storage::disk('public')->exists($albumData['cover_path'])) {
                $coverFile = new \Illuminate\Http\UploadedFile(
                    Storage::disk('public')->path($albumData['cover_path']),
                    $albumData['cover_original_name'],
                    $albumData['cover_mime_type'],
                    null,
                    true // Test mode - allows non-uploaded files
                );
            }

            // Prepare request data
            $requestData = [
                'title' => $albumData['title'],
                'description' => $albumData['description'] ?? null,
                'release_date' => $albumData['release_date'] ?? null,
                'is_public' => $albumData['is_public'],
                'song_ids' => $albumData['song_ids'],
            ];

            // Set the user for the request
            $apiRequest->setUserResolver(function () use ($user) {
                return $user;
            });

            $apiRequest->merge($requestData);

            // Add cover image to request
            if ($coverFile) {
                $apiRequest->files->set('cover_image', $coverFile);
            }

            // Call the API controller directly
            $apiController = new \App\Http\Controllers\Api\ArtistDashboardController();
            $response = $apiController->storeAlbum($apiRequest);

            $responseData = json_decode($response->getContent(), true);

            if ($response->getStatusCode() === 201 && ($responseData['success'] ?? false)) {
                // Success - clean up temp files
                if (!empty($albumData['cover_path'])) {
                    Storage::disk('public')->delete($albumData['cover_path']);
                }

                // Clear session data
                session()->forget('upload_album_data');

                $album = Album::find($responseData['data']['id']);

                return redirect()->route('artist-dashboard.upload-album.step5', ['album' => $album->id])
                    ->with('success', $responseData['message'] ?? 'Album created successfully!');
            } else {
                // API returned an error
                $errorMessage = $responseData['message'] ?? 'Failed to create album. Please try again.';

                if (isset($responseData['errors'])) {
                    $errorMessage .= ' ' . collect($responseData['errors'])->flatten()->implode(' ');
                }

                return redirect()->back()
                    ->with('error', $errorMessage);
            }

        } catch (\Exception $e) {
            Log::error('Album upload error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $user->id,
            ]);

            return redirect()->back()
                ->with('error', 'An error occurred while creating the album: ' . $e->getMessage());
        }
    }

    /**
     * Step 5: Processing/Success
     */
    public function step5(Album $album)
    {
        $user = Auth::user();

        // Ensure the album belongs to the current user
        if ($album->user_id !== $user->id) {
            return redirect()->route('artist-dashboard.albums')
                ->with('error', 'Unauthorized access.');
        }

        return view('frontend.artist.upload-album-step5', [
            'album' => $album->load(['artist', 'songs']),
            'artistProfile' => $user->artistProfile,
        ]);
    }

    /**
     * Cancel upload and clean up session/temp files
     */
    public function cancelUpload()
    {
        $albumData = session('upload_album_data', []);

        // Delete temporary files
        if (!empty($albumData['cover_path'])) {
            Storage::disk('public')->delete($albumData['cover_path']);
        }

        // Clear session
        session()->forget('upload_album_data');

        return redirect()->route('artist-dashboard.albums')
            ->with('info', 'Upload cancelled.');
    }
}
