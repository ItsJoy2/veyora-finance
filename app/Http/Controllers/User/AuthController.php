<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Service\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(
        protected AuthService $authService
    ) {}

    /**
     * Login page.
     */
    public function loginPage(): View
    {
        return view('user.pages.auth.login');
    }

    /**
     * Login.
     */
    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $this->authService->login($validated);

        return redirect()->intended('/dashboard')
            ->with('success', 'Welcome back!');
    }

    /**
     * Registration page.
     */
    public function registerPage(): View
    {
        return view('user.pages.auth.register');
    }

    /**
     * Register.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'mobile' => ['required', 'string', 'min:10', 'max:15'],
            'country_code' => ['required', 'string', 'max:10'],
            'country' => ['required', 'string', 'max:90'],
            'referCode' => ['nullable', 'string', 'max:8'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = $this->authService->register($validated);

        return redirect()->route('user.auth.verify-email')
            ->with('email', $user->email)
            ->with('success', 'Registration successful! Check your email for the verification OTP.');
    }

    /**
     * Email verification page.
     */
    public function verifyEmailPage(Request $request): View|RedirectResponse
    {
        $email = session('email');

        if (!$email) {
            return redirect()->route('user.auth.login')
                ->with('error', 'Please register or request email verification.');
        }

        return view('user.pages.auth.verify-email', compact('email'));
    }

    /**
     * Verify email OTP.
     */
    public function verifyEmail(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'digits:6'],
        ]);

        $this->authService->verifyEmail(
            $validated['email'],
            $validated['otp']
        );

        return redirect()->route('user.auth.login')
            ->with('success', 'Email verified successfully. You can now login.');
    }

    /**
     * Resend email OTP.
     */
    public function resendVerificationOtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $this->authService->resendVerificationOtp(
            $validated['email']
        );

        return back()->with(
            'success',
            'A new verification OTP has been sent to your email.'
        );
    }

    /**
     * Forgot password page.
     */
    public function forgotPasswordPage(): View
    {
        return view('user.pages.auth.forgot-password');
    }

    /**
     * Send password reset OTP.
     */
    public function sendPasswordResetOtp(
        Request $request
    ): RedirectResponse {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $email = strtolower($validated['email']);

        $this->authService->sendPasswordResetOtp($email);

        // Clear previous reset verification.
        $request->session()->forget([
            'password_reset_verified_email',
            'password_reset_verified_at',
        ]);

        // Keep email throughout the reset process.
        $request->session()->put('password_reset_email', $email);

        return redirect()
            ->route('user.auth.verify-reset-otp')
            ->with(
                'success',
                'A password reset code has been sent to your email.'
            );
    }

    /**
     * Show password reset OTP page.
     */
    public function verifyResetOtpPage(
        Request $request
    ): View|RedirectResponse {
        $email = $request->session()->get('password_reset_email');

        if (!$email) {
            return redirect()
                ->route('user.auth.forgot-password')
                ->withErrors([
                    'email' => 'Please request a password reset code first.',
                ]);
        }

        return view('user.pages.auth.verify-reset-otp', compact('email'));
    }

    /**
     * Verify password reset OTP.
     */
    public function verifyResetOtp(
        Request $request
    ): RedirectResponse {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'otp' => ['required', 'digits:6'],
        ]);

        $email = strtolower($validated['email']);

        $sessionEmail = strtolower(
            (string) $request->session()->get('password_reset_email')
        );

        if (!$sessionEmail || !hash_equals($sessionEmail, $email)) {
            return redirect()
                ->route('user.auth.forgot-password')
                ->withErrors([
                    'email' => 'Invalid password reset session. Please request a new code.',
                ]);
        }

        $this->authService->verifyPasswordResetOtp(
            $email,
            $validated['otp']
        );

        // OTP verified successfully.
        $request->session()->put([
            'password_reset_verified_email' => $email,
            'password_reset_verified_at' => now()->timestamp,
        ]);

        return redirect()
            ->route('user.auth.reset-password')
            ->with(
                'success',
                'Email verified successfully. You can now set a new password.'
            );
    }

    /**
     * Show reset password page.
     */
    public function resetPasswordPage(
        Request $request
    ): View|RedirectResponse {
        if (!$this->hasValidPasswordResetSession($request)) {
            $request->session()->forget([
                'password_reset_email',
                'password_reset_verified_email',
                'password_reset_verified_at',
            ]);

            return redirect()
                ->route('user.auth.forgot-password')
                ->withErrors([
                    'email' => 'Your reset session has expired. Please request a new code.',
                ]);
        }

        $email = $request->session()->get('password_reset_verified_email');

        return view('user.pages.auth.reset-password', compact('email'));
    }

    /**
     * Reset password after OTP verification.
     */
    public function resetPassword(
        Request $request
    ): RedirectResponse {
        if (!$this->hasValidPasswordResetSession($request)) {
            $request->session()->forget([
                'password_reset_email',
                'password_reset_verified_email',
                'password_reset_verified_at',
            ]);

            return redirect()
                ->route('user.auth.forgot-password')
                ->withErrors([
                    'email' => 'Your reset session has expired. Please request a new code.',
                ]);
        }

        $validated = $request->validate([
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        $email = $request->session()->get(
            'password_reset_verified_email'
        );

        $this->authService->completePasswordReset(
            $email,
            $validated['password']
        );

        $request->session()->forget([
            'password_reset_email',
            'password_reset_verified_email',
            'password_reset_verified_at',
        ]);

        return redirect()
            ->route('user.auth.login')
            ->with(
                'success',
                'Password updated successfully. Please sign in.'
            );
    }

    /**
     * Check password reset session validity.
     */
    private function hasValidPasswordResetSession(
        Request $request
    ): bool {
        $email = $request->session()->get(
            'password_reset_verified_email'
        );

        $verifiedAt = $request->session()->get(
            'password_reset_verified_at'
        );

        if (!$email || !$verifiedAt) {
            return false;
        }

        return now()->timestamp <= ((int) $verifiedAt + 600);
    }

    /**
     * Authenticated user profile page.
     */
    public function profilePage(Request $request): View
    {
        return view('user.pages.auth.profile', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update profile.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'mobile' => ['required', 'string', 'min:10', 'max:15'],
        ]);

        $this->authService->updateProfile(
            $request->user(),
            $validated
        );

        return back()->with('success', 'Profile updated successfully.');
    }

    /**
     * Password update page.
     */
    public function passwordPage(): View
    {
        return view('user.pages.auth.update-password');
    }

    /**
     * Update password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'old_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $this->authService->updatePassword(
            $request->user(),
            $validated['old_password'],
            $validated['password']
        );

        return back()->with('success', 'Password updated successfully.');
    }

    /**
     * Logout.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('user.auth.login')
            ->with('success', 'You have logged out successfully.');
    }
}