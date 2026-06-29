@extends('layouts.dashboard')

@section('title', __('My Trainings - Station A'))

@section('content')
<div class="mb-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
    <div>
        <h1 class="fw-bold text-dark mb-1">
            <i class="fa-solid fa-chalkboard-user me-2 text-primary"></i>{{ __('My Trainings') }}
        </h1>
        <p class="text-muted mb-0">{{ __('Track your progress, view your training schedule, and download your success certificates.') }}</p>
    </div>
</div>

@php
    $allSessions = collect();
    foreach($trainings as $t) {
        foreach($t->sessions as $s) {
            $s->training_title = $t->title;
            $s->training_description = $t->description;
            $allSessions->push($s);
        }
    }
    $allSessions = $allSessions->sortBy('session_date');
    $now = now();
    $nextSession = $allSessions->first(fn($s) => $s->session_date && $s->session_date->isAfter($now));
@endphp

@if($nextSession)
    {{-- Highlight Next Session --}}
    <div class="card card-premium p-4 mb-4 border-0 text-white" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); border-radius: 20px;">
        <div class="row align-items-center g-3">
            <div class="col-md-8">
                <span class="badge bg-primary text-black fw-bold mb-2 px-3 py-1.5 rounded-pill"><i class="fa-solid fa-star me-1"></i>PROCHAINE SÉANCE</span>
                <h3 class="fw-bold mb-1">{{ $nextSession->training_title }}</h3>
                <p class="text-white text-opacity-75 mb-0 small">
                    <i class="fa-regular fa-calendar-check me-1"></i>
                    Session #{{ $nextSession->session_number }} &bull; 
                    <i class="fa-regular fa-clock mx-1"></i> {{ $nextSession->session_date ? $nextSession->session_date->format('d/m/Y H:i') : 'N/A' }} &bull;
                    <i class="fa-solid fa-location-dot mx-1"></i> {{ $nextSession->location ?? $nextSession->training->location ?? 'Espace Station A' }}
                </p>
            </div>
            <div class="col-md-4 text-md-end">
                <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill fw-bold border border-warning border-opacity-20">
                    <i class="fa-solid fa-clock-rotate-left me-1"></i>
                    {{ $nextSession->session_date ? $nextSession->session_date->diffForHumans() : '' }}
                </span>
            </div>
        </div>
    </div>
@endif

{{-- Progress Bar --}}
<div class="card card-premium p-4 mb-4 border-0 shadow-sm" style="background: linear-gradient(135deg, #a8ff78, #78ffd6); border-radius: 20px;">
    <div class="row align-items-center g-3">
        <div class="col-md-8">
            <h4 class="text-dark fw-bold mb-1">{{ __('Overall progress') }}</h4>
            <p class="text-dark text-opacity-75 mb-0 small">
                <i class="fa-regular fa-calendar-check me-1"></i>
                {{ $attendedCount }} / {{ $totalSessions }} {{ __('validated sessions') }}
            </p>
        </div>
        <div class="col-md-4">
            <div class="d-flex align-items-center gap-3">
                <div class="flex-grow-1" style="height:10px; background: rgba(0,0,0,0.1); border-radius: 999px; overflow: hidden;">
                    <div style="width: {{ $progressPct }}%; height:100%; background: #000; border-radius: 999px; transition: width 0.8s ease;"></div>
                </div>
                <span class="text-dark fw-bold fs-4">{{ $progressPct }}%</span>
            </div>
        </div>
    </div>
</div>

<!-- Tab Navigation -->
<ul class="nav nav-pills mb-4 gap-2 bg-light p-2 rounded-4" id="trainingsTabs" role="tablist" style="width: fit-content;">
    <li class="nav-item" role="presentation">
        <button class="nav-link active rounded-3 fw-bold" id="list-tab" data-bs-toggle="tab" data-bs-target="#list-pane" type="button" role="tab"><i class="fa-solid fa-list me-2"></i>{{ __('Trainings List') }}</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link rounded-3 fw-bold" id="calendar-tab" data-bs-toggle="tab" data-bs-target="#calendar-pane" type="button" role="tab"><i class="fa-solid fa-calendar-days me-2"></i>{{ __('Calendar Schedule') }}</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link rounded-3 fw-bold" id="attestations-tab" data-bs-toggle="tab" data-bs-target="#attestations-pane" type="button" role="tab"><i class="fa-solid fa-medal me-2"></i>{{ __('Attestations PDF') }}</button>
    </li>
</ul>

<div class="tab-content" id="trainingsTabsContent">
    
    <!-- Tab 1: List View -->
    <div class="tab-pane fade show active" id="list-pane" role="tabpanel" aria-labelledby="list-tab">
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
                    <div class="d-flex align-items-center gap-2" style="min-width: 120px;">
                        <div class="flex-grow-1" style="height: 8px; background: #e5e7eb; border-radius: 999px; overflow: hidden;">
                            <div style="width: {{ $pct }}%; height: 100%; background: linear-gradient(90deg, #22c55e, #16a34a); border-radius: 999px; transition: width 0.6s ease;"></div>
                        </div>
                        <span class="fw-bold text-dark small">{{ $pct }}%</span>
                    </div>
                </div>

                @if($training->description)
                    <p class="text-muted small mb-3">{{ $training->description }}</p>
                @endif

                {{-- Sessions List --}}
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 80px;">{{ __('Session') }}</th>
                                <th>{{ __('Date & Hour') }}</th>
                                <th>{{ __('Lieu') }}</th>
                                <th style="width: 150px;">{{ __('Presence') }}</th>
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
                                                {{ \Carbon\Carbon::parse($session->session_date)->locale('fr')->isoFormat('dddd D MMMM YYYY [à] HH:mm') }}
                                            </span>
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="text-muted small">
                                            <i class="fa-solid fa-location-dot me-1 text-danger"></i>
                                            {{ $session->location ?? $training->location ?? 'Station A' }}
                                        </span>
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
    </div>

    <!-- Tab 2: Calendar View -->
    <div class="tab-pane fade" id="calendar-pane" role="tabpanel" aria-labelledby="calendar-tab">
        <div class="card card-premium p-4">
            <h5 class="fw-bold text-dark mb-4"><i class="fa-regular fa-calendar text-primary me-2"></i>{{ __('Chronological Session Agenda') }}</h5>
            
            <div class="row g-3">
                @forelse($allSessions as $session)
                    @php 
                        $present = $session->attendances->isNotEmpty();
                        $isUpcoming = $session->session_date && $session->session_date->isAfter($now);
                    @endphp
                    <div class="col-md-6 col-lg-4">
                        <div class="card p-3 h-100 {{ $isUpcoming ? 'border-primary border-opacity-20 bg-primary bg-opacity-5' : 'bg-light border-0' }} rounded-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-dark rounded-pill small px-2 py-1 text-white">Séance #{{ $session->session_number }}</span>
                                @if($present)
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill small px-2.5 py-1">
                                        <i class="fa-solid fa-circle-check"></i> Présent
                                    </span>
                                @elseif($isUpcoming)
                                    <span class="badge bg-primary bg-opacity-15 text-primary rounded-pill small px-2.5 py-1">
                                        À venir
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill small px-2.5 py-1">
                                        Absent / Non fait
                                    </span>
                                @endif
                            </div>
                            <h6 class="fw-bold text-dark mb-1 text-truncate" title="{{ $session->training_title }}">{{ $session->training_title }}</h6>
                            <p class="text-muted small mb-2 text-truncate" title="{{ $session->training_description }}">{{ $session->training_description }}</p>
                            
                            <hr class="my-2">
                            
                            <div class="small text-muted mb-1">
                                <i class="fa-regular fa-calendar-days text-primary me-1"></i>
                                {{ $session->session_date ? $session->session_date->format('d M Y') : 'N/A' }}
                            </div>
                            <div class="small text-muted mb-1">
                                <i class="fa-regular fa-clock text-primary me-1"></i>
                                {{ $session->session_date ? $session->session_date->format('H:i') : 'N/A' }}
                            </div>
                            <div class="small text-muted">
                                <i class="fa-solid fa-location-dot text-danger me-1"></i>
                                {{ $session->location ?? $session->training->location ?? 'Station A' }}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5 text-muted">
                        <i class="fa-solid fa-calendar-xmark fs-2 d-block mb-2 text-muted"></i>
                        {{ __('No training sessions found.') }}
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Tab 3: Attestations View -->
    <div class="tab-pane fade" id="attestations-pane" role="tabpanel" aria-labelledby="attestations-tab">
        <div class="card card-premium p-4">
            <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-medal text-warning me-2"></i>{{ __('My Certifications & Attestations') }}</h5>
            <p class="text-muted small mb-4">{{ __('Success certifications are automatically unlocked once you complete all sessions of a training or program.') }}</p>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('Program / Training') }}</th>
                            <th>{{ __('Date de Délivrance') }}</th>
                            <th>{{ __('ID Certificat') }}</th>
                            <th class="text-end">{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attestations as $att)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-sm rounded bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                            <i class="fa-solid fa-medal fs-4"></i>
                                        </div>
                                        <div>
                                            <span class="fw-bold text-dark d-block">
                                                @if($att->training)
                                                    Formation : {{ $att->training->title }}
                                                @else
                                                    Programme : {{ $att->program->title }}
                                                @endif
                                            </span>
                                            <span class="text-muted small">Station A Accréditation</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-muted small">{{ $att->issued_at->format('d/m/Y') }}</span>
                                </td>
                                <td>
                                    <code class="small text-muted">{{ $att->uuid }}</code>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('candidate.attestations.download', $att->id) }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                        <i class="fa-solid fa-download me-1"></i> {{ __('Télécharger') }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-award fs-1 d-block mb-3 text-muted"></i>
                                    {{ __('You do not have any unlocked certifications yet.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
