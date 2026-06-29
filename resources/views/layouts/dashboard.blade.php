<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @if (app()->getLocale() === 'ar') dir="rtl" @endif>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ __('Station A - Candidate Dashboard') }}">
    <title>@yield('title', 'Dashboard - Station A')</title>
    <link rel="icon" type="image/png" href="/images/favicon.png">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    @if (app()->getLocale() === 'ar')
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap"
            rel="stylesheet">
        <!-- Bootstrap 5 RTL CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    @else
        <link
            href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
            rel="stylesheet">
        <!-- Bootstrap 5 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif

    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --sidebar-width: 280px;
            --primary-color: #AAFF00;
            --primary-hover: #88DD00;
            --secondary-color: #CCFF33;
            --dark-color: #0a0a0a;
            --sidebar-bg: #080808;
            --light-bg: #f5f5f0;
            --gradient-accent: linear-gradient(135deg, #AAFF00 0%, #CCFF33 100%);

            --font-family: @if (app()->getLocale() === 'ar')
                'Cairo'
            @else
                'Plus Jakarta Sans'
            @endif
            ,
            sans-serif;
        }

        body {
            font-family: var(--font-family);
            background-color: var(--light-bg);
            color: #1a1a1a;
            overflow-x: hidden;
        }

        /* Sidebar styling */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background-color: var(--sidebar-bg);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            color: #94a3b8;
            transition: all 0.3s ease;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(170, 255, 0, 0.1);
            text-decoration: none;
            display: flex;
            align-items: center;
        }

        .sidebar-brand img {
            height: 38px;
            width: auto;
            /* keep logo visible on very dark bg: high-contrast white version */
            filter: brightness(0) invert(1);
            transition: filter 0.3s ease;
        }

        .sidebar-brand:hover img {
            filter: brightness(0) saturate(100%) invert(87%) sepia(97%) saturate(639%) hue-rotate(35deg) brightness(103%) contrast(104%);
        }

        .sidebar-menu {
            list-style: none;
            padding: 1.5rem 1rem;
            margin: 0;
            flex-grow: 1;
            overflow-y: auto;
        }

        .sidebar-item {
            margin-bottom: 0.5rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 0.8rem 1.2rem;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .sidebar-link i {
            width: 20px;
            font-size: 1.1rem;
            margin-right: 1rem;
            transition: all 0.2s ease;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            color: white;
            background-color: rgba(255, 255, 255, 0.05);
        }

        .sidebar-link.active {
            background: rgba(170, 255, 0, 0.12);
            border-left: 3px solid var(--primary-color);
            color: var(--primary-color);
            box-shadow: none;
        }

        .sidebar-link.active i {
            color: var(--primary-color);
        }

        .sidebar-user {
            padding: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            background-color: rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .sidebar-user-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--primary-color);
            color: #000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            box-shadow: 0 4px 10px rgba(170, 255, 0, 0.25);
        }

        /* Main Content wrapper */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }

        /* Top Header */
        .topbar {
            background-color: white;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .content-body {
            padding: 2rem;
            flex-grow: 1;
        }

        /* Responsive Sidebar */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-left: 0;
            }
        }

        /* Premium Cards */
        .card-premium {
            background: white;
            border-radius: 16px;
            border: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.02);
            transition: all 0.3s ease;
        }

        .card-premium:hover {
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
        }

        /* Custom Status Badge */
        .badge-status {
            font-size: 0.8rem;
            font-weight: 700;
            padding: 0.45rem 1rem;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .badge-status-pending {
            background-color: rgba(245, 158, 11, 0.1);
            color: #d97706;
            border: 1px solid rgba(245, 158, 11, 0.2);
        }

        .badge-status-accepted {
            background-color: rgba(16, 185, 129, 0.1);
            color: #059669;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .badge-status-rejected {
            background-color: rgba(239, 68, 68, 0.1);
            color: #dc2626;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: currentColor;
            display: inline-block;
            animation: pulse-animation 1.5s infinite;
        }

        @keyframes pulse-animation {
            0% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7);
            }

            70% {
                transform: scale(1);
                box-shadow: 0 0 0 5px rgba(245, 158, 11, 0);
            }

            100% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(245, 158, 11, 0);
            }
        }

        @if (app()->getLocale() === 'ar')
            /* Arabic RTL Dashboard overrides */
            .sidebar {
                left: auto !important;
                right: 0 !important;
                border-right: none !important;
                border-left: 1px solid rgba(255, 255, 255, 0.05) !important;
            }

            .main-wrapper {
                margin-left: 0 !important;
                margin-right: var(--sidebar-width) !important;
            }

            .sidebar-link i {
                margin-right: 0 !important;
                margin-left: 1rem !important;
            }

            .sidebar-link.active {
                border-left: none !important;
                border-right: 3px solid var(--primary-color) !important;
            }

            .topbar {
                padding: 0 2rem !important;
            }

            @media (max-width: 991.98px) {
                .sidebar {
                    transform: translateX(100%) !important;
                }

                .sidebar.active {
                    transform: translateX(0) !important;
                }

                .main-wrapper {
                    margin-right: 0 !important;
                }
            }
        @endif

        /* Premium Dropdown item styling for Dashboard header language switcher */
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

    <!-- Sidebar Navigation -->
    <aside class="sidebar" id="sidebar">
        <a href="{{ route('home') }}" class="sidebar-brand">
            <img src="/images/logo-full-transparent.png" alt="Station A" title="{{ __('Station A') }}">
        </a>

        <ul class="sidebar-menu">
            @if (auth()->user()->isAdmin())
                <!-- Admin Sidebar Options -->
                <li class="sidebar-item">
                    <a href="{{ route('admin.dashboard') }}"
                        class="sidebar-link {{ Route::is('admin.dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-chart-line"></i>{{ __('Dashboard') }}</a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('admin.candidates.index') }}"
                        class="sidebar-link {{ Route::is('admin.candidates.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-users"></i>{{ __('Manage Candidates') }}</a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('programs.index') }}"
                        class="sidebar-link {{ Route::is('programs.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-graduation-cap"></i>{{ __('Manage Programs') }}</a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('admin.trainings.index') }}"
                        class="sidebar-link {{ Route::is('admin.trainings.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-chalkboard-user"></i>{{ __('Trainings') }}</a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('admin.tasks.index') }}"
                        class="sidebar-link {{ Route::is('admin.tasks.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-list-check"></i>{{ __('Tasks') }}</a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('admin.statistics') }}"
                        class="sidebar-link {{ Route::is('admin.statistics') ? 'active' : '' }}">
                        <i class="fa-solid fa-chart-pie"></i>{{ __('Statistics') }}</a>
                </li>
            @else
                <!-- Candidate Sidebar Options -->
                <li class="sidebar-item">
                    <a href="{{ route('dashboard') }}"
                        class="sidebar-link {{ Route::is('dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-gauge-high"></i>{{ __('Overview') }}</a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('candidate.programs') }}"
                        class="sidebar-link {{ Route::is('candidate.programs') ? 'active' : '' }}">
                        <i class="fa-solid fa-briefcase"></i>{{ __('Incubation Programs') }}</a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('candidate.documents.index') }}"
                        class="sidebar-link {{ Route::is('candidate.documents.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-file-arrow-up"></i>{{ __('Upload Documents') }}</a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('candidate.project.create') }}"
                        class="sidebar-link {{ Route::is('candidate.project.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-lightbulb"></i>{{ __('My Project') }}</a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('candidate.feedback') }}"
                        class="sidebar-link {{ Route::is('candidate.feedback') ? 'active' : '' }}">
                        <i class="fa-solid fa-comments"></i>{{ __('Admin Feedback') }}</a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('candidate.messages.index') }}"
                        class="sidebar-link {{ Route::is('candidate.messages.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-envelope"></i>{{ __('Messages Feed') }}</a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('candidate.candidature') }}"
                        class="sidebar-link {{ Route::is('candidate.candidature') ? 'active' : '' }}">
                        <i class="fa-solid fa-circle-check"></i>{{ __('My Status') }}</a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('candidate.formations') }}"
                        class="sidebar-link {{ Route::is('candidate.formations') ? 'active' : '' }}">
                        <i class="fa-solid fa-chalkboard-user"></i>{{ __('My Trainings') }}</a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('candidate.profile') }}"
                        class="sidebar-link {{ Route::is('candidate.profile') ? 'active' : '' }}">
                        <i class="fa-solid fa-user-gear"></i>{{ __('Profile Settings') }}</a>
                </li>
            @endif

            <li class="sidebar-item mt-4">
                <a href="{{ route('home') }}" class="sidebar-link text-warning">
                    <i class="fa-solid fa-house"></i>{{ __('Back to Portal') }}</a>
            </li>
        </ul>

        <!-- User Footer block in Sidebar -->
        <div class="sidebar-user">
            <div class="sidebar-user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>
            <div class="overflow-hidden">
                <h6 class="mb-0 text-white text-truncate">{{ auth()->user()->name }}</h6>
                <small class="text-muted d-block text-capitalize">{{ auth()->user()->role }} {{ __('Account') }}</small>
            </div>
        </div>
    </aside>

    <!-- Main Wrapper Area -->
    <div class="main-wrapper">
        <!-- Top bar header -->
        <header class="topbar">
            <button class="btn border-0 d-lg-none" id="sidebar-toggle" title="{{ __('Toggle Sidebar') }}">
                <i class="fa-solid fa-bars fs-4"></i>
            </button>
                <!-- Notifications Dropdown -->
                @if(auth()->check())
                <div class="dropdown" id="notificationsDropdownWrapper">
                    <button
                        class="btn btn-light px-3 py-2 rounded-pill d-flex align-items-center gap-2 border-0 position-relative"
                        type="button" id="notifDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false"
                        style="background-color: #f1f5f9; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-bell text-dark fs-5"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none" id="notif-badge">
                            0
                        </span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 rounded-3 p-0 overflow-hidden"
                        aria-labelledby="notifDropdownBtn" style="width: 320px; max-height: 400px; overflow-y: auto;">
                        <li class="bg-dark text-white p-3 d-flex align-items-center justify-content-between" style="background-color: #000 !important;">
                            <span class="fw-bold"><i class="fa-solid fa-bell me-2 text-primary"></i>{{ __('Notifications') }}</span>
                            <span class="badge bg-danger rounded-pill" id="notif-dropdown-unread-count">0</span>
                        </li>
                        <div id="notif-dropdown-list" class="list-group list-group-flush" style="max-height: 300px; overflow-y: auto;">
                            <li class="text-center py-4 text-muted list-group-item">
                                <small>{{ __('Loading notifications...') }}</small>
                            </li>
                        </div>
                        <li class="border-top">
                            <a class="dropdown-item text-center py-2 text-primary fw-semibold small" href="{{ route('candidate.notifications.index') }}">
                                {{ __('View All Notifications') }}
                            </a>
                        </li>
                    </ul>
                </div>
                @endif

                <!-- Language Selector -->
                <div class="dropdown">
                    <button
                        class="btn btn-light dropdown-toggle px-3 py-2 rounded-pill d-flex align-items-center gap-2 border-0"
                        type="button" id="languageDropdown" data-bs-toggle="dropdown" aria-expanded="false"
                        style="background-color: #f1f5f9;">
                        <i class="fa-solid fa-globe text-dark"></i>
                        <span class="text-uppercase fw-semibold">{{ app()->getLocale() }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 bg-dark rounded-3"
                        aria-labelledby="languageDropdown">
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2 text-white py-2 {{ app()->getLocale() === 'fr' ? 'active' : '' }}"
                                href="{{ route('lang.switch', 'fr') }}">
                                <span class="fs-6">🇫🇷</span> {{ __('French') }}
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2 text-white py-2 {{ app()->getLocale() === 'ar' ? 'active' : '' }}"
                                href="{{ route('lang.switch', 'ar') }}">
                                <span class="fs-6">🇲🇦</span> {{ __('Arabic') }}
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2 text-white py-2 {{ app()->getLocale() === 'en' ? 'active' : '' }}"
                                href="{{ route('lang.switch', 'en') }}">
                                <span class="fs-6">🇬🇧</span> {{ __('English') }}
                            </a>
                        </li>
                    </ul>
                </div>

                <div
                    class="d-none d-md-flex flex-column @if (app()->getLocale() === 'ar') text-start @else text-end @endif">
                    <span class="fw-semibold">{{ auth()->user()->name }}</span>
                    <small class="text-muted text-capitalize">{{ auth()->user()->role }}</small>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="d-inline ms-2">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                        <i class="fa-solid fa-right-from-bracket me-1"></i>{{ __('Logout') }}</button>
                </form>
        </header>

        <!-- Main Body -->
        <main class="content-body">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 py-3 mb-4"
                    role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 py-3 mb-4"
                    role="alert">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Toggle Sidebar on mobile screens
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebar = document.getElementById('sidebar');

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('active');
            });
        }

        // Notifications dynamic loading & polling
        function updateNotificationsDropdown() {
            if(!document.getElementById('notificationsDropdownWrapper')) return;
            
            // Unread count
            fetch('{{ route("candidate.notifications.unread-count") }}')
                .then(res => res.json())
                .then(data => {
                    const badge = document.getElementById('notif-badge');
                    const dropdownCount = document.getElementById('notif-dropdown-unread-count');
                    if(badge) {
                        if(data.count > 0) {
                            badge.classList.remove('d-none');
                            badge.innerText = data.count;
                        } else {
                            badge.classList.add('d-none');
                        }
                    }
                    if(dropdownCount) {
                        dropdownCount.innerText = data.count;
                    }
                })
                .catch(err => console.log('Error counting notifications', err));

            // Recent List
            fetch('{{ route("candidate.notifications.list") }}')
                .then(res => res.json())
                .then(data => {
                    const container = document.getElementById('notif-dropdown-list');
                    if(container) {
                        if(data.notifications && data.notifications.length > 0) {
                            let html = '';
                            data.notifications.forEach(n => {
                                const readClass = n.is_read ? '' : 'bg-light fw-bold';
                                const dotClass = n.is_read ? 'd-none' : 'd-inline-block';
                                html += `
                                    <a href="{{ route('candidate.notifications.index') }}" class="list-group-item list-group-item-action p-3 ${readClass}" style="border-bottom: 1px solid #f1f5f9;">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="small fw-bold text-dark text-truncate" style="max-width: 200px;">${n.title}</span>
                                            <span class="pulse-dot bg-danger ${dotClass}" style="width: 6px; height: 6px; border-radius: 50%;"></span>
                                        </div>
                                        <p class="mb-0 text-muted small text-truncate" style="max-width: 260px; font-weight: normal;">${n.message}</p>
                                    </a>
                                `;
                            });
                            container.innerHTML = html;
                        } else {
                            container.innerHTML = `
                                <div class="text-center py-4 text-muted list-group-item">
                                    <small>{{ __('No notifications yet.') }}</small>
                                </div>
                            `;
                        }
                    }
                })
                .catch(err => console.log('Error fetching notifications', err));
        }

        if(document.getElementById('notificationsDropdownWrapper')) {
            updateNotificationsDropdown();
            // poll every 15 seconds
            setInterval(updateNotificationsDropdown, 15000);
        }
    </script>
    @yield('script')
</body>

</html>
