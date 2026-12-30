@extends('user.layouts.app', ['layout' => 'guest'])

@section('title', 'Verify Reset Code')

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
                Secure access starts with you.
            </h2>

            <p class="text-secondary">
                Verify your identity to securely recover access to your portfolio.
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
                    <h1 class="h2">Verify reset code</h1>

                    <button type="button"
                            class="theme-switch"
                            data-theme-toggle
                            role="switch"
                            aria-checked="true"
                            aria-label="Toggle theme">
                        <span class="knob">
                            <i class="bi bi-sun-fill"></i>
                            <i class="bi bi-moon-stars-fill"></i>
                        </span>
                    </button>
                </div>

                <p class="text-secondary">
                    Enter the 6-digit code sent to your registered email address.
                </p>

                <form class="v-form"
                      method="POST"
                      action="{{ route('user.auth.verify-reset-otp.submit') }}"
                      id="verifyResetForm"
                      data-backend-form>

                    @csrf

                    <div class="mb-3">
                        <label class="form-label" for="email">
                            Email address
                        </label>

                        <input type="email"
                               class="form-control @error('email') is-invalid @enderror"
                               id="email"
                               name="email"
                               value="{{ old('email', session('password_reset_email')) }}"
                               autocomplete="email"
                               readonly
                               required>

                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <input type="hidden"
                           name="otp"
                           id="otp"
                           value="{{ old('otp') }}">

                    <div class="mb-2">
                        <label class="form-label">
                            Password reset code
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
                            Your reset code is valid for 10 minutes.
                        </div>
                    </div>

                    <button type="submit"
                            class="btn btn-gold w-100 py-2 mt-3"
                            id="verifyBtn">
                        Verify code
                    </button>

                </form>

                <form method="POST"
                      action="{{ route('user.auth.forgot-password.submit') }}"
                      id="resendForm"
                      class="text-center mt-3">

                    @csrf

                    <input type="hidden"
                           name="email"
                           value="{{ session('password_reset_email') }}">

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

<script>
document.addEventListener('DOMContentLoaded', function () {
    const otpInputs = document.querySelectorAll('#otpInputs input');
    const otpHidden = document.getElementById('otp');
    const verifyForm = document.getElementById('verifyResetForm');
    const otpError = document.getElementById('otpError');
    const resendBtn = document.getElementById('resend');
    const resendForm = document.getElementById('resendForm');

    let countdown = 60;
    let timer = null;

    function updateOTP() {
        const otp = Array.from(otpInputs)
            .map(input => input.value)
            .join('');

        otpHidden.value = otp;

        return otp;
    }

    const oldOTP = otpHidden.value;

    if (oldOTP.length === 6) {
        otpInputs.forEach((input, index) => {
            input.value = oldOTP[index] || '';
        });
    }

    otpInputs.forEach((input, index) => {
        input.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '').slice(-1);

            updateOTP();
            otpError.style.display = 'none';

            if (this.value && index < 5) {
                otpInputs[index + 1].focus();
            }
        });

        input.addEventListener('keydown', function (event) {
            if (event.key === 'Backspace' && !this.value && index > 0) {
                otpInputs[index - 1].focus();
            }

            if (event.key === 'ArrowLeft' && index > 0) {
                otpInputs[index - 1].focus();
            }

            if (event.key === 'ArrowRight' && index < 5) {
                otpInputs[index + 1].focus();
            }
        });

        input.addEventListener('paste', function (event) {
            event.preventDefault();

            const pastedData = (
                event.clipboardData || window.clipboardData
            ).getData('text');

            const digits = pastedData.replace(/\D/g, '').slice(0, 6);

            digits.split('').forEach((digit, i) => {
                if (otpInputs[i]) {
                    otpInputs[i].value = digit;
                }
            });

            updateOTP();

            otpInputs[Math.min(digits.length, 5)].focus();
        });
    });

    verifyForm.addEventListener('submit', function (event) {
        const otp = updateOTP();

        if (otp.length !== 6) {
            event.preventDefault();
            otpError.style.display = 'block';
            otpInputs[0].focus();
        }
    });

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
                resendBtn.textContent = 'Resend reset code';
            } else {
                resendBtn.textContent = `Resend code in ${countdown}s`;
            }
        }, 1000);
    }

    resendForm.addEventListener('submit', function (event) {
        if (resendBtn.disabled) {
            event.preventDefault();
        }
    });

    startCountdown();

    if (!oldOTP) {
        otpInputs[0].focus();
    }
});
</script>
@endsection