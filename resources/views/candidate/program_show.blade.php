@extends('layouts.dashboard')

@section('title', $program->title . ' — Station A')

@section('style')
<style>
    .program-hero {
        background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 100%);
        border-radius: 20px;
        padding: 2.5rem;
        position: relative;
        overflow: hidden;
        color: white;
    }
    .program-hero::before {
        content: '';
        position: absolute;
        top: -40px; right: -40px;
        width: 220px; height: 220px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(170,255,0,0.2), transparent 70%);
    }
    .program-hero-img {
        width: 100%;
        height: 240px;
        object-fit: cover;
        border-radius: 14px;
        box-shadow: 0 12px 40px rgba(0,0,0,0.3);
    }
    .task-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid rgba(226,232,240,0.8);
        padding: 1.25rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: all 0.25s ease;
        text-decoration: none;
        color: inherit;
    }
    .task-card:hover {
        border-color: var(--primary-color);
        box-shadow: 0 6px 24px rgba(170,255,0,0.12);
        transform: translateY(-2px);
    }
    .task-icon {
        width: 48px; height: 48px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    .task-completed .task-icon {
        background: rgba(16,185,129,0.1);
        color: #059669;
    }
    .task-pending .task-icon {
        background: rgba(245,158,11,0.1);
        color: #d97706;
    }
    .task-other .task-icon {
        background: rgba(99,102,241,0.1);
        color: #4f46e5;
    }
    .progress-ring-wrap {
        position: relative;
        width: 90px; height: 90px;
    }
    .progress-ring {
        transform: rotate(-90deg);
    }
    .progress-ring-bg { fill: none; stroke: #e2e8f0; stroke-width: 8; }
    .progress-ring-fill { fill: none; stroke: #AAFF00; stroke-width: 8; stroke-linecap: round;
        transition: stroke-dashoffset 0.6s ease; }
    .progress-ring-label {
        position: absolute; top: 50%; left: 50%;
        transform: translate(-50%, -50%);
        font-weight: 800; font-size: 1.1rem; color: #0a0a0a;
    }
    .enroll-cta {
        background: linear-gradient(135deg, rgba(170,255,0,0.08), rgba(170,255,0,0.02));
        border: 2px dashed rgba(170,255,0,0.5);
        border-radius: 20px;
        padding: 3rem;
        text-align: center;
    }
</style>
@endsection

@section('content')
@php
    $actionLabels = [
        'upload_document' => ['label' => __('Télécharger document'), 'icon' => 'fa-file-arrow-up', 'color' => 'text-primary', 'route' => route('candidate.documents.index')],
        'complete_profile' => ['label' => __('Compléter le profil'), 'icon' => 'fa-user-gear', 'color' => 'text-info', 'route' => route('candidate.profile')],
        'submit_project' => ['label' => __('Soumettre le projet'), 'icon' => 'fa-lightbulb', 'color' => 'text-warning', 'route' => route('candidate.project.create')],
        'other' => ['label' => __('Marquer comme fait'), 'icon' => 'fa-circle-check', 'color' => 'text-success', 'route' => '#'],
    ];
@endphp

<div class="mb-3">
    <a href="{{ route('candidate.programs') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
        <i class="fa-solid fa-arrow-left me-2"></i>{{ __('Retour aux programmes') }}
    </a>
</div>

{{-- Hero Section --}}
<div class="program-hero mb-4 position-relative">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="badge rounded-pill mb-3 fw-bold" style="background: var(--primary-color); color: #000;">
                <i class="fa-solid fa-graduation-cap me-1"></i> {{ __('Cohorte 2026') }}
            </span>
            <h1 class="fw-extrabold mb-3" style="font-size: 2rem;">{{ $program->title }}</h1>
            <p class="text-white-50 leading-relaxed mb-4" style="max-width: 540px;">{{ $program->description }}</p>

            @if($isEnrolled)
                <div class="d-flex align-items-center gap-3">
                    <span class="badge rounded-pill px-4 py-2 fw-bold" style="background: rgba(16,185,129,0.15); border: 1px solid rgba(16,185,129,0.4); color: #4ade80; font-size: 0.9rem;">
                        <i class="fa-solid fa-circle-check me-2"></i>{{ __('Inscrit à ce programme') }}
                    </span>
                    <span class="text-white-50 small"><i class="fa-solid fa-calendar me-1"></i>{{ __('Début: Sept 2026') }}</span>
                </div>
            @else
                <form action="{{ route('candidate.programs.join', $program->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-gradient btn-lg px-5 fw-bold">
                        <i class="fa-solid fa-rocket me-2"></i>{{ __("M'inscrire à ce programme") }}
                    </button>
                </form>
            @endif
        </div>
        <div class="col-lg-5 text-center">
            @if($program->image)
                <img src="{{ asset('storage/' . $program->image) }}" alt="{{ $program->title }}" class="program-hero-img">
            @else
                <img src="https://images.unsplash.com/photo-1542744094-3a31f103e35f?auto=format&fit=crop&w=700&q=80" alt="{{ $program->title }}" class="program-hero-img">
            @endif
        </div>
    </div>
</div>

@if($isEnrolled)
    <div class="row g-4 mb-4">
        {{-- Tasks Progress Summary --}}
        <div class="col-md-4">
            <div class="card card-premium p-4 h-100 text-center">
                <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-list-check me-2 text-primary"></i>{{ __('Progression des tâches') }}</h5>
                @php $circumference = 2 * 3.14159 * 36; $filled = $progress['total'] > 0 ? $circumference * (1 - $progress['pct']/100) : $circumference; @endphp
                <div class="progress-ring-wrap mx-auto mb-3">
                    <svg class="progress-ring" width="90" height="90" viewBox="0 0 90 90">
                        <circle class="progress-ring-bg" cx="45" cy="45" r="36"/>
                        <circle class="progress-ring-fill" cx="45" cy="45" r="36"
                            stroke-dasharray="{{ $circumference }}"
                            stroke-dashoffset="{{ $filled }}"/>
                    </svg>
                    <div class="progress-ring-label">{{ $progress['pct'] }}%</div>
                </div>
                <p class="text-muted mb-0">
                    {{ $progress['completed'] }}/{{ $progress['total'] }} {{ __('tâches complétées') }}
                </p>
            </div>
        </div>

        {{-- Trainings Count --}}
        <div class="col-md-4">
            <div class="card card-premium p-4 h-100 text-center">
                <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-chalkboard-user me-2 text-info"></i>{{ __('Formations assignées') }}</h5>
                <div class="display-5 fw-extrabold mb-2">{{ $trainings->count() }}</div>
                <p class="text-muted small">{{ __('modules de formation dans ce programme') }}</p>
                <a href="{{ route('candidate.formations') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 mt-2">
                    <i class="fa-solid fa-arrow-right me-1"></i>{{ __('Voir mes formations') }}
                </a>
            </div>
        </div>

        {{-- Candidature Status --}}
        <div class="col-md-4">
            <div class="card card-premium p-4 h-100 text-center">
                <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-file-circle-check me-2 text-success"></i>{{ __('Statut de candidature') }}</h5>
                @if($candidature->status === 'pending')
                    <span class="badge-status badge-status-pending mx-auto mb-3"><span class="pulse-dot"></span>{{ __('En évaluation') }}</span>
                @elseif($candidature->status === 'accepted')
                    <span class="badge-status badge-status-accepted mx-auto mb-3"><i class="fa-solid fa-circle-check"></i>{{ __('Accepté') }}</span>
                @else
                    <span class="badge-status badge-status-rejected mx-auto mb-3"><i class="fa-solid fa-circle-xmark"></i>{{ __('Refusé') }}</span>
                @endif
                <p class="text-muted small mt-2">{{ $candidature->note_admin ?? __('Aucune note de l\'administrateur.') }}</p>
            </div>
        </div>
    </div>

    {{-- Tasks Checklist --}}
    @if($tasks->isNotEmpty())
    <div class="card card-premium p-4 mb-4">
        <h4 class="fw-bold text-dark mb-4"><i class="fa-solid fa-clipboard-list me-2 text-primary"></i>{{ __('Mes tâches du programme') }}</h4>
        <div class="d-flex flex-column gap-3">
            @foreach($tasks as $task)
                @php
                    $actionInfo = $actionLabels[$task->action_type] ?? $actionLabels['other'];
                    $isCompleted = ($task->status === 'completed');
                    $cardClass = $isCompleted ? 'task-completed' : ($task->action_type === 'other' ? 'task-other' : 'task-pending');
                @endphp
                <div class="task-card {{ $cardClass }}" style="{{ $isCompleted ? 'opacity:0.75;' : '' }}">
                    <div class="task-icon">
                        <i class="fa-solid {{ $actionInfo['icon'] }}"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-bold text-dark">{{ $task->title }}</div>
                        @if($task->description)
                            <div class="text-muted small mt-1">{{ $task->description }}</div>
                        @endif
                        @if($task->due_date)
                            <div class="text-muted small mt-1"><i class="fa-regular fa-calendar me-1"></i>{{ __('Échéance:') }} {{ $task->due_date->format('d/m/Y') }}</div>
                        @endif
                    </div>
                    <div class="flex-shrink-0">
                        @if($isCompleted)
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 fw-bold">
                                <i class="fa-solid fa-check me-1"></i>{{ __('Complété') }}
                                @if($task->completed_at)
                                    <span class="d-block small" style="font-weight:400;">{{ \Carbon\Carbon::parse($task->completed_at)->format('d/m/Y') }}</span>
                                @endif
                            </span>
                        @elseif($task->action_type === 'other')
                            <form action="{{ route('candidate.tasks.complete', $task->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-gradient rounded-pill px-3 fw-bold">
                                    <i class="fa-solid fa-circle-check me-1"></i>{{ __('Marquer fait') }}
                                </button>
                            </form>
                        @else
                            <a href="{{ $actionInfo['route'] }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold">
                                <i class="fa-solid fa-arrow-right me-1"></i>{{ __('Faire maintenant') }}
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @else
        <div class="card card-premium p-4 text-center mb-4">
            <i class="fa-solid fa-clipboard-check fs-1 text-muted mb-3 d-block"></i>
            <h5 class="fw-bold text-dark">{{ __('Aucune tâche assignée pour l\'instant') }}</h5>
            <p class="text-muted">{{ __('L\'administrateur n\'a pas encore créé de tâches pour ce programme.') }}</p>
        </div>
    @endif

@else
    {{-- Not enrolled - show CTA --}}
    <div class="enroll-cta">
        <i class="fa-solid fa-rocket fs-1 mb-4 d-block" style="color: var(--primary-color);"></i>
        <h3 class="fw-bold text-dark mb-3">{{ __('Rejoignez ce programme d\'incubation') }}</h3>
        <p class="text-muted mb-4 mx-auto" style="max-width: 520px;">
            {{ __('En vous inscrivant à ce programme, vous aurez accès à un suivi personnalisé, des tâches dédiées, des formations et un accompagnement par nos mentors.') }}
        </p>
        <form action="{{ route('candidate.programs.join', $program->id) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-gradient btn-lg px-5 fw-bold">
                <i class="fa-solid fa-rocket me-2"></i>{{ __("M'inscrire maintenant") }}
            </button>
        </form>
    </div>
@endif

@endsection
