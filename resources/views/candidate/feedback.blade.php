@extends('layouts.dashboard')

@section('title', __('Admin Feedback - Station A'))

@section('style')
<style>
    .timeline-feedback {
        position: relative;
        padding-left: 2.5rem;
    }

    .timeline-feedback::before {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        left: 15px;
        width: 2px;
        background-color: #cbd5e1;
    }

    .timeline-feedback-item {
        position: relative;
        margin-bottom: 2.5rem;
    }

    .timeline-feedback-icon {
        position: absolute;
        top: 0;
        left: -40px;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background-color: white;
        border: 2px solid var(--primary-color);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-color);
        z-index: 2;
    }

    .timeline-feedback-card {
        background: white;
        border-radius: 16px;
        border: 1px solid rgba(226, 232, 240, 0.8);
        padding: 1.5rem 2rem;
        box-shadow: 0 4px 15px rgba(15, 23, 42, 0.02);
    }
</style>
@endsection

@section('content')
<div class="mb-4">
    <h1 class="fw-bold text-dark mb-1">{{ __('Advisor Feedback Logs') }}</h1>
    <p class="text-muted">{{ __('Review private feedback and coaching evaluations submitted by selection panel mentors.') }}</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card card-premium p-4">
            <h4 class="fw-bold text-dark mb-5"><i class="fa-solid fa-comments text-cyan me-2"></i>{{ __('Feedback Timeline') }}</h4>
            
            <div class="timeline-feedback">
                @forelse($feedbacks as $feedback)
                    <div class="timeline-feedback-item">
                        <div class="timeline-feedback-icon">
                            <i class="fa-solid fa-comment-dots small"></i>
                        </div>
                        <div class="timeline-feedback-card">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 border-bottom pb-3 mb-3">
                                <div>
                                    <h6 class="fw-bold text-dark mb-0"><i class="fa-solid fa-user-shield me-2 text-primary"></i>{{ $feedback->created_by }}</h6>
                                    <small class="text-muted">{{ __('Selection Mentor / Panel Advisor') }}</small>
                                </div>
                                <span class="badge bg-light text-muted border py-1.5 px-3 rounded-pill small">
                                    <i class="fa-regular fa-calendar-days me-2"></i>{{ $feedback->created_at->format('M d, Y H:i') }}
                                </span>
                            </div>
                            <p class="text-muted mb-0 leading-relaxed" style="font-size: 1.05rem; white-space: pre-line;">{{ $feedback->message }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">
                        <i class="fa-solid fa-comment-slash fs-1 mb-3 d-block text-slate-300"></i>
                        <h4 class="fw-bold text-dark">{{ __('No Feedback Received Yet') }}</h4>
                        <p class="mb-0">{{ __('Your application is currently under initial review. We will post mentoring comments here soon!') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
