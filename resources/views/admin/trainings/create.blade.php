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
        <div class="col-lg-8">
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

                    {{-- Lieu --}}
                    <div class="mb-4">
                        <label for="location" class="form-label fw-semibold">
                            <i class="fa-solid fa-location-dot me-1 text-primary"></i>{{ __('Location') }}
                        </label>
                        <input type="text" id="location" name="location"
                               class="form-control @error('location') is-invalid @enderror"
                               value="{{ old('location') }}"
                               placeholder="{{ __('Espace Station A, Salle 1...') }}">
                        @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Nombre total de séances (commun aux deux modes) --}}
                    <div class="mb-4">
                        <label for="total_sessions" class="form-label fw-semibold">
                            <i class="fa-solid fa-list-ol me-1 text-primary"></i>{{ __('Total number of sessions') }} <span class="text-danger">*</span>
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

                    {{-- Mode de saisie des séances --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            <i class="fa-solid fa-gear me-1 text-primary"></i>{{ __('Session scheduling mode') }}
                        </label>
                        <div class="d-flex gap-3 mt-2">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="scheduling_mode" id="modeSimple" value="simple" checked>
                                <label class="form-check-label fw-medium" for="modeSimple">
                                    {{ __('Simple (auto weekly)') }}
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="scheduling_mode" id="modeAdvanced" value="advanced">
                                <label class="form-check-label fw-medium" for="modeAdvanced">
                                    {{ __('Custom dates per session') }}
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- Simple Mode --}}
                    <div id="simpleMode">
                        <div class="mb-4">
                            <label for="start_date" class="form-label fw-semibold">
                                <i class="fa-solid fa-calendar-day me-1 text-primary"></i>{{ __('Start date') }} <span class="text-danger">*</span>
                            </label>
                            <input type="datetime-local" id="start_date" name="start_date"
                                   class="form-control @error('start_date') is-invalid @enderror"
                                   value="{{ old('start_date', date('Y-m-d\T09:00')) }}"
                                   required>
                            @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="alert alert-info border-0 rounded-3 mb-4" style="background:rgba(99,102,241,0.08)">
                            <div class="d-flex gap-3 align-items-start">
                                <i class="fa-solid fa-qrcode text-primary fs-4 mt-1"></i>
                                <div>
                                    <strong class="text-primary">{{ __('Automatic weekly scheduling') }}</strong>
                                    <p class="mb-0 small text-muted mt-1">
                                        {!! __('After creation, the system automatically generates :count sessions spaced one week apart from the start date.', ['count' => '<strong id="preview-count">6</strong>']) !!}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Advanced Mode --}}
                    <div id="advancedMode" class="d-none">
                        <div class="mb-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <label class="form-label fw-semibold mb-0">
                                    <i class="fa-solid fa-calendar-days me-1 text-primary"></i>{{ __('Define each session date') }}
                                </label>
                                <span class="text-muted small" id="sessionCountLabel">{{ __('sessions') }} : <strong id="customCountDisplay">6</strong></span>
                            </div>
                            <p class="text-muted small mb-3">{{ __('Set the date and optional location for each session individually. The number of sessions is controlled by the field above.') }}</p>
                        </div>
                        <div id="sessionDatesContainer">
                        </div>
                        <div class="form-text text-muted mb-3">
                            <i class="fa-solid fa-qrcode me-1"></i>{{ __('Each session will receive a unique QR code.') }}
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
    const modeSimple = document.getElementById('modeSimple');
    const modeAdvanced = document.getElementById('modeAdvanced');
    const simpleMode = document.getElementById('simpleMode');
    const advancedMode = document.getElementById('advancedMode');
    const sessionsInput = document.getElementById('total_sessions');
    const previewCount = document.getElementById('preview-count');
    const customCountDisplay = document.getElementById('customCountDisplay');
    const container = document.getElementById('sessionDatesContainer');

    let isAdvanced = false;

    // Generate session rows based on total_sessions
    function generateSessionRows(count) {
        container.innerHTML = '';
        const fragment = document.createDocumentFragment();
        for (let i = 1; i <= count; i++) {
            const row = document.createElement('div');
            row.className = 'session-date-row row g-2 mb-2 align-items-end';
            row.dataset.index = i;
            row.innerHTML = `
                <div class="col-md-1 text-center">
                    <span class="fw-bold text-dark">#${i}</span>
                </div>
                <div class="col-md-5">
                    <input type="datetime-local" name="session_dates[]" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-4">
                    <input type="text" name="session_locations[]" class="form-control form-control-sm" placeholder="{{ __('Location (optional)') }}">
                </div>
                <div class="col-md-2">
                </div>
            `;
            fragment.appendChild(row);
        }
        container.appendChild(fragment);
        customCountDisplay.textContent = count;
    }

    // Mode switch
    modeSimple.addEventListener('change', () => {
        isAdvanced = false;
        simpleMode.classList.remove('d-none');
        advancedMode.classList.add('d-none');
    });

    modeAdvanced.addEventListener('change', () => {
        isAdvanced = true;
        simpleMode.classList.add('d-none');
        advancedMode.classList.remove('d-none');
        generateSessionRows(parseInt(sessionsInput.value) || 1);
    });

    // Update preview count in simple mode
    sessionsInput.addEventListener('input', () => {
        const val = parseInt(sessionsInput.value) || 1;
        if (previewCount) previewCount.textContent = val;
        if (isAdvanced) generateSessionRows(val);
    });
</script>
@endpush