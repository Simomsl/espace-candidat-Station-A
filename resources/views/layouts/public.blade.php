<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @if(app()->getLocale() === 'ar') dir="rtl" @endif>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ __('Station A - Humanity, Service, Value. Incubation and acceleration platform for entrepreneurs.') }}">  
    <title>@yield('title', 'Station A - Espace Candidat')</title>
    <link rel="icon" type="image/png" href="/images/favicon.png">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    @if(app()->getLocale() === 'ar')
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        <!-- Bootstrap 5 RTL CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    @else
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
        <!-- Bootstrap 5 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif
    
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom Style -->
    <style>
        :root {
            --primary-color: #AAFF00;
            --primary-hover: #88DD00;
            --primary-dark: #7ACC00;
            --secondary-color: #CCFF33;
            --dark-color: #0a0a0a;
            --dark-surface: #111111;
            --dark-card: #1a1a1a;
            --light-bg: #f5f5f0;
            --gradient-accent: linear-gradient(135deg, #AAFF00 0%, #CCFF33 100%);
            --gradient-dark: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
            --font-family: @if(app()->getLocale() === 'ar') 'Cairo' @else 'Plus Jakarta Sans' @endif, sans-serif;
        }

        body {
            font-family: var(--font-family);
            background-color: var(--light-bg);
            color: #1a1a1a;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Premium Navbar style */
        .navbar {
            backdrop-filter: blur(16px);
            background-color: rgba(10, 10, 10, 0.95);
            border-bottom: 1px solid rgba(170, 255, 0, 0.15);
            padding: 0.85rem 0;
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 800;
            letter-spacing: -0.5px;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            padding: 0;
        }

        .navbar-brand img {
            height: 44px;
            width: auto;
            transition: filter 0.3s ease, transform 0.3s ease;
            /* Make dark text bright/white on dark navbar */
            filter: brightness(0) invert(1);
        }

        .navbar-brand img:hover {
            transform: scale(1.03);
            filter: brightness(0) saturate(100%) invert(87%) sepia(97%) saturate(639%) hue-rotate(35deg) brightness(103%) contrast(104%);
        }

        .nav-link {
            font-weight: 500;
            color: #c0c0c0 !important;
            padding: 0.5rem 1rem !important;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--primary-color) !important;
            background-color: rgba(170, 255, 0, 0.08);
        }

        .navbar-toggler {
            border-color: rgba(170, 255, 0, 0.4);
        }

        .navbar-toggler-icon {
            filter: invert(1) brightness(2);
        }

        .btn-gradient {
            background: var(--primary-color);
            color: #000000;
            border: none;
            font-weight: 700;
            padding: 0.6rem 1.5rem;
            border-radius: 9999px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 16px rgba(170, 255, 0, 0.3);
        }

        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(170, 255, 0, 0.45);
            background: var(--primary-hover);
            color: #000000;
        }

        .btn-outline-custom {
            border: 2px solid rgba(170, 255, 0, 0.4);
            color: #c0c0c0;
            font-weight: 600;
            padding: 0.6rem 1.5rem;
            border-radius: 9999px;
            transition: all 0.3s ease;
        }

        .btn-outline-custom:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
            background-color: rgba(170, 255, 0, 0.06);
            transform: translateY(-2px);
        }

        .footer {
            background-color: #0a0a0a;
            color: #888888;
            padding: 4rem 0 2rem 0;
            margin-top: auto;
            border-top: 1px solid rgba(170, 255, 0, 0.1);
        }

        .footer h5 {
            color: white;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .footer-logo img {
            height: 40px;
            width: auto;
            margin-bottom: 1rem;
            /* White version on dark footer */
            filter: brightness(0) invert(1);
            transition: filter 0.3s ease;
        }

        .footer-logo img:hover {
            filter: brightness(0) saturate(100%) invert(87%) sepia(97%) saturate(639%) hue-rotate(35deg) brightness(103%) contrast(104%);
        }

        .footer-link {
            color: #888888;
            text-decoration: none;
            transition: all 0.2s ease;
            display: inline-block;
            margin-bottom: 0.75rem;
        }

        .footer-link:hover {
            color: var(--primary-color);
            transform: translateX(3px);
        }

        .social-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(170, 255, 0, 0.15);
            color: #888;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 0.5rem;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .social-btn:hover {
            background: var(--primary-color);
            border-color: var(--primary-color);
            color: #000;
            transform: translateY(-3px);
        }

        /* Form styling */
        .card-premium {
            background: white;
            border-radius: 16px;
            border: 1px solid rgba(0, 0, 0, 0.08);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
            overflow: hidden;
        }

        .card-header-gradient {
            background: var(--dark-color);
            color: white;
            padding: 2rem;
            border-bottom: 3px solid var(--primary-color);
            text-align: center;
        }

        .form-control-premium {
            padding: 0.75rem 1rem;
            border-radius: 10px;
            border: 1px solid #d0d0d0;
            transition: all 0.2s ease;
        }

        .form-control-premium:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(170, 255, 0, 0.2);
        }

        /* Micro-animations */
        @keyframes pulse {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.05); opacity: 0.8; }
            100% { transform: scale(1); opacity: 1; }
        }

        /* Language Dropdown Premium styles */
        .dropdown-menu {
            border: 1px solid rgba(170, 255, 0, 0.15) !important;
        }
        .dropdown-item {
            transition: all 0.2s ease;
        }
        .dropdown-item:hover {
            background-color: rgba(170, 255, 0, 0.1) !important;
            color: var(--primary-color) !important;
        }
        .dropdown-item.active {
            background-color: var(--primary-color) !important;
            color: #000000 !important;
            font-weight: 700;
        }
    </style>
    @yield('style')
</head>
<body>

    <!-- Header Navigation -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="/images/logo-full-transparent.png" alt="Station A" title="{{ __('Station A - Humanity, Service, Value') }}">
            </a>
            <button class="navbar-expand navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('home') ? 'active' : '' }}" href="{{ route('home') }}">{{ __('Home') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('about') ? 'active' : '' }}" href="{{ route('about') }}">{{ __('About') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('programs.index') ? 'active' : '' }}" href="{{ route('programs.index') }}">{{ __('Programs') }}</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-3">
                    <!-- Language Selector -->
                    <div class="dropdown">
                        <button class="btn btn-outline-custom dropdown-toggle px-3 py-2 rounded-pill d-flex align-items-center gap-2 border-0" type="button" id="languageDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-globe text-primary"></i>
                            <span class="text-uppercase fw-semibold">{{ app()->getLocale() }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 bg-dark rounded-3" aria-labelledby="languageDropdown">
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 text-white py-2 {{ app()->getLocale() === 'fr' ? 'active' : '' }}" href="{{ route('lang.switch', 'fr') }}">
                                    <span class="fs-6">🇫🇷</span> {{ __('French') }}
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 text-white py-2 {{ app()->getLocale() === 'ar' ? 'active' : '' }}" href="{{ route('lang.switch', 'ar') }}">
                                    <span class="fs-6">🇲🇦</span> {{ __('Arabic') }}
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 text-white py-2 {{ app()->getLocale() === 'en' ? 'active' : '' }}" href="{{ route('lang.switch', 'en') }}">
                                    <span class="fs-6">🇬🇧</span> {{ __('English') }}
                                </a>
                            </li>
                        </ul>
                    </div>

                    @auth
                        @if(auth()->user()->isAdmin())<a href="{{ route('admin.dashboard') }}" class="btn btn-gradient">
                                <i class="fa-solid fa-gauge me-2"></i>{{ __('Admin Panel') }}</a>
                        @else
                            <a href="{{ route('dashboard') }}" class="btn btn-gradient">
                                <i class="fa-solid fa-gauge me-2"></i>{{ __('My Dashboard') }}</a>
                        @endif
                        
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-custom border-0 text-danger bg-transparent" title="{{ __('Log out') }}">
                                <i class="fa-solid fa-right-from-bracket"></i>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-custom">{{ __('Log In') }}</a>
                        <a href="{{ route('register') }}" class="btn btn-gradient">{{ __('Apply Now') }}</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="py-0">
        @if(session('success'))
            <div class="container mt-4">
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 py-3" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="container mt-4">
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 py-3" role="alert">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer Area -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="footer-logo">
                        <img src="/images/logo-full-transparent.png" alt="Station A">
                    </div>
                    <p class="mt-2">{{ __('Nous accompagnons les entrepreneurs et entreprises à fort potentiel avec du mentoring, du financement et des programmes d\'accélération structurés.') }}</p>
                    <div class="mt-4">
                        <a href="#" class="social-btn"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="#" class="social-btn"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#" class="social-btn"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="social-btn"><i class="fa-brands fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 col-6">
                    <h5>{{ __('Platform') }}</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="footer-link">{{ __('Home') }}</a></li>
                        <li><a href="{{ route('about') }}" class="footer-link">{{ __('About Us') }}</a></li>
                        <li><a href="{{ route('programs.index') }}" class="footer-link">{{ __('Programs') }}</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 col-6">
                    <h5>{{ __('Legal') }}</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="footer-link">{{ __('Privacy Policy') }}</a></li>
                        <li><a href="#" class="footer-link">{{ __('Terms of Service') }}</a></li>
                        <li><a href="#" class="footer-link">{{ __('F.A.Q') }}</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h5>{{ __('Contact Us') }}</h5>
                    <p class="mb-2"><i class="fa-solid fa-envelope me-2 text-primary"></i> support@STATIONA.com</p>
                    <p class="mb-2"><i class="fa-solid fa-phone me-2 text-cyan"></i>+1 (555) 019-2834</p>
                    <p><i class="fa-solid fa-location-dot me-2 text-danger"></i>{{ __('AGDAL') }}</p>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">&copy; {{ date('Y') }} {{ __('STATION A All rights reserved.') }}</p>
                </div>
                <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                    <p class="mb-0">{{ __('Designed By Simo Msl') }}</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('script')
</body>
</html>
