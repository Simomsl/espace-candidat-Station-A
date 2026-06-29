@extends('layouts.dashboard')

@section('title', __('In-Person Trainings - Station A Admin'))

@section('content')
    {{-- Header --}}
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h1 class="fw-bold text-dark mb-1">
                <i class="fa-solid fa-chalkboard-user me-2 text-primary"></i>{{ __('In-Person Trainings') }}
            </h1>
            <p class="text-muted mb-0">{{ __('Manage trainings and generate attendance QR codes for each session.') }}</p>
        </div>
        <a href="{{ route('admin.trainings.create') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
            <i class="fa-solid fa-plus me-2"></i>{{ __('New Training') }}
        </a>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Stats Row --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card card-premium text-center p-3">
                <div class="fs-2 fw-bold text-primary">{{ $trainings->count() }}</div>
                <div class="text-muted small">{{ __('Trainings') }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-premium text-center p-3">
                <div class="fs-2 fw-bold text-success">{{ $trainings->sum('sessions_count') }}</div>
                <div class="text-muted small">{{ __('Total sessions') }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-premium text-center p-3">
                <div class="fs-2 fw-bold text-info">{{ $trainings->sum(fn($t) => $t->candidatures->count()) }}</div>
                <div class="text-muted small">{{ __('Assigned candidates') }}</div>
            </div>
        </div>
    </div>

    {{-- Trainings List --}}
    @forelse($trainings as $training)
        <div class="card card-premium p-4 mb-3">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    {{-- Icon Badge --}}
                    <div style="width:52px;height:52px;border-radius:14px;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="fa-solid fa-chalkboard-user text-white fs-4"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold text-dark mb-1">{{ $training->title }}</h5>
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1">
                                <i class="fa-solid fa-calendar-days me-1"></i>
                                {{ \Carbon\Carbon::parse($training->start_date)->format('d/m/Y') }}
                            </span>
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1">
                                <i class="fa-solid fa-list-ol me-1"></i>
                                {{ $training->total_sessions }} {{ __('sessions') }}
                            </span>
                            @if($training->program)
                                <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3 py-1">
                                    <i class="fa-solid fa-diagram-project me-1"></i>
                                    {{ $training->program->title }}
                                </span>
                            @endif
                            <span class="badge bg-purple bg-opacity-10 text-purple rounded-pill px-3 py-1" style="background:rgba(139,92,246,.1);color:#7c3aed">
                                <i class="fa-solid fa-users me-1"></i>
                                {{ $training->candidatures->count() }} {{ __('candidate(s)') }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.trainings.show', $training->id) }}"
                       class="btn btn-outline-primary btn-sm rounded-pill px-3">
                         <i class="fa-solid fa-qrcode me-1"></i>{{ __('View QR codes') }}
                    </a>
                    <form method="POST" action="{{ route('admin.trainings.destroy', $training->id) }}"
                          onsubmit="return confirm('{{ __('Delete this training and all its sessions?') }}')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>

            @if($training->description)
                <p class="text-muted small mt-3 mb-0">{{ $training->description }}</p>
            @endif
        </div>
    @empty
        <div class="card card-premium p-5 text-center">
            <i class="fa-solid fa-chalkboard-user fs-1 text-muted mb-3 d-block"></i>
            <h5 class="fw-bold text-dark">{{ __('No training created') }}</h5>
            <p class="text-muted mb-4">{{ __('Create your first in-person training to generate attendance QR codes.') }}</p>
            <div>
                <a href="{{ route('admin.trainings.create') }}" class="btn btn-primary rounded-pill px-4">
                    <i class="fa-solid fa-plus me-2"></i>{{ __('Create a training') }}
                </a>
            </div>
        </div>
    @endforelse
@endsection
