<?php

namespace App\Console\Commands;

use App\Services\ChunkedUploadService;
use Illuminate\Console\Command;

class CleanupChunkedUploads extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'upload:cleanup-chunks {--hours=24 : Hours old chunks to clean up}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up old chunked upload files';

    /**
     * Execute the console command.
     */
    public function handle(ChunkedUploadService $chunkedUploadService)
    {
        $hours = (int) $this->option('hours');
        
        $this->info("Cleaning up chunked uploads older than {$hours} hours...");
        
        $cleaned = $chunkedUploadService->cleanupOldChunks($hours);
        
        $this->info("Cleaned up {$cleaned} upload session(s).");
        
        return Command::SUCCESS;
    }
}
