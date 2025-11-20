<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class BookingFileHelper
{
    /**
     * Upload file for booking
     */
    public static function uploadFile(UploadedFile $file, $bookingId, $fileType)
    {
        if (!$file->isValid()) {
            throw new \Exception("Invalid file upload for {$fileType}");
        }

        // Generate unique filename
        $extension = $file->getClientOriginalExtension();
        $fileName = time() . '_' . $bookingId . '_' . $fileType . '.' . $extension;
        
        // Store in bookings folder
        $filePath = $file->storeAs('bookings', $fileName, 'public');
        
        if (!$filePath) {
            throw new \Exception("Failed to store file for {$fileType}");
        }
        
        return [
            'path' => $filePath,
            'original_name' => $file->getClientOriginalName(),
            'size' => $file->getSize(),
            'mime_type' => $file->getMimeType()
        ];
    }

    /**
     * Delete file from storage
     */
    public static function deleteFile($filePath)
    {
        if (empty($filePath)) {
            return false;
        }

        if (Storage::disk('public')->exists($filePath)) {
            return Storage::disk('public')->delete($filePath);
        }

        return false;
    }

    /**
     * Get file URL
     */
    public static function getFileUrl($filePath)
    {
        if (empty($filePath)) {
            return null;
        }

        if (Storage::disk('public')->exists($filePath)) {
            return Storage::disk('public')->url($filePath);
        }

        return null;
    }

    /**
     * Format file size
     */
    public static function formatFileSize($bytes)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        
        $bytes /= (1 << (10 * $pow));
        
        return round($bytes, 2) . ' ' . $units[$pow];
    }

    /**
     * Validate file type
     */
    public static function validateFileType(UploadedFile $file, array $allowedTypes = ['pdf', 'doc', 'docx'])
    {
        $extension = strtolower($file->getClientOriginalExtension());
        return in_array($extension, $allowedTypes);
    }

    /**
     * Get file icon based on extension
     */
    public static function getFileIcon($filename)
    {
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        switch ($extension) {
            case 'pdf':
                return 'text-red-600';
            case 'doc':
            case 'docx':
                return 'text-blue-600';
            default:
                return 'text-gray-600';
        }
    }
}