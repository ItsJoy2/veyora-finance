<?php

namespace App\Service;

use App\Models\AuthOtp;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class AuthService
{
    /**
     * Register a new user.
     */
    public function register(array $data): User
    {
        return DB::transaction(function () use ($data) {

            $referrer = null;

            if (!empty($data['referCode'])) {
                $referrer = User::where(
                    'refer_code',
                    $data['referCode']
                )->first();

                if (!$referrer) {
                    throw ValidationException::withMessages([
                        'referCode' => 'Invalid referral code.',
                    ]);
                }
            }

            $user = User::create([
                'name' => $data['name'],
                'email' => strtolower($data['email']),
                'mobile' => $data['mobile'],
                'country' => $data['country'],
                'country_code' => $data['country_code'],
                'refer_by' => $referrer?->id,
                'password' => Hash::make($data['password']),
                'is_active' => false,
                'is_block' => false,
            ]);

            $this->sendOtp($user, 'email_verification');

            return $user;
        });
    }

    /**
     * Login user.
     */
    public function login(array $data): User
    {
        $credentials = [
            'email' => strtolower($data['email']),
            'password' => $data['password'],
        ];

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check(
            $credentials['password'],
            $user->password
        )) {
            throw ValidationException::withMessages([
                'email' => 'Invalid email or password.',
            ]);
        }

        if ($user->is_block) {
            throw ValidationException::withMessages([
                'email' => 'Your account is blocked. Please contact admin.',
            ]);
        }

        if (!$user->hasVerifiedEmail()) {
            throw ValidationException::withMessages([
                'email' => 'Please verify your email before logging in.',
            ]);
        }

        Auth::login($user, !empty($data['remember']));

        request()->session()->regenerate();

        Cache::forget('admin_dashboard_data');

        return $user;
    }

    /**
     * Send OTP email.
     */
    public function sendOtp(
        User $user,
        string $purpose = 'email_verification'
    ): void {
        $email = strtolower($user->email);

        $otp = (string) random_int(100000, 999999);

        AuthOtp::updateOrCreate(
            [
                'email' => $email,
                'purpose' => $purpose,
            ],
            [
                'otp_hash' => Hash::make($otp),
                'attempts' => 0,
                'expires_at' => now()->addMinutes(10),
            ]
        );

        $isPasswordReset = $purpose === 'password_reset';

        $view = $isPasswordReset
            ? 'emails.password-reset-otp'
            : 'emails.email-verification-otp';

        $subject = $isPasswordReset
            ? 'Password Reset Code - Veyora Finance'
            : 'Verify Your Email - Veyora Finance';

        Mail::send($view, [
            'user' => $user,
            'otp' => $otp,
        ], function ($message) use ($email, $subject) {
            $message->to($email)
                ->subject($subject);
        });
    }

    /**
     * Verify email OTP.
     */
    // public function verifyEmail(string $email, string $otp): void
    // {
    //     $user = User::where('email', strtolower($email))->first();

    //     if (!$user) {
    //         throw ValidationException::withMessages([
    //             'email' => 'User not found.',
    //         ]);
    //     }

    //     if ($user->hasVerifiedEmail()) {
    //         throw ValidationException::withMessages([
    //             'email' => 'Email already verified.',
    //         ]);
    //     }

    //     $this->verifyOtp($email, $otp, 'email_verification');

    //     $user->markEmailAsVerified();

    //     Cache::forget('admin_dashboard_data');
    // }

    /**
 * Verify email OTP.
 */
    public function verifyEmail(string $email, string $otp): void
    {
        $user = User::where('email', strtolower($email))->first();

        if (!$user) {
            throw ValidationException::withMessages([
                'email' => 'User not found.',
            ]);
        }

        if ($user->hasVerifiedEmail()) {
            throw ValidationException::withMessages([
                'email' => 'Email already verified.',
            ]);
        }

        $this->verifyOtp($email, $otp, 'email_verification');

        DB::transaction(function () use ($user) {
            $user->markEmailAsVerified();

            // Activate account after successful email verification.
            $user->update([
                'is_active' => true,
            ]);
        });

        Cache::forget('admin_dashboard_data');
    }

    /**
     * Verify OTP securely.
     */
    private function verifyOtp(
        string $email,
        string $otp,
        string $purpose
    ): void {
        $record = AuthOtp::where('email', strtolower($email))
            ->where('purpose', $purpose)
            ->first();

        if (!$record) {
            throw ValidationException::withMessages([
                'otp' => 'Invalid or expired verification code.',
            ]);
        }

        if ($record->expires_at->isPast()) {
            $record->delete();

            throw ValidationException::withMessages([
                'otp' => 'Verification code has expired.',
            ]);
        }

        if ($record->attempts >= 5) {
            $record->delete();

            throw ValidationException::withMessages([
                'otp' => 'Too many incorrect attempts. Request a new OTP.',
            ]);
        }

        if (!Hash::check($otp, $record->otp_hash)) {
            $record->increment('attempts');

            throw ValidationException::withMessages([
                'otp' => 'Incorrect verification code.',
            ]);
        }

        $record->delete();
    }

    /**
     * Resend verification OTP.
     */
    public function resendVerificationOtp(string $email): void
    {
        $user = User::where('email', strtolower($email))->first();

        if (!$user) {
            throw ValidationException::withMessages([
                'email' => 'User not found.',
            ]);
        }

        if ($user->hasVerifiedEmail()) {
            throw ValidationException::withMessages([
                'email' => 'Email is already verified.',
            ]);
        }

        $this->sendOtp($user, 'email_verification');
    }

    /**
     * Send password reset OTP.
     */
    public function sendPasswordResetOtp(string $email): void
    {
        $user = User::where('email', strtolower($email))->first();

        if (!$user) {
            throw ValidationException::withMessages([
                'email' => 'No account found with this email.',
            ]);
        }

        $this->sendOtp($user, 'password_reset');
    }

    /**
     * Reset password using OTP.
     */
    // public function resetPassword(
    //     string $email,
    //     string $otp,
    //     string $password
    // ): void {
    //     $user = User::where('email', strtolower($email))->first();

    //     if (!$user) {
    //         throw ValidationException::withMessages([
    //             'email' => 'User not found.',
    //         ]);
    //     }

    //     DB::transaction(function () use ($user, $email, $otp, $password) {

    //         $this->verifyOtp($email, $otp, 'password_reset');

    //         $user->update([
    //             'password' => Hash::make($password),
    //         ]);

    //         // Invalidate other active sessions/tokens if applicable.
    //     });
    // }

    /**
     * Update authenticated user password.
     */
    public function updatePassword(
        User $user,
        string $oldPassword,
        string $newPassword
    ): void {
        if (!Hash::check($oldPassword, $user->password)) {
            throw ValidationException::withMessages([
                'old_password' => 'Current password is incorrect.',
            ]);
        }

        $user->update([
            'password' => Hash::make($newPassword),
        ]);
    }

    /**
     * Update profile.
     */
    public function updateProfile(User $user, array $data): void
    {
        $user->update([
            'name' => $data['name'],
            'mobile' => $data['mobile'],
        ]);
    }

    /**
     * Verify password reset OTP.
     */
    public function verifyPasswordResetOtp(
        string $email,
        string $otp
    ): void {
        $user = User::where('email', strtolower($email))->first();

        if (!$user) {
            throw ValidationException::withMessages([
                'email' => 'Invalid or expired password reset request.',
            ]);
        }

        if ($user->is_block) {
            throw ValidationException::withMessages([
                'email' => 'Your account is blocked. Please contact admin.',
            ]);
        }

        $this->verifyOtp(
            strtolower($email),
            $otp,
            'password_reset'
        );
    }

    /**
     * Update password after OTP verification.
     */
    public function completePasswordReset(
        string $email,
        string $password
    ): void {
        $user = User::where('email', strtolower($email))->first();

        if (!$user) {
            throw ValidationException::withMessages([
                'email' => 'User not found.',
            ]);
        }

        if ($user->is_block) {
            throw ValidationException::withMessages([
                'email' => 'Your account is blocked.',
            ]);
        }

        $user->update([
            'password' => Hash::make($password),
        ]);
    }
}