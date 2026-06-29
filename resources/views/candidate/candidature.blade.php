@extends('layouts.dashboard')

@section('title', __('Candidature Status - Station A'))

@section('style')
<style>
    .timeline-vertical {
        position: relative;
        padding-left: 3.5rem;
        margin-top: 2rem;
    }

    .timeline-vertical::before {
        content: '';
        position: absolute;
        top: 15px;
        left: 20px;
        bottom: 15px;
        width: 4px;
        background-color: #e2e8f0;
        z-index: 1;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 2.5rem;
    }

    .timeline-marker {
        position: absolute;
        left: -3.5rem;
        top: 0;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background-color: white;
        border: 4px solid #cbd5e1;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        color: #94a3b8;
        z-index: 2;
        transition: all 0.3s ease;
    }

    .timeline-item.completed .timeline-marker {
        background: var(--gradient-accent);
        border-color: transparent;
        color: black;
        box-shadow: 0 4px 10px rgba(170, 255, 0, 0.2);
    }

    .timeline-item.active .timeline-marker {
        border-color: var(--primary-color);
        color: var(--primary-color);
        box-shadow: 0 0 0 6px rgba(170, 255, 0, 0.15);
        background-color: var(--dark-color);
    }

    .timeline-content {
        padding: 1.25rem 1.5rem;
        background: white;
        border-radius: 16px;
        border: 1px solid rgba(226, 232, 240, 0.8);
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.01);
        transition: all 0.3s ease;
    }

    .timeline-item.active .timeline-content {
        border-left: 4px solid var(--primary-color);
        box-shadow: 0 4px 25px rgba(15, 23, 42, 0.04);
    }

    .timeline-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.25rem;
    }

    .timeline-date {
        font-size: 0.8rem;
        color: #94a3b8;
        font-weight: 600;
        display: block;
        margin-bottom: 0.75rem;
    }

    .timeline-comment {
        font-size: 0.95rem;
        color: #64748b;
        line-height: 1.5;
        background-color: #f8fafc;
        padding: 0.75rem 1rem;
        border-radius: 8px;
        border-left: 2px solid #cbd5e1;
        margin-top: 0.5rem;
    }
</style>
@endsection

@section('content')
<div class="mb-4">
    <h1 class="fw-bold text-dark mb-1">{{ __('Candidature File Tracker') }}</h1>
    <p class="text-muted">{{ __('Track the progress of your application file in real-time as it proceeds through selection cycles.') }}</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card card-premium p-4 p-md-5">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <h4 class="fw-bold text-dark mb-0"><i class="fa-solid fa-map-location-dot text-primary me-2"></i>{{ __('Funnel Progress') }}</h4>
                <span class="badge bg-dark rounded-pill px-3 py-2 text-white">ID: #CAND-{{ $candidature->id }}</span>
            </div>

            @php
                $steps = $candidature->getInitializedSteps();
                
                $icons = [
                    1 => 'fa-paper-plane',
                    2 => 'fa-graduation-cap',
                    3 => 'fa-magnifying-glass',
                    4 => 'fa-calendar-days',
                    5 => 'fa-signature',
                    6 => 'fa-chalkboard-user',
                    7 => 'fa-flag-checkered'
                ];

                $stepTitles = [
                    1 => __('Candidature soumise'),
                    2 => __('Affectation à un programme'),
                    3 => __('Dossier en cours d’analyse'),
                    4 => __('Entretien programmé (si applicable)'),
                    5 => __('Candidature acceptée ou refusée'),
                    6 => __('Participation aux formations'),
                    7 => __('Programme terminé')
                ];
            @endphp

            <div class="timeline-vertical">
                @foreach($steps as $step)
                    @php
                        $itemClass = $step->status; // completed, active, pending
                        $iconClass = $icons[$step->step_number] ?? 'fa-circle';
                        $title = $stepTitles[$step->step_number] ?? 'Étape';
                    @endphp

                    <div class="timeline-item {{ $itemClass }}">
                        <div class="timeline-marker">
                            @if($step->status === 'completed')
                                <i class="fa-solid fa-check"></i>
                            @elseif($step->status === 'active')
                                <span class="spinner-grow spinner-grow-sm text-primary" role="status" style="width: 14px; height: 14px; margin-top: -2px;"></span>
                            @else
                                <i class="fa-solid {{ $iconClass }} small text-muted"></i>
                            @endif
                        </div>
                        
                        <div class="timeline-content">
                            <div class="d-flex justify-content-between align-items-start flex-wrap">
                                <div>
                                    <h5 class="timeline-title">{{ $title }}</h5>
                                    @if($step->status_date)
                                        <span class="timeline-date">
                                            <i class="fa-regular fa-calendar-check me-1"></i>
                                            {{ $step->status_date->format('d M Y, H:i') }}
                                        </span>
                                    @else
                                        <span class="timeline-date text-muted font-normal italic">
                                            <i class="fa-regular fa-clock me-1"></i>
                                            {{ __('Awaiting Action') }}
                                        </span>
                                    @endif
                                </div>
                                
                                <div>
                                    @if($step->status === 'completed')
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1.5" style="font-size: 0.75rem;">
                                            <i class="fa-solid fa-circle-check me-1"></i>{{ __('Completed') }}
                                        </span>
                                    @elseif($step->status === 'active')
                                        <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1.5" style="font-size: 0.75rem;">
                                            <i class="fa-solid fa-spinner fa-spin me-1"></i>{{ __('In Progress') }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-1.5" style="font-size: 0.75rem;">
                                            <i class="fa-regular fa-circle me-1"></i>{{ __('Pending') }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            @if($step->comment)
                                <div class="timeline-comment">
                                    {{ $step->comment }}
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 border-top pt-4 text-center">
                <small class="text-muted"><i class="fa-solid fa-shield-halved me-1"></i>Secure tracking ID: #CAND-{{ $candidature->id }} &bull; Last updated: {{ $candidature->updated_at->format('M d, Y H:i') }}</small>
            </div>
        </div>
    </div>
</div>
@endsection
