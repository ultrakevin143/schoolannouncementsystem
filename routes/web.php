<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('announcements.index');
});

// Public announcement routes
Route::get('/announcements', [App\Http\Controllers\AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/announcements/{announcement}', [App\Http\Controllers\AnnouncementController::class, 'show'])->name('announcements.show');

// Authentication routes
Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

// Admin routes (fully secured via auth middleware)
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::resource('announcements', App\Http\Controllers\Admin\AnnouncementController::class)->except(['show']);
});
