@extends('layouts.dashboard')

@section('title', __('My Trainings - Station A'))

@section('content')
<div class="mb-4">
    <h1 class="fw-bold text-dark mb-1">
        <i class="fa-solid fa-chalkboard-user me-2 text-primary"></i>{{ __('My Trainings') }}
    </h1>
    <p class="text-muted mb-0">{{ __('Track your progress and attendance for in-person trainings.') }}</p>
</div>

{{-- Progress Card --}}
<div class="card card-premium p-4 mb-4 border-0 shadow-sm" style="background:linear-gradient(135deg,#667eea,#764ba2);border-radius:20px">
    <div class="row align-items-center g-3">
        <div class="col-md-8">
            <h4 class="text-white fw-bold mb-1">{{ __('Overall progress') }}</h4>
            <p class="text-white text-opacity-75 mb-0 small">
                <i class="fa-regular fa-calendar-check me-1"></i>
                {{ $attendedCount }} / {{ $totalSessions }} {{ __('validated sessions') }}
            </p>
        </div>
        <div class="col-md-4">
            <div class="d-flex align-items-center gap-3">
                <div class="flex-grow-1" style="height:10px;background:rgba(255,255,255,0.25);border-radius:999px;overflow:hidden">
                    <div style="width:{{ $progressPct }}%;height:100%;background:#ffd700;border-radius:999px;transition:width 0.8s ease"></div>
                </div>
                <span class="text-white fw-bold fs-4">{{ $progressPct }}%</span>
            </div>
        </div>
    </div>
</div>

{{-- Trainings List (formations assignées uniquement) --}}
@forelse($trainings as $training)
    @php
        $sessions = $training->sessions;
        $attended = $sessions->filter(fn($s) => $s->attendances->isNotEmpty())->count();
        $pct = $sessions->count() > 0 ? round(($attended / $sessions->count()) * 100) : 0;
    @endphp
    <div class="card card-premium p-4 mb-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
            <div>
                <h5 class="fw-bold text-dark mb-1">{{ $training->title }}</h5>
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1">
                        <i class="fa-solid fa-calendar-days me-1"></i>
                        {{ \Carbon\Carbon::parse($training->start_date)->format('d/m/Y') }}
                    </span>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1">
                        <i class="fa-solid fa-list-ol me-1"></i>
                        {{ $sessions->count() }} {{ __('sessions') }}
                    </span>
                    <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3 py-1">
                        <i class="fa-solid fa-check-circle me-1"></i>
                        {{ $attended }}/{{ $sessions->count() }} {{ __('attendances') }}
                    </span>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2" style="min-width:120px">
                <div class="flex-grow-1" style="height:8px;background:#e5e7eb;border-radius:999px;overflow:hidden">
                    <div style="width:{{ $pct }}%;height:100%;background:linear-gradient(90deg,#22c55e,#16a34a);border-radius:999px;transition:width 0.6s ease"></div>
                </div>
                <span class="fw-bold text-dark small">{{ $pct }}%</span>
            </div>
        </div>

        @if($training->description)
            <p class="text-muted small mb-3">{{ $training->description }}</p>
        @endif

        {{-- Sessions Timeline --}}
        <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:60px">{{ __('Session') }}</th>
                        <th>{{ __('Date') }}</th>
                        <th style="width:120px">{{ __('Status') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sessions as $session)
                        @php $present = $session->attendances->isNotEmpty(); @endphp
                        <tr>
                            <td>
                                <span class="fw-bold text-dark">#{{ $session->session_number }}</span>
                            </td>
                            <td>
                                @if($session->session_date)
                                    <span class="text-muted small">
                                        <i class="fa-regular fa-calendar me-1"></i>
                                        {{ \Carbon\Carbon::parse($session->session_date)->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
                                    </span>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td>
                                @if($present)
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1">
                                        <i class="fa-solid fa-check-circle me-1"></i>{{ __('Present') }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-1">
                                        <i class="fa-regular fa-circle me-1"></i>{{ __('Pending') }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@empty
    <div class="card card-premium p-5 text-center">
        <i class="fa-solid fa-chalkboard-user fs-1 text-muted mb-3 d-block"></i>
        <h5 class="fw-bold text-dark">{{ __('No training for now') }}</h5>
        <p class="text-muted mb-0">{{ __('You are not registered for a training yet. The administrator will assign you to available trainings.') }}</p>
    </div>
@endforelse
@endsection
