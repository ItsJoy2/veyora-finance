<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CronController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\Admin\KycController;
use App\Http\Controllers\Admin\CodesController;
use App\Http\Controllers\Admin\PlansController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\DepositController;
use App\Http\Controllers\Admin\WithdrawController;
use App\Http\Controllers\Admin\TransactionsController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\GeneralSettingsController;
use App\Http\Controllers\Admin\LevelCommissionController;
use App\Http\Controllers\Admin\TransferSettingController;
use App\Http\Controllers\Admin\WithdrawSettingsController;
use App\Http\Controllers\Admin\ReferralsSettingsController;
use App\Http\Controllers\User\AuthController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\PackageController;
use App\Http\Controllers\User\ReferralController;
use App\Http\Controllers\User\TransactionController;



Route::get('admin/dashboard',[AdminDashboardController::class,'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::get('admin-withdraw', [CronController::class, 'UserWalletToAdminWallet']);

Route::middleware('auth')->group(function () {

    //all user
    // Route::get('users', [UsersController::class, 'index'])->name('users.index');
    // Route::post('users/update', [UsersController::class, 'update'])->name('users.update');

Route::resource('users', UsersController::class)->names([
    'index'=>'admin.users.index',
    'show'=>'admin.users.show',
    'update'=>'admin.users.update',
]);

Route::post('users/update-wallet', [UsersController::class,'updateWallet'])->name('admin.users.update.wallet');
Route::post('users/toggle-block/{user}', [UsersController::class,'toggleBlock'])->name('admin.users.toggleBlock');


    // Route::resource('all-plan', PlansController::class);
    Route::resource('all-plan', PlansController::class)->names([
        'index'   => 'admin.all-plan.index',
        'create'  => 'admin.all-plan.create',
        'store'   => 'admin.all-plan.store',
        'show'    => 'admin.all-plan.show',
        'edit'    => 'admin.all-plan.edit',
        'update'  => 'admin.all-plan.update',
        'destroy' => 'admin.all-plan.destroy',
    ]);
    Route::resource('withdraw', WithdrawController::class);
    Route::resource('transactions', TransactionsController::class);
    Route::resource('kyc', KycController::class);
    Route::get('cron', [CronController::class, 'view'])->name('cron');
    Route::post('add-plan', [PlansController::class, 'addPlan'])->name('add-plan');


    //holiday
    Route::get('/holidays', [HolidayController::class, 'index'])->name('holidays.index');
    Route::post('/holidays/toggle', [HolidayController::class, 'toggleStatus'])->name('holidays.toggle');


    Route::get('/withdraws/settings', [WithdrawSettingsController::class, 'index'])->name('withdraw.settings');
    Route::post('/withdraws/settings', [WithdrawSettingsController::class, 'update'])->name('admin.withdraw.settings.update');


    Route::get('ReferralsSettings',[ReferralsSettingsController::class,'index'])->name('ReferralsSettings');
    Route::post('ReferralsSettings',[ReferralsSettingsController::class,'update'])->name('admin.referral.settings.update');


    Route::get('/plan/export', [PlansController::class, 'export'])->name('all-plan.export');
    Route::post('/plan/import', [PlansController::class, 'import'])->name('all-plan.import');

    //deposit
    Route::resource('/deposit', DepositController::class);

    // general Settings

    Route::get('general-settings', [GeneralSettingsController::class, 'index'])->name('admin.general.settings');
    Route::post('general-settings', [GeneralSettingsController::class, 'update'])->name('admin.general.settings.update');

    Route::get('codes', [CodesController::class, 'index'])->name('codes.index');

    // level commission 
    Route::controller(LevelCommissionController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{levelCommission}/edit', 'edit')->name('edit');
        Route::put('/{levelCommission}', 'update')->name('update');
        Route::delete('/{levelCommission}', 'destroy')->name('destroy');
    });

        //transfer settings
    Route::get('/transfer-settings', [TransferSettingController::class, 'index'])
        ->name('admin.transfer.settings');
    Route::post('/transfer-settings/update', [TransferSettingController::class, 'update'])
        ->name('admin.transfer.settings.update');

    Route::get('/investments', [UsersController::class, 'investmentHistory'])->name('admin.investments');

});

require __DIR__.'/auth.php';
// require __DIR__.'/user.php';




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
            null,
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
