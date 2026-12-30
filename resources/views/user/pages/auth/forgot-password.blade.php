
@extends('user.layouts.app', ['layout' => 'guest'])

@section('title', 'Forgot password')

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
                    <h1 class="h2">Forgot password</h1>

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
                    Enter your registered email to receive a 6-digit reset code.
                </p>

                <form class="v-form"
                      method="POST"
                      action="{{ route('user.auth.forgot-password.submit') }}"
                      data-backend-form>

                    @csrf

                    <div class="mb-3">
                        <label class="form-label" for="email">
                            Email
                        </label>

                        <div class="input-group has-validation">
                            <span class="input-group-text">
                                <i class="bi bi-envelope"></i>
                            </span>

                            <input type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   autocomplete="email"
                                   placeholder="example@email.com"
                                   required>

                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit"
                            class="btn btn-gold w-100 py-2">
                        Send reset code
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
