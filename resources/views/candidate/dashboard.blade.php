@extends('layouts.dashboard')

@section('title', __('Candidate Dashboard - Station A'))

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between g-3 mb-4">
    <div>
        <h1 class="fw-bold text-dark mb-1">{{ __('Hello, :name!', ['name' => $user->name]) }}</h1>
        <p class="text-muted mb-0">{{ __('Welcome back to your incubator company workspace.') }}</p>
    </div>
    
    <div>
        <span class="text-muted me-2"><i class="fa-solid fa-clock-rotate-left me-1"></i>{{ __('Status:') }}</span>
        @if($candidature->status === 'pending')<span class="badge-status badge-status-pending">
                <span class="pulse-dot"></span>{{ __('Under Review') }}</span>
        @elseif($candidature->status === 'accepted')<span class="badge-status badge-status-accepted">
                <i class="fa-solid fa-circle-check"></i>{{ __('Accepted Candidate') }}</span>
        @else
            <span class="badge-status badge-status-rejected">
                <i class="fa-solid fa-circle-xmark"></i>{{ __('Application Declined') }}</span>
        @endif
    </div>
</div>

@if($candidature && $candidature->program)
    <div class="alert alert-success border-0 shadow-sm rounded-4 p-4 mb-4 d-flex align-items-center gap-3 bg-white" style="border-left: 5px solid var(--primary-color) !important;">
        <span class="fs-2 text-primary"><i class="fa-solid fa-graduation-cap"></i></span>
        <div>
            <h5 class="fw-bold text-dark mb-1">{{ __('Votre Programme Affecté') }}</h5>
            <p class="mb-0 text-muted">{{ $candidature->program->title }}</p>
        </div>
    </div>
@else
    <div class="alert alert-warning border-0 shadow-sm rounded-4 p-4 mb-4 d-flex align-items-center gap-3 bg-white" style="border-left: 5px solid #f59e0b !important;">
        <span class="fs-2 text-warning"><i class="fa-solid fa-circle-info"></i></span>
        <div>
            <h5 class="fw-bold text-dark mb-1">{{ __('Programme d\'Incubation') }}</h5>
            <p class="mb-0 text-muted">{{ __('Aucun programme ne vous a encore été affecté par l\'administrateur.') }}</p>
        </div>
    </div>
@endif

<!-- Quick Overview Metrics -->
<div class="row g-4 mb-5">
    <div class="col-lg-4 col-md-6">
        <div class="card card-premium p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="text-muted fw-bold mb-0">{{ __('My Documents') }}</h5>
                <span class="badge bg-primary bg-opacity-10 text-primary p-2 fs-5 rounded-3"><i class="fa-solid fa-file-arrow-up"></i></span>
            </div>
            <h2 class="fw-extrabold mb-1">{{ $documentCount }}</h2>
            <small class="text-muted">{{ __('Pitch decks and certificates') }}</small>
            <a href="{{ route('candidate.documents.index') }}" class="btn btn-link text-primary text-decoration-none fw-semibold p-0 mt-3"><small>{{ __('Upload files') }}<i class="fa-solid fa-arrow-right ms-2"></i></small></a>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="card card-premium p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="text-muted fw-bold mb-0">{{ __('Admin Feedback') }}</h5>
                <span class="badge bg-cyan bg-opacity-10 text-cyan p-2 fs-5 rounded-3"><i class="fa-solid fa-comments"></i></span>
            </div>
            <h2 class="fw-extrabold mb-1">{{ $feedbackCount }}</h2>
            <small class="text-muted">{{ __('Milestone advisor notes') }}</small>
            <a href="{{ route('candidate.feedback') }}" class="btn btn-link text-cyan text-decoration-none fw-semibold p-0 mt-3"><small>{{ __('View feedback timeline') }}<i class="fa-solid fa-arrow-right ms-2"></i></small></a>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="card card-premium p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="text-muted fw-bold mb-0">{{ __('Direct Chat') }}</h5>
                <span class="badge bg-warning bg-opacity-10 text-warning p-2 fs-5 rounded-3"><i class="fa-solid fa-envelope"></i></span>
            </div>
            <h2 class="fw-extrabold mb-1">{{ $unreadMessagesCount }}</h2>
            <small class="text-muted">{{ __('Chat transactions with admin') }}</small>
            <a href="{{ route('candidate.messages.index') }}" class="btn btn-link text-warning text-decoration-none fw-semibold p-0 mt-3"><small>{{ __('Open chat thread') }}<i class="fa-solid fa-arrow-right ms-2"></i></small></a>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Status update explanation -->
    <div class="col-lg-7">
        <div class="card card-premium p-4 h-100">
            <h4 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-circle-info text-primary me-2"></i>{{ __('Application Status Update') }}</h4>
            
            <div class="bg-light p-4 rounded-4 mb-4">
                <div class="d-flex align-items-start gap-3">
                    <span class="fs-1 text-primary"><i class="fa-solid fa-clipboard-question"></i></span>
                    <div>
                        <h5 class="fw-bold text-dark">{{ __('Selection Note') }}</h5>
                        <p class="text-muted mb-0 leading-relaxed">{{ $candidature->note_admin ?? __('Your application details are currently being processed by the administration board. Upload any supporting credentials to speed up processing.') }}</p>
                    </div>
                </div>
            </div>

            <h5 class="fw-bold mb-3 text-dark">{{ __('Required Actions') }}</h5>
            <ul class="list-unstyled mb-0">
                <li class="d-flex align-items-center gap-3 mb-3">
                    <span class="badge bg-success bg-opacity-10 text-success rounded-circle p-2"><i class="fa-solid fa-check fs-6"></i></span>
                    <span class="text-muted">{{ __('Setup your incubation candidate profile completely.') }}</span>
                </li>
                <li class="d-flex align-items-center gap-3 mb-3">
                    <span class="badge bg-{{ $documentCount > 0 ? 'success' : 'warning' }} bg-opacity-10 text-{{ $documentCount > 0 ? 'success' : 'warning' }} rounded-circle p-2"><i class="fa-solid fa-{{ $documentCount > 0 ? 'check' : 'arrow-up' }} fs-6"></i></span>
                    <span class="text-muted">{{ __('Upload your startup presentation pitch deck / team CV.') }}</span>
                </li>
                <li class="d-flex align-items-center gap-3">
                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-circle p-2"><i class="fa-solid fa-comments fs-6"></i></span>
                    <span class="text-muted">{{ __('Reply to selection committee direct questions if any.') }}</span>
                </li>
            </ul>
        </div>
    </div>

    <!-- Recent feedbacks -->
    <div class="col-lg-5">
        <div class="card card-premium p-4 h-100">
            <h4 class="fw-bold mb-4 text-dark"><i class="fa-solid fa-comments-dollar text-cyan me-2"></i>{{ __('Recent Advising Feedback') }}</h4>
            
            <div class="d-flex flex-column gap-3">
                @forelse($latestFeedback as $feedback)
                    <div class="p-3 border rounded-3 bg-light bg-opacity-50">
                        <p class="text-muted mb-2 small leading-relaxed">"{{ $feedback->message }}"</p>
                        <div class="d-flex align-items-center justify-content-between border-top pt-2">
                            <span class="small fw-semibold text-dark"><i class="fa-solid fa-user-shield me-2 text-primary"></i>{{ $feedback->created_by }}</span>
                            <span class="small text-muted"><i class="fa-solid fa-calendar me-1"></i>{{ $feedback->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">
                        <i class="fa-solid fa-comment-slash fs-2 mb-3"></i>
                        <p class="mb-0">{{ __('No feedbacks have been received yet.') }}</p>
                    </div>
                @endforelse
            </div>
            
            @if($latestFeedback->count() >0)<a href="{{ route('candidate.feedback') }}" class="btn btn-outline-custom w-100 rounded-pill btn-sm mt-3">{{ __('View Complete Timeline') }}</a>
            @endif
        </div>
    </div>
</div>

{{-- Program Tasks Checklist --}}
@if($tasks->isNotEmpty())
<div class="card card-premium p-4 mt-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h4 class="fw-bold text-dark mb-0">
            <i class="fa-solid fa-clipboard-list text-primary me-2"></i>{{ __('Tâches du Programme') }}
        </h4>
        @if($candidature && $candidature->program_id)
            <a href="{{ route('candidate.programs.show', $candidature->program_id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                {{ __('Voir le programme') }} <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        @endif
    </div>
    @php
        $completedCount = $tasks->where('status', 'completed')->count();
        $totalCount = $tasks->count();
        $pct = $totalCount > 0 ? round($completedCount / $totalCount * 100) : 0;
        $actionRoutes = [
            'upload_document' => route('candidate.documents.index'),
            'complete_profile' => route('candidate.profile'),
            'submit_project'   => route('candidate.project.create'),
        ];
        $actionIcons = [
            'upload_document' => 'fa-file-arrow-up',
            'complete_profile' => 'fa-user-gear',
            'submit_project'   => 'fa-lightbulb',
            'other'            => 'fa-circle-check',
        ];
    @endphp
    <div class="mb-3">
        <div class="d-flex justify-content-between small fw-semibold text-muted mb-1">
            <span>{{ $completedCount }}/{{ $totalCount }} {{ __('complétées') }}</span>
            <span>{{ $pct }}%</span>
        </div>
        <div class="progress rounded-pill" style="height: 8px;">
            <div class="progress-bar" role="progressbar" style="width: {{ $pct }}%; background: var(--primary-color);" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
    </div>
    <div class="d-flex flex-column gap-2">
        @foreach($tasks as $task)
            @php
                $isDone = ($task->status === 'completed');
                $icon = $actionIcons[$task->action_type] ?? 'fa-circle-check';
                $targetRoute = $actionRoutes[$task->action_type] ?? null;
            @endphp
            <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="background: {{ $isDone ? 'rgba(16,185,129,0.05)' : '#f8fafc' }}; border: 1px solid {{ $isDone ? 'rgba(16,185,129,0.2)' : 'rgba(226,232,240,0.8)' }};">
                <span class="rounded-circle p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width:36px;height:36px; background: {{ $isDone ? 'rgba(16,185,129,0.15)' : 'rgba(99,102,241,0.1)' }}; color: {{ $isDone ? '#059669' : '#4f46e5' }};">
                    <i class="fa-solid {{ $isDone ? 'fa-check' : $icon }} small"></i>
                </span>
                <span class="fw-semibold text-dark flex-grow-1 {{ $isDone ? 'text-decoration-line-through text-muted' : '' }}">{{ $task->title }}</span>
                @if(!$isDone)
                    @if($task->action_type === 'other')
                        <form action="{{ route('candidate.tasks.complete', $task->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-gradient rounded-pill px-3 fw-bold" type="submit" style="font-size:0.78rem;">{{ __('Valider') }}</button>
                        </form>
                    @elseif($targetRoute)
                        <a href="{{ $targetRoute }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold" style="font-size:0.78rem; white-space:nowrap;">
                            <i class="fa-solid fa-arrow-right me-1"></i>{{ __('Faire') }}
                        </a>
                    @endif
                @else
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3" style="font-size:0.75rem;">{{ __('Fait') }}</span>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endif
@endsection

