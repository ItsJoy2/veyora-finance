@extends('user.layouts.app', ['layout' => 'guest'])

@section('title', 'Set a New Password')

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
                A fresh start for your financial journey.
            </h2>

            <p class="text-secondary">
                Create a strong password to keep your portfolio secure.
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
                    <h1 class="h2">Set a new password</h1>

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
                    Your email has been verified. Choose a new password for your account.
                </p>

                <form class="v-form"
                      method="POST"
                      action="{{ route('user.auth.reset-password.submit') }}"
                      data-backend-form>

                    @csrf

                    <div class="mb-3">
                        <label class="form-label" for="password">
                            New password
                        </label>

                        <div class="input-group has-validation">
                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>

                            <input type="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   id="password"
                                   name="password"
                                   autocomplete="new-password"
                                   minlength="8"
                                   placeholder="Minimum 8 characters"
                                   required>

                            <button type="button"
                                    class="btn btn-soft"
                                    data-eye="password"
                                    aria-label="Show password">
                                <i class="bi bi-eye"></i>
                            </button>

                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="password_confirmation">
                            Confirm password
                        </label>

                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>

                            <input type="password"
                                   class="form-control"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   autocomplete="new-password"
                                   minlength="8"
                                   placeholder="Confirm new password"
                                   required>

                            <button type="button"
                                    class="btn btn-soft"
                                    data-eye="password_confirmation"
                                    aria-label="Show password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                            class="btn btn-gold w-100 py-2">
                        Update password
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
@endsection