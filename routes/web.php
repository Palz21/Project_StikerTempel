<?php

use App\Http\Controllers\FileController;
use App\Http\Controllers\TwoFactorChallengeController;
use App\Livewire\Public\LandingPage;
use App\Livewire\Public\OrderTracker;
use App\Livewire\Public\PublicOrderForm;
use Illuminate\Support\Facades\Route;

// Centralized landing page (Entry point for clients, lookup, and admin access)
Route::get('/', LandingPage::class)->name('public.home');

// Secure local file serving & upload endpoint (Anggota 1 - Fauzan)
Route::post('/files/upload', [FileController::class, 'store'])->name('files.upload');
Route::get('/files/{filename}', [FileController::class, 'show'])
    ->where('filename', '[^/]+')
    ->name('files.show');

// Public client routes without login (Anggota 2 - Farrel)
Route::get('/order', PublicOrderForm::class)->name('public.order');
Route::get('/track/{uuid}', OrderTracker::class)->name('public.track');

// Two-Factor Authentication challenge routes for Filament Admin Panel
Route::middleware('auth')->group(function (): void {
    Route::get('/admin/two-factor-challenge', [TwoFactorChallengeController::class, 'show'])->name('two-factor.challenge');
    Route::post('/admin/two-factor-challenge', [TwoFactorChallengeController::class, 'verify'])->name('two-factor.verify');
});
