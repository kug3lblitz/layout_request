<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->middleware('guest')->name('welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('claimed-requests', 'claimed-requests')
    ->middleware(['auth', 'verified'])
    ->name('claimed-requests');

Route::view('new-request', 'new-request')
    ->middleware(['auth', 'verified'])
    ->name('new-request');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
