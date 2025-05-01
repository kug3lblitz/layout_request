<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LayoutRequestController;

Route::get('/', function () {
    return view('welcome');
})->middleware('guest')->name('welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('claimed-requests', [LayoutRequestController::class, 'claimedRequests'])
    ->middleware(['auth', 'verified'])
    ->name('claimed-requests');

Route::get('new-request', \App\Livewire\NewRequest::class)
    ->middleware(['auth', 'verified'])
    ->name('new-request');

Route::post('new-request', [LayoutRequestController::class, 'store'])
    ->middleware(['auth', 'verified']);

Route::post('claim/{id}', [LayoutRequestController::class, 'claim'])
    ->middleware(['auth', 'verified'])
    ->name('claim-request');

Route::post('unclaim/{id}', [LayoutRequestController::class, 'unclaim'])
    ->middleware(['auth', 'verified'])
    ->name('unclaim-request');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::get('request-details/{id}', \App\Livewire\RequestDetails::class)
    ->middleware(['auth', 'verified'])
    ->name('request-details');

require __DIR__.'/auth.php';
