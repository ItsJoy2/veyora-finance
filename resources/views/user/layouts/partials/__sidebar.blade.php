<aside class="sidebar offcanvas-lg offcanvas-start" id="sidebar" tabindex="-1"
    aria-label="Main menu">
    <div class="side-head d-flex justify-content-between align-items-center px-3">
        <a class="brand" href="{{ route('home') }}">
            <img class="logo-full" src="{{ asset('assets/user/img/logo.png') }}" alt="Veyora Global">
            <img class="logo-mark" src="{{ asset('assets/user/img/logo-mark.png') }}" alt="Veyora Global">
        </a>
        <button class="btn-close d-lg-none" data-bs-dismiss="offcanvas"
            data-bs-target="#sidebar" aria-label="Close"></button>
    </div>
    <nav class="side-nav px-2 pb-3" id="sideMenu">
        <!-- DYNAMIC: Loop starts here (menu) -->
        <div class="group label">Main</div>
        <a class="side-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}" title="Dashboard overview">
            <i class="bi bi-speedometer2"></i>
            <span class="label">Dashboard overview</span>
        </a>
        <a class="side-link" href="#" title="Reports & analytics">
            <i class="bi bi-bar-chart"></i>
            <span class="label">Reports & analytics</span>
        </a>
        <div class="group label">Investments &amp; finance</div>
        <button class="side-link" data-bs-toggle="collapse" data-bs-target="#m1"
            aria-expanded="false" title="Investments">
            <i class="bi bi-graph-up-arrow"></i>
            <span class="label">Investments</span>
            <i class="bi bi-chevron-right chev"></i>
        </button>
        <div class="collapse sub" id="m1" data-bs-parent="#sideMenu">
            <a class="side-link" href="#">Active plans</a>
            <a class="side-link" href="#">Investment history</a>
            <a class="side-link" href="#">Invest now</a>
        </div>
        <button class="side-link" data-bs-toggle="collapse" data-bs-target="#m2"
            aria-expanded="false" title="Wallet & finance">
            <i class="bi bi-wallet2"></i>
            <span class="label">Wallet & finance</span>
            <i class="bi bi-chevron-right chev"></i>
        </button>
        <div class="collapse sub {{ request()->routeIs('user.transactions') ? 'show' : '' }}" id="m2" data-bs-parent="#sideMenu">
            <a class="side-link" href="#">Deposit funds</a>
            <a class="side-link" href="#">Withdraw request</a>
            <a class="side-link {{ request()->routeIs('user.transactions') ? 'active' : '' }}" href="{{ route('user.transactions') }}">Transactions</a>
        </div>
        <div class="group label">Users &amp; system</div>
        <button class="side-link" data-bs-toggle="collapse" data-bs-target="#m3"
            aria-expanded="false" title="Users / network">
            <i class="bi bi-people"></i>
            <span class="label">Users / network</span>
            <i class="bi bi-chevron-right chev"></i>
        </button>
        <div class="collapse sub {{ request()->routeIs('user.users') ? 'show' : '' }}" id="m3" data-bs-parent="#sideMenu">
            <a class="side-link {{ request()->routeIs('user.users') ? 'active' : '' }}" href="{{ route('user.users') }}">All investors</a>
            <a class="side-link" href="#">Referral tree</a>
            <a class="side-link" href="#">KYC verification</a>
        </div>
        <button class="side-link" data-bs-toggle="collapse" data-bs-target="#m5"
            aria-expanded="false" title="Settings">
            <i class="bi bi-gear"></i>
            <span class="label">Settings</span>
            <i class="bi bi-chevron-right chev"></i>
        </button>
        <div class="collapse sub" id="m5" data-bs-parent="#sideMenu">
            <a class="side-link" href="#">Profile</a>
            <a class="side-link" href="#">Security / 2FA</a>
            <a class="side-link" href="#">System settings</a>
        </div>
        <!-- DYNAMIC: Loop ends here -->
    </nav>
</aside>
