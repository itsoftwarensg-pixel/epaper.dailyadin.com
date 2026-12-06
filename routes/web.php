<?php

use App\Http\Controllers\Api\AppGateController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EditionController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PageMapController;
use App\Http\Controllers\PaperController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ResizerController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontController::class, 'index'])->name('index');
Route::get('/download', [FrontController::class, 'preview'])->name('download');
Route::get('/preview', [FrontController::class, 'preview'])->name('preview');
Route::get('/page-view', [FrontController::class, 'pageView'])->name('pageView');
Route::get('/maps/{id}', [FrontController::class, 'mapView'])->name('mapView')->where(['id' => '[0-9]+']);

Route::get('/page-image-resize/{source}', [ResizerController::class, 'resize'])->where('source', '.*')->name('resize');

Route::post('api/v2/cx9-sync', [AppGateController::class, 'handle'])
    ->middleware('throttle:10,1');

Route::middleware('auth')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('categories/update-orders', [CategoryController::class, 'updateOrders'])->name('categories.orders');
    Route::get('categories/restore', [CategoryController::class, 'restoreView'])->name('categories.restoreView');
    Route::post('categories/restore/{category}', [CategoryController::class, 'restore'])->name('categories.restore');
    Route::resource('categories', CategoryController::class)->except('show');

    Route::get('editions/restore', [EditionController::class, 'restoreView'])->name('editions.restoreView');
    Route::post('editions/restore/{edition}', [EditionController::class, 'restore'])->name('editions.restore');
    Route::resource('editions', EditionController::class)->except('show');

    Route::get('papers/clear-cache', [PaperController::class, 'clearCache'])->name('papers.clearCache');
    Route::get('papers/restore', [PaperController::class, 'restoreView'])->name('papers.restoreView');
    Route::post('papers/restore/{edition}', [PaperController::class, 'restore'])->name('papers.restore');
    Route::resource('papers', PaperController::class)->except('show');

    Route::get('pages/restore', [PageController::class, 'restoreView'])->name('pages.restoreView');
    Route::post('pages/restore/{edition}', [PageController::class, 'restore'])->name('pages.restore');
    Route::resource('pages', PageController::class)->except('show');

    Route::get('mappings', [PageMapController::class, 'index'])->name('mappings.index');
    Route::get('mappings/restore', [PageMapController::class, 'restoreView'])->name('mappings.restoreView');
    Route::get('mappings/{map}', [PageMapController::class, 'show'])->name('mappings.show');
    Route::post('mappings/restore/{mapping}', [PageMapController::class, 'restore'])->name('mappings.restore');
    Route::post('mappings', [PageMapController::class, 'saveMap'])->name('mappings.save');
    Route::delete('mappings', [PageMapController::class, 'destroy'])->name('mappings.destroy');
    Route::post('mappings/{map}', [PageMapController::class, 'update'])->name('mappings.update');

    Route::get('users/restore', [UserController::class, 'restoreView'])->name('users.restoreView');
    Route::post('users/restore/{user}', [UserController::class, 'restore'])->name('users.restore');
    Route::resource('users', UserController::class)->except('show');

    Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');

    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');
});

require __DIR__ . '/auth.php';
