<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// ---- Publiek ----
Route::view('/', 'home')->name('home');
Route::view('/info', 'info')->name('info');
Route::view('/privacy', 'privacy')->name('privacy');
Route::get('/contact', [ContactController::class, 'toon'])->name('contact');
Route::post('/contact', [ContactController::class, 'verzend'])->middleware('throttle:5,1')->name('contact.verzend');

Route::get('/dashboard', [GameController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
