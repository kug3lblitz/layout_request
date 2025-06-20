<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageCompressionService
{
    /**
     * Maximum file size in bytes (2MB)
     */
    const MAX_FILE_SIZE = 2 * 1024 * 1024;
    
    /**
     * JPEG quality for compression (0-100)
     */
    const JPEG_QUALITY = 85;
    
    /**
     * PNG compression level (0-9)
     */
    const PNG_COMPRESSION = 6;
    
    /**
     * Maximum dimensions for images
     */
    const MAX_WIDTH = 1920;
    const MAX_HEIGHT = 1920;

    /**
     * Compress and store an uploaded image file
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param string $disk
     * @return string|false The stored file path or false on failure
     */
    public function compressAndStore(UploadedFile $file, string $directory = 'attachments', string $disk = 'public')
    {
        // Check if file is an image
        if (!$this->isImage($file)) {
            // If not an image, store normally
            return $file->store($directory, $disk);
        }

        // Check if file is already small enough
        if ($file->getSize() <= self::MAX_FILE_SIZE) {
            return $file->store($directory, $disk);
        }

        try {
            $compressedImage = $this->compressImage($file);
            
            if ($compressedImage === false) {
                // If compression fails, try to store original
                return $file->store($directory, $disk);
            }

            // Generate unique filename
            $extension = $this->getCompressedExtension($file->getMimeType());
            $filename = Str::random(40) . '.' . $extension;
            $path = $directory . '/' . $filename;

            // Store the compressed image
            if (Storage::disk($disk)->put($path, $compressedImage)) {
                return $path;
            }

            return false;

        } catch (\Exception $e) {
            \Log::error('Image compression failed: ' . $e->getMessage(), [
                'file' => $file->getClientOriginalName(),
                'size' => $file->getSize()
            ]);
            
            // Fallback to storing original file
            return $file->store($directory, $disk);
        }
    }

    /**
     * Check if the uploaded file is an image
     *
     * @param UploadedFile $file
     * @return bool
     */
    private function isImage(UploadedFile $file): bool
    {
        $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        return in_array($file->getMimeType(), $allowedMimes);
    }

    /**
     * Compress an image file
     *
     * @param UploadedFile $file
     * @return string|false Compressed image data or false on failure
     */
    private function compressImage(UploadedFile $file)
    {
        $mimeType = $file->getMimeType();
        
        // Create image resource from uploaded file
        $image = $this->createImageFromFile($file, $mimeType);
        
        if ($image === false) {
            return false;
        }

        $originalWidth = imagesx($image);
        $originalHeight = imagesy($image);

        // Calculate new dimensions if needed
        $newDimensions = $this->calculateNewDimensions($originalWidth, $originalHeight);
        
        // Create new image with calculated dimensions
        $newImage = imagecreatetruecolor($newDimensions['width'], $newDimensions['height']);
        
        // Preserve transparency for PNG and GIF
        if ($mimeType === 'image/png' || $mimeType === 'image/gif') {
            imagealphablending($newImage, false);
            imagesavealpha($newImage, true);
            $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
            imagefill($newImage, 0, 0, $transparent);
        }

        // Resize the image
        imagecopyresampled(
            $newImage, $image,
            0, 0, 0, 0,
            $newDimensions['width'], $newDimensions['height'],
            $originalWidth, $originalHeight
        );

        // Output compressed image
        ob_start();
        $success = $this->outputCompressedImage($newImage, $mimeType);
        $imageData = ob_get_contents();
        ob_end_clean();

        // Clean up memory
        imagedestroy($image);
        imagedestroy($newImage);

        return $success ? $imageData : false;
    }

    /**
     * Create image resource from uploaded file
     *
     * @param UploadedFile $file
     * @param string $mimeType
     * @return resource|false
     */
    private function createImageFromFile(UploadedFile $file, string $mimeType)
    {
        $filePath = $file->getRealPath();
        
        switch ($mimeType) {
            case 'image/jpeg':
                return imagecreatefromjpeg($filePath);
            case 'image/png':
                return imagecreatefrompng($filePath);
            case 'image/gif':
                return imagecreatefromgif($filePath);
            case 'image/webp':
                return imagecreatefromwebp($filePath);
            default:
                return false;
        }
    }

    /**
     * Calculate new dimensions while maintaining aspect ratio
     *
     * @param int $originalWidth
     * @param int $originalHeight
     * @return array
     */
    private function calculateNewDimensions(int $originalWidth, int $originalHeight): array
    {
        $maxWidth = self::MAX_WIDTH;
        $maxHeight = self::MAX_HEIGHT;

        // If image is already within limits, return original dimensions
        if ($originalWidth <= $maxWidth && $originalHeight <= $maxHeight) {
            return ['width' => $originalWidth, 'height' => $originalHeight];
        }

        $ratio = min($maxWidth / $originalWidth, $maxHeight / $originalHeight);
        
        return [
            'width' => (int) round($originalWidth * $ratio),
            'height' => (int) round($originalHeight * $ratio)
        ];
    }

    /**
     * Output compressed image based on mime type
     *
     * @param resource $image
     * @param string $mimeType
     * @return bool
     */
    private function outputCompressedImage($image, string $mimeType): bool
    {
        switch ($mimeType) {
            case 'image/jpeg':
                return imagejpeg($image, null, self::JPEG_QUALITY);
            case 'image/png':
                return imagepng($image, null, self::PNG_COMPRESSION);
            case 'image/gif':
                return imagegif($image);
            case 'image/webp':
                return imagewebp($image, null, self::JPEG_QUALITY);
            default:
                return false;
        }
    }

    /**
     * Get the appropriate file extension for compressed image
     *
     * @param string $mimeType
     * @return string
     */
    private function getCompressedExtension(string $mimeType): string
    {
        switch ($mimeType) {
            case 'image/jpeg':
                return 'jpg';
            case 'image/png':
                return 'png';
            case 'image/gif':
                return 'gif';
            case 'image/webp':
                return 'webp';
            default:
                return 'jpg'; // fallback
        }
    }

    /**
     * Get human readable file size
     *
     * @param int $bytes
     * @return string
     */
    public static function formatFileSize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $factor = floor((strlen($bytes) - 1) / 3);
        
        return sprintf("%.2f %s", $bytes / pow(1024, $factor), $units[$factor]);
    }
}