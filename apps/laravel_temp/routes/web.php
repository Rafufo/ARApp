<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\SiteController;
use App\Http\Controllers\Admin\HistoricalPhaseController;
use App\Http\Controllers\Admin\Model3DController;
use App\Http\Controllers\Admin\ArAnchorController;
use App\Http\Controllers\Admin\HotspotController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\AppSettingController;
use App\Http\Controllers\Admin\DetectImageSyncController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('admin.sites.index');
});

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/',       [DashboardController::class, 'index'])->name('dashboard');
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard.main');
    Route::get('sites/{site}/mobile-preview', [SiteController::class, 'mobilePreview'])->name('sites.mobile-preview');
    Route::resource('sites', SiteController::class);
    Route::resource('historical-phases', HistoricalPhaseController::class)->parameters(['historical-phases' => 'historicalPhase']);
    Route::resource('models-3d', Model3DController::class)->parameters(['models-3d' => 'models3d']);
    Route::resource('ar-anchors', ArAnchorController::class)->parameters(['ar-anchors' => 'arAnchor']);
    Route::resource('hotspots', HotspotController::class);
    Route::resource('media', MediaController::class);

    // Settings
    Route::get('settings',  [AppSettingController::class, 'index'])->name('settings.index');
    Route::put('settings',  [AppSettingController::class, 'update'])->name('settings.update');

    // DetectImage sync
    Route::prefix('detect-image')->name('detect-image.')->group(function () {
        Route::get('/',              [DetectImageSyncController::class, 'index'])->name('index');
        Route::post('sync-all',      [DetectImageSyncController::class, 'syncAll'])->name('sync-all');
        Route::post('rebuild-index', [DetectImageSyncController::class, 'rebuildIndex'])->name('rebuild-index');
        Route::post('sync/{site}',   [DetectImageSyncController::class, 'syncSite'])->name('sync-site');
        Route::get('training-status',[DetectImageSyncController::class, 'trainingStatus'])->name('training-status');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
