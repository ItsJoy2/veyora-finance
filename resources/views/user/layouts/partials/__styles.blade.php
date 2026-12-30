<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Dashboard') | {{ config('app.name', 'Veyora Global') }}</title>

{{-- Inline theme script: runs before CSS, no external file dependency. --}}
<script>
    (function () {
        var root = document.documentElement;
        var theme = 'dark';
        try { theme = localStorage.getItem('veyora-theme') === 'light' ? 'light' : 'dark'; } catch (e) {}
        root.setAttribute('data-bs-theme', theme);

        document.addEventListener('click', function (event) {
            if (!event.target.closest('[data-theme-toggle]')) return;
            var next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-bs-theme', next);
            try { localStorage.setItem('veyora-theme', next); } catch (e) {}
            document.querySelectorAll('.theme-switch').forEach(function (button) {
                button.setAttribute('aria-checked', next === 'dark');
            });
            document.dispatchEvent(new Event('themechange'));
        });
    })();
</script>

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700&family=Plus+Jakarta+Sans:wght@400;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.0/css/buttons.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.3/css/responsive.bootstrap5.min.css">
<link rel="stylesheet" href="{{ asset('assets/user/css/style.css') }}">

<style>
    /* Global Toast */
    .global-toast {
        min-width: 320px;
        max-width: 420px;
        border-radius: 12px;
        background: var(--bs-body-bg);
        color: var(--bs-body-color);
    }

    .global-toast-success {
        border-left: 4px solid #198754 !important;
    }

    .global-toast-error {
        border-left: 4px solid #dc3545 !important;
    }

    .global-toast-success .toast-icon {
        color: #198754;
    }

    .global-toast-error .toast-icon {
        color: #dc3545;
    }

    .global-toast .toast-icon {
        font-size: 1.4rem;
        line-height: 1;
    }

    .global-toast .toast-body {
        overflow-wrap: anywhere;
    }

    /* Confirmation Modal */
    #globalConfirmationModal .modal-content {
        background: var(--bs-body-bg);
        color: var(--bs-body-color);
        border-radius: 16px;
    }

    .confirmation-icon {
        width: 64px;
        height: 64px;
        margin-inline: auto;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: rgba(220, 53, 69, .10);
        color: #dc3545;
        font-size: 1.7rem;
    }

    @media (max-width: 575.98px) {
        .global-toast {
            min-width: 0;
            width: calc(100vw - 32px);
        }
    }
</style>

@stack('styles')
