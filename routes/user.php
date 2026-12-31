
<?php

use App\Http\Controllers\User\AuthController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\PackageController;
use App\Http\Controllers\User\ReferralController;
use App\Http\Controllers\User\TransactionController;
use Illuminate\Support\Facades\Route;


Route::get('/session-check', function () {
    session()->put('session_test', 'veyora-working');

    return response()->json([
        'session_id' => session()->getId(),
        'session_value' => session()->get('session_test'),
        'csrf_token' => csrf_token(),
    ]);
});
Route::get('/cookie-check', function () {
    return response('Cookie test')
        ->cookie(
            'veyora_test',
            'cookie-working',
            120,
            '/',
            'veyora.finance',
            true,
            true,
            false,
            'lax'
        );
});

    Route::get('/', fn () => view('user.index'))->name('home');

    Route::get('/login', function () {
        return redirect()->route('user.auth.login');
    });

    Route::prefix('user')->name('user.auth.')->middleware('guest')->group(function () {

        // Login
        Route::get('/login', [AuthController::class, 'loginPage'])->name('login');

        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');

        // Registration
        Route::get('/register', [AuthController::class, 'registerPage'])->name('register');

        Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.submit');

        // Email Verification
        Route::get('/verify-email', [AuthController::class, 'verifyEmailPage'])->name('verify-email');

        Route::post('/verify-email', [AuthController::class, 'verifyEmail'])->middleware('throttle:5,1')->name('verify-email.submit');

        Route::post('/resend-verification-otp', [AuthController::class, 'resendVerificationOtp'])->middleware('throttle:3,1')->name('resend-otp');

        // Forgot Password
        Route::get('/forgot-password', [AuthController::class, 'forgotPasswordPage'])->name('forgot-password');

        Route::post('/forgot-password', [AuthController::class, 'sendPasswordResetOtp'])->middleware('throttle:3,1')->name('forgot-password.submit');

        // Verify Reset OTP
        Route::get('/verify-reset-otp', [AuthController::class, 'verifyResetOtpPage'])->name('verify-reset-otp');

        Route::post('/verify-reset-otp', [AuthController::class, 'verifyResetOtp'])->middleware('throttle:5,1')->name('verify-reset-otp.submit');

        // Reset Password
        Route::get('/reset-password', [AuthController::class, 'resetPasswordPage'])->name('reset-password');

        Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:5,1')->name('reset-password.submit');
    });


    Route::prefix('user')->name('user.')->middleware('auth')->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Profile
        Route::get('/profile', [AuthController::class, 'profilePage'])
            ->name('profile');

        Route::put('/profile', [AuthController::class, 'updateProfile'])
            ->name('profile.update');

        // Password
        Route::get('/update-password', [AuthController::class, 'passwordPage'])
            ->name('password');

        Route::put('/update-password', [AuthController::class, 'updatePassword'])
            ->name('password.update');

        // Logout
        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');


        // Packages
        Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
        Route::post('/packages/purchase', [PackageController::class, 'purchase'])->middleware('throttle:5,1')->name('packages.purchase');

        // Investments
        Route::get('/investments', [PackageController::class, 'history'])->name('investments.index');
        Route::post('/investments/{investor}/cancel', [PackageController::class, 'cancel'])->middleware('throttle:5,1')->name('investments.cancel');


        // Transactions
        Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::post('/transactions/transfer', [TransactionController::class, 'transfer'])->middleware('throttle:5,1')->name('transactions.transfer');
        Route::post('/transactions/withdraw', [TransactionController::class, 'withdraw'])->middleware('throttle:3,1')->name('transactions.withdraw');

        Route::get('/referrals', [ReferralController::class, 'index'])->name('referrals.index');
    });
