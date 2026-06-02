@extends('layouts.public')

@section('title', __('Station A - Incubation and Acceleration Platform'))

@section('style')
    <style>
        .hero-section {
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.92) 0%, rgba(10, 10, 10, 0.88) 100%),
                url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 8rem 0;
            position: relative;
            overflow: hidden;
        }

        .hero-section::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 80px;
            background: linear-gradient(to top, var(--light-bg), transparent);
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            letter-spacing: -1.5px;
            line-height: 1.2;
        }

        .hero-gradient-text {
            background: var(--gradient-accent);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-lead {
            font-size: 1.25rem;
            color: #94a3b8;
            max-width: 600px;
        }

        /* Stat Cards */
        .stat-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            backdrop-filter: blur(5px);
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary-color);
            background: rgba(170, 255, 0, 0.05);
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            background: var(--gradient-accent);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stat-label {
            font-size: 0.95rem;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            margin-top: 0.5rem;
        }

        /* Feature Cards */
        .feature-card {
            background: white;
            border-radius: 16px;
            border: 1px solid rgba(226, 232, 240, 0.8);
            padding: 2.5rem 2rem;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
        }

        .feature-icon-wrapper {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            background: rgba(170, 255, 0, 0.1);
            color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
        }

        /* Program Cards */
        .program-card {
            background: white;
            border-radius: 16px;
            border: 1px solid rgba(226, 232, 240, 0.8);
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .program-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
        }

        .program-img-wrapper {
            height: 200px;
            overflow: hidden;
            position: relative;
            background-color: #cbd5e1;
        }

        .program-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .program-card:hover .program-img {
            transform: scale(1.08);
        }

        .program-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: var(--primary-color);
            color: #000;
            font-weight: 700;
            font-size: 0.75rem;
            padding: 0.4rem 1rem;
            border-radius: 99px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .program-body {
            padding: 2rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .program-title {
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 0.75rem;
        }

        .program-desc {
            color: #64748b;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .cta-card {
            background: linear-gradient(135deg, #0a0a0a 0%, #111111 100%);
            border: 1px solid rgba(170, 255, 0, 0.15);
            border-radius: 24px;
            padding: 4rem;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .cta-card::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(170, 255, 0, 0.12) 0%, transparent 70%);
            pointer-events: none;
        }
    </style>
@endsection

@section('content')

    <!-- Hero Header -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="badge rounded-pill px-3 py-2 mb-4"
                        style="background:rgba(170,255,0,0.12);color:#AAFF00;border:1px solid rgba(170,255,0,0.25);">
                        <i class="fa-solid fa-sparkles me-2"></i>{{ __('Cohorte 2026 — Candidatures Ouvertes') }}
                    </div>
                    <h1 class="hero-title mb-4">{{ __('Transformez Votre Vision en') }}<span
                            class="hero-gradient-text">{{ __('Startup à Impact') }}</span>
                    </h1>
                    <p class="hero-lead mb-5">
                        {{ __('Station A est une plateforme d\'incubation et d\'accélération d\'entreprises. Nous offrons aux fondateurs en phase d\'amorçage un accompagnement expert, des outils puissants et un accès à un écosystème porteur.') }}
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        @auth
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}"
                                class="btn btn-gradient btn-lg px-4">{{ __('Go to Dashboard') }}<i
                                    class="fa-solid fa-arrow-right ms-2"></i>
                            </a>
                        @else
                            <a href="{{ route('register') }}"
                                class="btn btn-gradient btn-lg px-4">{{ __('Apply to Platform') }}<i
                                    class="fa-solid fa-arrow-right ms-2"></i>
                            </a>
                            <a href="{{ route('programs.index') }}"
                                class="btn btn-outline-custom border-white text-white btn-lg px-4">{{ __('View Programs') }}</a>
                        @endauth
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="row g-4">
                        <div class="col-sm-6">
                            <div class="stat-card">
                                <div class="stat-number">{{ $stats['programs'] }}</div>
                                <div class="stat-label">{{ __('Active Programs') }}</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="stat-card mt-sm-4">
                                <div class="stat-number">{{ $stats['candidates'] }}</div>
                                <div class="stat-label">{{ __('Applied Innovators') }}</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="stat-card">
                                <div class="stat-number">{{ $stats['accepted'] }}</div>
                                <div class="stat-label">{{ __('Incubated Startups') }}</div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="stat-card mt-sm-4">
                                <div class="stat-number">{{ __('94%') }}</div>
                                <div class="stat-label">{{ __('Success Rate') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services / Feature Grid -->
    <section class="py-5 my-5">
        <div class="container">
            <div class="text-center max-width-600 mx-auto mb-5">
                <span class="fw-bold text-uppercase tracking-wider"
                    style="color:var(--primary-color)">{{ __('Pourquoi Station A ?') }}</span>
                <h2 class="fw-extrabold text-dark mt-2 mb-3">{{ __('Accélérez Votre Parcours d\'Incubation') }}</h2>
                <p class="text-muted">
                    {{ __('Nous proposons un cadre complet, des tableaux de bord robustes et des canaux sécurisés pour gérer vos documents, statuts et jalons en toute simplicité.') }}
                </p>
            </div>

            <div class="row g-4 mt-2">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                        <h4 class="fw-bold mb-3">{{ __('Structured Curriculums') }}</h4>
                        <p class="text-muted mb-0">
                            {{ __('Gain access to carefully curated cohort plans covering product-market fit, scale operations, legal mechanics, and investment metrics.') }}
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                        <h4 class="fw-bold mb-3">{{ __('1-on-1 Mentorship') }}</h4>
                        <p class="text-muted mb-0">
                            {{ __('Direct access to successful tech entrepreneurs and active venture capitalists for expert feedback and strategic validation.') }}
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <h4 class="fw-bold mb-3">{{ __('Secure Document Room') }}</h4>
                        <p class="text-muted mb-0">
                            {{ __('Upload pitch decks, financial templates, and company papers securely, directly visible and reviewable by incubator admins.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Programs Preview -->
    <section class="py-5 bg-white border-top border-bottom border-slate-100">
        <div class="container">
            <div class="d-flex flex-wrap align-items-end justify-content-between mb-5">
                <div>
                    <span class="fw-bold text-uppercase tracking-wider"
                        style="color:var(--primary-color)">{{ __('Programmes d\'Incubation') }}</span>
                    <h2 class="fw-extrabold text-dark mt-2 mb-0">{{ __('Formats d\'Accélération Sur Mesure') }}</h2>
                </div>
                <a href="{{ route('programs.index') }}"
                    class="btn btn-outline-custom mt-3 mt-md-0">{{ __('Explore All Programs') }}<i
                        class="fa-solid fa-chevron-right ms-2"></i>
                </a>
            </div>

            <div class="row g-4">
                @forelse($programs as $program)
                    <div class="col-lg-4 col-md-6">
                        <div class="program-card">
                            <div class="program-img-wrapper">
                                @if ($program->image)
                                    <img src="{{ asset('storage/' . $program->image) }}" class="program-img"
                                        alt="{{ $program->title }}">
                                @else
                                    <img src="https://images.unsplash.com/photo-1542744094-3a31f103e35f?auto=format&fit=crop&w=800&q=80"
                                        class="program-img" alt="Placeholder Program">
                                @endif
                                <span class="program-badge">{{ __('Cohort 2026') }}</span>
                            </div>
                            <div class="program-body">
                                <h4 class="program-title">{{ $program->title }}</h4>
                                <p class="program-desc">{{ $program->description }}</p>
                                <a href="{{ route('programs.index') }}"
                                    class="btn btn-outline-custom mt-auto w-100 btn-sm py-2">{{ __('Learn More') }}</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="text-muted">
                            <i class="fa-solid fa-hourglass-empty fs-2 mb-3"></i>
                            <p class="mb-0">{{ __('No programs have been registered yet. Check back soon!') }}</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Stantio A Call to Action -->
    <section class="py-5 my-5">
        <div class="container">
            <div class="cta-card">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <h2 class="fw-bold mb-3 fs-1">{{ __('Prêt à construire l\'avenir ?') }}</h2>
                        <p class="lead text-white-50 mb-0">
                            {{ __('Créez votre profil entreprise, déposez votre pitch deck et entrez en contact direct avec notre comité de sélection dès aujourd\'hui.') }}
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        @auth
                            <a href="{{ route('dashboard') }}"
                                class="btn btn-gradient btn-lg px-5 py-3 rounded-pill">{{ __('Go to Dashboard') }}</a>
                        @else
                            <a href="{{ route('register') }}"
                                class="btn btn-gradient btn-lg px-5 py-3 rounded-pill">{{ __('Start Your Application') }}</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
