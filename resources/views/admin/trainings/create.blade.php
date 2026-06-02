@extends('layouts.dashboard')

@section('title', __('New Training - Station A Admin'))

@section('content')
    {{-- Header --}}
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('admin.trainings.index') }}" class="btn btn-outline-secondary btn-sm rounded-circle" style="width:36px;height:36px;padding:0;display:flex;align-items:center;justify-content:center">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="fw-bold text-dark mb-0">{{ __('Create a Training') }}</h1>
            <p class="text-muted mb-0 small">{{ __('Sessions and QR codes will be generated automatically') }}</p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card card-premium p-4">
                <form action="{{ route('admin.trainings.store') }}" method="POST">
                    @csrf

                    {{-- Titre --}}
                    <div class="mb-4">
                        <label for="title" class="form-label fw-semibold">
                            <i class="fa-solid fa-book me-1 text-primary"></i>{{ __('Training title') }} <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="title" name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}"
                                placeholder="{{ __('Example: Social Entrepreneurship Training — Session 1') }}"
                               required>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Description --}}
                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">
                            <i class="fa-solid fa-align-left me-1 text-primary"></i>{{ __('Description') }}
                        </label>
                        <textarea id="description" name="description" rows="3"
                                  class="form-control @error('description') is-invalid @enderror"
                                   placeholder="{{ __('Optional training description...') }}">{{ old('description') }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Date de début & Nombre de séances --}}
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="start_date" class="form-label fw-semibold">
                                <i class="fa-solid fa-calendar-day me-1 text-primary"></i>{{ __('Start date') }} <span class="text-danger">*</span>
                            </label>
                            <input type="date" id="start_date" name="start_date"
                                   class="form-control @error('start_date') is-invalid @enderror"
                                   value="{{ old('start_date', date('Y-m-d')) }}"
                                   required>
                            @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="total_sessions" class="form-label fw-semibold">
                                <i class="fa-solid fa-list-ol me-1 text-primary"></i>{{ __('Number of sessions') }} <span class="text-danger">*</span>
                            </label>
                            <input type="number" id="total_sessions" name="total_sessions"
                                   class="form-control @error('total_sessions') is-invalid @enderror"
                                   value="{{ old('total_sessions', 6) }}"
                                   min="1" max="50" required>
                            @error('total_sessions') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text text-muted">
                                <i class="fa-solid fa-qrcode me-1"></i>{{ __('A unique QR code will be generated automatically for each session.') }}
                            </div>
                        </div>
                    </div>

                    {{-- Programme associé (optionnel) --}}
                    <div class="mb-4">
                        <label for="program_id" class="form-label fw-semibold">
                            <i class="fa-solid fa-diagram-project me-1 text-primary"></i>{{ __('Associated program') }}
                            <span class="text-muted fw-normal">({{ __('optional') }})</span>
                        </label>
                        <select id="program_id" name="program_id"
                                class="form-select @error('program_id') is-invalid @enderror">
                            <option value="">— {{ __('No program') }} —</option>
                            @foreach($programmes as $programme)
                                <option value="{{ $programme->id }}" {{ old('program_id') == $programme->id ? 'selected' : '' }}>
                                    {{ $programme->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('program_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Aperçu QR --}}
                    <div class="alert alert-info border-0 rounded-3 mb-4" style="background:rgba(99,102,241,0.08)">
                        <div class="d-flex gap-3 align-items-start">
                            <i class="fa-solid fa-qrcode text-primary fs-4 mt-1"></i>
                            <div>
                                <strong class="text-primary">{{ __('Automatic QR code generation') }}</strong>
                                <p class="mb-0 small text-muted mt-1">
                                    {!! __('After creation, the system automatically generates :count sessions, each with a unique QR code. Sessions are scheduled weekly from the start date.', ['count' => '<strong id="preview-count">6</strong>']) !!}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-3 justify-content-end">
                        <a href="{{ route('admin.trainings.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                            {{ __('Cancel') }}
                        </a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                            <i class="fa-solid fa-plus me-2"></i>{{ __('Create Training') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Preview session count
    const sessionsInput = document.getElementById('total_sessions');
    const previewCount = document.getElementById('preview-count');
    sessionsInput.addEventListener('input', () => {
        previewCount.textContent = sessionsInput.value || 0;
    });
</script>
@endpush
