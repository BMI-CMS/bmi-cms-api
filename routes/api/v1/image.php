<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\ImageController;


Route::prefix('image')->group(function () {
    Route::middleware('auth:sanctum')->group(function () {
        // Route::post('/', [ImageController::class, 'store']);
        // Route::get('/{id}', [ImageController::class, 'show'])->whereNumber('id');
        Route::get('/{id}/content', [ImageController::class, 'content'])->whereNumber('id')->name('images.content');
        Route::post('/{id}/replace', [ImageController::class, 'update'])->whereNumber('id');
        Route::delete('/{id}', [ImageController::class, 'destroy'])->whereNumber('id');
    });
});
