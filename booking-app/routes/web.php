<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\VerificationController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

// Auth: Register / Login
Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);

Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Email verification
Route::get('email/verify', [VerificationController::class, 'notice'])->name('verification.notice');
Route::get('email/verify/{id}/{hash}', [VerificationController::class, 'verify'])
    ->middleware(['signed'])
    ->name('verification.verify');
Route::post('email/resend', [VerificationController::class, 'resend'])->name('verification.resend');
Route::post('email/auto-verify', [VerificationController::class, 'autoVerify'])->name('verification.auto-verify');

Route::middleware(['auth','verified'])->group(function () {
    // Dashboard route: show booking list when logged in
    Route::get('/dashboard', [BookingController::class, 'list'])->name('dashboard');
    Route::get('/booking', [BookingController::class,'create'])->name('booking.create');
    Route::get('/booking/list', [BookingController::class,'list'])->name('booking.list');
    Route::post('/booking', [BookingController::class,'store'])->name('booking.store');
});