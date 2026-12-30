
@extends('user.layouts.app', ['layout' => 'guest'])

@section('title', 'Sign in')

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
                Welcome back to your financial journey.
            </h2>

            <p class="text-secondary">
                Sign in to access your portfolio, track your investments,
                and stay connected with your financial goals.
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
                    <h1 class="h2">Welcome back</h1>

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
                    Sign in to your Veyora Global account.
                </p>

                <form class="v-form"
                      method="POST"
                      action="{{ route('user.auth.login.submit') }}"
                      data-backend-form>

                    @csrf

                    {{-- Email --}}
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

                    {{-- Password --}}
                    <div class="mb-3">
                        <label class="form-label" for="password">
                            Password
                        </label>

                        <div class="input-group has-validation">
                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>

                            <input type="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   id="password"
                                   name="password"
                                   autocomplete="current-password"
                                   placeholder="Enter your password"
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

                    {{-- Remember and forgot --}}
                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div class="form-check">
                            <input class="form-check-input"
                                   type="checkbox"
                                   id="remember"
                                   name="remember"
                                   value="1"
                                   {{ old('remember') ? 'checked' : '' }}>

                            <label class="form-check-label" for="remember">
                                Remember me
                            </label>
                        </div>

                        <a href="{{ route('user.auth.forgot-password') }}">
                            Forgot password?
                        </a>

                    </div>

                    <button type="submit"
                            class="btn btn-gold w-100 py-2">
                        Sign in
                    </button>

                </form>

                <p class="text-center mt-3 mb-0">
                    Don't have an account?
                    <a href="{{ route('user.auth.register') }}">
                        Create account
                    </a>
                </p>

            </div>
        </div>
    </section>
</main>
@endsection
