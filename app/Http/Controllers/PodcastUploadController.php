<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Podcast;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PodcastUploadController extends Controller
{
    /**
     * Step 1: Podcast Information
     */
    public function step1()
    {
        $user = Auth::user();
        $artist = $user->artistProfile;

        if (!$artist) {
            return redirect()->route('artist.account-application')
                ->with('error', 'You need to create an artist profile first.');
        }

        // Get categories for dropdown
        $categories = Category::where('is_active', true)->get();

        // Get previously saved data from session
        $podcastData = session('upload_podcast_data', []);

        return view('frontend.artist.upload-podcast-step1', [
            'artistProfile' => $artist,
            'categories' => $categories,
            'podcastData' => $podcastData,
        ]);
    }

    /**
     * Store Step 1 data in session and move to Step 2
     */
    public function storeStep1(Request $request)
    {
        // Check if PHP's upload limits caused an empty request (large video files)
        $postMaxSize = ini_get('post_max_size');
        $uploadMaxSize = ini_get('upload_max_filesize');

        if (empty($request->all()) && empty($request->allFiles())) {
            return back()->withErrors([
                'audio_file' => "Upload failed! Your file is too large. Server limits: post_max_size={$postMaxSize}, upload_max_filesize={$uploadMaxSize}. Please upload a smaller file or contact admin to increase limits."
            ])->withInput();
        }

        // Check for PHP upload errors
        if ($request->hasFile('audio_file') && $request->file('audio_file')->getError() !== UPLOAD_ERR_OK) {
            $errorMessages = [
                UPLOAD_ERR_INI_SIZE => "File exceeds upload_max_filesize ({$uploadMaxSize})",
                UPLOAD_ERR_FORM_SIZE => "File exceeds MAX_FILE_SIZE in form",
                UPLOAD_ERR_PARTIAL => "File was only partially uploaded",
                UPLOAD_ERR_NO_FILE => "No file was uploaded",
                UPLOAD_ERR_NO_TMP_DIR => "Missing temporary folder",
                UPLOAD_ERR_CANT_WRITE => "Failed to write file to disk",
            ];
            $uploadError = $request->file('audio_file')->getError();
            $errorMsg = $errorMessages[$uploadError] ?? "Unknown upload error (code: {$uploadError})";
            return back()->withErrors(['audio_file' => $errorMsg])->withInput();
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'category_id' => 'required|exists:categories,id',
            'audio_file' => 'required_without:existing_audio|file|max:512000', // 500MB max — video files can be large
        ]);

        $podcastData = session('upload_podcast_data', []);

        // Handle file upload to temporary location
        if ($request->hasFile('audio_file')) {
            $file = $request->file('audio_file');
            $allowedExtensions = ['mp4', 'm4v', 'mov', 'webm', 'mp3', 'wav', 'm4a', 'flac'];
            $ext = strtolower($file->getClientOriginalExtension());
            if (!in_array($ext, $allowedExtensions)) {
                return back()->withErrors(['audio_file' => 'File must be one of: ' . implode(', ', $allowedExtensions)])->withInput();
            }

            // Delete old file if exists
            if (isset($podcastData['audio_path'])) {
                Storage::disk('public')->delete($podcastData['audio_path']);
            }

            $audioPath = $file->store('temp/podcasts/audio', 'public');
            $podcastData['audio_path'] = $audioPath;
            $podcastData['audio_full_path'] = Storage::disk('public')->path($audioPath);
            $podcastData['audio_original_name'] = $request->file('audio_file')->getClientOriginalName();
            $podcastData['audio_mime_type'] = $request->file('audio_file')->getMimeType();
        }

        // Store step 1 data in session
        $podcastData = array_merge($podcastData, [
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'category_id' => $validated['category_id'],
            'step1_completed' => true,
        ]);

        session(['upload_podcast_data' => $podcastData]);

        return redirect()->route('artist-dashboard.upload-podcast.step2');
    }

    /**
     * Step 2: Copyright Information
     */
    public function step2()
    {
        $podcastData = session('upload_podcast_data', []);

        if (empty($podcastData['step1_completed'])) {
            return redirect()->route('artist-dashboard.upload-podcast.step1')
                ->with('error', 'Please complete step 1 first.');
        }

        return view('frontend.artist.upload-podcast-step2', [
            'podcastData' => $podcastData,
        ]);
    }

    /**
     * Store Step 2 data in session and move to Step 3
     */
    public function storeStep2(Request $request)
    {
        $validated = $request->validate([
            'price' => 'nullable|numeric|min:0',
            'label' => 'nullable|string|max:255',
            'release_date' => 'nullable|date',
            'release_time' => 'nullable',
            'is_public' => 'nullable|boolean',
            'copyright_confirmation' => 'required|accepted',
            'terms_agreement' => 'required|accepted',
        ]);

        $podcastData = session('upload_podcast_data', []);

        if (empty($podcastData['step1_completed'])) {
            return redirect()->route('artist-dashboard.upload-podcast.step1')
                ->with('error', 'Please complete step 1 first.');
        }

        // Store step 2 data in session
        $podcastData = array_merge($podcastData, [
            'price' => $validated['price'] ?? 0,
            'label' => $validated['label'] ?? null,
            'release_date' => $validated['release_date'] ?? null,
            'release_time' => $validated['release_time'] ?? null,
            'is_public' => $request->has('is_public') ? true : false,
            'copyright_confirmation' => true,
            'terms_agreement' => true,
            'step2_completed' => true,
        ]);

        session(['upload_podcast_data' => $podcastData]);

        return redirect()->route('artist-dashboard.upload-podcast.step3');
    }

    /**
     * Step 3: Podcast Cover Art
     */
    public function step3()
    {
        $podcastData = session('upload_podcast_data', []);

        if (empty($podcastData['step1_completed'])) {
            return redirect()->route('artist-dashboard.upload-podcast.step1')
                ->with('error', 'Please complete step 1 first.');
        }

        if (empty($podcastData['step2_completed'])) {
            return redirect()->route('artist-dashboard.upload-podcast.step2')
                ->with('error', 'Please complete step 2 first.');
        }

        return view('frontend.artist.upload-podcast-step3', [
            'podcastData' => $podcastData,
        ]);
    }

    /**
     * Store Step 3 data in session and move to Step 4
     */
    public function storeStep3(Request $request)
    {
        $validated = $request->validate([
            'cover_image' => 'required_without:existing_cover|image|mimes:jpg,jpeg,png,webp|max:10240', // 10MB max
        ]);

        $podcastData = session('upload_podcast_data', []);

        if (empty($podcastData['step1_completed']) || empty($podcastData['step2_completed'])) {
            return redirect()->route('artist-dashboard.upload-podcast.step1')
                ->with('error', 'Please complete all previous steps first.');
        }

        // Handle cover image upload to temporary location
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('temp/podcasts/covers', 'public');

            // If there's an old cover image, delete it
            if (isset($podcastData['cover_path']) && $podcastData['cover_path'] !== $coverPath) {
                Storage::disk('public')->delete($podcastData['cover_path']);
            }

            // Store step 3 data in session
            $podcastData = array_merge($podcastData, [
                'cover_path' => $coverPath,
                'cover_full_path' => Storage::disk('public')->path($coverPath),
                'cover_original_name' => $request->file('cover_image')->getClientOriginalName(),
                'cover_mime_type' => $request->file('cover_image')->getMimeType(),
            ]);
        } elseif ($request->has('existing_cover') && empty($podcastData['cover_path'])) {
            // No new file and no existing cover - this is an error
            return redirect()->back()->with('error', 'Please upload a cover image.');
        }

        // Mark step 3 as completed
        $podcastData['step3_completed'] = true;

        session(['upload_podcast_data' => $podcastData]);

        return redirect()->route('artist-dashboard.upload-podcast.step4');
    }

    /**
     * Step 4: Review
     */
    public function step4()
    {
        $podcastData = session('upload_podcast_data', []);

        if (empty($podcastData['step1_completed'])) {
            return redirect()->route('artist-dashboard.upload-podcast.step1')
                ->with('error', 'Please complete step 1 first.');
        }

        if (empty($podcastData['step2_completed'])) {
            return redirect()->route('artist-dashboard.upload-podcast.step2')
                ->with('error', 'Please complete step 2 first.');
        }

        if (empty($podcastData['step3_completed'])) {
            return redirect()->route('artist-dashboard.upload-podcast.step3')
                ->with('error', 'Please complete step 3 first.');
        }

        $user = Auth::user();
        $artist = $user->artistProfile;

        // Get category name
        $category = Category::find($podcastData['category_id']);

        return view('frontend.artist.upload-podcast-step4', [
            'podcastData' => $podcastData,
            'artistProfile' => $artist,
            'category' => $category,
        ]);
    }

    /**
     * Submit podcast via API - Save to database (Final Step)
     */
    public function submitPodcast(Request $request)
    {
        $validated = $request->validate([
            'final_confirmation' => 'required|accepted',
        ]);

        $podcastData = session('upload_podcast_data', []);

        if (empty($podcastData['step1_completed']) || empty($podcastData['step2_completed']) || empty($podcastData['step3_completed'])) {
            return redirect()->route('artist-dashboard.upload-podcast.step1')
                ->with('error', 'Please complete all steps first.');
        }

        $user = Auth::user();

        try {
            // Prepare the data for API
            $apiRequest = new Request();

            // Set up files for the API request
            $audioFile = null;
            $coverFile = null;

            if (!empty($podcastData['audio_path']) && Storage::disk('public')->exists($podcastData['audio_path'])) {
                $audioFile = new \Illuminate\Http\UploadedFile(
                    Storage::disk('public')->path($podcastData['audio_path']),
                    $podcastData['audio_original_name'],
                    $podcastData['audio_mime_type'],
                    null,
                    true
                );
            }

            if (!empty($podcastData['cover_path']) && Storage::disk('public')->exists($podcastData['cover_path'])) {
                $coverFile = new \Illuminate\Http\UploadedFile(
                    Storage::disk('public')->path($podcastData['cover_path']),
                    $podcastData['cover_original_name'],
                    $podcastData['cover_mime_type'],
                    null,
                    true
                );
            }

            // Prepare request data
            $requestData = [
                'title' => $podcastData['title'],
                'description' => $podcastData['description'] ?? null,
                'category_id' => $podcastData['category_id'],
                'price' => $podcastData['price'] ?? 0,
                'label' => $podcastData['label'] ?? null,
                'release_date' => $podcastData['release_date'] ?? null,
                'release_time' => $podcastData['release_time'] ?? null,
                'is_public' => $podcastData['is_public'],
            ];

            // Set the user for the request
            $apiRequest->setUserResolver(function () use ($user) {
                return $user;
            });

            $apiRequest->merge($requestData);

            // Add files to request
            if ($audioFile) {
                $apiRequest->files->set('video_file', $audioFile);
            }
            if ($coverFile) {
                $apiRequest->files->set('image', $coverFile);
            }

            // Call the API controller directly
            $apiController = new \App\Http\Controllers\Api\PodcastController();
            $response = $apiController->store($apiRequest);

            $responseData = json_decode($response->getContent(), true);

            if ($response->getStatusCode() === 201 && ($responseData['success'] ?? false)) {
                // Success - clean up temp files
                if (!empty($podcastData['audio_path'])) {
                    Storage::disk('public')->delete($podcastData['audio_path']);
                }
                if (!empty($podcastData['cover_path'])) {
                    Storage::disk('public')->delete($podcastData['cover_path']);
                }

                // Clear session data
                session()->forget('upload_podcast_data');

                $podcast = Podcast::find($responseData['data']['id']);

                return redirect()->route('artist-dashboard.upload-podcast.step5', ['podcast' => $podcast->id])
                    ->with('success', $responseData['message'] ?? 'Podcast uploaded successfully!');
            } else {
                // API returned an error
                $errorMessage = $responseData['message'] ?? 'Failed to upload podcast. Please try again.';

                if (isset($responseData['errors'])) {
                    $errorMessage .= ' ' . collect($responseData['errors'])->flatten()->implode(' ');
                }

                return redirect()->back()
                    ->with('error', $errorMessage);
            }

        } catch (\Exception $e) {
            Log::error('Podcast upload error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'user_id' => $user->id,
            ]);

            return redirect()->back()
                ->with('error', 'An error occurred while uploading the podcast: ' . $e->getMessage());
        }
    }

    /**
     * Step 5: Processing/Success
     */
    public function step5(Podcast $podcast)
    {
        $user = Auth::user();
        $artist = $user->artistProfile;

        // Ensure the podcast belongs to the current user's artist profile
        if ($podcast->artist_id !== $artist->id) {
            return redirect()->route('artist-dashboard.podcasts')
                ->with('error', 'Unauthorized access.');
        }

        return view('frontend.artist.upload-podcast-step5', [
            'podcast' => $podcast->load(['artist', 'category']),
            'artistProfile' => $artist,
        ]);
    }

    /**
     * Cancel upload and clean up session/temp files
     */
    public function cancelUpload()
    {
        $podcastData = session('upload_podcast_data', []);

        // Delete temporary files
        if (!empty($podcastData['audio_path'])) {
            Storage::disk('public')->delete($podcastData['audio_path']);
        }
        if (!empty($podcastData['cover_path'])) {
            Storage::disk('public')->delete($podcastData['cover_path']);
        }

        // Clear session
        session()->forget('upload_podcast_data');

        return redirect()->route('artist-dashboard.podcasts')
            ->with('info', 'Upload cancelled.');
    }
}
