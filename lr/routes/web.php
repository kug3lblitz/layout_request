<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Broadcast;
use App\Http\Controllers\LayoutRequestController;

Route::get('/', function () {
    return view('welcome');
})->middleware('guest')->name('welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth.redirect', 'verified'])
    ->name('dashboard');

Route::get('claimed-requests', \App\Livewire\ClaimedRequests::class)
    ->middleware(['auth.redirect', 'verified'])
    ->name('claimed-requests');

Route::get('new-request', \App\Livewire\NewRequest::class)
    ->middleware(['auth.redirect', 'verified'])
    ->name('new-request');

Route::get('incomplete-requests', \App\Livewire\IncompleteRequests::class)
    ->middleware(['auth.redirect', 'verified'])
    ->name('incomplete-requests');

Route::get('edit-request/{id}', \App\Livewire\NewRequest::class)
    ->middleware(['auth.redirect', 'verified'])
    ->name('edit-request');

Route::get('layout-requests/create', \App\Livewire\NewRequest::class)
    ->middleware(['auth.redirect', 'verified'])
    ->name('layout-requests.create');

Route::post('new-request', [LayoutRequestController::class, 'store'])
    ->middleware(['auth', 'verified']);

Route::post('claim/{id}', [LayoutRequestController::class, 'claim'])
    ->middleware(['auth', 'verified'])
    ->name('claim-request');

Route::post('comments/{id}', [LayoutRequestController::class, 'storeComment'])
    ->middleware(['auth', 'verified'])
    ->name('comments.store');

Route::post('close-request/{id}', [LayoutRequestController::class, 'closeRequest'])
    ->middleware(['auth', 'verified'])
    ->name('requests.close');

Route::post('unclaim/{id}', [LayoutRequestController::class, 'unclaim'])
    ->middleware(['auth', 'verified'])
    ->name('unclaim-request');

// Route::view('profile', 'profile')
//     ->middleware(['auth'])
//     ->name('profile');

Route::get('request-details/{id}', \App\Livewire\RequestDetails::class)
    ->middleware(['auth.redirect', 'verified'])
    ->name('request-details');

// Backward compatibility route for email links
Route::get('requests/{id}', function ($id) {
    return redirect()->route('request-details', $id);
})->middleware(['auth.redirect', 'verified']);

// Broadcasting routes
Broadcast::routes(['middleware' => ['auth']]);

require __DIR__.'/auth.php';
