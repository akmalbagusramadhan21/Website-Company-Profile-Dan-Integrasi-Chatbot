<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ChatbotController;

Route::get('/', fn () => view('pages.home'));
Route::get('/services', fn () => view('pages.services'));

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/booking', fn () => view('pages.booking'));
    Route::post('/booking', [BookingController::class, 'store'])->middleware('throttle:10,1');

    Route::get('/user', [UserController::class, 'index']);
    Route::get('/invoice/{booking}', [InvoiceController::class, 'download']);
});

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin');
    Route::get('/export', [AdminController::class, 'export']);
    Route::patch('/status/{id}/{status}', [AdminController::class, 'updateStatusAjax']);
    Route::post('/status/{id}/{status}', [AdminController::class, 'updateStatus']);
});

Route::middleware('guest')->group(function () {
    Route::post('/chatbot', [ChatbotController::class, 'chat'])->middleware('throttle:20,1');
});

require __DIR__.'/auth.php';
