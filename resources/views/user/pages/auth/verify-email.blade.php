@extends('user.layouts.app', ['layout' => 'guest'])

@section('title', 'Verify email')

@section('content')
<main class="auth">

    <section class="side d-none d-lg-flex">
        <a class="brand" href="{{ route('home') }}">
            <img class="logo-full"
                 src="{{ asset('assets/user/img/logo.png') }}"
                 alt="Veyora Global">

            <img class="logo-mark"
                 src="{{ asset('assets/user/img/logo-mark.png') }}"
                 alt="Veyora Global">
        </a>

        <div>
            <h2 class="display-5">
                Your portfolio, in one private place.
            </h2>

            <p class="text-secondary">
                Investing carries risk, including loss of capital.
            </p>
        </div>

        <span></span>
    </section>

    <section class="d-flex flex-column align-items-center justify-content-center p-3">

        <a class="brand d-lg-none mb-4" href="{{ route('home') }}">
            <img class="logo-full"
                 src="{{ asset('assets/user/img/logo.png') }}"
                 alt="Veyora Global">

            <img class="logo-mark"
                 src="{{ asset('assets/user/img/logo-mark.png') }}"
                 alt="Veyora Global">
        </a>

        <div class="card w-100">
            <div class="card-body p-4">

                <div class="d-flex justify-content-between gap-2">
                    <h1 class="h2">Verify your email</h1>

                    <button type="button"
                            class="theme-switch"
                            data-theme-toggle
                            role="switch"
                            aria-checked="true"
                            aria-label="Dark mode">

                        <span class="knob">
                            <i class="bi bi-sun-fill"></i>
                            <i class="bi bi-moon-stars-fill"></i>
                        </span>

                    </button>
                </div>

                <p class="text-secondary">
                    Enter the 6-digit verification code sent to your email.
                </p>

                {{-- Verification form --}}
                <form class="v-form"
                      method="POST"
                      action="{{ route('user.auth.verify-email.submit') }}"
                      id="verifyForm"
                      data-backend-form>

                    @csrf

                    {{-- Email --}}
                    <div class="mb-3">

                        <label class="form-label" for="email">
                            Email address
                        </label>

                        <input type="email"
                               class="form-control @error('email') is-invalid @enderror"
                               id="email"
                               name="email"
                               value="{{ old('email', session('email')) }}"
                               autocomplete="email"
                               required @readonly(true)>

                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    {{-- Hidden OTP value for backend --}}
                    <input type="hidden"
                           name="otp"
                           id="otp"
                           value="{{ old('otp') }}">

                    {{-- OTP inputs --}}
                    <div class="mb-2">

                        <label class="form-label">
                            Verification code
                        </label>

                        <div class="otp" id="otpInputs">

                            @for ($i = 1; $i <= 6; $i++)

                                <input
                                    class="form-control text-center fs-4"
                                    type="text"
                                    inputmode="numeric"
                                    pattern="[0-9]"
                                    maxlength="1"
                                    required
                                    aria-label="Digit {{ $i }} of 6"
                                    autocomplete="{{ $i === 1 ? 'one-time-code' : 'off' }}"
                                >

                            @endfor

                        </div>

                        <div class="invalid-feedback d-block mt-2"
                             id="otpError"
                             style="display:none !important;">

                            Enter all 6 digits.

                        </div>

                        @error('otp')
                            <div class="text-danger small mt-2">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="form-text">
                            The code is valid for a limited time.
                        </div>

                    </div>

                    {{-- Verify button --}}
                    <button type="submit"
                            class="btn btn-gold w-100 py-2 mt-3"
                            id="verifyBtn">

                        Verify email

                    </button>

                </form>

                {{-- Resend OTP form --}}
                <form method="POST"
                      action="{{ route('user.auth.resend-otp') }}"
                      id="resendForm"
                      class="text-center mt-3">

                    @csrf

                    <input type="hidden"
                           name="email"
                           id="resendEmail"
                           value="{{ old('email', session('email')) }}">

                    <button type="submit"
                            class="btn btn-link p-0"
                            id="resend"
                            disabled>

                        Resend code in 60s

                    </button>

                </form>

                <p class="text-center mt-3 mb-0">
                    <a href="{{ route('user.auth.login') }}">
                        Back to sign in
                    </a>
                </p>

            </div>
        </div>

    </section>

</main>


{{-- OTP functionality --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const otpInputs = document.querySelectorAll('#otpInputs input');

    const otpHidden = document.getElementById('otp');

    const verifyForm = document.getElementById('verifyForm');

    const otpError = document.getElementById('otpError');

    const resendBtn = document.getElementById('resend');

    const resendForm = document.getElementById('resendForm');

    const emailInput = document.getElementById('email');

    const resendEmail = document.getElementById('resendEmail');

    let countdown = 60;

    let timer = null;


    // Sync OTP digits with hidden input
    function updateOTP() {

        let otp = '';

        otpInputs.forEach(input => {
            otp += input.value;
        });

        otpHidden.value = otp;

        return otp;
    }


    // Restore old OTP after validation error
    const oldOTP = otpHidden.value;

    if (oldOTP.length === 6) {

        otpInputs.forEach((input, index) => {
            input.value = oldOTP[index] || '';
        });

    }


    // OTP input handling
    otpInputs.forEach((input, index) => {

        input.addEventListener('input', function () {

            this.value = this.value.replace(/[^0-9]/g, '').slice(-1);

            updateOTP();

            otpError.style.display = 'none';

            // Move to next input
            if (this.value && index < 5) {
                otpInputs[index + 1].focus();
            }

        });


        // Backspace navigation
        input.addEventListener('keydown', function (e) {

            if (e.key === 'Backspace' && !this.value && index > 0) {

                otpInputs[index - 1].focus();

            }

            if (e.key === 'ArrowLeft' && index > 0) {

                otpInputs[index - 1].focus();

            }

            if (e.key === 'ArrowRight' && index < 5) {

                otpInputs[index + 1].focus();

            }

        });


        // Paste complete OTP
        input.addEventListener('paste', function (e) {

            e.preventDefault();

            const pastedData = (
                e.clipboardData || window.clipboardData
            ).getData('text');

            const digits = pastedData.replace(/\D/g, '').slice(0, 6);

            digits.split('').forEach((digit, i) => {

                if (otpInputs[i]) {
                    otpInputs[i].value = digit;
                }

            });

            updateOTP();

            const nextIndex = Math.min(digits.length, 5);

            otpInputs[nextIndex].focus();

        });

    });


    // Form submission validation
    verifyForm.addEventListener('submit', function (e) {

        const otp = updateOTP();

        if (otp.length !== 6) {

            e.preventDefault();

            otpError.style.display = 'block';

            otpInputs[0].focus();

            return false;

        }

    });


    // Countdown timer
    function startCountdown() {

        clearInterval(timer);

        countdown = 60;

        resendBtn.disabled = true;

        resendBtn.textContent = `Resend code in ${countdown}s`;

        timer = setInterval(function () {

            countdown--;

            if (countdown <= 0) {

                clearInterval(timer);

                resendBtn.disabled = false;

                resendBtn.textContent = 'Resend verification code';

            } else {

                resendBtn.textContent = `Resend code in ${countdown}s`;

            }

        }, 1000);

    }


    // Keep resend email synchronized
    emailInput.addEventListener('input', function () {

        resendEmail.value = this.value;

    });


    // Resend form validation
    resendForm.addEventListener('submit', function (e) {

        if (resendBtn.disabled) {

            e.preventDefault();

            return false;

        }

        if (!emailInput.value.trim()) {

            e.preventDefault();

            emailInput.focus();

            return false;

        }

        resendEmail.value = emailInput.value;

        // Prevent repeated requests while submitting
        resendBtn.disabled = true;

        resendBtn.textContent = 'Sending code...';

    });


    // Start initial countdown
    startCountdown();


    // Focus first OTP input
    if (!oldOTP) {
        otpInputs[0].focus();
    }

});
</script>

@endsection