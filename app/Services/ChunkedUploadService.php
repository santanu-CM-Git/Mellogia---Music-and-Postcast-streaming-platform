<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ChunkedUploadService
{
    protected $chunkDirectory = 'chunks';
    protected $disk = 'public';

    /**
     * Store a chunk of a file
     *
     * @param UploadedFile $chunk
     * @param string $uploadId Unique identifier for this upload
     * @param int $chunkNumber Current chunk number (0-indexed)
     * @param int $totalChunks Total number of chunks
     * @param string $originalFileName Original file name
     * @return array
     */
    public function storeChunk(UploadedFile $chunk, string $uploadId, int $chunkNumber, int $totalChunks, string $originalFileName): array
    {
        try {
            $chunkPath = $this->getChunkPath($uploadId, $chunkNumber);
            
            // Store the chunk
            Storage::disk($this->disk)->put($chunkPath, file_get_contents($chunk->getRealPath()));
            
            // Store metadata
            $this->storeChunkMetadata($uploadId, $chunkNumber, $totalChunks, $originalFileName);
            
            return [
                'success' => true,
                'chunk_number' => $chunkNumber,
                'upload_id' => $uploadId,
                'progress' => round((($chunkNumber + 1) / $totalChunks) * 100, 2),
            ];
        } catch (\Exception $e) {
            Log::error('Chunk upload failed: ' . $e->getMessage(), [
                'upload_id' => $uploadId,
                'chunk_number' => $chunkNumber,
            ]);
            
            return [
                'success' => false,
                'message' => 'Failed to store chunk: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Combine all chunks into final file
     *
     * @param string $uploadId
     * @param string $finalDirectory Directory to store final file (e.g., 'podcasts/videos')
     * @return array
     */
    public function combineChunks(string $uploadId, string $finalDirectory): array
    {
        try {
            $metadata = $this->getChunkMetadata($uploadId);
            
            if (!$metadata) {
                return [
                    'success' => false,
                    'message' => 'Upload session not found or expired.',
                ];
            }

            $totalChunks = $metadata['total_chunks'];
            $originalFileName = $metadata['original_file_name'];
            
            // Verify all chunks exist
            for ($i = 0; $i < $totalChunks; $i++) {
                $chunkPath = $this->getChunkPath($uploadId, $i);
                if (!Storage::disk($this->disk)->exists($chunkPath)) {
                    return [
                        'success' => false,
                        'message' => "Chunk {$i} is missing. Please re-upload.",
                    ];
                }
            }

            // Generate final file path
            $extension = pathinfo($originalFileName, PATHINFO_EXTENSION);
            $finalFileName = Str::uuid() . '.' . $extension;
            $finalPath = $finalDirectory . '/' . $finalFileName;

            // Combine chunks
            $finalFile = Storage::disk($this->disk)->path($finalPath);
            $handle = fopen($finalFile, 'wb');

            if (!$handle) {
                return [
                    'success' => false,
                    'message' => 'Failed to create final file.',
                ];
            }

            for ($i = 0; $i < $totalChunks; $i++) {
                $chunkPath = $this->getChunkPath($uploadId, $i);
                $chunkContent = Storage::disk($this->disk)->get($chunkPath);
                fwrite($handle, $chunkContent);
                
                // Delete chunk after writing
                Storage::disk($this->disk)->delete($chunkPath);
            }

            fclose($handle);

            // Clean up metadata
            $this->deleteChunkMetadata($uploadId);

            return [
                'success' => true,
                'file_path' => $finalPath,
                'file_name' => $finalFileName,
            ];
        } catch (\Exception $e) {
            Log::error('Chunk combination failed: ' . $e->getMessage(), [
                'upload_id' => $uploadId,
            ]);
            
            // Clean up on failure
            $this->cleanupChunks($uploadId);
            
            return [
                'success' => false,
                'message' => 'Failed to combine chunks: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Get upload progress
     *
     * @param string $uploadId
     * @return array
     */
    public function getUploadProgress(string $uploadId): array
    {
        $metadata = $this->getChunkMetadata($uploadId);
        
        if (!$metadata) {
            return [
                'success' => false,
                'message' => 'Upload session not found.',
            ];
        }

        $totalChunks = $metadata['total_chunks'];
        $uploadedChunks = 0;

        for ($i = 0; $i < $totalChunks; $i++) {
            $chunkPath = $this->getChunkPath($uploadId, $i);
            if (Storage::disk($this->disk)->exists($chunkPath)) {
                $uploadedChunks++;
            }
        }

        return [
            'success' => true,
            'upload_id' => $uploadId,
            'uploaded_chunks' => $uploadedChunks,
            'total_chunks' => $totalChunks,
            'progress' => round(($uploadedChunks / $totalChunks) * 100, 2),
            'is_complete' => $uploadedChunks === $totalChunks,
        ];
    }

    /**
     * Clean up chunks for an upload session
     *
     * @param string $uploadId
     * @return void
     */
    public function cleanupChunks(string $uploadId): void
    {
        $metadata = $this->getChunkMetadata($uploadId);
        
        if ($metadata) {
            $totalChunks = $metadata['total_chunks'];
            
            for ($i = 0; $i < $totalChunks; $i++) {
                $chunkPath = $this->getChunkPath($uploadId, $i);
                if (Storage::disk($this->disk)->exists($chunkPath)) {
                    Storage::disk($this->disk)->delete($chunkPath);
                }
            }
            
            $this->deleteChunkMetadata($uploadId);
        }
    }

    /**
     * Get chunk file path
     *
     * @param string $uploadId
     * @param int $chunkNumber
     * @return string
     */
    protected function getChunkPath(string $uploadId, int $chunkNumber): string
    {
        return $this->chunkDirectory . '/' . $uploadId . '_' . $chunkNumber;
    }

    /**
     * Store chunk metadata
     *
     * @param string $uploadId
     * @param int $chunkNumber
     * @param int $totalChunks
     * @param string $originalFileName
     * @return void
     */
    protected function storeChunkMetadata(string $uploadId, int $chunkNumber, int $totalChunks, string $originalFileName): void
    {
        $metadataPath = $this->chunkDirectory . '/metadata/' . $uploadId . '.json';
        
        $metadata = [
            'upload_id' => $uploadId,
            'total_chunks' => $totalChunks,
            'original_file_name' => $originalFileName,
            'last_chunk' => $chunkNumber,
            'updated_at' => now()->toIso8601String(),
        ];

        // If metadata exists, update it; otherwise create new
        if (Storage::disk($this->disk)->exists($metadataPath)) {
            $existing = json_decode(Storage::disk($this->disk)->get($metadataPath), true);
            $metadata['last_chunk'] = max($existing['last_chunk'] ?? 0, $chunkNumber);
        }

        Storage::disk($this->disk)->put($metadataPath, json_encode($metadata));
    }

    /**
     * Get chunk metadata
     *
     * @param string $uploadId
     * @return array|null
     */
    protected function getChunkMetadata(string $uploadId): ?array
    {
        $metadataPath = $this->chunkDirectory . '/metadata/' . $uploadId . '.json';
        
        if (!Storage::disk($this->disk)->exists($metadataPath)) {
            return null;
        }

        $metadata = json_decode(Storage::disk($this->disk)->get($metadataPath), true);
        
        // Check if metadata is expired (older than 24 hours)
        if (isset($metadata['updated_at'])) {
            $updatedAt = \Carbon\Carbon::parse($metadata['updated_at']);
            if ($updatedAt->addHours(24)->isPast()) {
                $this->cleanupChunks($uploadId);
                return null;
            }
        }

        return $metadata;
    }

    /**
     * Delete chunk metadata
     *
     * @param string $uploadId
     * @return void
     */
    protected function deleteChunkMetadata(string $uploadId): void
    {
        $metadataPath = $this->chunkDirectory . '/metadata/' . $uploadId . '.json';
        
        if (Storage::disk($this->disk)->exists($metadataPath)) {
            Storage::disk($this->disk)->delete($metadataPath);
        }
    }

    /**
     * Clean up old chunks (run via scheduled task)
     *
     * @param int $hoursOld Chunks older than this many hours will be deleted
     * @return int Number of upload sessions cleaned up
     */
    public function cleanupOldChunks(int $hoursOld = 24): int
    {
        $metadataDirectory = $this->chunkDirectory . '/metadata';
        $cleaned = 0;

        if (!Storage::disk($this->disk)->exists($metadataDirectory)) {
            return 0;
        }

        $files = Storage::disk($this->disk)->files($metadataDirectory);
        
        foreach ($files as $file) {
            $metadata = json_decode(Storage::disk($this->disk)->get($file), true);
            
            if (isset($metadata['updated_at'])) {
                $updatedAt = \Carbon\Carbon::parse($metadata['updated_at']);
                
                if ($updatedAt->addHours($hoursOld)->isPast()) {
                    $uploadId = pathinfo($file, PATHINFO_FILENAME);
                    $this->cleanupChunks($uploadId);
                    $cleaned++;
                }
            }
        }

        return $cleaned;
    }
}
