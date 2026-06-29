@extends('layouts.dashboard')

@section('title', __('Manage Candidates - Station A'))

@section('style')
    <style>
        .candidate-hero {
            background: radial-gradient(circle at top right, rgba(170, 255, 0, 0.35), transparent 32%), #0b0b0b;
            border-radius: 24px;
            color: #fff;
            padding: 28px;
            overflow: hidden;
            position: relative;
        }

        .candidate-hero::after {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            right: -60px;
            bottom: -80px;
            border-radius: 50%;
            background: rgba(170, 255, 0, 0.16);
        }

        .candidate-stat {
            background: #fff;
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 18px;
            padding: 18px;
            height: 100%;
        }

        .candidate-stat .icon {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }

        .candidate-filter {
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 999px;
            padding: 8px 14px;
            color: #475569;
            text-decoration: none;
            background: #fff;
            font-size: 0.88rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .candidate-filter.active {
            background: #111827;
            border-color: #111827;
            color: #fff;
        }

        .candidate-avatar {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            background: linear-gradient(135deg, rgba(170, 255, 0, 0.25), rgba(170, 255, 0, 0.06));
            color: #111827;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            border: 1px solid rgba(170, 255, 0, 0.35);
        }

        .candidate-table th {
            color: #64748b;
            font-size: 0.76rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .candidate-table td {
            vertical-align: middle;
        }

        .candidate-mobile-card {
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 18px;
            padding: 16px;
            background: #fff;
        }

        .search-input {
            border-radius: 999px;
            padding-left: 42px;
        }

        .search-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        @media (max-width: 767.98px) {
            .candidate-hero {
                padding: 22px;
            }

            .candidate-filter {
                flex: 1 1 auto;
                justify-content: center;
            }
        }
    </style>
@endsection

@section('content')
    @php
        $statusMeta = [
            'pending' => ['label' => __('Pending review'), 'class' => 'badge-status-pending', 'icon' => 'fa-clock'],
            'accepted' => ['label' => __('Accepted'), 'class' => 'badge-status-accepted', 'icon' => 'fa-circle-check'],
            'rejected' => ['label' => __('Rejected'), 'class' => 'badge-status-rejected', 'icon' => 'fa-circle-xmark'],
        ];
    @endphp

    <div class="candidate-hero mb-4">
        <div class="position-relative z-1 d-flex flex-column flex-lg-row justify-content-between gap-4">
            <div>
                <span class="badge rounded-pill text-dark mb-3" style="background: var(--primary-color);">
                    <i class="fa-solid fa-users-gear me-1"></i>{{ __('Admin Workspace') }}
                </span>
                <h1 class="fw-extrabold mb-2">{{ __('Manage Candidates') }}</h1>
                <p class="text-white-50 mb-0" style="max-width: 680px;">
                    {{ __('Review candidate files, filter applications by status, and open profiles for validation, feedback, documents and training progress.') }}
                </p>
            </div>
            <div class="text-lg-end">
                <div class="text-white-50 small text-uppercase fw-bold mb-1">{{ __('Total profiles') }}</div>
                <div class="display-5 fw-extrabold">{{ $statusCounts['all'] ?? $candidates->total() }}</div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="candidate-stat">
                <div class="icon bg-dark text-white"><i class="fa-solid fa-users"></i></div>
                <div class="text-muted small fw-semibold">{{ __('All') }}</div>
                <div class="h3 fw-extrabold mb-0">{{ $statusCounts['all'] ?? 0 }}</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="candidate-stat">
                <div class="icon bg-warning bg-opacity-10 text-warning"><i class="fa-solid fa-hourglass-half"></i></div>
                <div class="text-muted small fw-semibold">{{ __('Pending') }}</div>
                <div class="h3 fw-extrabold mb-0">{{ $statusCounts['pending'] ?? 0 }}</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="candidate-stat">
                <div class="icon bg-success bg-opacity-10 text-success"><i class="fa-solid fa-user-check"></i></div>
                <div class="text-muted small fw-semibold">{{ __('Accepted') }}</div>
                <div class="h3 fw-extrabold mb-0">{{ $statusCounts['accepted'] ?? 0 }}</div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="candidate-stat">
                <div class="icon bg-danger bg-opacity-10 text-danger"><i class="fa-solid fa-user-xmark"></i></div>
                <div class="text-muted small fw-semibold">{{ __('Rejected') }}</div>
                <div class="h3 fw-extrabold mb-0">{{ $statusCounts['rejected'] ?? 0 }}</div>
            </div>
        </div>
    </div>

    <div class="card card-premium p-3 p-md-4 mb-4">
        <form method="GET" action="{{ route('admin.candidates.index') }}" class="row g-3 align-items-center">
            <div class="col-lg-5">
                <div class="position-relative">
                    <i class="fa-solid fa-magnifying-glass search-icon"></i>
                    <input type="search" name="q" value="{{ $search }}" class="form-control search-input"
                        placeholder="{{ __('Search by name, email, CIN, phone or project...') }}">
                </div>
            </div>
            <div class="col-lg-5">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.candidates.index', array_filter(['q' => $search])) }}"
                        class="candidate-filter {{ !$status ? 'active' : '' }}">
                        {{ __('All') }} <span class="badge bg-light text-dark">{{ $statusCounts['all'] ?? 0 }}</span>
                    </a>
                    <a href="{{ route('admin.candidates.index', array_filter(['status' => 'pending', 'q' => $search])) }}"
                        class="candidate-filter {{ $status === 'pending' ? 'active' : '' }}">
                        {{ __('Pending') }} <span class="badge bg-warning text-dark">{{ $statusCounts['pending'] ?? 0 }}</span>
                    </a>
                    <a href="{{ route('admin.candidates.index', array_filter(['status' => 'accepted', 'q' => $search])) }}"
                        class="candidate-filter {{ $status === 'accepted' ? 'active' : '' }}">
                        {{ __('Accepted') }} <span class="badge bg-success">{{ $statusCounts['accepted'] ?? 0 }}</span>
                    </a>
                    <a href="{{ route('admin.candidates.index', array_filter(['status' => 'rejected', 'q' => $search])) }}"
                        class="candidate-filter {{ $status === 'rejected' ? 'active' : '' }}">
                        {{ __('Rejected') }} <span class="badge bg-danger">{{ $statusCounts['rejected'] ?? 0 }}</span>
                    </a>
                </div>
            </div>
            <div class="col-lg-4 d-flex gap-2 justify-content-lg-end">
                <button type="submit" class="btn btn-dark rounded-pill px-4 flex-grow-1 flex-lg-grow-0">
                    <i class="fa-solid fa-filter me-1"></i>{{ __('Filter') }}
                </button>
                @if($search || $status)
                    <a href="{{ route('admin.candidates.index') }}" class="btn btn-outline-secondary rounded-pill">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                @endif
                <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addCandidateManualModal">
                    <i class="fa-solid fa-user-plus me-1"></i>{{ __('Add Candidate') }}
                </button>
            </div>
        </form>
    </div>

    <div class="card card-premium p-0 overflow-hidden">
        <div class="d-flex flex-column flex-md-row justify-content-between gap-2 p-4 border-bottom">
            <div>
                <h5 class="fw-extrabold mb-1">{{ __('Candidate Directory') }}</h5>
                <p class="text-muted small mb-0">
                    {{ $candidates->total() }} {{ __('profile(s) found for the current filters.') }}
                </p>
            </div>
            <div class="text-muted small">
                <i class="fa-regular fa-calendar me-1"></i>{{ __('Sorted by newest registrations') }}
            </div>
        </div>

        <div class="table-responsive d-none d-md-block">
            <table class="table table-hover candidate-table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">{{ __('Candidate') }}</th>
                        <th>{{ __('CIN / Phone') }}</th>
                        <th>{{ __('Program') }}</th>
                        <th>{{ __('Registered') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th class="text-end pe-4">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($candidates as $cand)
                        @php
                            $candidature = $cand->candidature;
                            $currentStatus = $candidature?->status;
                            $meta = $statusMeta[$currentStatus] ?? null;
                        @endphp
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="candidate-avatar">{{ strtoupper(substr($cand->name, 0, 2)) }}</div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $candidature?->full_name ?: $cand->name }}</div>
                                        <div class="text-muted small">{{ $cand->email }}</div>
                                        @if($candidature?->project_name)
                                            <div class="small text-primary fw-semibold mt-1">
                                                <i class="fa-solid fa-lightbulb me-1"></i>{{ $candidature->project_name }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $candidature?->cin ?: __('Not provided') }}</div>
                                <div class="text-muted small">{{ $candidature?->phone ?: __('No phone') }}</div>
                            </td>
                            <td>
                                <span class="fw-semibold">{{ $candidature?->program?->title ?: __('Not assigned') }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $cand->created_at->format('d M Y') }}</div>
                                <div class="text-muted small">{{ $cand->created_at->format('H:i') }}</div>
                            </td>
                            <td>
                                @if($meta)
                                    <span class="badge-status {{ $meta['class'] }}">
                                        @if($currentStatus === 'pending')
                                            <span class="pulse-dot"></span>
                                        @else
                                            <i class="fa-solid {{ $meta['icon'] }}"></i>
                                        @endif
                                        {{ $meta['label'] }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2">
                                        {{ __('Uninitialized') }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.candidates.show', $cand->id) }}"
                                    class="btn btn-outline-custom btn-sm rounded-pill px-3">
                                    {{ __('Open file') }}<i class="fa-solid fa-arrow-right ms-2"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-users-slash fs-2 mb-3 d-block text-slate-300"></i>
                                <h5 class="fw-bold text-dark">{{ __('No Candidate Found') }}</h5>
                                <p class="mb-0">{{ __('Try changing the search text or selected status filter.') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-md-none p-3">
            <div class="d-flex flex-column gap-3">
                @forelse($candidates as $cand)
                    @php
                        $candidature = $cand->candidature;
                        $currentStatus = $candidature?->status;
                        $meta = $statusMeta[$currentStatus] ?? null;
                    @endphp
                    <div class="candidate-mobile-card">
                        <div class="d-flex gap-3 align-items-start mb-3">
                            <div class="candidate-avatar">{{ strtoupper(substr($cand->name, 0, 2)) }}</div>
                            <div class="flex-grow-1">
                                <div class="fw-bold text-dark">{{ $candidature?->full_name ?: $cand->name }}</div>
                                <div class="text-muted small">{{ $cand->email }}</div>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @if($meta)
                                <span class="badge-status {{ $meta['class'] }}">
                                    <i class="fa-solid {{ $meta['icon'] }}"></i>{{ $meta['label'] }}
                                </span>
                            @else
                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2">
                                    {{ __('Uninitialized') }}
                                </span>
                            @endif
                            <span class="badge bg-light text-dark rounded-pill px-3 py-2">
                                {{ $cand->created_at->format('d M Y') }}
                            </span>
                        </div>
                        <div class="small text-muted mb-3">
                            <div><strong>{{ __('CIN') }}:</strong> {{ $candidature?->cin ?: __('Not provided') }}</div>
                            <div><strong>{{ __('Program') }}:</strong> {{ $candidature?->program?->title ?: __('Not assigned') }}</div>
                            @if($candidature?->project_name)
                                <div><strong>{{ __('Project') }}:</strong> {{ $candidature->project_name }}</div>
                            @endif
                        </div>
                        <a href="{{ route('admin.candidates.show', $cand->id) }}" class="btn btn-dark rounded-pill w-100">
                            {{ __('Open candidate file') }}
                        </a>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">
                        <i class="fa-solid fa-users-slash fs-2 mb-3 d-block"></i>
                        <h5 class="fw-bold text-dark">{{ __('No Candidate Found') }}</h5>
                    </div>
                @endforelse
            </div>
        </div>

        @if ($candidates->hasPages())
            <div class="border-top p-4 d-flex justify-content-center">
                {{ $candidates->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    {{-- Manual Candidate Creation Modal --}}
    <div class="modal fade" id="addCandidateManualModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header bg-dark text-white py-3 rounded-top-4">
                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-user-plus me-2"></i>{{ __('Ajouter un candidat manuellement') }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                </div>
                <form action="{{ route('admin.candidates.storeManual') }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <p class="text-muted small mb-4">{{ __('Créez un compte candidat qui n\'est pas encore inscrit via le formulaire public.') }}</p>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">{{ __('Nom complet') }}</label>
                            <input type="text" name="name" class="form-control form-control-premium" placeholder="{{ __('Nom et prénom') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">{{ __('Email') }}</label>
                            <input type="email" name="email" class="form-control form-control-premium" placeholder="{{ __('email@exemple.com') }}" required>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">{{ __('Mot de passe') }}</label>
                                <input type="password" name="password" class="form-control form-control-premium" placeholder="{{ __('Mot de passe') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">{{ __('Confirmer mot de passe') }}</label>
                                <input type="password" name="password_confirmation" class="form-control form-control-premium" placeholder="{{ __('Confirmer') }}" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">{{ __('Programme (optionnel)') }}</label>
                            <select name="program_id" class="form-select form-control-premium">
                                <option value="">{{ __('-- Aucun programme --') }}</option>
                                @foreach($programmes as $programme)
                                    <option value="{{ $programme->id }}">{{ $programme->title }}</option>
                                @endforeach
                            </select>
                            <div class="form-text text-muted">{{ __('Si un programme est sélectionné, les tâches existantes lui seront automatiquement assignées.') }}</div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-3 bg-light rounded-bottom-4">
                        <button type="button" class="btn btn-outline-custom rounded-pill" data-bs-dismiss="modal">{{ __('Annuler') }}</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">{{ __('Créer le candidat') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
