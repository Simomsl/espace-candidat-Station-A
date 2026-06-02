@extends('layouts.dashboard')

@section('title', __('Incubation Programs - Station A'))

@section('content')
<div class="mb-4">
    <h1 class="fw-bold text-dark mb-1">{{ __('Available Incubation Cohorts') }}</h1>
    <p class="text-muted">{{ __('Explore active formats, specialized training paths, and mentorship curriculums available for your startup.') }}</p>
</div>

<div class="row g-4">
    @forelse($programs as $program)
        <div class="col-lg-4 col-md-6">
            <div class="card card-premium h-100 overflow-hidden d-flex flex-column">
                <div style="height: 180px; background-color: #e2e8f0; overflow: hidden; position: relative;">
                    @if($program->image)
                        <img src="{{ asset('storage/' . $program->image) }}" style="width: 100%; height: 100%; object-fit: cover;" alt="{{ $program->title }}">
                    @else
                        <img src="https://images.unsplash.com/photo-1542744094-3a31f103e35f?auto=format&fit=crop&w=800&q=80" style="width: 100%; height: 100%; object-fit: cover;" alt="Placeholder Image">
                    @endif
                    <span class="position-absolute top-3 start-3 badge bg-primary">{{ __('Cohort 2026') }}</span>
                </div>
                <div class="p-4 d-flex flex-column flex-grow-1">
                    <h4 class="fw-bold text-dark mb-3">{{ $program->title }}</h4>
                    <p class="text-muted small leading-relaxed flex-grow-1">{{ $program->description }}</p>
                    
                    <div class="border-top pt-3 mt-3 d-flex align-items-center justify-content-between">
                        <small class="text-muted"><i class="fa-solid fa-clock me-1"></i>{{ __('Applications Open') }}</small>
                        <a href="{{ route('candidate.candidature') }}" class="btn btn-outline-primary btn-sm px-3 rounded-pill">{{ __('Check Status') }}</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card card-premium py-5 px-4 text-center">
                <i class="fa-solid fa-graduation-cap fs-1 text-muted mb-3 d-block"></i>
                <h3 class="fw-bold text-dark">{{ __('No Incubation Programs Registered') }}</h3>
                <p class="text-muted max-width-600 mx-auto mt-2">{{ __('Incubation curriculums are currently being configured. Keep check on your dashboard for immediate updates.') }}</p>
            </div>
        </div>
    @endforelse
</div>
@endsection