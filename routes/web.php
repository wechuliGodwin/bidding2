<?php

use App\Http\Controllers\AssetBidController;
use App\Http\Controllers\Admin\AssetAdminController;
use App\Http\Controllers\Admin\BidAdminController;
use App\Http\Controllers\Admin\ReportAdminController;
use App\Http\Controllers\MultiBidController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public routes
|--------------------------------------------------------------------------
|
| These routes are accessible without authentication.
| They handle the public asset list and both single-item
| and multi-item bidding flows, plus bid summaries & PDFs.
|
*/

// Public homepage: list all assets for disposal (with search/filter)
Route::get('/', [AssetBidController::class, 'index'])->name('assets.index');

// View a single asset and show single-item bid form
Route::get('/assets/{asset}', [AssetBidController::class, 'show'])->name('assets.show');

// Submit a single-item bid for an asset
// After submission, user is redirected to /bids/{bidSession} summary page with PDF download.
Route::post('/assets/{asset}/bids', [AssetBidController::class, 'storeBid'])->name('assets.bids.store');

// Public multi-item bid form (one session, many items)
Route::get('/bids/create', [MultiBidController::class, 'create'])->name('bids.create');

// Store multi-item bid, then redirect to summary page
Route::post('/bids', [MultiBidController::class, 'store'])->name('bids.store');

// Public bid summary page (works for both single-item and multi-item, since both create BidSession)
Route::get('/bids/{bidSession}', [MultiBidController::class, 'show'])->name('bids.show');

// Download PDF summary of a bid session
Route::get('/bids/{bidSession}/pdf', [MultiBidController::class, 'downloadPdf'])->name('bids.pdf');


/*
|--------------------------------------------------------------------------
| Authenticated user routes (Breeze/Jetstream default)
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Admin routes (protected by auth)
    |--------------------------------------------------------------------------
    |
    | Only logged-in users can access these pages. If you ever want to
    | further restrict to a specific role, you can add an extra middleware
    | or Gate here.
    |
    */

    Route::prefix('admin')->name('admin.')->group(function () {
        // Admin - assets overview and per-asset bids
        Route::get('/assets', [AssetAdminController::class, 'index'])->name('assets.index');
        Route::get('/assets/create', [AssetAdminController::class, 'create'])->name('assets.create');
        Route::post('/assets', [AssetAdminController::class, 'store'])->name('assets.store');
        Route::get('/assets/{asset}', [AssetAdminController::class, 'show'])->name('assets.show');
        Route::get('/assets/{asset}/edit', [AssetAdminController::class, 'edit'])->name('assets.edit');
        Route::put('/assets/{asset}', [AssetAdminController::class, 'update'])->name('assets.update');
        Route::delete('/assets/{asset}', [AssetAdminController::class, 'destroy'])->name('assets.destroy');
        Route::post('/assets/{asset}/suggest-winners', [AssetAdminController::class, 'suggestWinners'])
            ->name('assets.suggestWinners');

        // Admin - all bids list and single bid detail
        Route::get('/bids', [BidAdminController::class, 'index'])->name('bids.index');
        Route::get('/bids/{bid}', [BidAdminController::class, 'show'])->name('bids.show');
        Route::post('/bids/{bid}/status', [BidAdminController::class, 'updateStatus'])->name('bids.updateStatus');

        // Admin - reports dashboard
        Route::get('/reports', [ReportAdminController::class, 'index'])->name('reports.index');
    });
});

/*
|--------------------------------------------------------------------------
| Auth scaffolding routes (login, register, etc.)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';