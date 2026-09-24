<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#174f42">
    <meta name="description" content="SmartDustbin helps teams manage bin sensors, collection tasks and reports in one IoT system.">
    <title>@yield('title', 'SmartDustbin | Workspace')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/design-system.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('css/frontend.css') }}?v=5">
    <link rel="stylesheet" href="{{ asset('css/device-monitor.css') }}?v=1">
    @stack('styles')
</head>
<body class="{{ request()->routeIs('landing') ? 'is-landing' : (auth()->check() ? 'is-workspace' : 'is-auth') }}">
    <a class="skip-link" href="#main-content">Skip to content</a>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light navbar-custom sticky-top" aria-label="Main navigation">
            <div class="container-fluid nav-inner">
                <a class="brand-wordmark" href="{{ route('landing') }}"><span class="brand-symbol"><i class="bi bi-recycle" aria-hidden="true"></i></span> SmartDustbin<span class="brand-tag">IoT</span></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    @if(request()->routeIs('landing'))
                    <ul class="navbar-nav mx-auto landing-nav"><li class="nav-item"><a class="nav-link" href="#ciri">Features</a></li><li class="nav-item"><a class="nav-link" href="#cara-kerja">How it works</a></li><li class="nav-item"><a class="nav-link" href="#soalan">FAQ</a></li></ul>
                    @endif
                    <div class="navbar-nav ms-auto align-items-md-center gap-3">
                        @guest
                            <a class="nav-link" href="{{ route('login') }}">Log in</a>
                            <a class="action-primary nav-cta" href="{{ route('register') }}">Create account <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                        @else
                            <a class="nav-link" href="{{ route('home') }}"><i class="bi bi-grid" aria-hidden="true"></i> Dashboard</a>
                            <div class="nav-item dropdown">
                                <button id="navbarDropdown" class="account-button dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false"><span class="user-avatar">{{ mb_substr(Auth::user()->name, 0, 1) }}</span><span class="account-copy"><strong>{{ Auth::user()->name }}</strong><small>{{ ucwords(str_replace('_', ' ', Auth::user()->role)) }}</small></span></button>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    @if(in_array(Auth::user()->role, ['staff', 'admin']))
                                    <a class="dropdown-item" href="{{ route(Auth::user()->role . '.profile') }}"><i class="bi bi-person me-2" aria-hidden="true"></i> My profile</a>
                                    <a class="dropdown-item" href="{{ route(Auth::user()->role . '.profile.edit') }}"><i class="bi bi-gear me-2" aria-hidden="true"></i> Account settings</a>
                                    <hr class="dropdown-divider">
                                    @endif
                                    <form action="{{ route('logout') }}" method="POST">@csrf<button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i> Logout</button></form>
                                </div>
                            </div>
                        @endguest
                    </div>
                </div>
            </div>
        </nav>
        <main id="main-content" tabindex="-1">@yield('content')</main>
    </div>
    {{-- Loaded after legacy page styles so every module shares the same visual system. --}}
    <link rel="stylesheet" href="{{ asset('css/design-system.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('css/frontend.css') }}?v=5">
    <script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/workspace.js') }}?v=2" defer></script>
    <script src="{{ asset('js/frontend.js') }}" defer></script>
    <script src="{{ asset('js/device-monitor.js') }}?v=1" defer></script>
    @stack('scripts')
</body>
</html>
