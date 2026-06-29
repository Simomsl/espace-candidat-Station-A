@extends('layouts.dashboard')

@section('title', __('Analytical Statistics - Station A'))

@section('content')
<div class="mb-4">
    <h1 class="fw-bold text-dark mb-1">{{ __('Analytical Center') }}</h1>
    <p class="text-muted">{{ __('Analyze funnel conversions, feedback frequencies, and cohort distributions.') }}</p>
</div>

<div class="row g-4 mb-5">
    <!-- Funnel Conversion breakdown -->
    <div class="col-lg-6">
        <div class="card card-premium p-4 h-100">
            <h4 class="fw-bold text-dark mb-4"><i class="fa-solid fa-filter text-primary me-2"></i>{{ __('Selection Pipeline conversion') }}</h4>
            
            <div class="d-flex flex-column gap-4 py-3">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-semibold text-muted small uppercase">{{ __('Pending Evaluation') }}</span>
                        <span class="fw-bold text-dark small">{{ $candidatureBreakdown['Pending'] }}%</span>
                    </div>
                    <div class="progress rounded-pill" style="height: 10px;">
                        <div class="progress-bar bg-warning rounded-pill" role="progressbar" style="width: {{ $candidatureBreakdown['Pending'] }}%;"></div>
                    </div>
                </div>

                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-semibold text-muted small uppercase">{{ __('Accepted Startups') }}</span>
                        <span class="fw-bold text-dark small">{{ $candidatureBreakdown['Accepted'] }}%</span>
                    </div>
                    <div class="progress rounded-pill" style="height: 10px;">
                        <div class="progress-bar bg-success rounded-pill" role="progressbar" style="width: {{ $candidatureBreakdown['Accepted'] }}%;"></div>
                    </div>
                </div>

                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-semibold text-muted small uppercase">{{ __('Declined Applications') }}</span>
                        <span class="fw-bold text-dark small">{{ $candidatureBreakdown['Rejected'] }}%</span>
                    </div>
                    <div class="progress rounded-pill" style="height: 10px;">
                        <div class="progress-bar bg-danger rounded-pill" role="progressbar" style="width: {{ $candidatureBreakdown['Rejected'] }}%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Numerical Breakdown -->
    <div class="col-lg-6">
        <div class="card card-premium p-4 h-100">
            <h4 class="fw-bold text-dark mb-4"><i class="fa-solid fa-list-ol text-cyan me-2"></i>{{ __('Selection Gates') }}</h4>
            
            <div class="row g-3 py-2">
                <div class="col-6">
                    <div class="p-3 border rounded-3 bg-light text-center">
                        <span class="text-muted small d-block">{{ __('Total Enrolled') }}</span>
                        <h2 class="fw-extrabold text-dark mt-1 mb-0">{{ $totalCandidates }}</h2>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 border rounded-3 bg-light text-center">
                        <span class="text-muted small d-block">{{ __('Under Review') }}</span>
                        <h2 class="fw-extrabold text-warning mt-1 mb-0">{{ $pending }}</h2>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 border rounded-3 bg-light text-center">
                        <span class="text-muted small d-block">{{ __('Cohort Admitted') }}</span>
                        <h2 class="fw-extrabold text-success mt-1 mb-0">{{ $accepted }}</h2>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 border rounded-3 bg-light text-center">
                        <span class="text-muted small d-block">{{ __('Declined') }}</span>
                        <h2 class="fw-extrabold text-danger mt-1 mb-0">{{ $rejected }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Advisor Actions -->
<div class="card card-premium p-4">
    <h4 class="fw-bold text-dark mb-4"><i class="fa-solid fa-clipboard-list text-primary me-2"></i>{{ __('Recent Advising Comments') }}</h4>
    
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>{{ __('Advisor') }}</th>
                    <th>{{ __('Candidate') }}</th>
                    <th>{{ __('Coaching Note') }}</th>
                    <th>{{ __('Submitted At') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentFeedbacks as $feed)
                    <tr>
                        <td class="fw-bold text-dark"><i class="fa-solid fa-user-shield me-2 text-primary"></i>{{ $feed->created_by }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="small fw-semibold text-dark">{{ $feed->user->name }}</span>
                            </div>
                        </td>
                        <td>
                            <p class="text-muted mb-0 small text-truncate" style="max-width: 300px;" title="{{ $feed->message }}">{{ $feed->message }}</p>
                        </td>
                        <td>
                            <span class="text-muted small">{{ $feed->created_at->format('M d, Y H:i') }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-comment-slash fs-2 mb-3"></i>
                            <p class="mb-0">{{ __('No feedback submissions found in logs.') }}</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
