<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'AksiKita') | AksiKita</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        :root {
            --aksi-red: #C62828;
            --aksi-dark-red: #A51F1F;
            --aksi-light-red: #FFF1F1;
            --aksi-text: #262626;
            --aksi-background: #F0F2F5;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: var(--aksi-text);
            background-color: var(--aksi-background);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background-color: #FFFFFF;
            border-bottom: 1px solid #EEEEEE;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.65rem;
            color: var(--aksi-red);
            transition: color 0.2s ease;
        }

        .navbar-brand:hover {
            color: var(--aksi-dark-red);
        }

        .navbar .nav-link {
            font-weight: 500;
            color: #444444;
            position: relative;
            transition: color 0.2s ease;
        }

        .navbar .nav-link::after {
            content: "";
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 3px;
            background-color: var(--aksi-red);
            border-radius: 5px;
            opacity: 0;
            transform: scaleX(0.65);
            transform-origin: center;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }

        .navbar .nav-link:hover {
            color: var(--aksi-red);
        }

        .navbar .nav-link.active {
            color: var(--aksi-red);
            font-weight: 700;
        }

        .navbar .nav-link.active::after,
        .navbar .nav-link:hover::after,
        .navbar .nav-link:focus-visible::after {
            opacity: 1;
            transform: scaleX(1);
        }

        .navbar .nav-link:focus-visible {
            color: var(--aksi-red);
            outline-color: var(--aksi-red);
        }

        .btn-aksi {
            background-color: var(--aksi-red);
            border-color: var(--aksi-red);
            color: #FFFFFF;
            border-radius: 8px;
            font-weight: 600;
        }

        .btn-aksi:hover,
        .btn-aksi:focus {
            background-color: var(--aksi-dark-red);
            border-color: var(--aksi-dark-red);
            color: #FFFFFF;
        }

        .btn-outline-aksi {
            border: 1px solid var(--aksi-red);
            color: var(--aksi-red);
            border-radius: 8px;
            font-weight: 600;
        }

        .btn-outline-aksi:hover {
            background-color: var(--aksi-red);
            color: #FFFFFF;
        }

        .text-aksi {
            color: var(--aksi-red);
        }

        .bg-aksi-light {
            background-color: var(--aksi-light-red);
        }

        .card {
            border-radius: 12px;
        }

        main {
            flex: 1;
            animation: aksi-page-enter 0.24s ease-out backwards;
        }

        @keyframes aksi-page-enter {
            from {
                opacity: 0;
                transform: translateY(5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        footer {
            background-color: #FFFFFF;
            border-top: 1px solid #EEEEEE;
        }

        .language-switcher {
            display: flex;
            align-items: center;
            gap: 4px;
            padding: 4px;
            border: 1px solid #EEEEEE;
            border-radius: 9px;
            background: #F8F9FA;
        }

        .language-option {
            border: 0;
            background: transparent;
            color: #777777;
            font-size: 0.8rem;
            font-weight: 700;
            padding: 6px 10px;
            border-radius: 6px;
            transition:
                background-color 0.2s ease,
                color 0.2s ease,
                box-shadow 0.2s ease;
        }

        .language-option:hover {
            background-color: #FFE9E9;
            color: var(--aksi-red);
        }

        .language-option.active {
            background-color: var(--aksi-red);
            color: #FFFFFF;
        }

        .language-option.active:hover {
            background-color: var(--aksi-dark-red);
            color: #FFFFFF;
        }

        .language-option:focus-visible {
            outline: 2px solid var(--aksi-red);
            outline-offset: 2px;
        }

        .aksi-back-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: var(--aksi-red);
            font-weight: 600;
            text-decoration: none;
            line-height: 1.3;
            transition: color 0.2s ease;
        }

        .aksi-back-link:hover,
        .aksi-back-link:focus-visible {
            color: var(--aksi-dark-red);
        }

        .aksi-back-icon {
            display: inline-block;
            font-size: 1.4rem;
            font-weight: 500;
            line-height: 1;
        }

        .aksi-back-link + h1,
        .aksi-back-link + h2 {
            margin-top: 12px;
        }

        @media (prefers-reduced-motion: reduce) {
            main {
                animation: none;
            }

            .navbar-brand,
            .navbar .nav-link,
            .navbar .nav-link::after,
            .language-option {
                transition: none;
            }
        }

        @media (max-width: 991px) {
            .navbar .nav-link.active::after {
                bottom: 0;
                width: 45px;
            }

            .navbar .nav-link {
                display: inline-block;
                padding-top: 10px;
                padding-bottom: 10px;
            }

            .navbar-nav {
                padding-top: 15px;
                padding-bottom: 15px;
            }

            .language-switcher {
                width: fit-content;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

@php
    $currentRoute = request()->route()?->getName();

    $isHome = request()->routeIs('home');
    $isActivities = request()->routeIs('activities.*');
    $isOrganizations = request()->routeIs('organizations.*');
    $isLogin = request()->routeIs('login');

    $currentLocale = app()->getLocale();
@endphp

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container py-2">

        <a
            class="navbar-brand"
            href="{{ route('home') }}"
        >
            AksiKita
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div
            class="collapse navbar-collapse"
            id="mainNavbar"
        >
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                @guest

                    <li class="nav-item">
                        <a
                            id="homeNavLink"
                            class="nav-link {{ $isHome ? 'active' : '' }}"
                            href="{{ route('home') }}"
                            @if($isHome)
                                aria-current="page"
                            @endif
                        >
                            {{ __('navigation.home') }}
                        </a>
                    </li>

                    <li class="nav-item">
                        <a
                            class="nav-link {{ $isActivities ? 'active' : '' }}"
                            href="{{ route('activities.index') }}"
                            @if($isActivities)
                                aria-current="page"
                            @endif
                        >
                            {{ __('navigation.activities') }}
                        </a>
                    </li>

                    <li class="nav-item">
                        <a
                            class="nav-link {{ $isOrganizations ? 'active' : '' }}"
                            href="{{ route('organizations.index') }}"
                            @if($isOrganizations)
                                aria-current="page"
                            @endif
                        >
                            {{ __('navigation.organizations') }}
                        </a>
                    </li>

                    <li class="nav-item">
                        <a
                            id="aboutNavLink"
                            class="nav-link"
                            href="{{ route('home') }}#about"
                        >
                            {{ __('navigation.about') }}
                        </a>
                    </li>

                    <li class="nav-item">
                        <a
                            class="btn btn-aksi px-4"
                            href="{{ route('login') }}"
                            @if($isLogin)
                                aria-current="page"
                            @endif
                        >
                            {{ __('navigation.login_register') }}
                        </a>
                    </li>

                @endguest

                @auth

                    @php
                        $role = auth()->user()->role;

                        $dashboardRoute = match ($role) {
                            'volunteer' => 'volunteer.dashboard',
                            'organization' => 'organization.dashboard',
                            'admin' => 'admin.dashboard',
                            default => 'home',
                        };

                        $isDashboard = request()->routeIs(
                            $role . '.*'
                        );
                    @endphp

                    <li class="nav-item">
                        <a
                            class="nav-link {{ $isDashboard ? 'active' : '' }}"
                            href="{{ route($dashboardRoute) }}"
                            @if($isDashboard)
                                aria-current="page"
                            @endif
                        >
                            {{ __('navigation.dashboard') }}
                        </a>
                    </li>

                    @if($role === 'volunteer')

                        <li class="nav-item">
                            <a
                                class="nav-link {{ $isActivities ? 'active' : '' }}"
                                href="{{ route('activities.index') }}"
                                @if($isActivities)
                                    aria-current="page"
                                @endif
                            >
                                {{ __('navigation.activities') }}
                            </a>
                        </li>

                        <li class="nav-item">
                            <a
                                class="nav-link {{ $isOrganizations ? 'active' : '' }}"
                                href="{{ route('organizations.index') }}"
                                @if($isOrganizations)
                                    aria-current="page"
                                @endif
                            >
                                {{ __('navigation.organizations') }}
                            </a>
                        </li>

                    @endif

                    <li class="nav-item">
                        <form
                            action="{{ route('logout') }}"
                            method="POST"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="btn btn-outline-aksi px-3"
                            >
                                {{ __('navigation.logout') }}
                            </button>
                        </form>
                    </li>

                @endauth

                <li class="nav-item">
                    <form
                        action="{{ route('language.switch') }}"
                        method="POST"
                        class="language-switcher"
                        aria-label="{{ __('navigation.language') }}"
                    >
                        @csrf

                        <button
                            type="submit"
                            name="locale"
                            value="id"
                            class="language-option {{ $currentLocale === 'id' ? 'active' : '' }}"
                            aria-label="Bahasa Indonesia"
                            aria-pressed="{{ $currentLocale === 'id' ? 'true' : 'false' }}"
                        >
                            ID
                        </button>

                        <button
                            type="submit"
                            name="locale"
                            value="en"
                            class="language-option {{ $currentLocale === 'en' ? 'active' : '' }}"
                            aria-label="English"
                            aria-pressed="{{ $currentLocale === 'en' ? 'true' : 'false' }}"
                        >
                            EN
                        </button>
                    </form>
                </li>

            </ul>
        </div>
    </div>
</nav>

<main>

    <div class="container mt-3">

        @if(session('success'))

            <div
                class="alert alert-success alert-dismissible fade show"
                role="alert"
            >
                {{ session('success') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"
                ></button>
            </div>

        @endif

        @if($errors->any())

            <div
                class="alert alert-danger alert-dismissible fade show"
                role="alert"
            >
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"
                ></button>
            </div>

        @endif

    </div>

    @yield('content')

</main>

<footer class="py-4 mt-5">
    <div class="container">

        <div class="row gy-3 align-items-center">

            <div class="col-md-6">
                <h5 class="fw-bold text-aksi mb-1">
                    AksiKita
                </h5>

                <p class="text-muted small mb-0">
                    {{ __('navigation.footer_description') }}
                </p>
            </div>

            <div class="col-md-6 text-md-end">

                <p class="small text-muted mb-1">
                    {{ __('navigation.footer_tagline') }}
                </p>

                <p class="small text-muted mb-0">
                    &copy; {{ date('Y') }} AksiKita.
                </p>

            </div>

        </div>

    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

<script>
    function updateActiveNavbar() {
        const homeLink = document.getElementById('homeNavLink');
        const aboutLink = document.getElementById('aboutNavLink');

        if (!homeLink || !aboutLink) {
            return;
        }

        const isHomePage =
            window.location.pathname ===
            new URL(homeLink.href).pathname;

        if (!isHomePage) {
            homeLink.classList.remove('active');
            aboutLink.classList.remove('active');

            homeLink.removeAttribute('aria-current');
            aboutLink.removeAttribute('aria-current');

            return;
        }

        const isAbout =
            window.location.hash === '#about';

        homeLink.classList.toggle('active', !isAbout);
        aboutLink.classList.toggle('active', isAbout);

        if (isAbout) {
            homeLink.removeAttribute('aria-current');
            aboutLink.setAttribute('aria-current', 'location');
        } else {
            homeLink.setAttribute('aria-current', 'page');
            aboutLink.removeAttribute('aria-current');
        }
    }

    document.addEventListener(
        'DOMContentLoaded',
        updateActiveNavbar
    );

    window.addEventListener(
        'hashchange',
        updateActiveNavbar
    );
</script>

</body>
</html>