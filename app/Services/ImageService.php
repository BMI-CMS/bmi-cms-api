<?php

namespace App\Services;

use App\Models\Image;
use App\Models\User;
use App\Repositories\ImageRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use LogicException;
use Throwable;

class ImageService
{
    public function __construct(
        private ImageRepository $imageRepository,
        private ImageStorageService $imageStorageService
    ) {}

    public function upload(
        UploadedFile $file,
        string $uploadedBy
    ): Image {
        $this->ensureOutermostTransaction();

        $data = $this->imageStorageService->store($file);

        try {
            return DB::transaction(function () use (
                $data,
                $uploadedBy
            ) {
                return $this->imageRepository->create([
                    ...$data,
                    'uploaded_by' => $uploadedBy,
                ]);
            });
        } catch (Throwable $e) {
            $this->cleanup($data['disk'], $data['path']);

            throw $e;
        }
    }

    public function findOrFail(int $id, User $user): Image
    {
        $image = $this->imageRepository->findOrFail($id);

        Gate::forUser($user)->authorize('view', $image);

        return $image;
    }

    public function replace(
        int $id,
        UploadedFile $file,
        User $user
    ): Image {
        $this->ensureOutermostTransaction();

        $existing = $this->imageRepository->findOrFail($id);

        Gate::forUser($user)->authorize('update', $existing);

        $newData = $this->imageStorageService->store($file);

        try {
            [$image, $oldDisk, $oldPath] = DB::transaction(
                function () use ($id, $newData, $user) {
                    $image = $this->imageRepository
                        ->findForUpdate($id);

                    Gate::forUser($user)->authorize('update', $image);

                    $oldDisk = $image->disk;
                    $oldPath = $image->path;

                    $image = $this->imageRepository->update(
                        $image,
                        $newData
                    );

                    return [$image, $oldDisk, $oldPath];
                }
            );
        } catch (Throwable $e) {
            $this->cleanup(
                $newData['disk'],
                $newData['path']
            );

            throw $e;
        }

        $this->cleanup($oldDisk, $oldPath);

        return $image;
    }

    public function delete(int $id, User $user): void
    {
        $this->ensureOutermostTransaction();

        [$disk, $path] = DB::transaction(
            function () use ($id, $user) {
                $image = $this->imageRepository
                    ->findForUpdate($id);

                Gate::forUser($user)->authorize('delete', $image);

                $disk = $image->disk;
                $path = $image->path;

                $this->imageRepository->delete($image);

                return [$disk, $path];
            }
        );

        $this->cleanup($disk, $path);
    }

    private function cleanup(
        string $disk,
        string $path
    ): void {
        try {
            $this->imageStorageService->delete($disk, $path);
        } catch (Throwable $e) {
            Log::error('Image cleanup failed.', [
                'disk' => $disk,
                'path' => $path,
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function ensureOutermostTransaction(): void
    {
        if (DB::transactionLevel() !== 0) {
            throw new LogicException(
                'Image service must own the outermost transaction.'
            );
        }
    }
}
