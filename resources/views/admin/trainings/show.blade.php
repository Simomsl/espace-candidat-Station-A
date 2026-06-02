@extends('layouts.dashboard')

@section('title', $training->title . ' — ' . __('Attendances'))

@push('styles')
<style>
    .session-badge {
        width: 36px; height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700;
        font-size: 0.85rem;
        flex-shrink: 0;
    }
    .attendance-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 500;
        background: #f0fdf4;
        color: #16a34a;
        border: 1px solid #bbf7d0;
    }
    @media print {
        .no-print { display: none !important; }
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-wrap align-items-center gap-3 mb-2 no-print">
    <a href="{{ route('admin.trainings.index') }}" class="btn btn-outline-secondary btn-sm rounded-circle" style="width:36px;height:36px;padding:0;display:flex;align-items:center;justify-content:center">
        <i class="fa-solid fa-arrow-left"></i>
    </a>
    <div class="flex-grow-1">
        <h1 class="fw-bold text-dark mb-0">{{ $training->title }}</h1>
        <div class="d-flex flex-wrap gap-2 mt-1">
            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">
                <i class="fa-solid fa-calendar-days me-1"></i>{{ __('Start') }}: {{ \Carbon\Carbon::parse($training->start_date)->format('d/m/Y') }}
            </span>
            <span class="badge bg-purple bg-opacity-10 text-purple rounded-pill px-3" style="background:rgba(139,92,246,.1);color:#7c3aed">
                <i class="fa-solid fa-list-ol me-1"></i>{{ $training->total_sessions }} {{ __('sessions') }}
            </span>
            @if($training->program)
                <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3">
                    <i class="fa-solid fa-diagram-project me-1"></i>{{ $training->program->title }}
                </span>
            @endif
        </div>
    </div>
    <a href="{{ route('admin.trainings.assign.form', $training->id) }}" class="btn btn-primary rounded-pill px-4">
        <i class="fa-solid fa-user-plus me-2"></i>{{ __('Assign candidates') }}
    </a>
    <a href="{{ route('admin.trainings.qrcodes', $training->id) }}" target="_blank" class="btn btn-outline-primary rounded-pill px-4">
        <i class="fa-solid fa-qrcode me-2"></i>{{ __('Session QR Codes') }}
    </a>
</div>

@if($training->description)
    <p class="text-muted mb-4 no-print">{{ $training->description }}</p>
@endif

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4 no-print" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Progress par candidat --}}
@if($candidateProgress->isNotEmpty())
    <div class="card card-premium p-4 mb-4 no-print">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="fw-bold mb-0"><i class="fa-solid fa-users me-2 text-primary"></i>{{ __('Candidate progress') }}</h5>
            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">{{ $candidateProgress->count() }} {{ __('candidate(s)') }}</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>{{ __('Candidate') }}</th>
                        <th>CIN</th>
                        <th>{{ __('Progress') }}</th>
                        <th>{{ __('Attendances') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($candidateProgress as $cand)
                        @php $p = $cand->progress; @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:0.8rem;flex-shrink:0">
                                        {{ strtoupper(substr($cand->user->name ?? '?', 0, 2)) }}
                                    </div>
                                    <span class="fw-semibold small">{{ $cand->user->name ?? '—' }}</span>
                                </div>
                            </td>
                            <td class="text-muted small">{{ $cand->cin ?? '—' }}</td>
                            <td style="min-width:140px">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="flex-grow-1" style="height:8px;background:#e5e7eb;border-radius:999px;overflow:hidden">
                                        <div style="width:{{ $p['pct'] }}%;height:100%;background:{{ $p['pct'] == 100 ? '#22c55e' : '#6366f1' }};border-radius:999px"></div>
                                    </div>
                                    <span class="fw-bold small {{ $p['pct'] == 100 ? 'text-success' : 'text-dark' }}">{{ $p['pct'] }}%</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-{{ $p['attended'] == $p['total'] ? 'success' : 'warning' }} bg-opacity-10 text-{{ $p['attended'] == $p['total'] ? 'success' : 'warning' }} rounded-pill px-3 py-1">
                                    {{ $p['attended'] }}/{{ $p['total'] }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@else
    <div class="card card-premium p-4 text-center mb-4 no-print">
        <i class="fa-solid fa-users-slash fs-2 text-muted mb-2 d-block"></i>
        <h5 class="fw-bold text-dark">{{ __('No assigned candidates') }}</h5>
        <p class="text-muted mb-3">{{ __('Assign candidates to this training to generate their personalized QR codes.') }}</p>
        <a href="{{ route('admin.trainings.assign.form', $training->id) }}" class="btn btn-primary rounded-pill px-4">
            <i class="fa-solid fa-user-plus me-2"></i>{{ __('Assign candidates') }}
        </a>
    </div>
@endif

{{-- Sessions & QR Codes --}}
<h5 class="fw-bold mb-3"><i class="fa-solid fa-calendar-days me-2 text-primary"></i>{{ __('Sessions & QR Codes') }}</h5>
<div class="row g-3 mb-5">
    @foreach($attendanceStats as $stat)
        @php $session = $stat['session']; @endphp
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card card-premium p-3 h-100">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:0.75rem;flex-shrink:0">
                        {{ $session->session_number }}
                    </div>
                    <div>
                        <div class="fw-bold text-dark small">{{ __('Session') }} {{ $session->session_number }}</div>
                        @if($session->session_date)
                            <div class="text-muted" style="font-size:0.68rem">
                                {{ \Carbon\Carbon::parse($session->session_date)->format('d/m/Y') }}
                            </div>
                        @endif
                    </div>
                    <span class="ms-auto badge bg-success bg-opacity-10 text-success rounded-pill" style="font-size:0.7rem">
                        {{ $stat['count'] }} {{ __('present') }}
                    </span>
                </div>

                @if($stat['attendees']->isNotEmpty())
                    <div style="font-size:0.7rem;max-height:80px;overflow-y:auto">
                        @foreach($stat['attendees'] as $att)
                            <div class="text-muted">• {{ $att->user->name ?? '—' }}</div>
                        @endforeach
                    </div>
                @else
                    <div class="text-muted small" style="font-size:0.7rem">{{ __('No attendance') }}</div>
                @endif

                {{-- QR Code de la séance --}}
                <div class="mt-2 pt-2 text-center border-top no-print">
                    @php $scanUrl = route('attendance.scan', $session->qr_token); @endphp
                    <button class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="window.open('{{ route('admin.trainings.qrcodes', $training->id) }}?session={{ $session->id }}', '_blank')">
                        <i class="fa-solid fa-qrcode me-1"></i>QR Code
                    </button>
                    <button onclick="copyUrl('{{ $scanUrl }}')" class="btn btn-sm btn-outline-secondary rounded-pill px-2" title="{{ __('Copy link') }}">
                        <i class="fa-solid fa-copy"></i>
                    </button>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection

@push('scripts')
<script>
    function copyUrl(url) {
        navigator.clipboard.writeText(url).then(() => {
            alert('{{ __('Link copied!') }}');
        });
    }
</script>
@endpush
