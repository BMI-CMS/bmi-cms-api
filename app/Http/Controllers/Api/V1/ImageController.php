<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ImageUploadRequest;
use App\Http\Resources\ImageResource;
use App\Services\ImageService;
use App\Services\ImageStorageService;
use Illuminate\Http\Request;

class ImageController extends Controller
{
    public function __construct(
        private ImageService $imageService,
        private ImageStorageService $imageStorageService
    ) {}

    // public function store(ImageUploadRequest $request)
    // {
    //     $image = $this->imageService->upload(
    //         $request->file('image'),
    //         (string) $request->user()->username
    //     );

    //     return (new ImageResource($image))
    //         ->response()
    //         ->setStatusCode(201);
    // }

    public function show(Request $request, int $id)
    {
        $image = $this->imageService->findOrFail(
            $id,
            $request->user()
        );

        return new ImageResource($image);
    }

    public function content(Request $request, int $id)
    {
        $image = $this->imageService->findOrFail(
            $id,
            $request->user()
        );

        return $this->imageStorageService->response(
            $image->disk,
            $image->path,
            $image->mime_type
        );
    }

    public function update(
        ImageUploadRequest $request,
        int $id
    ) {
        $image = $this->imageService->replace(
            $id,
            $request->file('image'),
            $request->user()
        );

        return new ImageResource($image);
    }

    public function destroy(Request $request, int $id)
    {
        $this->imageService->delete(
            $id,
            $request->user()
        );

        return response()->noContent();
    }
}
