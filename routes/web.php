<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\RsvpController;
use App\Http\Controllers\WeddingController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

// ---------- Public ----------
Route::get('/', [WeddingController::class, 'index'])->name('home');
Route::get('/wedding.ics', [WeddingController::class, 'calendar'])->name('calendar');
Route::post('/rsvp', [RsvpController::class, 'store'])->middleware('throttle:8,1')->name('rsvp.store');

// ---------- Admin ----------
Route::prefix('admin')->group(function () {
    Route::get('login', [AdminController::class, 'loginForm'])->name('admin.login');
    Route::post('login', [AdminController::class, 'login'])->middleware('throttle:6,1')->name('admin.login.post');

    Route::middleware(EnsureAdmin::class)->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.index');
        Route::get('export', [AdminController::class, 'export'])->name('admin.export');
        Route::post('logout', [AdminController::class, 'logout'])->name('admin.logout');
        Route::get('rsvps/{rsvp}/edit', [AdminController::class, 'edit'])->name('admin.edit');
        Route::put('rsvps/{rsvp}', [AdminController::class, 'update'])->name('admin.update');
        Route::delete('rsvps/{rsvp}', [AdminController::class, 'destroy'])->name('admin.destroy');
    });
});
