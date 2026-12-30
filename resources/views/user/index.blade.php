@extends('user.layouts.app', ['layout' => 'guest'])

@section('title', 'Veyora Global')

@section('content')
<nav class="navbar navbar-expand-lg sticky-top glass" id="nav">
    <div class="container">
        <a class="brand" href="{{ route('home') }}">
            <img class="logo-full" src="{{ asset('user/assets/img/logo.png') }}" alt="Veyora Global">
            <img class="logo-mark" src="{{ asset('user/assets/img/logo-mark.png') }}" alt="Veyora Global">
        </a>
        <div class="d-flex gap-2 order-lg-3">
            <button type="button" class="theme-switch" data-theme-toggle role="switch"
                aria-checked="true" aria-label="Dark mode">
                <span class="knob">
                    <i class="bi bi-sun-fill"></i>
                    <i class="bi bi-moon-stars-fill"></i>
                </span>
            </button>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu"
                aria-label="Menu">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
        <div class="collapse navbar-collapse" id="menu">
            <div class="navbar-nav mx-auto">
                <a class="nav-link" href="#plans">Plans</a>
                <a class="nav-link" href="#calculator">Calculator</a>
                <a class="nav-link" href="#how">How it works</a>
                <a class="nav-link" href="#security">Security</a>
            </div>
            <div class="d-flex gap-2 me-lg-2">
                <a class="btn btn-outline-gold" href="{{ route('user.auth.login') }}">Login</a>
                <a class="btn btn-gold" href="{{ route('user.auth.register') }}">Get started</a>
            </div>
        </div>
    </div>
</nav>
<header class="hero">
    <div class="container">
        <div class="carousel slide carousel-fade" id="slider" data-bs-interval="6000">
            <!-- DYNAMIC: Loop starts here (slides) -->
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-6 reveal">
                            <h1>Your wealth, with a global view</h1>
                            <p class="lead text-secondary my-3">Follow plans, deposits and
                                returns from one private dashboard.</p>
                            <div>
                                <a class="btn btn-gold btn-lg me-2 mb-2" href="#plans">View
                                    plans</a>
                                <a class="btn btn-soft btn-lg mb-2" href="#calculator">
                                    Estimate returns</a>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="visual">
                                <svg viewBox="0 0 400 400" role="img"
                                    aria-label="Global wealth globe">
                                    <defs>
                                        <linearGradient id="g0" x2="1" y2="1">
                                            <stop stop-color="#C9A54C" />
                                            <stop offset=".5" stop-color="#C9A54C" />
                                            <stop offset="1" stop-color="#C9A54C" />
                                        </linearGradient>
                                    </defs>
                                    <circle cx="200" cy="200" r="130" fill="#c9a54c14" />
                                    <g fill="none" stroke="url(#g0)" stroke-width="2">
                                        <circle cx="200" cy="200" r="130" />
                                        <ellipse cx="200" cy="200" rx="62" ry="130" />
                                        <ellipse cx="200" cy="200" rx="130" ry="48" />
                                        <path d="M200 70V330M70 200H330" />
                                        <ellipse cx="200" cy="200" rx="185" ry="66"
                                            transform="rotate(-22 200 200)"
                                            stroke-dasharray="5 9" />
                                    </g>
                                    <g fill="url(#g0)">
                                        <circle cx="145" cy="155" r="7" />
                                        <circle cx="260" cy="200" r="7" />
                                        <circle cx="200" cy="290" r="7" />
                                    </g>
                                </svg>
                                <div class="chip c1">
                                    <strong class="num text-gold">+$12,450</strong>
                                    <br>Live profit
                                </div>
                                <div class="chip c2">
                                    <strong class="num text-gold">18.4%</strong>
                                    <br>Avg. APY
                                </div>
                                <div class="chip c3">
                                    <strong class="num text-gold">24/7</strong>
                                    <br>Secured
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-6 reveal">
                            <h2>Every figure, clear at a glance</h2>
                            <p class="lead text-secondary my-3">Track portfolio growth and
                                each transaction as it happens.</p>
                            <div>
                                <a class="btn btn-gold btn-lg me-2 mb-2" href="#plans">View
                                    plans</a>
                                <a class="btn btn-soft btn-lg mb-2" href="#calculator">
                                    Estimate returns</a>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="visual">
                                <svg viewBox="0 0 400 400" role="img"
                                    aria-label="Portfolio dashboard illustration">
                                    <defs>
                                        <linearGradient id="g1" x2="1" y2="1">
                                            <stop stop-color="#C9A54C" />
                                            <stop offset=".5" stop-color="#C9A54C" />
                                            <stop offset="1" stop-color="#C9A54C" />
                                        </linearGradient>
                                    </defs>
                                    <rect x="35" y="65" width="330" height="270" rx="24"
                                        fill="#111A2E" stroke="url(#g1)" />
                                    <path
                                        d="M60 250L110 225L150 238L200 180L245 195L340 115V305H60Z"
                                        fill="url(#g1)" opacity=".2" />
                                    <path
                                        d="M60 250L110 225L150 238L200 180L245 195L340 115"
                                        fill="none" stroke="url(#g1)" stroke-width="2" />
                                    <g fill="url(#g1)">
                                        <rect x="60" y="92" width="110" height="14"
                                            rx="7" />
                                        <rect x="60" y="117" width="70" height="8" rx="4"
                                            opacity=".5" />
                                        <circle cx="340" cy="115" r="7" />
                                    </g>
                                </svg>
                                <div class="chip c1">
                                    <strong class="num text-gold">+$12,450</strong>
                                    <br>Live profit
                                </div>
                                <div class="chip c2">
                                    <strong class="num text-gold">18.4%</strong>
                                    <br>Avg. APY
                                </div>
                                <div class="chip c3">
                                    <strong class="num text-gold">24/7</strong>
                                    <br>Secured
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-6 reveal">
                            <h2>Protection built into your account</h2>
                            <p class="lead text-secondary my-3">Identity checks and
                                two-factor sign-in guard your requests.</p>
                            <div>
                                <a class="btn btn-gold btn-lg me-2 mb-2" href="#plans">View
                                    plans</a>
                                <a class="btn btn-soft btn-lg mb-2" href="#calculator">
                                    Estimate returns</a>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="visual">
                                <svg viewBox="0 0 400 400" role="img"
                                    aria-label="Security shield">
                                    <defs>
                                        <linearGradient id="g2" x2="1" y2="1">
                                            <stop stop-color="#C9A54C" />
                                            <stop offset=".5" stop-color="#C9A54C" />
                                            <stop offset="1" stop-color="#C9A54C" />
                                        </linearGradient>
                                    </defs>
                                    <circle cx="200" cy="200" r="170" fill="none"
                                        stroke="url(#g2)" stroke-width="2" opacity=".35"
                                        stroke-dasharray="3 10" />
                                    <path
                                        d="M200 55L320 100V200C320 275 265 325 200 350C135 325 80 275 80 200V100Z"
                                        fill="#111A2E" stroke="url(#g2)" stroke-width="4" />
                                    <path d="M145 200L185 240L260 160" fill="none"
                                        stroke="url(#g2)" stroke-width="2"
                                        style="stroke-width:16;stroke-linecap:round" />
                                </svg>
                                <div class="chip c1">
                                    <strong class="num text-gold">+$12,450</strong>
                                    <br>Live profit
                                </div>
                                <div class="chip c2">
                                    <strong class="num text-gold">18.4%</strong>
                                    <br>Avg. APY
                                </div>
                                <div class="chip c3">
                                    <strong class="num text-gold">24/7</strong>
                                    <br>Secured
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!-- DYNAMIC: Loop ends here -->
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#slider" data-bs-slide-to="0"
                    aria-label="Slide 1" class=active></button>
                <button type="button" data-bs-target="#slider" data-bs-slide-to="1"
                    aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#slider" data-bs-slide-to="2"
                    aria-label="Slide 3"></button>
            </div>
        </div><!-- DYNAMIC: publish only verified figures -->
        <div class="row g-3 mt-5">
            <div class="col-sm-4">
                <div class="stat">
                    <strong class="fs-3">$250M</strong>
                    <div class="text-secondary">Assets under management</div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="stat">
                    <strong class="fs-3">12,000</strong>
                    <div class="text-secondary">Active investors</div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="stat">
                    <strong class="fs-3">40</strong>
                    <div class="text-secondary">Countries</div>
                </div>
            </div>
        </div>
        <small class="text-secondary">Sample figures for layout only.</small>
    </div>
</header>
<!-- DYNAMIC: list only the countries you actually serve -->
<div class="ticker" aria-label="Countries">
    <div class="ticker-track">
        <ul>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/bd.svg"
                    width="24" height="18" alt="">Bangladesh
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/us.svg"
                    width="24" height="18" alt="">United States
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/gb.svg"
                    width="24" height="18" alt="">United Kingdom
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/ae.svg"
                    width="24" height="18" alt="">UAE
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/sa.svg"
                    width="24" height="18" alt="">Saudi Arabia
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/sg.svg"
                    width="24" height="18" alt="">Singapore
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/my.svg"
                    width="24" height="18" alt="">Malaysia
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/in.svg"
                    width="24" height="18" alt="">India
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/cn.svg"
                    width="24" height="18" alt="">China
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/jp.svg"
                    width="24" height="18" alt="">Japan
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/de.svg"
                    width="24" height="18" alt="">Germany
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/fr.svg"
                    width="24" height="18" alt="">France
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/ca.svg"
                    width="24" height="18" alt="">Canada
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/au.svg"
                    width="24" height="18" alt="">Australia
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/ch.svg"
                    width="24" height="18" alt="">Switzerland
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/tr.svg"
                    width="24" height="18" alt="">Turkey
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/bd.svg"
                    width="24" height="18" alt="">Bangladesh
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/us.svg"
                    width="24" height="18" alt="">United States
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/gb.svg"
                    width="24" height="18" alt="">United Kingdom
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/ae.svg"
                    width="24" height="18" alt="">UAE
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/sa.svg"
                    width="24" height="18" alt="">Saudi Arabia
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/sg.svg"
                    width="24" height="18" alt="">Singapore
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/my.svg"
                    width="24" height="18" alt="">Malaysia
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/in.svg"
                    width="24" height="18" alt="">India
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/cn.svg"
                    width="24" height="18" alt="">China
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/jp.svg"
                    width="24" height="18" alt="">Japan
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/de.svg"
                    width="24" height="18" alt="">Germany
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/fr.svg"
                    width="24" height="18" alt="">France
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/ca.svg"
                    width="24" height="18" alt="">Canada
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/au.svg"
                    width="24" height="18" alt="">Australia
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/ch.svg"
                    width="24" height="18" alt="">Switzerland
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/tr.svg"
                    width="24" height="18" alt="">Turkey
            </li>
        </ul>
        <ul aria-hidden="true">
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/bd.svg"
                    width="24" height="18" alt="">Bangladesh
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/us.svg"
                    width="24" height="18" alt="">United States
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/gb.svg"
                    width="24" height="18" alt="">United Kingdom
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/ae.svg"
                    width="24" height="18" alt="">UAE
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/sa.svg"
                    width="24" height="18" alt="">Saudi Arabia
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/sg.svg"
                    width="24" height="18" alt="">Singapore
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/my.svg"
                    width="24" height="18" alt="">Malaysia
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/in.svg"
                    width="24" height="18" alt="">India
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/cn.svg"
                    width="24" height="18" alt="">China
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/jp.svg"
                    width="24" height="18" alt="">Japan
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/de.svg"
                    width="24" height="18" alt="">Germany
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/fr.svg"
                    width="24" height="18" alt="">France
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/ca.svg"
                    width="24" height="18" alt="">Canada
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/au.svg"
                    width="24" height="18" alt="">Australia
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/ch.svg"
                    width="24" height="18" alt="">Switzerland
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/tr.svg"
                    width="24" height="18" alt="">Turkey
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/bd.svg"
                    width="24" height="18" alt="">Bangladesh
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/us.svg"
                    width="24" height="18" alt="">United States
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/gb.svg"
                    width="24" height="18" alt="">United Kingdom
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/ae.svg"
                    width="24" height="18" alt="">UAE
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/sa.svg"
                    width="24" height="18" alt="">Saudi Arabia
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/sg.svg"
                    width="24" height="18" alt="">Singapore
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/my.svg"
                    width="24" height="18" alt="">Malaysia
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/in.svg"
                    width="24" height="18" alt="">India
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/cn.svg"
                    width="24" height="18" alt="">China
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/jp.svg"
                    width="24" height="18" alt="">Japan
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/de.svg"
                    width="24" height="18" alt="">Germany
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/fr.svg"
                    width="24" height="18" alt="">France
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/ca.svg"
                    width="24" height="18" alt="">Canada
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/au.svg"
                    width="24" height="18" alt="">Australia
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/ch.svg"
                    width="24" height="18" alt="">Switzerland
            </li>
            <li>
                <img src="https://cdn.jsdelivr.net/npm/flag-icons@7.2.3/flags/4x3/tr.svg"
                    width="24" height="18" alt="">Turkey
            </li>
        </ul>
    </div>
</div>
<main>
    <section class="section alt" id="plans">
        <div class="container">
            <header class="sec-head">
                <span class="eyebrow">Investment plans</span>
                <h2>Choose your plan</h2>
                <p>Compare minimum amounts and illustrative rates. Returns are never
                    guaranteed.</p>
            </header>
            <div class="row g-4">
                <!-- DYNAMIC: Loop starts here (plans) -->
                <div class="col-md-4">
                    <div class="card lift plan h-100">
                        <div class="card-body p-4 d-flex flex-column">
                            <h3>Starter</h3>
                            <p class="display-6 text-gold mt-3 mb-0">0.8%</p>
                            <p class="text-secondary">Illustrative monthly rate, not
                                guaranteed</p>
                            <p>Minimum $500</p>
                            <a class="btn btn-outline-gold mt-auto" href="#">Choose Starter
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card lift plan h-100 featured">
                        <div class="card-body p-4 d-flex flex-column">
                            <h3>Gold Growth</h3>
                            <span class='badge text-bg-warning align-self-start'>Most
                                popular</span>
                            <p class="display-6 text-gold mt-3 mb-0">1.2%</p>
                            <p class="text-secondary">Illustrative monthly rate, not
                                guaranteed</p>
                            <p>Minimum $5,000</p>
                            <a class="btn btn-gold mt-auto" href="#">Choose Gold Growth</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card lift plan h-100">
                        <div class="card-body p-4 d-flex flex-column">
                            <h3>Platinum Global</h3>
                            <p class="display-6 text-gold mt-3 mb-0">1.5%</p>
                            <p class="text-secondary">Illustrative monthly rate, not
                                guaranteed</p>
                            <p>Minimum $25,000</p>
                            <a class="btn btn-outline-gold mt-auto" href="#">Choose Platinum
                                Global</a>
                        </div>
                    </div>
                </div>
                <!-- DYNAMIC: Loop ends here -->
            </div>
        </div>
    </section>
    <section class="section" id="calculator">
        <div class="container">
            <header class="sec-head">
                <span class="eyebrow">Calculator</span>
                <h2>Estimate your return</h2>
                <p>Adjust the amount, plan and term to see an illustration.</p>
            </header>
            <div class="card col-lg-10 mx-auto">
                <div class="card-body p-4">
                    <div class="row g-3 mt-1">
                        <div class="col-md-4">
                            <label class="form-label" for="amount">Amount (USD)</label>
                            <input class="form-control" type="number" id="amount"
                                value="5000" min="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="plan">Plan</label>
                            <select class="form-select" id="plan">
                                <option value="0.8">Starter (0.8%)</option>
                                <option value="1.2">Gold Growth (1.2%)</option>
                                <option value="1.5">Platinum Global (1.5%)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="months">Term: <span
                                    id="monthsOut">12</span> months</label>
                            <input class="form-range" type="range" id="months" min="1"
                                max="36" value="12">
                        </div>
                    </div>
                    <p class="fs-4 mt-3 mb-1" aria-live="polite">Estimated profit <strong
                            class="text-gold" id="profit"></strong>, total <strong
                            id="total"></strong>
                    </p>
                    <small class="text-secondary">Illustration only. Actual results vary and
                        you can lose money.</small>
                </div>
            </div>
        </div>
    </section>
    <section class="section alt" id="how">
        <div class="container">
            <header class="sec-head">
                <span class="eyebrow">Getting started</span>
                <h2>How it works</h2>
                <p>Three steps from sign-up to your first withdrawal request.</p>
            </header>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card lift h-100">
                        <div class="card-body p-4">
                            <i class="bi bi-person-check fs-2 text-gold"></i>
                            <h3 class="h4 mt-2">1. Verify your identity</h3>
                            <p class="text-secondary">Create an account and complete KYC.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card lift h-100">
                        <div class="card-body p-4">
                            <i class="bi bi-wallet2 fs-2 text-gold"></i>
                            <h3 class="h4 mt-2">2. Fund and choose</h3>
                            <p class="text-secondary">Deposit funds and select a plan.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card lift h-100">
                        <div class="card-body p-4">
                            <i class="bi bi-graph-up fs-2 text-gold"></i>
                            <h3 class="h4 mt-2">3. Track and withdraw</h3>
                            <p class="text-secondary">Monitor activity and submit withdrawal
                                requests.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="section" id="security">
        <div class="container">
            <header class="sec-head">
                <span class="eyebrow">Trust and safety</span>
                <h2>Account security</h2>
                <p>Safeguards around sign-in, data and withdrawals.</p>
            </header>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card lift h-100">
                        <div class="card-body p-4">
                            <i class="bi bi-shield-lock fs-2 text-gold"></i>
                            <h3 class="h4 mt-2">Two-factor sign-in</h3>
                            <p class="text-secondary">Add a second check to your account.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card lift h-100">
                        <div class="card-body p-4">
                            <i class="bi bi-lock fs-2 text-gold"></i>
                            <h3 class="h4 mt-2">Encrypted connections</h3>
                            <p class="text-secondary">Serve every page over HTTPS.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card lift h-100">
                        <div class="card-body p-4">
                            <i class="bi bi-person-vcard fs-2 text-gold"></i>
                            <h3 class="h4 mt-2">Identity checks</h3>
                            <p class="text-secondary">Withdrawals follow KYC review.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<footer class="section alt">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <a class="brand" href="{{ route('home') }}">
                    <img class="logo-full" src="{{ asset('user/assets/img/logo.png') }}" alt="Veyora Global">
                    <img class="logo-mark" src="{{ asset('user/assets/img/logo-mark.png') }}"
                        alt="Veyora Global">
                </a>
                <p class="text-secondary mt-3">Capital at risk. Past performance does not
                    predict future returns.</p>
            </div>
            <div class="col-md-2 d-flex flex-column">
                <a href="#plans">Plans</a>
                <a href="#">Terms</a>
                <a href="#">Privacy</a>
                <a href="#">Risk disclosure</a>
            </div>
            <div class="col-md-4"><!-- DYNAMIC: set action and CSRF token -->
                <form method="post" action="#">
                    @csrf
                    <label class="form-label" for="email">Newsletter</label>
                    <div class="input-group">
                        <input class="form-control" type="email" id="email" name="email"
                            placeholder="Email address" required>
                        <button class="btn btn-gold">Subscribe</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</footer>

@endsection
