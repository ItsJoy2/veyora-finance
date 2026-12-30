@extends('user.layouts.app', ['layout' => 'guest'])

@section('title', 'Create account')

@section('content')
<main class="auth">

    {{-- Left panel --}}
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
                Start building your financial future today.
            </h2>

            <p class="text-secondary">
                Create your Veyora Global account and take the first step
                towards managing your investments in one secure place.
            </p>
        </div>

        <span></span>
    </section>

    {{-- Registration form --}}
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
                    <div>
                        <h1 class="h2">Create account</h1>
                        <p class="text-secondary">
                            It takes about a minute.
                        </p>
                    </div>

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

                <form class="v-form"
                      method="POST"
                      action="{{ route('user.auth.register.submit') }}"
                      data-backend-form>

                    @csrf

                    {{-- Full name --}}
                    <div class="mb-3">
                        <label class="form-label" for="name">
                            Full name
                        </label>

                        <div class="input-group has-validation">
                            <span class="input-group-text">
                                <i class="bi bi-person"></i>
                            </span>

                            <input type="text"
                                   class="form-control @error('name') is-invalid @enderror"
                                   id="name"
                                   name="name"
                                   value="{{ old('name') }}"
                                   autocomplete="name"
                                   placeholder="Your full name"
                                   required>

                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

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

                    {{-- Phone --}}
                    <div class="mb-3">
                        <label class="form-label" for="mobile">
                            Phone
                        </label>

                        <input type="tel"
                               class="form-control @error('mobile') is-invalid @enderror"
                               id="mobile"
                               name="mobile"
                               value="{{ old('mobile') }}"
                               autocomplete="tel"
                               placeholder="Enter phone number"
                               required>

                        <input type="hidden"
                               id="country"
                               name="country"
                               value="{{ old('country', 'Singapore') }}">

                        <input type="hidden"
                               id="country_code"
                               name="country_code"
                               value="{{ old('country_code', '+65') }}">

                        <div class="form-text" id="selectedCountry" hidden>
                            {{ old('country', 'Singapore') }}
                            ({{ old('country_code', '+65') }})
                        </div>

                        @error('mobile')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror

                        @error('country')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror

                        @error('country_code')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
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

                    {{-- Confirm password --}}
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
                                   placeholder="Confirm password"
                                   required>

                            <button type="button"
                                    class="btn btn-soft"
                                    data-eye="password_confirmation"
                                    aria-label="Show password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Referral code --}}
                    <div class="mb-3">
                        <label class="form-label" for="referCode">
                            Referral code (optional)
                        </label>

                        <div class="input-group has-validation">
                            <span class="input-group-text">
                                <i class="bi bi-gift"></i>
                            </span>

                            <input type="text"
                                   class="form-control @error('referCode') is-invalid @enderror"
                                   id="referCode"
                                   name="referCode"
                                   value="{{ old('referCode', request('ref')) }}"
                                   placeholder="Enter referral code">

                            @error('referCode')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    {{-- Terms --}}
                    <div class="form-check mb-3">
                        <input class="form-check-input @error('terms') is-invalid @enderror"
                               type="checkbox"
                               id="terms"
                               name="terms"
                               value="1"
                               {{ old('terms') ? 'checked' : '' }}
                               required>

                        <label class="form-check-label" for="terms">
                            I accept the
                            <a href="#">terms</a>
                            and risk disclosure.
                        </label>

                        @error('terms')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <button type="submit"
                            class="btn btn-gold w-100 py-2">
                        Create account
                    </button>

                </form>

                <p class="text-center mt-3 mb-0">
                    Already registered?
                    <a href="{{ route('user.auth.login') }}">
                        Sign in
                    </a>
                </p>

            </div>
        </div>
    </section>
</main>
@endsection


@push('styles')
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.6.0/build/css/intlTelInput.css">

    <style>
        .iti {
            width: 100%;
        }

        .iti__tel-input {
            width: 100%;
        }

        .iti__country-list {
            z-index: 1055;
        }
    </style>
@endpush


@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.6.0/build/js/intlTelInput.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const phoneInput = document.querySelector('#mobile');
            const countryInput = document.querySelector('#country');
            const countryCodeInput = document.querySelector('#country_code');
            const selectedCountry = document.querySelector('#selectedCountry');

            if (!phoneInput || !window.intlTelInput) {
                return;
            }

            const iti = window.intlTelInput(phoneInput, {
                initialCountry: 'sg',
                separateDialCode: true,
                countrySearch: true,
                showFlags: true,
                formatAsYouType: true,
                strictMode: true,

                loadUtils: () => import(
                    'https://cdn.jsdelivr.net/npm/intl-tel-input@24.6.0/build/js/utils.js'
                ),
            });

            function syncCountry() {

                const data = iti.getSelectedCountryData();

                if (!data || !data.name) {
                    return;
                }

                countryInput.value = data.name;
                countryCodeInput.value = '+' + data.dialCode;

                selectedCountry.textContent =
                    data.name + ' (+' + data.dialCode + ')';
            }

            // Restore previously submitted country, otherwise Singapore.
            const oldCountryName = countryInput.value;
            const oldCode = countryCodeInput.value.replace('+', '');

            const oldCountry = iti.getCountryData().find(country =>
                country.dialCode === oldCode &&
                country.name.toLowerCase() === oldCountryName.toLowerCase()
            );

            if (oldCountry) {
                iti.setCountry(oldCountry.iso2);
            } else {
                iti.setCountry('sg');
            }

            syncCountry();

            phoneInput.addEventListener('countrychange', syncCountry);

        });
    </script>
@endpush
