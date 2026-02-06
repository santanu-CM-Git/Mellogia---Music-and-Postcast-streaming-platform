<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\Language;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class SongUploadController extends Controller
{
    /**
     * Step 1: Song Information
     */
    public function step1()
    {
        $user = Auth::user();
        $artistProfile = $user->artistProfile;
        $languages = Language::orderBy('name')->get();
        $genres = Genre::orderBy('name')->get();

        // Get previously saved data from session
        $songData = session('upload_song_data', []);

        return view('frontend.artist.upload-song-step1', [
            'artistProfile' => $artistProfile,
            'languages' => $languages,
            'genres' => $genres,
            'songData' => $songData,
        ]);
    }

    /**
     * Store Step 1 data in session and move to Step 2
     */
    public function storeStep1(Request $request)
    {
        $validated = $request->validate([
            'upload_type' => 'required|in:album,song,podcast',
            'title' => 'required|string|max:255',
            'has_collaborator' => 'nullable|boolean',
            'audio_file' => 'required|file|mimes:mp3,wav,m4a,flac|max:102400', // 100MB max
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120', // 5MB max
            'is_explicit' => 'required|boolean',
            'language_id' => 'required|exists:languages,id',
            'genre_id' => 'required|exists:genres,id',
            'lyrics' => 'nullable|string|max:10000',
        ]);

        // Handle audio file upload to temporary location
        $audioPath = $request->file('audio_file')->store('temp/songs/audio', 'public');
        $audioFullPath = Storage::disk('public')->path($audioPath);

        // Handle cover image upload to temporary location
        $coverPath = null;
        $coverFullPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('temp/songs/covers', 'public');
            $coverFullPath = Storage::disk('public')->path($coverPath);
        }

        // Get existing session data and merge with step 1 data
        $songData = session('upload_song_data', []);

        // If there's an old audio file, delete it
        if (isset($songData['audio_path']) && $songData['audio_path'] !== $audioPath) {
            Storage::disk('public')->delete($songData['audio_path']);
        }

        // If there's an old cover image, delete it
        if (isset($songData['cover_path']) && $songData['cover_path'] !== $coverPath && $coverPath) {
            Storage::disk('public')->delete($songData['cover_path']);
        }

        // Store step 1 data in session
        $songData = array_merge($songData, [
            'upload_type' => $validated['upload_type'],
            'title' => $validated['title'],
            'has_collaborator' => $validated['has_collaborator'] ?? false,
            'audio_path' => $audioPath,
            'audio_full_path' => $audioFullPath,
            'audio_original_name' => $request->file('audio_file')->getClientOriginalName(),
            'audio_mime_type' => $request->file('audio_file')->getMimeType(),
            'cover_path' => $coverPath,
            'cover_full_path' => $coverFullPath,
            'cover_original_name' => $request->hasFile('cover_image') ? $request->file('cover_image')->getClientOriginalName() : null,
            'cover_mime_type' => $request->hasFile('cover_image') ? $request->file('cover_image')->getMimeType() : null,
            'is_explicit' => $validated['is_explicit'],
            'language_id' => $validated['language_id'],
            'genre_id' => $validated['genre_id'],
            'lyrics' => $validated['lyrics'] ?? null,
            'step1_completed' => true,
        ]);

        session(['upload_song_data' => $songData]);

        return redirect()->route('artist-dashboard.upload-song.step2');
    }

    /**
     * Step 2: Copyright Information
     */
    public function step2()
    {
        $songData = session('upload_song_data', []);

        if (empty($songData['step1_completed'])) {
            return redirect()->route('artist-dashboard.upload-song.step1')
                ->with('error', 'Please complete step 1 first.');
        }

        return view('frontend.artist.upload-song-step2', [
            'songData' => $songData,
        ]);
    }

    /**
     * Store Step 2 data in session and move to Step 3
     */
    public function storeStep2(Request $request)
    {
        $validated = $request->validate([
            'copyright_info' => 'nullable|string|max:500',
            'release_date' => 'required|date|after_or_equal:today',
            'release_time' => 'nullable|string',
            'copyright_applies_to_all' => 'nullable|boolean',
            'copyright_confirmation' => 'required|accepted',
        ]);

        $songData = session('upload_song_data', []);

        if (empty($songData['step1_completed'])) {
            return redirect()->route('artist-dashboard.upload-song.step1')
                ->with('error', 'Please complete step 1 first.');
        }

        // Store step 2 data in session
        $songData = array_merge($songData, [
            'copyright_info' => $validated['copyright_info'],
            'release_date' => $validated['release_date'],
            'release_time' => $validated['release_time'],
            'step2_completed' => true,
        ]);

        session(['upload_song_data' => $songData]);

        return redirect()->route('artist-dashboard.upload-song.step3');
    }

    /**
     * Step 3: Review
     */
    public function step3()
    {
        $songData = session('upload_song_data', []);

        if (empty($songData['step1_completed'])) {
            return redirect()->route('artist-dashboard.upload-song.step1')
                ->with('error', 'Please complete step 1 first.');
        }

        if (empty($songData['step2_completed'])) {
            return redirect()->route('artist-dashboard.upload-song.step2')
                ->with('error', 'Please complete step 2 first.');
        }

        $user = Auth::user();
        $artistProfile = $user->artistProfile;

        // Get language and genre names for display
        $language = Language::find($songData['language_id']);
        $genre = Genre::find($songData['genre_id']);

        return view('frontend.artist.upload-song-step3', [
            'songData' => $songData,
            'artistProfile' => $artistProfile,
            'language' => $language,
            'genre' => $genre,
        ]);
    }

    /**
     * Submit song via API - Save to database (Step 4)
     */
    public function submitSong(Request $request)
    {
        $validated = $request->validate([
            'confirmation' => 'required|accepted',
        ]);

        $songData = session('upload_song_data', []);

        if (empty($songData['step1_completed']) || empty($songData['step2_completed'])) {
            return redirect()->route('artist-dashboard.upload-song.step1')
                ->with('error', 'Please complete all steps first.');
        }

        $user = Auth::user();

        // Get the user's API token (create one if it doesn't exist)
        $token = $user->currentAccessToken()?->plainTextToken ?? $user->createToken('web-upload')->plainTextToken;

        // If user has session-based auth but no token, we need to use internal call
        // Instead of HTTP call, we'll use the controller directly
        try {
            // Prepare the data for API
            $apiRequest = new Request();

            // Set up files for the API request
            $audioFile = null;
            $coverFile = null;

            if (!empty($songData['audio_path']) && Storage::disk('public')->exists($songData['audio_path'])) {
                $audioFile = new \Illuminate\Http\UploadedFile(
                    Storage::disk('public')->path($songData['audio_path']),
                    $songData['audio_original_name'],
                    $songData['audio_mime_type'],
                    null,
                    true // Test mode - allows non-uploaded files
                );
            }

            if (!empty($songData['cover_path']) && Storage::disk('public')->exists($songData['cover_path'])) {
                $coverFile = new \Illuminate\Http\UploadedFile(
                    Storage::disk('public')->path($songData['cover_path']),
                    $songData['cover_original_name'],
                    $songData['cover_mime_type'],
                    null,
                    true
                );
            }

            // Format release_time if provided
            $releaseTime = null;
            if (!empty($songData['release_time'])) {
                $releaseTime = $songData['release_time'];
                // Add seconds if not present
                if (strlen($releaseTime) === 5) {
                    $releaseTime .= ':00';
                }
            }

            // Prepare request data
            $requestData = [
                'title' => $songData['title'],
                'language_id' => $songData['language_id'],
                'genre_id' => $songData['genre_id'],
                'is_explicit' => $songData['is_explicit'],
                'lyrics' => $songData['lyrics'] ?? null,
                'copyright_info' => $songData['copyright_info'] ?? null,
                'release_date' => $songData['release_date'],
                'release_time' => $releaseTime,
                'is_public' => true,
            ];

            // Set the user for the request
            $apiRequest->setUserResolver(function () use ($user) {
                return $user;
            });

            $apiRequest->merge($requestData);

            // Add files to request
            if ($audioFile) {
                $apiRequest->files->set('song_file', $audioFile);
            }
            if ($coverFile) {
                $apiRequest->files->set('thumbnail', $coverFile);
            }

            // Call the API controller directly
            $apiController = new \App\Http\Controllers\Api\ArtistDashboardController();
            $response = $apiController->storeSong($apiRequest);

            $responseData = json_decode($response->getContent(), true);

            if ($response->getStatusCode() === 201 && ($responseData['success'] ?? false)) {
                // Success - clean up temp files
                if (!empty($songData['audio_path'])) {
                    Storage::disk('public')->delete($songData['audio_path']);
                }
                if (!empty($songData['cover_path'])) {
                    Storage::disk('public')->delete($songData['cover_path']);
                }

                // Clear session data
                session()->forget('upload_song_data');

                $song = Song::find($responseData['data']['id']);

                return redirect()->route('artist-dashboard.upload-song.step4', ['song' => $song->id])
                    ->with('success', $responseData['message'] ?? 'Song uploaded successfully!');
            } else {
                // API returned an error
                $errorMessage = $responseData['message'] ?? 'Failed to upload song. Please try again.';

                if (isset($responseData['errors'])) {
                    $errorMessage .= ' ' . collect($responseData['errors'])->flatten()->implode(' ');
                }

                return redirect()->back()
                    ->with('error', $errorMessage);
            }

        } catch (\Exception $e) {
            Log::error('Song upload error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $user->id,
            ]);

            return redirect()->back()
                ->with('error', 'An error occurred while uploading the song: ' . $e->getMessage());
        }
    }

    /**
     * Step 4: Processing/Success
     */
    public function step4(Song $song)
    {
        $user = Auth::user();

        // Ensure the song belongs to the current user
        if ($song->user_id !== $user->id) {
            return redirect()->route('artist-dashboard.songs')
                ->with('error', 'Unauthorized access.');
        }

        return view('frontend.artist.upload-song-step4', [
            'song' => $song->load(['artist', 'language', 'genre']),
            'artistProfile' => $user->artistProfile,
        ]);
    }

    /**
     * Cancel upload and clean up session/temp files
     */
    public function cancelUpload()
    {
        $songData = session('upload_song_data', []);

        // Delete temporary files
        if (!empty($songData['audio_path'])) {
            Storage::disk('public')->delete($songData['audio_path']);
        }

        if (!empty($songData['cover_path'])) {
            Storage::disk('public')->delete($songData['cover_path']);
        }

        // Clear session
        session()->forget('upload_song_data');

        return redirect()->route('artist-dashboard.songs')
            ->with('info', 'Upload cancelled.');
    }
}
