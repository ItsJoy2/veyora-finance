<?php

use App\Http\Controllers\User\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('user')->name('user.auth.')->middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'loginPage'])->name('login');

    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');

    // Registration
    Route::get('/register', [AuthController::class, 'registerPage'])->name('register');

    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.submit');

    // Email verification
    Route::get('/verify-email', [AuthController::class, 'verifyEmailPage'])->name('verify-email');

    Route::post('/verify-email', [AuthController::class, 'verifyEmail'])->middleware('throttle:5,1')->name('verify-email.submit');

    Route::post('/resend-verification-otp', [AuthController::class,'resendVerificationOtp'])->middleware('throttle:3,1')->name('resend-otp');

    // Forgot password
    Route::get('/forgot-password', [AuthController::class,'forgotPasswordPage',])->name('forgot-password');

    Route::post('/forgot-password', [AuthController::class,'sendPasswordResetOtp',])->middleware('throttle:3,1')->name('forgot-password.submit');

    Route::get('/verify-reset-otp', [AuthController::class,'verifyResetOtpPage',])->name('verify-reset-otp');

    Route::post('/verify-reset-otp', [AuthController::class,'verifyResetOtp',])->middleware('throttle:5,1')->name('verify-reset-otp.submit');

    Route::get('/reset-password', [AuthController::class,'resetPasswordPage',])->name('reset-password');
    Route::post('/reset-password', [AuthController::class,'resetPassword',])->middleware('throttle:5,1')->name('reset-password.submit');
});

Route::prefix('user')->name('user.')->middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [AuthController::class, 'profilePage'])->name('profile');

    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

    // Password
    Route::get('/update-password', [AuthController::class, 'passwordPage'])->name('password');

    Route::put('/update-password', [AuthController::class, 'updatePassword'])->name('password.update');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});