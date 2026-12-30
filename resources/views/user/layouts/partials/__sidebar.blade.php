<aside class="sidebar offcanvas-lg offcanvas-start" id="sidebar" tabindex="-1"
       aria-label="Main menu">

    <div class="side-head d-flex justify-content-between align-items-center px-3">
        <a class="brand" href="{{ route('home') }}">
            <img class="logo-full" src="{{ asset('assets/user/img/logo.png') }}" alt="Veyora Global">
            <img class="logo-mark" src="{{ asset('assets/user/img/logo-mark.png') }}" alt="Veyora Global">
        </a>

        <button class="btn-close d-lg-none"
                data-bs-dismiss="offcanvas"
                data-bs-target="#sidebar"
                aria-label="Close"></button>
    </div>

    <nav class="side-nav px-2 pb-3" id="sideMenu">

        {{-- MAIN --}}
        <div class="group label">Main</div>

        <ul class="list-unstyled mb-0">
            <li>
                <a class="side-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}"
                   href="{{ route('user.dashboard') }}"
                   title="Dashboard overview">
                    <i class="bi bi-speedometer2"></i>
                    <span class="label">Dashboard</span>
                </a>
            </li>

            {{-- INVESTMENTS --}}
            <li>
                <a class="side-link"
                   href="#m1"
                   data-bs-toggle="collapse"
                   role="button"
                   aria-expanded="{{ request()->routeIs('user.investments.*', 'user.packages.*') ? 'true' : 'false' }}"
                   aria-controls="m1"
                   title="Investments">
                    <i class="bi bi-graph-up-arrow"></i>
                    <span class="label">Investments</span>
                    <i class="bi bi-chevron-right chev"></i>
                </a>

                <ul class="collapse sub list-unstyled {{ request()->routeIs('user.investments.*', 'user.packages.*') ? 'show' : '' }}"
                    id="m1"
                    data-bs-parent="#sideMenu">

                    <li>
                        <a class="side-link {{ request()->routeIs('user.investments.index') ? 'active' : '' }}"
                           href="{{ route('user.investments.index') }}">
                            Investment history
                        </a>
                    </li>

                    <li>
                        <a class="side-link {{ request()->routeIs('user.packages.index') ? 'active' : '' }}"
                           href="{{ route('user.packages.index') }}">
                            Invest now
                        </a>
                    </li>
                </ul>
            </li>

            {{-- WALLET & FINANCE --}}
            <li>
                <a class="side-link {{ request()->routeIs('user.transactions.*') ? 'active' : '' }}"
                href="{{ route('user.transactions.index') }}"
                title="Transactions">
                    <i class="bi bi-wallet2"></i>
                    <span class="label">Transactions</span>
                </a>
            </li>
        </ul>

        {{-- USERS & SYSTEM --}}

        <ul class="list-unstyled mb-0">

            {{-- USERS / NETWORK --}}
            <li>
                <a class="side-link"
                   href="#m3"
                   data-bs-toggle="collapse"
                   role="button"
                   aria-expanded="false"
                   aria-controls="m3"
                   title="Users / network">
                    <i class="bi bi-people"></i>
                    <span class="label">Network</span>
                    <i class="bi bi-chevron-right chev"></i>
                </a>

                <ul class="collapse sub list-unstyled"
                    id="m3"
                    data-bs-parent="#sideMenu">

                    <li>
                        <a class="side-link {{ request()->routeIs('user.referrals.*') ? 'active' : '' }}"
                        href="{{ route('user.referrals.index') }}"
                        title="My Referrals">
                            <span class="label">My Referrals</span>
                        </a>
                    </li>

                    <li>
                        <a class="side-link" href="#">KYC verification</a>
                    </li>
                </ul>
            </li>

            {{-- SETTINGS --}}
            <li>
                <a class="side-link"
                   href="#m5"
                   data-bs-toggle="collapse"
                   role="button"
                   aria-expanded="false"
                   aria-controls="m5"
                   title="Settings">
                    <i class="bi bi-gear"></i>
                    <span class="label">Settings</span>
                    <i class="bi bi-chevron-right chev"></i>
                </a>

                <ul class="collapse sub list-unstyled"
                    id="m5"
                    data-bs-parent="#sideMenu">

                    <li>
                        <a class="side-link" href="#">Profile</a>
                    </li>
                </ul>
            </li>
        </ul>

    </nav>
</aside>
