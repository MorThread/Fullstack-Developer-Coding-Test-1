<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// This is the welcome page route
Route::get('/', function () {
    return view('welcome');
});

// This is the dashboard route, restricted to authenticated users
Route::view('/dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// This group handles all the CRUD routes for profiles,
// ensuring only logged-in users can access them.
Route::middleware('auth')->group(function () {
    Route::resource('profiles', ProfileController::class);
});

require __DIR__.'/auth.php';