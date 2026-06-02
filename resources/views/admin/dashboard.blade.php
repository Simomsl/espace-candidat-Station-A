@extends('layouts.dashboard')

@section('title', __('Admin Dashboard - Station A'))

@section('content')
<div class="mb-4">
    <h1 class="fw-bold text-dark mb-1">{{ __('Administrative Center') }}</h1>
    <p class="text-muted">{{ __('Overview of registration activity, programs, and candidate selection pipelines.') }}</p>
</div>

<!-- Admin Metrics Row -->
<div class="row g-4 mb-5">
    <!-- Total Candidates -->
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card card-premium p-4 h-100 border-0 shadow-sm bg-white rounded-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="text-muted fw-bold mb-0" style="font-size: 0.85rem;">{{ __('Total Candidates') }}</h6>
                <span class="badge bg-primary bg-opacity-10 text-primary p-2 fs-5 rounded-3"><i class="fa-solid fa-users"></i></span>
            </div>
            <h2 class="fw-extrabold mb-1 text-dark">{{ $stats['total_candidates'] }}</h2>
            <small class="text-muted small">{{ __('Registered users') }}</small>
        </div>
    </div>

    <!-- Pending Files -->
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card card-premium p-4 h-100 border-0 shadow-sm bg-white rounded-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="text-muted fw-bold mb-0" style="font-size: 0.85rem;">{{ __('Pending Files') }}</h6>
                <span class="badge bg-warning bg-opacity-10 text-warning p-2 fs-5 rounded-3"><i class="fa-solid fa-magnifying-glass"></i></span>
            </div>
            <h2 class="fw-extrabold mb-1 text-dark">{{ $stats['pending_candidatures'] }}</h2>
            <small class="text-muted small">{{ __('Needs decision') }}</small>
        </div>
    </div>

    <!-- Incubated Startups -->
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card card-premium p-4 h-100 border-0 shadow-sm bg-white rounded-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="text-muted fw-bold mb-0" style="font-size: 0.85rem;">{{ __('Incubated') }}</h6>
                <span class="badge bg-success bg-opacity-10 text-success p-2 fs-5 rounded-3"><i class="fa-solid fa-circle-check"></i></span>
            </div>
            <h2 class="fw-extrabold mb-1 text-dark">{{ $stats['accepted_candidatures'] }}</h2>
            <small class="text-muted small">{{ __('Accepted cohorts') }}</small>
        </div>
    </div>

    <!-- Programs Available -->
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card card-premium p-4 h-100 border-0 shadow-sm bg-white rounded-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="text-muted fw-bold mb-0" style="font-size: 0.85rem;">{{ __('Programs') }}</h6>
                <span class="badge bg-info bg-opacity-10 text-info p-2 fs-5 rounded-3"><i class="fa-solid fa-graduation-cap"></i></span>
            </div>
            <h2 class="fw-extrabold mb-1 text-dark">{{ $stats['total_programs'] }}</h2>
            <small class="text-muted small">{{ __('Active tracks') }}</small>
        </div>
    </div>

    <!-- Document Store -->
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card card-premium p-4 h-100 border-0 shadow-sm bg-white rounded-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="text-muted fw-bold mb-0" style="font-size: 0.85rem;">{{ __('Documents') }}</h6>
                <span class="badge bg-cyan bg-opacity-10 text-cyan p-2 fs-5 rounded-3"><i class="fa-solid fa-folder-open"></i></span>
            </div>
            <h2 class="fw-extrabold mb-1 text-dark">{{ $stats['total_documents'] }}</h2>
            <small class="text-muted small">{{ __('PDF/Images') }}</small>
        </div>
    </div>

    <!-- Total Messages -->
    <div class="col-xl-2 col-md-4 col-sm-6">
        <div class="card card-premium p-4 h-100 border-0 shadow-sm bg-white rounded-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="text-muted fw-bold mb-0" style="font-size: 0.85rem;">{{ __('Messages') }}</h6>
                <span class="badge bg-purple bg-opacity-10 text-purple p-2 fs-5 rounded-3" style="color: #6f42c1; background-color: rgba(111, 66, 193, 0.1);"><i class="fa-solid fa-comments"></i></span>
            </div>
            <h2 class="fw-extrabold mb-1 text-dark">{{ $stats['total_messages'] }}</h2>
            <small class="text-muted small">{{ __('Internal chats') }}</small>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Candidates table -->
    <div class="col-lg-7">
        <div class="card card-premium p-4 h-100 border-0 shadow-sm bg-white rounded-4">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h4 class="fw-bold text-dark mb-0"><i class="fa-solid fa-user-plus text-primary me-2"></i>{{ __('Recent Registrations') }}</h4>
                <a href="{{ route('admin.candidates.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3" style="border-radius: 50px;">{{ __('View All Candidates') }}</a>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('Candidate') }}</th>
                            <th>{{ __('Applied Date') }}</th>
                            <th>{{ __('Status') }}</th>
                            <th class="text-end">{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentCandidates as $cand)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold small" style="width: 38px; height: 38px;">
                                            {{ strtoupper(substr($cand->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-0 text-dark">{{ $cand->name }}</h6>
                                            <small class="text-muted d-block" style="font-size: 0.8rem;">{{ $cand->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-muted small">{{ $cand->created_at->format('M d, Y') }}</span>
                                </td>
                                <td>
                                    @if($cand->candidature)
                                        @if($cand->candidature->status === 'pending')
                                            <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill small fw-semibold">{{ __('Pending') }}</span>
                                        @elseif($cand->candidature->status === 'accepted')
                                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill small fw-semibold">{{ __('Accepted') }}</span>
                                        @else
                                            <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill small fw-semibold">{{ __('Declined') }}</span>
                                        @endif
                                    @else
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2 rounded-pill small fw-semibold">{{ __('No Project Set') }}</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.candidates.show', $cand->id) }}" class="btn btn-light btn-sm rounded-circle shadow-sm" title="{{ __('View Candidate Details') }}" style="width: 32px; height: 32px; padding: 0; line-height: 32px; text-align: center;">
                                        <i class="fa-solid fa-chevron-right text-primary small"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-users fs-2 mb-3 text-opacity-50"></i>
                                    <p class="mb-0 fw-medium">{{ __('No candidates have registered yet.') }}</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Document Uploads -->
    <div class="col-lg-5">
        <div class="card card-premium p-4 h-100 border-0 shadow-sm bg-white rounded-4">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h4 class="fw-bold text-dark mb-0"><i class="fa-solid fa-file-arrow-up text-cyan me-2"></i>{{ __('Recent Uploads') }}</h4>
                <a href="{{ route('admin.statistics') }}" class="btn btn-link text-decoration-none btn-sm p-0 fw-bold">{{ __('Analytics') }} <i class="fa-solid fa-arrow-right ms-1"></i></a>
            </div>
            
            <div class="d-flex flex-column gap-3">
                @forelse($recentDocuments as $doc)
                    <div class="p-3 border-0 rounded-4 bg-light bg-opacity-75 d-flex align-items-center justify-content-between gap-3 shadow-none">
                        <div class="overflow-hidden">
                            <h6 class="fw-bold mb-1 text-dark text-truncate" style="font-size: 0.9rem;">{{ $doc->title }}</h6>
                            <small class="text-muted d-block text-truncate mb-1" style="font-size: 0.8rem;">{{ __('Uploaded by:') }} <span class="fw-semibold text-secondary">{{ $doc->user->name ?? __('Unknown') }}</span></small>
                            <span class="text-muted small" style="font-size: 0.75rem;"><i class="fa-regular fa-clock me-1"></i>{{ $doc->created_at->diffForHumans() }}</span>
                        </div>
                        <a href="{{ asset('storage/' . $doc->file) }}" target="_blank" class="btn btn-white text-primary bg-white shadow-sm border btn-sm rounded-circle flex-shrink-0 d-flex align-items-center justify-content-center" title="{{ __('View or Download') }}" style="width: 36px; height: 36px;">
                            <i class="fa-solid fa-download"></i>
                        </a>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted my-auto">
                        <i class="fa-solid fa-folder-open fs-2 mb-3 text-opacity-50"></i>
                        <p class="mb-0 fw-medium">{{ __('No documents uploaded recently.') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection