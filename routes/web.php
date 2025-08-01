<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\Auth\MobileAuthController;

use App\Http\Controllers\Auth\OtpLoginController;

Route::get('/login', [OtpLoginController::class, 'showLoginForm'])->name('login');
Route::post('/send-otp', [OtpLoginController::class, 'sendOtp'])->name('send.otp');
Route::get('/verify-otp', [OtpLoginController::class, 'showVerifyForm'])->name('verify.otp.form');
Route::post('/verify-otp', [OtpLoginController::class, 'verifyOtp'])->name('verify.otp');
Route::post('/logout', [OtpLoginController::class, 'logout'])->name('logout');


Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});



// Route::get('/mobile-login', [MobileAuthController::class, 'showLoginForm'])->name('mobile.login.form');
// Route::post('/send-otp', [MobileAuthController::class, 'sendOtp'])->name('otp.send');

// Route::get('/verify-otp', [MobileAuthController::class, 'showVerifyOtpForm'])->name('otp.verify.form');
// Route::post('/verify-otp', [MobileAuthController::class, 'verifyOtp'])->name('otp.verify');

// Route::post('/logout', [MobileAuthController::class, 'logout'])->name('logout');




require __DIR__.'/auth.php';
