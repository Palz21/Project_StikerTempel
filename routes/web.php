<?php

use App\Http\Controllers\FileController;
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
