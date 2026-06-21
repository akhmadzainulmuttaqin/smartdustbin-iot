<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Smart Dustbin') }}</title>

    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    

    <style>
        /* Modern Navbar Styling */
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
        }

        .navbar-custom {
            background-color: #ffffff; /* Tukar ke putih supaya sidebar lebih menonjol */
            border-bottom: 1px solid #e2e8f0;
            padding: 0.75rem 1.5rem;
        }

        .navbar-brand {
            font-weight: 800;
            color: #0f172a !important;
            letter-spacing: -0.5px;
        }

        .nav-link {
            color: #64748b !important;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            color: #3b82f6 !important; /* Warna biru moden */
        }

        /* User Avatar Circle */
        .user-avatar {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            border-radius: 12px; /* Square rounded style */
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            font-size: 14px;
            box-shadow: 0 4px 10px rgba(59, 130, 246, 0.2);
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-radius: 15px;
            padding: 10px;
            margin-top: 15px !important;
        }

        .dropdown-item {
            border-radius: 8px;
            padding: 8px 15px;
            margin-bottom: 2px;
            font-weight: 500;
            color: #475569;
        }

        .dropdown-item:hover {
            background-color: #f1f5f9;
            color: #3b82f6;
        }

        /* Notification Dot */
        .notification-badge {
            width: 8px;
            height: 8px;
            background-color: #ef4444;
            border-radius: 50%;
            position: absolute;
            top: 5px;
            right: 5px;
            border: 2px solid white;
        }
    </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light navbar-custom sticky-top">
            <div class="container-fluid">
                <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                    <div class="bg-primary rounded-3 p-1 me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                        <i class="bi bi-recycle text-white" style="font-size: 1.2rem;"></i>
                    </div>
                    <span>Smart<span class="text-primary">Dustbin</span></span>
                </a>

                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto align-items-center">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link px-3 fw-bold" style="color: #475569 !important;" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item ms-lg-2">
                                    <a class="btn btn-white px-4 shadow-sm fw-bold" 
                                       style="border-radius: 10px; background-color: #ffffff; border: 1px solid #3b82f6; color: #3b82f6;"
                                       href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item me-3">
                                <a class="nav-link position-relative p-2 rounded-circle hover-bg" href="#">
                                    <i class="bi bi-bell text-dark fs-5"></i>
                                    <span class="notification-badge"></span>
                                </a>
                            </li>

                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle text-dark d-flex align-items-center py-0" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <div class="user-avatar fw-bold text-uppercase">
                                        {{ substr(Auth::user()->name, 0, 1) }}
                                    </div>
                                    <div class="d-none d-md-block">
                                        <div class="fw-bold text-dark" style="font-size: 0.85rem; line-height: 1;">{{ Auth::user()->name }}</div>
                                        <small class="text-muted" style="font-size: 0.7rem;">{{ ucfirst(Auth::user()->role) }}</small>
                                    </div>
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item d-flex align-items-center" href="{{ Auth::user()->role === 'staff' ? route('staff.profile') : '#' }}">
                                        <i class="bi bi-person me-2"></i> My Profile
                                    </a>
                                    <a class="dropdown-item d-flex align-items-center" href="#">
                                        <i class="bi bi-gear me-2"></i> Settings
                                    </a>
                                    <hr class="dropdown-divider">
                                    <a class="dropdown-item d-flex align-items-center text-danger" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="bi bi-box-arrow-right me-2"></i> {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main>
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>