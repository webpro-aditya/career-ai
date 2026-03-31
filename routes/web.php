<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\JobMatchController;
use App\Http\Controllers\Ui\HomeController;
use Illuminate\Support\Facades\Route;


// ─── Authenticated + Verified ─────────────────────────────────────────────────

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // ── Resume ────────────────────────────────────────────────────────────────

    Route::prefix('resume')->name('resume.')->group(function () {

        // Upload form & submit
        Route::get('/upload', [ResumeController::class, 'create'])
            ->name('upload');                                   // resume.upload

        Route::post('/upload', [ResumeController::class, 'store'])
            ->name('store');                                    // resume.store

        // Per-resume actions (ownership enforced via Policy in controller)
        Route::prefix('{resume}')->group(function () {

            Route::get('/status', [ResumeController::class, 'status'])
                ->name('status');                              // resume.status

            Route::get('/analysis', [ResumeController::class, 'analysis'])
                ->name('analysis');                            // resume.analysis

            Route::get('/', [ResumeController::class, 'show'])   // ← ADD THIS
                ->name('show');                                // resume.show

            Route::delete('/', [ResumeController::class, 'destroy'])
                ->name('destroy');                             // resume.destroy

        });
    });

    // ── Job Match ─────────────────────────────────────────────────────────────

    Route::prefix('resume/{resume}')->name('job-match.')->group(function () {

        Route::post('/match', [JobMatchController::class, 'store'])
            ->name('store');                                    // job-match.store

        Route::get('/match/{jobMatch}', [JobMatchController::class, 'show'])
            ->name('show');                                     // job-match.show

    });

    // ── Profile (Breeze default) ──────────────────────────────────────────────

    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])
            ->name('edit');                                     // profile.edit

        Route::patch('/', [ProfileController::class, 'update'])
            ->name('update');                                   // profile.update

        Route::delete('/', [ProfileController::class, 'destroy'])
            ->name('destroy');                                  // profile.destroy
    });
});

// ─── Internal JSON API (auth + verified, no CSRF needed for same-origin XHR) ──

Route::middleware(['auth', 'verified'])->prefix('api')->name('api.')->group(function () {

    // Polled by the status page every 3 seconds
    Route::get('/resume/{resume}/status', [ResumeController::class, 'statusJson'])
        ->name('resume.status');                               // api.resume.status

});


Route::middleware('guest')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
});

require __DIR__ . '/auth.php';
