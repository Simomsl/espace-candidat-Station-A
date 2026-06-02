@extends('layouts.dashboard')

@section('title', __('Candidature Status - Station A'))

@section('style')
<style>
    .stepper-candidature {
        display: flex;
        justify-content: space-between;
        position: relative;
        margin-bottom: 3rem;
    }

    .stepper-candidature::before {
        content: '';
        position: absolute;
        top: 20px;
        left: 0;
        right: 0;
        height: 4px;
        background-color: #e2e8f0;
        z-index: 1;
    }

    .stepper-progress {
        position: absolute;
        top: 20px;
        left: 0;
        height: 4px;
        background: var(--gradient-accent);
        z-index: 1;
        transition: width 0.5s ease;
    }

    .stepper-step {
        position: relative;
        z-index: 2;
        text-align: center;
        width: 100px;
    }

    .stepper-circle {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background-color: white;
        border: 4px solid #cbd5e1;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 0.75rem auto;
        font-weight: 700;
        color: #64748b;
        transition: all 0.3s ease;
    }

    .stepper-step.active .stepper-circle {
        border-color: var(--primary-color);
        color: var(--primary-color);
        box-shadow: 0 0 0 6px rgba(79, 70, 229, 0.15);
    }

    .stepper-step.completed .stepper-circle {
        background: var(--gradient-accent);
        border-color: transparent;
        color: white;
    }

    .stepper-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: #64748b;
    }

    .stepper-step.active .stepper-label,
    .stepper-step.completed .stepper-label {
        color: var(--dark-color);
        font-weight: 700;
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
            <h4 class="fw-bold text-dark mb-5"><i class="fa-solid fa-map-location-dot text-primary me-2"></i>{{ __('Funnel Progress') }}</h4>

            <!-- Stepper Progress Tracker -->
            @php
                $percent = 0;
                $step1 = 'completed';
                $step2 = 'active';
                $step3 = '';

                if($candidature->status === 'accepted' || $candidature->status === 'rejected') {
                    $percent = 100;
                    $step2 = 'completed';
                    $step3 = 'completed';
                } else {
                    $percent = 50;
                }
            @endphp

            <div class="stepper-candidature">
                <div class="stepper-progress" style="width: {{ $percent }}%;"></div>
                
                <div class="stepper-step {{ $step1 }}">
                    <div class="stepper-circle">
                        <i class="fa-solid fa-user-plus small"></i>
                    </div>
                    <span class="stepper-label">{{ __('Submitted') }}</span>
                </div>
                
                <div class="stepper-step {{ $step2 }}">
                    <div class="stepper-circle">
                        @if($candidature->status === 'pending')<span class="spinner-grow spinner-grow-sm text-warning" role="status" style="width: 14px; height: 14px;"></span>
                        @else
                            <i class="fa-solid fa-magnifying-glass small"></i>
                        @endif
                    </div>
                    <span class="stepper-label">{{ __('Reviewing') }}</span>
                </div>
                
                <div class="stepper-step {{ $step3 }}">
                    <div class="stepper-circle">
                        @if($candidature->status === 'accepted')<i class="fa-solid fa-check small"></i>
                        @elseif($candidature->status === 'rejected')<i class="fa-solid fa-xmark small"></i>
                        @else
                            <i class="fa-solid fa-flag-checkered small"></i>
                        @endif
                    </div>
                    <span class="stepper-label">{{ __('Decision') }}</span>
                </div>
            </div>

            <!-- Detailed Status Card -->
            <div class="bg-light p-4 rounded-4 mt-5">
                <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-file-circle-check text-cyan me-2"></i>{{ __('Committee Verification Note') }}</h5>
                
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="text-muted small">{{ __('Candidature Status:') }}</span>
                    @if($candidature->status === 'pending')<span class="badge-status badge-status-pending">
                            <span class="pulse-dot"></span>{{ __('Under Evaluation') }}</span>
                    @elseif($candidature->status === 'accepted')<span class="badge-status badge-status-accepted">
                            <i class="fa-solid fa-circle-check"></i>{{ __('Accepted Candidate') }}</span>
                    @else
                        <span class="badge-status badge-status-rejected">
                            <i class="fa-solid fa-circle-xmark"></i>{{ __('Application Declined') }}</span>
                    @endif
                </div>

                <p class="text-muted leading-relaxed mb-0" style="font-size: 1rem; white-space: pre-line;">{{ $candidature->note_admin ?? 'Your incubation files are currently being analyzed by the apex selection board. Updates will reflect immediately.' }}</p>
            </div>
            
            <div class="mt-4 border-top pt-4 text-center">
                <small class="text-muted"><i class="fa-solid fa-shield-halved me-1"></i>Secure tracking ID: #CAND-{{ $candidature->id }} &bull; Last updated: {{ $candidature->updated_at->format('M d, Y H:i') }}</small>
            </div>
        </div>
    </div>
</div>
@endsection
