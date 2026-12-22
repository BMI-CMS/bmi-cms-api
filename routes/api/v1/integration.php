<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\LucasIntegrationController;
use App\Http\Controllers\Api\V1\SettingController;
use App\Http\Controllers\Api\V1\StockyardController;


Route::prefix('integrations')->group(function () {
    Route::prefix('lucas')->group(function () {

        //for restructuting module
        Route::get('/request-restructuring', [LucasIntegrationController::class, 'forRestructuring']);

        //for early endorsed module
        Route::get('/early-endorsed-account', [LucasIntegrationController::class, 'earlyEndorsed']);
        Route::post('/disapproved-early-endorsed-account', [LucasIntegrationController::class, 'updateEarlyEndorsedApprovalStatus']);

        //notice account module
        Route::get('/notice-and-demand-account', [LucasIntegrationController::class, 'noticeAndDemand']);

        //Setting module
        Route::get('/setting', [SettingController::class, 'index']);

        //Stockyard Module
        Route::get('/stockyard', [StockyardController::class, 'index']);

        Route::patch('/ch-authorization', [LucasIntegrationController::class, 'updateEarlyEndorsedApprovalStatus']);
        Route::patch('/deposit-status', [LucasIntegrationController::class, 'updateDepositStatus']);
    });

    //Route::middleware('hmac.signature:lucas')->group(function () {});

    Route::patch('/lucas/test/deposit-status', [LucasIntegrationController::class, 'updateDepositStatus']);
    Route::prefix('lms')->group(function () {});
});
