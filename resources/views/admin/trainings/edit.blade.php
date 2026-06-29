@extends('layouts.dashboard')

@section('title', __('Edit Training - Station A Admin'))

@section('content')
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('admin.trainings.show', $training->id) }}" class="btn btn-outline-secondary btn-sm rounded-circle" style="width:36px;height:36px;padding:0;display:flex;align-items:center;justify-content:center">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="fw-bold text-dark mb-0">{{ __('Edit Training') }}</h1>
            <p class="text-muted mb-0 small">{{ $training->title }}</p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card card-premium p-4">
                <form action="{{ route('admin.trainings.update', $training->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="title" class="form-label fw-semibold">
                            <i class="fa-solid fa-book me-1 text-primary"></i>{{ __('Training title') }} <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="title" name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $training->title) }}" required>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">
                            <i class="fa-solid fa-align-left me-1 text-primary"></i>{{ __('Description') }}
                        </label>
                        <textarea id="description" name="description" rows="3"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $training->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="location" class="form-label fw-semibold">
                            <i class="fa-solid fa-location-dot me-1 text-primary"></i>{{ __('Location') }}
                        </label>
                        <input type="text" id="location" name="location"
                               class="form-control @error('location') is-invalid @enderror"
                               value="{{ old('location', $training->location) }}"
                               placeholder="{{ __('Espace Station A, Salle 1...') }}">
                        @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="start_date" class="form-label fw-semibold">
                                <i class="fa-solid fa-calendar-day me-1 text-primary"></i>{{ __('Start date') }} <span class="text-danger">*</span>
                            </label>
                            <input type="date" id="start_date" name="start_date"
                                   class="form-control @error('start_date') is-invalid @enderror"
                                   value="{{ old('start_date', \Carbon\Carbon::parse($training->start_date)->format('Y-m-d')) }}" required>
                            @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="total_sessions" class="form-label fw-semibold">
                                <i class="fa-solid fa-list-ol me-1 text-primary"></i>{{ __('Number of sessions') }} <span class="text-danger">*</span>
                            </label>
                            <input type="number" id="total_sessions" name="total_sessions"
                                   class="form-control @error('total_sessions') is-invalid @enderror"
                                   value="{{ old('total_sessions', $training->total_sessions) }}"
                                   min="1" max="50" required>
                            @error('total_sessions') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text text-muted">
                                <i class="fa-solid fa-info-circle me-1"></i>{{ __('Changing the session count will not affect existing sessions. Edit each session individually on the training page.') }}
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="program_id" class="form-label fw-semibold">
                            <i class="fa-solid fa-diagram-project me-1 text-primary"></i>{{ __('Associated program') }}
                            <span class="text-muted fw-normal">({{ __('optional') }})</span>
                        </label>
                        <select id="program_id" name="program_id"
                                class="form-select @error('program_id') is-invalid @enderror">
                            <option value="">— {{ __('No program') }} —</option>
                            @foreach($programmes as $programme)
                                <option value="{{ $programme->id }}" {{ (old('program_id', $training->program_id) == $programme->id) ? 'selected' : '' }}>
                                    {{ $programme->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('program_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex gap-3 justify-content-end">
                        <a href="{{ route('admin.trainings.show', $training->id) }}" class="btn btn-outline-secondary rounded-pill px-4">
                            {{ __('Cancel') }}
                        </a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                            <i class="fa-solid fa-save me-2"></i>{{ __('Update Training') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection