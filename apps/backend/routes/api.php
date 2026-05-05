<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SiteApiController;
use App\Http\Controllers\Api\ArContentApiController;
use App\Http\Controllers\Api\ArAnchorApiController;

Route::prefix('sites')->group(function () {
    Route::get('/', [SiteApiController::class, 'index']);
    Route::get('/nearby', [SiteApiController::class, 'nearby']);
    Route::get('/{id}', [SiteApiController::class, 'show']);
    Route::get('/{id}/ar-content', [ArContentApiController::class, 'show']);
});

Route::get('/ar/anchor-by-code/{code}', [ArAnchorApiController::class, 'byCode']);

Route::prefix('admin')->middleware(['auth:sanctum'])->group(function () {
    Route::post('/ar-anchors/{id}/calibrate', [ArAnchorApiController::class, 'calibrate']);
});
