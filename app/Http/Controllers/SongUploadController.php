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
        // Get server limits for debugging
        $postMaxSize = ini_get('post_max_size');
        $uploadMaxSize = ini_get('upload_max_filesize');
        $contentLength = $request->header('Content-Length', 0);

        Log::info('=== SONG UPLOAD STEP 1 STARTED ===', [
            'user_id' => Auth::id(),
            'has_audio_file' => $request->hasFile('audio_file'),
            'has_cover_image' => $request->hasFile('cover_image'),
            'post_max_size' => $postMaxSize,
            'upload_max_filesize' => $uploadMaxSize,
            'content_length' => $contentLength,
            'request_keys' => array_keys($request->all()),
            'files_keys' => array_keys($request->allFiles()),
        ]);

        // Check if request was truncated due to size limits
        if (empty($request->all()) && empty($request->allFiles())) {
            Log::error('SONG UPLOAD - Request is empty! Server upload limit exceeded.', [
                'post_max_size' => $postMaxSize,
                'upload_max_filesize' => $uploadMaxSize,
                'content_length' => $contentLength,
            ]);
            return back()->withErrors([
                'audio_file' => "Upload failed! Your file is too large. Server limits: post_max_size={$postMaxSize}, upload_max_filesize={$uploadMaxSize}. Please upload a smaller file or contact admin to increase limits."
            ])->withInput();
        }

        // Check if audio file is present
        if (!$request->hasFile('audio_file')) {
            Log::error('SONG UPLOAD - No audio file in request', [
                'all_files' => array_keys($request->allFiles()),
                'all_input' => array_keys($request->all()),
            ]);

            // Check if there's an upload error
            $uploadError = $_FILES['audio_file']['error'] ?? UPLOAD_ERR_NO_FILE;
            $errorMessages = [
                UPLOAD_ERR_INI_SIZE => "File exceeds upload_max_filesize ({$uploadMaxSize})",
                UPLOAD_ERR_FORM_SIZE => "File exceeds MAX_FILE_SIZE in form",
                UPLOAD_ERR_PARTIAL => "File was only partially uploaded",
                UPLOAD_ERR_NO_FILE => "No file was uploaded",
                UPLOAD_ERR_NO_TMP_DIR => "Missing temp folder on server",
                UPLOAD_ERR_CANT_WRITE => "Failed to write file to disk",
                UPLOAD_ERR_EXTENSION => "Upload stopped by PHP extension",
            ];

            $errorMsg = $errorMessages[$uploadError] ?? "Unknown upload error (code: {$uploadError})";
            Log::error('SONG UPLOAD - Upload error code: ' . $uploadError . ' - ' . $errorMsg);

            return back()->withErrors(['audio_file' => "Audio file required. Error: {$errorMsg}"])->withInput();
        }

        $audioFile = $request->file('audio_file');
        Log::info('SONG UPLOAD - Audio file details', [
            'name' => $audioFile->getClientOriginalName(),
            'size_mb' => round($audioFile->getSize() / 1024 / 1024, 2),
            'mime' => $audioFile->getMimeType(),
            'is_valid' => $audioFile->isValid(),
            'error' => $audioFile->getErrorMessage(),
        ]);

        if (!$audioFile->isValid()) {
            Log::error('SONG UPLOAD - File upload error: ' . $audioFile->getErrorMessage());
            return back()->withErrors(['audio_file' => 'Upload error: ' . $audioFile->getErrorMessage()])->withInput();
        }

        try {
            // Validate without file size limit (already uploaded successfully)
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'has_collaborator' => 'nullable|boolean',
                'contributors' => 'nullable|array',
                'contributors.*' => 'nullable|string|max:255',
                'song_writers' => 'nullable|array',
                'song_writers.*' => 'nullable|string|max:255',
                'musicians' => 'nullable|array',
                'musicians.*' => 'nullable|string|max:255',
                'audio_file' => 'required|file', // Removed max limit - server already accepted it
                'cover_image' => 'nullable|file',
                'is_explicit' => 'required|boolean',
                'language_id' => 'required|exists:languages,id',
                'genre_id' => 'required|exists:genres,id',
                'lyrics' => 'nullable|string|max:10000',
                'duration' => 'nullable',
            ]);

            Log::info('SONG UPLOAD - Validation passed');

            $allowedAudio = ['mp3', 'wav', 'm4a', 'flac', 'ogg', 'aac'];
            $ext = strtolower($audioFile->getClientOriginalExtension());
            if (!in_array($ext, $allowedAudio)) {
                return back()->withErrors(['audio_file' => 'Audio must be: ' . implode(', ', $allowedAudio)])->withInput();
            }

            $audioDir = 'temp/songs/audio';
            $coverDir = 'temp/songs/covers';

            if (!Storage::disk('public')->exists($audioDir)) {
                Storage::disk('public')->makeDirectory($audioDir);
            }
            if (!Storage::disk('public')->exists($coverDir)) {
                Storage::disk('public')->makeDirectory($coverDir);
            }

            $audioPath = $audioFile->store($audioDir, 'public');
            Log::info('SONG UPLOAD - Audio stored at: ' . $audioPath);

            $coverPath = null;
            if ($request->hasFile('cover_image')) {
                $coverPath = $request->file('cover_image')->store($coverDir, 'public');
            }

            $songData = session('upload_song_data', []);

            if (isset($songData['audio_path']) && $songData['audio_path'] !== $audioPath) {
                Storage::disk('public')->delete($songData['audio_path']);
            }

            // Duration from client-side JS (seconds) → convert to H:i:s
            $durationSeconds = (int) $request->input('duration', 0);
            $audioDuration = gmdate('H:i:s', $durationSeconds);
            Log::info('SONG UPLOAD - Duration: ' . $durationSeconds . 's → ' . $audioDuration);

            // Filter out empty values from collaborator arrays
            $contributors = array_values(array_filter($validated['contributors'] ?? [], fn($v) => !empty(trim($v))));
            $songWriters = array_values(array_filter($validated['song_writers'] ?? [], fn($v) => !empty(trim($v))));
            $musicians = array_values(array_filter($validated['musicians'] ?? [], fn($v) => !empty(trim($v))));

            $songData = array_merge($songData, [
                'title' => $validated['title'],
                'has_collaborator' => $validated['has_collaborator'] ?? false,
                'contributors' => $contributors,
                'song_writers' => $songWriters,
                'musicians' => $musicians,
                'audio_path' => $audioPath,
                'audio_full_path' => Storage::disk('public')->path($audioPath),
                'audio_original_name' => $audioFile->getClientOriginalName(),
                'audio_mime_type' => $audioFile->getMimeType(),
                'cover_path' => $coverPath,
                'cover_full_path' => $coverPath ? Storage::disk('public')->path($coverPath) : null,
                'cover_original_name' => $request->hasFile('cover_image') ? $request->file('cover_image')->getClientOriginalName() : null,
                'cover_mime_type' => $request->hasFile('cover_image') ? $request->file('cover_image')->getMimeType() : null,
                'is_explicit' => $validated['is_explicit'],
                'language_id' => $validated['language_id'],
                'genre_id' => $validated['genre_id'],
                'lyrics' => $validated['lyrics'] ?? null,
                'duration' => $audioDuration,
                'step1_completed' => true,
            ]);

            session(['upload_song_data' => $songData]);
            Log::info('SONG UPLOAD STEP 1 - SUCCESS');

            return redirect()->route('artist-dashboard.upload-song.step2');

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('SONG UPLOAD - Validation failed', ['errors' => $e->errors()]);
            throw $e;
        } catch (\Exception $e) {
            Log::error('SONG UPLOAD STEP 1 - ERROR: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Error: ' . $e->getMessage()])->withInput();
        }
    }

    public function step2()
    {
        $songData = session('upload_song_data', []);
        if (empty($songData['step1_completed'])) {
            return redirect()->route('artist-dashboard.upload-song.step1')->with('error', 'Complete step 1 first.');
        }
        return view('frontend.artist.upload-song-step2', ['songData' => $songData]);
    }

    public function storeStep2(Request $request)
    {
        Log::info('SONG UPLOAD STEP 2 - Started');

        $validated = $request->validate([
            'copyright_info' => 'nullable|string|max:500',
            'release_date' => 'required|date',
            'release_time' => 'nullable|string',
            'copyright_applies_to_all' => 'nullable|boolean',
            'copyright_confirmation' => 'required|accepted',
        ]);

        $songData = session('upload_song_data', []);
        if (empty($songData['step1_completed'])) {
            return redirect()->route('artist-dashboard.upload-song.step1')->with('error', 'Complete step 1 first.');
        }

        $songData = array_merge($songData, [
            'copyright_info' => $validated['copyright_info'],
            'release_date' => $validated['release_date'],
            'release_time' => $validated['release_time'],
            'step2_completed' => true,
        ]);

        session(['upload_song_data' => $songData]);
        Log::info('SONG UPLOAD STEP 2 - SUCCESS');

        return redirect()->route('artist-dashboard.upload-song.step3');
    }

    public function step3()
    {
        $songData = session('upload_song_data', []);
        if (empty($songData['step1_completed'])) {
            return redirect()->route('artist-dashboard.upload-song.step1')->with('error', 'Complete step 1 first.');
        }
        if (empty($songData['step2_completed'])) {
            return redirect()->route('artist-dashboard.upload-song.step2')->with('error', 'Complete step 2 first.');
        }

        $user = Auth::user();
        return view('frontend.artist.upload-song-step3', [
            'songData' => $songData,
            'artistProfile' => $user->artistProfile,
            'language' => Language::find($songData['language_id']),
            'genre' => Genre::find($songData['genre_id']),
        ]);
    }

    public function submitSong(Request $request)
    {
        Log::info('SONG UPLOAD SUBMIT - Started');

        $request->validate(['confirmation' => 'required|accepted']);
        $songData = session('upload_song_data', []);

        if (empty($songData['step1_completed']) || empty($songData['step2_completed'])) {
            return redirect()->route('artist-dashboard.upload-song.step1')->with('error', 'Complete all steps first.');
        }

        $user = Auth::user();

        try {
            if (empty($songData['audio_path']) || !Storage::disk('public')->exists($songData['audio_path'])) {
                Log::error('SONG UPLOAD SUBMIT - Audio file missing');
                return redirect()->route('artist-dashboard.upload-song.step1')->with('error', 'Audio file missing.');
            }

            $audioFullPath = Storage::disk('public')->path($songData['audio_path']);
            if (!file_exists($audioFullPath)) {
                Log::error('SONG UPLOAD SUBMIT - Audio file not found: ' . $audioFullPath);
                return redirect()->route('artist-dashboard.upload-song.step1')->with('error', 'Audio file not found.');
            }

            $mimeType = $songData['audio_mime_type'] ?? 'audio/mpeg';
            if (empty($mimeType) || $mimeType === 'application/octet-stream') {
                $ext = pathinfo($songData['audio_original_name'], PATHINFO_EXTENSION);
                $mimeType = match(strtolower($ext)) {
                    'mp3' => 'audio/mpeg', 'wav' => 'audio/wav', 'm4a' => 'audio/mp4',
                    'flac' => 'audio/flac', 'ogg' => 'audio/ogg', default => 'audio/mpeg',
                };
            }

            $audioFile = new \Illuminate\Http\UploadedFile($audioFullPath, $songData['audio_original_name'], $mimeType, null, true);

            $coverFile = null;
            if (!empty($songData['cover_path']) && Storage::disk('public')->exists($songData['cover_path'])) {
                $coverFullPath = Storage::disk('public')->path($songData['cover_path']);
                if (file_exists($coverFullPath)) {
                    $coverMime = $songData['cover_mime_type'] ?? 'image/jpeg';
                    $coverFile = new \Illuminate\Http\UploadedFile($coverFullPath, $songData['cover_original_name'], $coverMime, null, true);
                }
            }

            $releaseTime = $songData['release_time'] ?? null;
            if ($releaseTime && strlen($releaseTime) === 5) {
                $releaseTime .= ':00';
            }

            $apiRequest = new Request();
            $apiRequest->setUserResolver(fn() => $user);

            $mergeData = [
                'title' => $songData['title'],
                'language_id' => $songData['language_id'],
                'genre_id' => $songData['genre_id'],
                'is_explicit' => $songData['is_explicit'],
                'lyrics' => $songData['lyrics'] ?? null,
                'copyright_info' => $songData['copyright_info'] ?? null,
                'release_date' => $songData['release_date'],
                'release_time' => $releaseTime,
                'duration' => $songData['duration'] ?? '00:00:00',
                'is_public' => true,
            ];

            // Pass collaborator fields if present
            if (!empty($songData['contributors'])) {
                $mergeData['contributors'] = $songData['contributors'];
            }
            if (!empty($songData['song_writers'])) {
                $mergeData['song_writers'] = $songData['song_writers'];
            }
            if (!empty($songData['musicians'])) {
                $mergeData['musicians'] = $songData['musicians'];
            }

            $apiRequest->merge($mergeData);

            $apiRequest->files->set('song_file', $audioFile);
            if ($coverFile) {
                $apiRequest->files->set('thumbnail', $coverFile);
            }

            Log::info('SONG UPLOAD SUBMIT - Calling API');
            $apiController = new \App\Http\Controllers\Api\ArtistDashboardController();
            $response = $apiController->storeSong($apiRequest);
            $responseData = json_decode($response->getContent(), true);

            Log::info('SONG UPLOAD SUBMIT - API Response', [
                'status' => $response->getStatusCode(),
                'success' => $responseData['success'] ?? false,
            ]);

            if ($response->getStatusCode() === 201 && ($responseData['success'] ?? false)) {
                Storage::disk('public')->delete($songData['audio_path']);
                if (!empty($songData['cover_path'])) {
                    Storage::disk('public')->delete($songData['cover_path']);
                }
                session()->forget('upload_song_data');

                $song = Song::find($responseData['data']['id']);
                Log::info('SONG UPLOAD SUBMIT - SUCCESS', ['song_id' => $song->id]);

                return redirect()->route('artist-dashboard.upload-song.step4', ['song' => $song->id])
                    ->with('success', $responseData['message'] ?? 'Song uploaded!');
            }

            $error = $responseData['message'] ?? 'Upload failed.';
            if (isset($responseData['errors'])) {
                $error .= ' ' . collect($responseData['errors'])->flatten()->implode(' ');
            }
            Log::error('SONG UPLOAD SUBMIT - API Error: ' . $error);
            return back()->with('error', $error);

        } catch (\Exception $e) {
            Log::error('SONG UPLOAD SUBMIT - Exception: ' . $e->getMessage());
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function step4(Song $song)
    {
        $user = Auth::user();
        if ($song->user_id !== $user->id) {
            return redirect()->route('artist-dashboard.songs')->with('error', 'Unauthorized.');
        }
        return view('frontend.artist.upload-song-step4', [
            'song' => $song->load(['artist', 'language', 'genre']),
            'artistProfile' => $user->artistProfile,
        ]);
    }

    public function cancelUpload()
    {
        $songData = session('upload_song_data', []);
        if (!empty($songData['audio_path'])) {
            Storage::disk('public')->delete($songData['audio_path']);
        }
        if (!empty($songData['cover_path'])) {
            Storage::disk('public')->delete($songData['cover_path']);
        }
        session()->forget('upload_song_data');
        return redirect()->route('artist-dashboard.songs')->with('info', 'Upload cancelled.');
    }
}
