<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      data-bs-theme="dark">

<head>
    @include('user.layouts.partials.__styles')
</head>

<body>

    @if (($layout ?? 'dashboard') === 'dashboard')

        <div class="app-shell">

            @include('user.layouts.partials.__sidebar')

            <div class="main">

                @include('user.layouts.partials.__header')

                <main class="container-fluid p-3 p-lg-4 main-content">
                    @yield('content')
                </main>

                @include('user.layouts.partials.__footer')

            </div>

        </div>

    @else

        @yield('content')

    @endif

    {{-- Global Toast Notifications --}}
    @include('user.layouts.components.__toasts')

    {{-- Global Confirmation Modal --}}
    @include('user.layouts.components.__confirmation-modal')

    {{-- Global Scripts --}}
    @include('user.layouts.partials.__scripts')

</body>
</html>