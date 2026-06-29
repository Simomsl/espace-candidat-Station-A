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
    .session-card {
        transition: all 0.2s ease;
    }
    .session-card:hover {
        border-color: #6366f1;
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
    <a href="{{ route('admin.trainings.edit', $training->id) }}" class="btn btn-outline-primary rounded-pill px-3">
        <i class="fa-solid fa-pen me-2"></i>{{ __('Edit') }}
    </a>
    <a href="{{ route('admin.trainings.assign.form', $training->id) }}" class="btn btn-primary rounded-pill px-4">
        <i class="fa-solid fa-user-plus me-2"></i>{{ __('Assign candidates') }}
    </a>
    <button type="button" class="btn btn-outline-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#assignProgramModal">
        <i class="fa-solid fa-users me-2"></i>{{ __('Assign by program') }}
    </button>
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
<div class="d-flex align-items-center justify-content-between mb-3">
    <h5 class="fw-bold mb-0"><i class="fa-solid fa-calendar-days me-2 text-primary"></i>{{ __('Sessions & QR Codes') }}</h5>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#reorderModal">
            <i class="fa-solid fa-arrow-up-arrow-down me-1"></i>{{ __('Reorder') }}
        </button>
    </div>
</div>
<div class="row g-3 mb-5" id="sessionsContainer">
    @foreach($attendanceStats as $stat)
        @php $session = $stat['session']; @endphp
        <div class="col-6 col-md-4 col-lg-3" data-session-id="{{ $session->id }}">
            <div class="card card-premium p-3 h-100 session-card">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:0.75rem;flex-shrink:0">
                        {{ $session->session_number }}
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-bold text-dark small">{{ __('Session') }} {{ $session->session_number }}</div>
                        @if($session->session_date)
                            <div class="text-muted" style="font-size:0.68rem">
                                {{ \Carbon\Carbon::parse($session->session_date)->format('d/m/Y H:i') }}
                            </div>
                        @endif
                        @if($session->location)
                            <div class="text-muted" style="font-size:0.65rem">
                                <i class="fa-solid fa-location-dot me-1"></i>{{ $session->location }}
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

                {{-- Actions --}}
                <div class="mt-2 pt-2 d-flex gap-1 border-top no-print">
                    @php $scanUrl = route('attendance.scan', $session->qr_token); @endphp
                    <button class="btn btn-sm btn-outline-primary rounded-pill px-2 flex-grow-1" onclick="window.open('{{ route('admin.trainings.qrcodes', $training->id) }}?session={{ $session->id }}', '_blank')" style="font-size:0.7rem">
                        <i class="fa-solid fa-qrcode me-1"></i>QR
                    </button>
                    <button onclick="copyUrl('{{ $scanUrl }}')" class="btn btn-sm btn-outline-secondary rounded-pill px-2" title="{{ __('Copy link') }}" style="font-size:0.7rem">
                        <i class="fa-solid fa-copy"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-info rounded-pill px-2" title="{{ __('Edit session') }}" data-bs-toggle="modal" data-bs-target="#editSessionModal-{{ $session->id }}" style="font-size:0.7rem">
                        <i class="fa-solid fa-pen"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- Edit Session Modal --}}
        <div class="modal fade" id="editSessionModal-{{ $session->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content border-0 rounded-4 shadow">
                    <div class="modal-header bg-dark text-white py-3 rounded-top-4">
                        <h5 class="modal-title fw-bold"><i class="fa-solid fa-pen me-2"></i>{{ __('Session') }} #{{ $session->session_number }}</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                    </div>
                    <form action="{{ route('admin.trainings.sessions.update', [$training->id, $session->id]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">{{ __('Session number') }}</label>
                                <input type="number" name="session_number" class="form-control" value="{{ $session->session_number }}" min="1" max="{{ $training->total_sessions }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">{{ __('Date & Hour') }}</label>
                                <input type="datetime-local" name="session_date" class="form-control" value="{{ $session->session_date ? \Carbon\Carbon::parse($session->session_date)->format('Y-m-d\TH:i') : '' }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small">{{ __('Location') }}</label>
                                <input type="text" name="location" class="form-control" value="{{ $session->location }}" placeholder="{{ __('Espace Station A') }}">
                            </div>
                        </div>
                        <div class="modal-footer border-0 p-3 bg-light rounded-bottom-4">
                            <button type="button" class="btn btn-outline-custom rounded-pill" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">{{ __('Save') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>

{{-- Reorder Modal --}}
<div class="modal fade" id="reorderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header bg-dark text-white py-3 rounded-top-4">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-arrow-up-arrow-down me-2"></i>{{ __('Reorder Sessions') }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
            </div>
            <form action="{{ route('admin.trainings.sessions.reorder', $training->id) }}" method="POST" id="reorderForm">
                @csrf
                <div class="modal-body p-4">
                    <p class="text-muted small mb-3">{{ __('Drag or use the arrows to reorder sessions, then click Save.') }}</p>
                    <div id="reorderList" class="list-group rounded-3">
                        @foreach($attendanceStats as $stat)
                            @php $session = $stat['session']; @endphp
                            <div class="list-group-item d-flex align-items-center gap-3 border-0 bg-light mb-1 rounded-3 reorder-item" data-id="{{ $session->id }}">
                                <div class="d-flex gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-secondary reorder-up" style="padding:0 6px;font-size:0.7rem" tabindex="-1">
                                        <i class="fa-solid fa-chevron-up"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary reorder-down" style="padding:0 6px;font-size:0.7rem" tabindex="-1">
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </button>
                                </div>
                                <span class="badge bg-primary rounded-pill reorder-number">{{ $session->session_number }}</span>
                                <div class="flex-grow-1">
                                    <span class="fw-semibold small">{{ $session->session_date ? \Carbon\Carbon::parse($session->session_date)->format('d/m/Y H:i') : __('No date') }}</span>
                                    @if($session->location)
                                        <span class="text-muted small ms-2"><i class="fa-solid fa-location-dot"></i> {{ $session->location }}</span>
                                    @endif
                                </div>
                                <input type="hidden" name="sessions[{{ $loop->index }}][id]" value="{{ $session->id }}">
                                <input type="hidden" name="sessions[{{ $loop->index }}][session_number]" value="{{ $session->session_number }}" class="session-number-input">
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer border-0 p-3 bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-outline-custom rounded-pill" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">{{ __('Save Order') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Assign by Program Modal --}}
<div class="modal fade" id="assignProgramModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header bg-dark text-white py-3 rounded-top-4">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-users me-2"></i>{{ __('Inscrire par programme') }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
            </div>
            <form action="{{ route('admin.trainings.assign-program', $training->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <p class="text-muted">{{ __('Sélectionnez un programme pour inscrire tous ses candidats à cette formation en une seule opération.') }}</p>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">{{ __('Programme') }}</label>
                        <select name="program_id" class="form-select form-control-premium" required>
                            <option value="">{{ __('-- Choisir un programme --') }}</option>
                            @foreach(\App\Models\Program::all() as $p)
                                <option value="{{ $p->id }}">{{ $p->title }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 p-3 bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-outline-custom rounded-pill" data-bs-dismiss="modal">{{ __('Annuler') }}</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">{{ __('Inscrire tous les candidats') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function copyUrl(url) {
        navigator.clipboard.writeText(url).then(() => {
            alert('{{ __('Link copied!') }}');
        });
    }

    // Reorder logic
    document.getElementById('reorderList')?.addEventListener('click', function(e) {
        const btn = e.target.closest('.reorder-up, .reorder-down');
        if (!btn) return;

        const item = btn.closest('.reorder-item');
        const list = document.getElementById('reorderList');

        if (btn.classList.contains('reorder-up')) {
            const prev = item.previousElementSibling;
            if (prev) {
                list.insertBefore(item, prev);
            }
        } else {
            const next = item.nextElementSibling;
            if (next) {
                list.insertBefore(next, item);
            }
        }

        updateReorderNumbers();
    });

    function updateReorderNumbers() {
        const items = document.querySelectorAll('#reorderList .reorder-item');
        items.forEach((item, index) => {
            const num = index + 1;
            item.querySelector('.reorder-number').textContent = num;
            item.querySelector('.session-number-input').value = num;
        });
    }
</script>
@endpush