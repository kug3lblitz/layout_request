<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Services\ImageCompressionService;
use App\Events\FileCompressionStarted;
use App\Events\FileCompressionProgress;
use App\Events\FileCompressionCompleted;
use App\Events\FileCompressionFailed;

class CompressImageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 3;

    /**
     * The maximum number of seconds the job can run.
     *
     * @var int
     */
    public $timeout = 300;

    /**
     * Delete the job if its models no longer exist.
     *
     * @var bool
     */
    public $deleteWhenMissingModels = true;

    protected $filePath;
    protected $originalFileName;
    protected $fileId;
    protected $userId;
    protected $requestId;

    /**
     * Create a new job instance.
     */
    public function __construct(string $filePath, string $originalFileName, string $fileId, ?int $userId = null, ?int $requestId = null)
    {
        $this->filePath = $filePath;
        $this->originalFileName = $originalFileName;
        $this->fileId = $fileId;
        $this->userId = $userId;
        $this->requestId = $requestId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            Log::info('Starting image compression job', [
                'file_id' => $this->fileId,
                'file_path' => $this->filePath,
                'original_name' => $this->originalFileName,
                'user_id' => $this->userId,
                'request_id' => $this->requestId
            ]);

            // Broadcast compression started
            broadcast(new FileCompressionStarted($this->fileId, $this->originalFileName));

            // Check if file exists
            if (!Storage::exists($this->filePath)) {
                throw new \Exception("File not found: {$this->filePath}");
            }

            $compressionService = new ImageCompressionService();
            
            // Get original file info
            $originalSize = Storage::size($this->filePath);
            $mimeType = Storage::mimeType($this->filePath);
            
            Log::info('File info retrieved', [
                'file_id' => $this->fileId,
                'original_size' => $originalSize,
                'mime_type' => $mimeType
            ]);

            // Broadcast initial progress
            broadcast(new FileCompressionProgress($this->fileId, 10));

            // Determine if compression is needed
            $shouldCompress = $this->shouldCompressFile($mimeType, $originalSize);
            
            if (!$shouldCompress) {
                Log::info('File does not need compression', [
                    'file_id' => $this->fileId,
                    'mime_type' => $mimeType,
                    'size' => $originalSize
                ]);
                
                // Broadcast completion without compression
                broadcast(new FileCompressionCompleted(
                    $this->fileId,
                    $this->filePath,
                    $originalSize,
                    $originalSize,
                    0 // 0% compression
                ));
                return;
            }

            // Broadcast compression progress
            broadcast(new FileCompressionProgress($this->fileId, 30));

            // Create temporary file path for processing
            $tempPath = 'temp/' . uniqid() . '_' . $this->originalFileName;
            
            // Copy original to temp location for processing
            Storage::copy($this->filePath, $tempPath);
            
            // Broadcast progress
            broadcast(new FileCompressionProgress($this->fileId, 50));

            // Compress the image
            $compressedContent = $compressionService->compressImageFromStorage($tempPath, $mimeType);
            
            if (!$compressedContent) {
                throw new \Exception('Image compression failed');
            }

            // Broadcast progress
            broadcast(new FileCompressionProgress($this->fileId, 80));

            // Save compressed version
            $compressedPath = $this->generateCompressedPath($this->filePath);
            Storage::put($compressedPath, $compressedContent);
            
            $compressedSize = Storage::size($compressedPath);
            $compressionRatio = round((1 - $compressedSize / $originalSize) * 100, 1);

            // Clean up temp file
            Storage::delete($tempPath);

            // Replace original with compressed version if compression was significant
            if ($compressionRatio > 5) { // Only replace if we saved more than 5%
                Storage::delete($this->filePath);
                Storage::move($compressedPath, $this->filePath);
                $finalSize = $compressedSize;
            } else {
                // Keep original, delete compressed version
                Storage::delete($compressedPath);
                $finalSize = $originalSize;
                $compressionRatio = 0;
            }

            Log::info('Image compression completed', [
                'file_id' => $this->fileId,
                'original_size' => $originalSize,
                'compressed_size' => $finalSize,
                'compression_ratio' => $compressionRatio . '%',
                'final_path' => $this->filePath
            ]);

            // Broadcast completion
            broadcast(new FileCompressionCompleted(
                $this->fileId,
                $this->filePath,
                $originalSize,
                $finalSize,
                $compressionRatio
            ));

        } catch (\Exception $e) {
            Log::error('Image compression job failed', [
                'file_id' => $this->fileId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Broadcast failure
            broadcast(new FileCompressionFailed($this->fileId, $e->getMessage()));

            // Re-throw to mark job as failed
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('Image compression job permanently failed', [
            'file_id' => $this->fileId,
            'file_path' => $this->filePath,
            'error' => $exception->getMessage(),
            'attempts' => $this->attempts()
        ]);

        // Broadcast final failure
        broadcast(new FileCompressionFailed(
            $this->fileId, 
            'Compression failed after ' . $this->tries . ' attempts: ' . $exception->getMessage()
        ));
    }

    /**
     * Determine if a file should be compressed based on type and size
     */
    private function shouldCompressFile(string $mimeType, int $size): bool
    {
        // Only compress images
        if (!str_starts_with($mimeType, 'image/')) {
            return false;
        }

        // Don't compress very small files (less than 100KB)
        if ($size < 100 * 1024) {
            return false;
        }

        // Don't compress already optimized formats for small files
        if (in_array($mimeType, ['image/webp', 'image/avif']) && $size < 500 * 1024) {
            return false;
        }

        return true;
    }

    /**
     * Generate path for compressed file
     */
    private function generateCompressedPath(string $originalPath): string
    {
        $pathInfo = pathinfo($originalPath);
        $directory = $pathInfo['dirname'];
        $filename = $pathInfo['filename'];
        $extension = $pathInfo['extension'] ?? '';
        
        return $directory . '/' . $filename . '_compressed.' . $extension;
    }

    /**
     * The unique ID of the job.
     */
    public function uniqueId(): string
    {
        return $this->fileId;
    }

    /**
     * Get the tags that should be assigned to the job.
     */
    public function tags(): array
    {
        return [
            'compression',
            'file:' . $this->fileId,
            'user:' . ($this->userId ?? 'guest'),
            'request:' . ($this->requestId ?? 'none')
        ];
    }
}