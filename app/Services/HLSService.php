<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class HLSService
{
    /**
     * Convert audio file to HLS format
     */
    public function convertToHLS(string $audioPath, string $outputDir = null): ?string
    {
        $fullPath = storage_path('app/public/' . $audioPath);
        
        if (!file_exists($fullPath)) {
            return null;
        }

        // Generate output directory based on song ID or use provided
        if (!$outputDir) {
            $pathInfo = pathinfo($audioPath);
            $outputDir = 'hls/' . md5($audioPath);
        }

        $hlsDir = storage_path('app/public/' . $outputDir);
        $playlistPath = $hlsDir . '/playlist.m3u8';

        // Check if HLS already exists
        if (file_exists($playlistPath)) {
            return $outputDir . '/playlist.m3u8';
        }

        // Create HLS directory
        if (!is_dir($hlsDir)) {
            mkdir($hlsDir, 0755, true);
        }

        // FFmpeg command to convert to HLS
        // -hls_time: segment duration (10 seconds)
        // -hls_list_size: number of segments in playlist (0 = all)
        // -hls_segment_filename: segment file naming pattern
        // -hls_flags: delete segments when done (optional)
        $command = sprintf(
            'ffmpeg -i "%s" -c:a aac -b:a 128k -hls_time 10 -hls_list_size 0 -hls_segment_filename "%s/segment_%%03d.ts" "%s" -y 2>&1',
            escapeshellarg($fullPath),
            escapeshellarg($hlsDir),
            escapeshellarg($playlistPath)
        );

        exec($command, $output, $returnCode);

        if ($returnCode !== 0 || !file_exists($playlistPath)) {
            Log::error('HLS conversion failed', [
                'command' => $command,
                'output' => $output,
                'return_code' => $returnCode,
            ]);
            return null;
        }

        return $outputDir . '/playlist.m3u8';
    }

    /**
     * Get HLS playlist path for a song
     */
    public function getHLSPath(string $audioPath): ?string
    {
        $pathInfo = pathinfo($audioPath);
        $outputDir = 'hls/' . md5($audioPath);
        $playlistPath = storage_path('app/public/' . $outputDir . '/playlist.m3u8');

        if (file_exists($playlistPath)) {
            return $outputDir . '/playlist.m3u8';
        }

        // Convert on-the-fly if not exists
        return $this->convertToHLS($audioPath, $outputDir);
    }

    /**
     * Serve HLS playlist
     */
    public function servePlaylist(string $playlistPath): \Illuminate\Http\Response
    {
        $fullPath = storage_path('app/public/' . $playlistPath);
        
        if (!file_exists($fullPath)) {
            abort(404, 'Playlist not found');
        }

        $content = file_get_contents($fullPath);
        
        // Update segment URLs to use secure streaming
        $baseUrl = url('/stream-segment');
        $content = preg_replace_callback(
            '/^(segment_\d+\.ts)$/m',
            function($matches) use ($baseUrl, $playlistPath) {
                $segmentPath = dirname($playlistPath) . '/' . $matches[1];
                return $baseUrl . '?path=' . urlencode($segmentPath);
            },
            $content
        );

        return response($content, 200, [
            'Content-Type' => 'application/vnd.apple.mpegurl',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'GET, OPTIONS',
        ]);
    }

    /**
     * Serve HLS segment
     */
    public function serveSegment(string $segmentPath): \Illuminate\Http\Response
    {
        $fullPath = storage_path('app/public/' . $segmentPath);
        
        if (!file_exists($fullPath)) {
            abort(404, 'Segment not found');
        }

        return response()->file($fullPath, [
            'Content-Type' => 'video/mp2t',
            'Cache-Control' => 'public, max-age=3600',
            'Access-Control-Allow-Origin' => '*',
        ]);
    }
}

