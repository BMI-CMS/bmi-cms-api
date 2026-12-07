<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ImageStorageService
{
    public function store(UploadedFile $file): array
    {
        $disk = config('filesystems.image_disk');

        $directory = 'images/' . now()->format('Y/m');

        $filename = Str::uuid() . '.' . $file->extension();

        $path = $directory . '/' . $filename;

        $metadata = [
            'disk' => $disk,
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
        ];

        $storedPath = Storage::disk($disk)->putFileAs(
            $directory,
            $file,
            $filename
        );

        if ($storedPath === false) {
            throw new RuntimeException('Failed to store image.');
        }

        return $metadata;
    }

    public function exists(string $disk, string $path): bool
    {
        return Storage::disk($disk)->exists($path);
    }

    public function response(
        string $disk,
        string $path,
        string $mimeType
    ): StreamedResponse {
        abort_unless($this->exists($disk, $path), 404);

        /** @disregard P1013 Laravel FilesystemAdapter supports response(). */
        return Storage::disk($disk)->response(
            $path,
            basename($path),
            [
                'Content-Type' => $mimeType,
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ],
            'inline'
        );
    }

    // public function response(
    //     string $disk,
    //     string $path,
    //     string $mimeType
    // ): StreamedResponse {
    //     $storage = Storage::disk($disk);

    //     if (!$storage instanceof FilesystemAdapter) {
    //         throw new RuntimeException('Unsupported storage adapter.');
    //     }

    //     abort_unless($storage->exists($path), 404);

    //     return $storage->response(
    //         $path,
    //         basename($path),
    //         [
    //             'Content-Type' => $mimeType,
    //             'Cache-Control' => 'private, no-store',
    //             'X-Content-Type-Options' => 'nosniff',
    //         ],
    //         'inline'
    //     );
    // }

    public function delete(string $disk, string $path): void
    {
        if (!Storage::disk($disk)->delete($path)) {
            throw new RuntimeException('Failed to delete image.');
        }
    }
}
