<header class="topbar d-flex align-items-center gap-2 p-2 px-lg-4">
    <button class="btn btn-soft" id="sideToggle" aria-label="Toggle sidebar">
        <i class="bi bi-list"></i>
    </button>
    {{-- <div class="search d-none d-md-block">
        <input type="search" id="quickSearch" class="form-control pill"
            placeholder="Search transactions" aria-label="Search transactions">
        <kbd>Ctrl K</kbd>
    </div> --}}
    <div class="ms-auto d-flex gap-2">
        <div class="dropdown">
            <button class="btn btn-soft position-relative" data-bs-toggle="dropdown"
                aria-label="Notifications">
                <i class="bi bi-bell"></i>
                <span class="ping"></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item" href="#">New deposit received</a>
                </li>
                <li>
                    <a class="dropdown-item" href="#">KYC awaiting review</a>
                </li>
                <li>
                    <a class="dropdown-item" href="#">Withdrawal requested</a>
                </li>
            </ul>
        </div>
        <button type="button" class="theme-switch" data-theme-toggle role="switch"
            aria-checked="true" aria-label="Dark mode">
            <span class="knob">
                <i class="bi bi-sun-fill"></i>
                <i class="bi bi-moon-stars-fill"></i>
            </span>
        </button>
        <div class="dropdown">
            <button class="btn btn-soft position-relative" data-bs-toggle="dropdown"
                aria-label="Account">
                <span class="avatar">{{ collect(explode(' ', auth()->user()->name ?? 'Veyora Global'))->map(fn ($part) => strtoupper(substr($part, 0, 1)))->take(2)->join('') }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item" href="#">Profile</a>
                </li>
                <li>
                    <a class="dropdown-item" href="#">Security</a>
                </li>
                <li>
                    <form method="POST" action="{{ route('user.logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">Sign out</button>
                            </form>
                </li>
            </ul>
        </div>
    </div>
</header>
