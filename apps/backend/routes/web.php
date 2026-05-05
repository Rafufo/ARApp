<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\SiteController;
use App\Http\Controllers\Admin\HistoricalPhaseController;
use App\Http\Controllers\Admin\Model3DController;
use App\Http\Controllers\Admin\ArAnchorController;
use App\Http\Controllers\Admin\HotspotController;
use App\Http\Controllers\Admin\MediaController;

Route::get('/', function () {
    return redirect()->route('admin.sites.index');
});

Route::prefix('admin')->middleware(['auth'])->name('admin.')->group(function () {
    Route::resource('sites', SiteController::class);
    Route::resource('historical-phases', HistoricalPhaseController::class);
    Route::resource('models-3d', Model3DController::class);
    Route::resource('ar-anchors', ArAnchorController::class);
    Route::resource('hotspots', HotspotController::class);
    Route::resource('media', MediaController::class);
});
