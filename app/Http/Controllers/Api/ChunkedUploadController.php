<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ChunkedUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ChunkedUploadController extends Controller
{
    protected $chunkedUploadService;

    public function __construct(ChunkedUploadService $chunkedUploadService)
    {
        $this->chunkedUploadService = $chunkedUploadService;
    }

    /**
     * Initialize a chunked upload session
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function initialize(Request $request)
    {
        try {
            $validated = $request->validate([
                'file_name' => 'required|string|max:255',
                'file_size' => 'required|integer|min:1',
                'chunk_size' => 'nullable|integer|min:1024', // Minimum 1KB
                'file_type' => 'nullable|string|max:100', // e.g., 'video/mp4', 'audio/mpeg'
            ]);

            // Generate unique upload ID
            $uploadId = Str::uuid()->toString();

            // Calculate chunk size (default 5MB, max 10MB)
            $chunkSize = $validated['chunk_size'] ?? (5 * 1024 * 1024); // 5MB default
            $chunkSize = min($chunkSize, 10 * 1024 * 1024); // Max 10MB per chunk
            
            $fileSize = $validated['file_size'];
            $totalChunks = ceil($fileSize / $chunkSize);

            // Validate file size limits
            $maxFileSize = $this->getMaxFileSize($validated['file_type'] ?? '');
            if ($fileSize > $maxFileSize) {
                return response()->json([
                    'success' => false,
                    'message' => "File size exceeds maximum allowed size of " . $this->formatBytes($maxFileSize),
                ], 422);
            }

            return response()->json([
                'success' => true,
                'upload_id' => $uploadId,
                'chunk_size' => $chunkSize,
                'total_chunks' => $totalChunks,
                'file_name' => $validated['file_name'],
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Chunked upload initialization failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to initialize upload session.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Upload a chunk
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function uploadChunk(Request $request)
    {
        try {
            $validated = $request->validate([
                'upload_id' => 'required|string|uuid',
                'chunk_number' => 'required|integer|min:0',
                'total_chunks' => 'required|integer|min:1',
                'chunk' => 'required|file',
                'file_name' => 'required|string|max:255',
            ]);

            $chunk = $request->file('chunk');
            
            if (!$chunk || !$chunk->isValid()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid chunk file.',
                ], 422);
            }

            $result = $this->chunkedUploadService->storeChunk(
                $chunk,
                $validated['upload_id'],
                $validated['chunk_number'],
                $validated['total_chunks'],
                $validated['file_name']
            );

            if (!$result['success']) {
                return response()->json($result, 500);
            }

            return response()->json($result);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Chunk upload failed: ' . $e->getMessage(), [
                'upload_id' => $request->input('upload_id'),
                'chunk_number' => $request->input('chunk_number'),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload chunk.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get upload progress
     * 
     * @param Request $request
     * @param string $uploadId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getProgress(Request $request, string $uploadId)
    {
        try {
            $progress = $this->chunkedUploadService->getUploadProgress($uploadId);
            
            if (!$progress['success']) {
                return response()->json($progress, 404);
            }

            return response()->json($progress);
        } catch (\Exception $e) {
            Log::error('Get upload progress failed: ' . $e->getMessage(), [
                'upload_id' => $uploadId,
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to get upload progress.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Complete the upload by combining chunks
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function complete(Request $request)
    {
        try {
            $validated = $request->validate([
                'upload_id' => 'required|string|uuid',
                'directory' => 'required|string|max:255', // e.g., 'podcasts/videos', 'songs'
            ]);

            $result = $this->chunkedUploadService->combineChunks(
                $validated['upload_id'],
                $validated['directory']
            );

            if (!$result['success']) {
                return response()->json($result, 400);
            }

            return response()->json([
                'success' => true,
                'message' => 'File uploaded successfully.',
                'data' => [
                    'file_path' => $result['file_path'],
                    'file_name' => $result['file_name'],
                ],
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Complete chunked upload failed: ' . $e->getMessage(), [
                'upload_id' => $request->input('upload_id'),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to complete upload.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Cancel an upload session
     * 
     * @param Request $request
     * @param string $uploadId
     * @return \Illuminate\Http\JsonResponse
     */
    public function cancel(Request $request, string $uploadId)
    {
        try {
            $this->chunkedUploadService->cleanupChunks($uploadId);
            
            return response()->json([
                'success' => true,
                'message' => 'Upload session cancelled.',
            ]);
        } catch (\Exception $e) {
            Log::error('Cancel upload failed: ' . $e->getMessage(), [
                'upload_id' => $uploadId,
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to cancel upload.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get maximum file size based on file type
     * 
     * @param string $fileType
     * @return int Maximum file size in bytes
     */
    protected function getMaxFileSize(string $fileType): int
    {
        // Default max file sizes (in bytes)
        $maxSizes = [
            'video' => 500 * 1024 * 1024, // 500MB for videos
            'audio' => 100 * 1024 * 1024, // 100MB for audio
            'image' => 10 * 1024 * 1024,  // 10MB for images
        ];

        // Check file type
        if (strpos($fileType, 'video/') === 0) {
            return $maxSizes['video'];
        } elseif (strpos($fileType, 'audio/') === 0) {
            return $maxSizes['audio'];
        } elseif (strpos($fileType, 'image/') === 0) {
            return $maxSizes['image'];
        }

        // Default to video size for unknown types
        return $maxSizes['video'];
    }

    /**
     * Format bytes to human readable format
     * 
     * @param int $bytes
     * @return string
     */
    protected function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);
        
        return round($bytes, 2) . ' ' . $units[$pow];
    }
}
