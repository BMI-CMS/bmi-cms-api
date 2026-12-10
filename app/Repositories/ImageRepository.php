<?php

namespace App\Repositories;

use App\Models\Image;

class ImageRepository
{
    public function create(array $data): Image
    {
        return Image::create($data);
    }

    public function findOrFail(int $id): Image
    {
        return Image::findOrFail($id);
    }

    public function findForUpdate(int $id): Image
    {
        return Image::query()
            ->lockForUpdate()
            ->findOrFail($id);
    }

    public function update(Image $image, array $data): Image
    {
        $image->update($data);

        return $image->refresh();
    }

    public function delete(Image $image): void
    {
        $image->delete();
    }
}
