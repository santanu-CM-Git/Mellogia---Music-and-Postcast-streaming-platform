<?php

namespace App\Http\Controllers;

use App\Models\Song;
use App\Services\HLSService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class SecureStreamController extends Controller
{
    /**
     * Generate a secure streaming token for a song
     */
    public function generateToken(Song $song, Request $request)
    {
        $user = auth()->user();

        // Check access permissions
        if (!$this->canAccessSong($song, $user)) {
            abort(403, 'You do not have access to this song.');
        }

        // Generate a secure token that expires in 15 minutes (shorter for security)
        $token = Str::random(64);
        $expiresAt = now()->addMinutes(15);

        // Store token in cache with song ID, user ID, and request count
        Cache::put("stream_token_{$token}", [
            'song_id' => $song->id,
            'user_id' => $user ? $user->id : null,
            'expires_at' => $expiresAt,
            'request_count' => 0,
            'max_requests' => 100, // Limit number of requests per token
        ], $expiresAt);

        return response()->json([
            'token' => $token,
            'stream_url' => route('secure.stream', ['token' => $token]),
            'expires_at' => $expiresAt->toIso8601String(),
        ]);
    }

    /**
     * Stream audio file securely with range support
     * Now serves HLS (m3u8) format for better security
     */
    public function stream(Request $request, $token)
    {
        // Verify token
        $tokenData = Cache::get("stream_token_{$token}");

        if (!$tokenData) {
            abort(403, 'Invalid or expired token.');
        }

        // Check request limit
        if (isset($tokenData['request_count']) && $tokenData['request_count'] >= ($tokenData['max_requests'] ?? 100)) {
            abort(403, 'Token request limit exceeded.');
        }

        // Increment request count
        $tokenData['request_count'] = ($tokenData['request_count'] ?? 0) + 1;
        Cache::put("stream_token_{$token}", $tokenData, $tokenData['expires_at']);

        $song = Song::find($tokenData['song_id']);

        if (!$song) {
            abort(404, 'Song not found.');
        }

        // Check if requesting HLS playlist
        if ($request->has('format') && $request->format === 'hls') {
            return $this->serveHLS($song, $token, $tokenData);
        }

        // Default: serve HLS playlist (more secure than direct MP3)
        return $this->serveHLS($song, $token, $tokenData);
    }

    /**
     * Serve HLS playlist for secure streaming
     */
    private function serveHLS(Song $song, string $token, $tokenData = null)
    {
        $hlsService = new HLSService();
        $playlistPath = $hlsService->getHLSPath($song->file_path);

        if (!$playlistPath) {
            // Fallback to direct streaming if HLS conversion fails
            return $this->streamDirect($song, $tokenData);
        }

        // Read and modify playlist to include token in segment URLs
        $fullPath = storage_path('app/public/' . $playlistPath);
        $content = file_get_contents($fullPath);

        // Update segment URLs to include token
        $segmentDir = basename(dirname($playlistPath)); // Get just the directory name (md5hash)
        $content = preg_replace_callback(
            '/^(segment_\d+\.ts)$/m',
            function($matches) use ($token, $segmentDir) {
                $segmentName = $matches[1];
                return route('secure.stream-segment', [
                    'token' => $token,
                    'dir' => $segmentDir,
                    'segment' => $segmentName,
                ]);
            },
            $content
        );

        return response($content, 200, [
            'Content-Type' => 'application/vnd.apple.mpegurl',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Disposition' => 'inline',
        ]);
    }

    /**
     * Serve HLS segment securely
     */
    public function streamSegment(Request $request, $token, $dir, $segment)
    {
        // Verify token
        $tokenData = Cache::get("stream_token_{$token}");

        if (!$tokenData) {
            abort(403, 'Invalid or expired token.');
        }

        // Validate segment path to prevent directory traversal
        $segment = basename($segment);
        $dir = basename($dir);

        $segmentPath = storage_path('app/public/hls/' . $dir . '/' . $segment);

        if (!file_exists($segmentPath)) {
            abort(404, 'Segment not found.');
        }

        return response()->file($segmentPath, [
            'Content-Type' => 'video/mp2t',
            'Cache-Control' => 'public, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
            'Access-Control-Allow-Origin' => '*',
        ]);
    }

    /**
     * Fallback: Stream direct MP3 (if HLS fails)
     */
    private function streamDirect(Song $song, $tokenData = null)
    {
        $filePath = storage_path('app/public/' . $song->file_path);

        if (!file_exists($filePath)) {
            abort(404, 'Audio file not found.');
        }

        $fileSize = filesize($filePath);
        $mimeType = $this->getMimeType($filePath);
        $range = request()->header('Range');

        if ($range) {
            return $this->streamRange($filePath, $range, $fileSize, $mimeType, $song, $tokenData);
        }

        return response()->stream(function() use ($filePath) {
            $stream = fopen($filePath, 'rb');
            while (!feof($stream)) {
                echo fread($stream, 8192);
                flush();
            }
            fclose($stream);
        }, 200, [
            'Content-Type' => $mimeType,
            'Content-Length' => $fileSize,
            'Accept-Ranges' => 'bytes',
            'Cache-Control' => 'no-cache, no-store, must-revalidate, private',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Disposition' => 'inline',
        ]);
    }

    /**
     * Handle range requests for seeking
     */
    private function streamRange($filePath, $range, $fileSize, $mimeType, $song, $tokenData = null)
    {
        // Parse range header
        preg_match('/bytes=(\d+)-(\d*)/', $range, $matches);
        $start = intval($matches[1]);
        $end = $matches[2] ? intval($matches[2]) : $fileSize - 1;

        // Validate range
        if ($start > $end || $start < 0 || $end >= $fileSize) {
            return response('', 416, [
                'Content-Range' => "bytes */{$fileSize}",
            ]);
        }

        $length = $end - $start + 1;

        // Increment play count only on first request (start = 0)
        // Note: Play history is now recorded via the /songs/{song}/record-play API endpoint
        // This keeps the streaming logic separate from history tracking
        if ($start === 0) {
            $song->incrementPlays();
        }

        return response()->stream(function() use ($filePath, $start, $length) {
            $stream = fopen($filePath, 'rb');
            fseek($stream, $start);
            $remaining = $length;

            while ($remaining > 0 && !feof($stream)) {
                $chunkSize = min(8192, $remaining); // 8KB chunks
                echo fread($stream, $chunkSize);
                flush();
                $remaining -= $chunkSize;
            }

            fclose($stream);
        }, 206, [
            'Content-Type' => $mimeType,
            'Content-Length' => $length,
            'Content-Range' => "bytes {$start}-{$end}/{$fileSize}",
            'Accept-Ranges' => 'bytes',
            'Cache-Control' => 'no-cache, no-store, must-revalidate, private',
            'Pragma' => 'no-cache',
            'Expires' => '0',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Disposition' => 'inline', // inline for streaming, not attachment
            'X-Frame-Options' => 'DENY',
            'Referrer-Policy' => 'no-referrer',
        ]);
    }

    /**
     * Check if user can access the song
     */
    private function canAccessSong(Song $song, $user)
    {
        // Admins can access any song
        if ($user && $user->isAdmin()) {
            return true;
        }

        // Artists can access their own songs
        if ($user && $user->isArtist() && $song->user_id === $user->id) {
            return true;
        }

        // Check if song is public and approved
        if (!$song->is_public || $song->approval_status !== 'approved') {
            return false;
        }

        // Check subscription if required
        $subscriptionRequired = \App\Models\SiteSetting::isSubscriptionRequired();
        if ($subscriptionRequired) {
            if (!$user || !$user->hasActiveSubscription()) {
                return false;
            }
        }

        return true;
    }

    /**
     * Get MIME type based on file extension
     */
    private function getMimeType($filePath)
    {
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

        $mimeTypes = [
            'mp3' => 'audio/mpeg',
            'mpeg' => 'audio/mpeg',
            'wav' => 'audio/wav',
            'ogg' => 'audio/ogg',
            'm4a' => 'audio/mp4',
            'aac' => 'audio/aac',
        ];

        return $mimeTypes[$extension] ?? 'audio/mpeg';
    }
}
