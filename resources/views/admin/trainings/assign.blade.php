@extends('layouts.dashboard')

@section('title', __('Assign candidates') . ' — ' . $training->title)

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.trainings.show', $training->id) }}" class="btn btn-outline-secondary btn-sm rounded-circle" style="width:36px;height:36px;padding:0;display:flex;align-items:center;justify-content:center">
        <i class="fa-solid fa-arrow-left"></i>
    </a>
    <div>
        <h1 class="fw-bold text-dark mb-0">{{ __('Assign candidates') }}</h1>
        <p class="text-muted mb-0 small">{{ $training->title }} — {{ $training->sessions->count() }} {{ __('sessions') }}</p>
    </div>
</div>

<div class="card card-premium p-4">
    <form action="{{ route('admin.trainings.assign', $training->id) }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="form-label fw-semibold">
                <i class="fa-solid fa-check-double me-1 text-primary"></i>
                {{ __('Select the candidates to assign to this training') }}
            </label>
            <p class="text-muted small mb-3">
                {{ __('A unique QR code per session will be generated automatically for each selected candidate.') }}
            </p>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:50px">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="selectAll">
                                </div>
                            </th>
                            <th>{{ __('Candidate') }}</th>
                            <th>CIN</th>
                            <th>{{ __('Email') }}</th>
                            <th>{{ __('Program') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($candidatures as $candidature)
                            @php $checked = in_array($candidature->id, $assignedIds); @endphp
                            <tr class="{{ $checked ? 'table-success' : '' }}">
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input candidate-check" type="checkbox"
                                               name="candidature_ids[]"
                                               value="{{ $candidature->id }}"
                                               id="cand-{{ $candidature->id }}"
                                               {{ $checked ? 'checked' : '' }}>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:0.8rem;flex-shrink:0">
                                            {{ strtoupper(substr($candidature->user->name ?? '?', 0, 2)) }}
                                        </div>
                                        <span class="fw-semibold">{{ $candidature->user->name ?? '—' }}</span>
                                    </div>
                                </td>
                                <td class="text-muted small">{{ $candidature->cin ?? '—' }}</td>
                                <td class="text-muted small">{{ $candidature->user->email ?? '—' }}</td>
                                <td>
                                    @if($candidature->program)
                                        <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3 py-1">
                                            {{ $candidature->program->title }}
                                        </span>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    {{ __('No candidate available.') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex gap-3 justify-content-end">
            <a href="{{ route('admin.trainings.show', $training->id) }}" class="btn btn-outline-secondary rounded-pill px-4">
                {{ __('Cancel') }}
            </a>
            <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                <i class="fa-solid fa-save me-2"></i>{{ __('Save assignments') }}
            </button>
        </div>
    </form>
</div>
@endsection

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.candidate-check');

    if (selectAll) {
        // 1. Ila dkhlat l-page o l9at ga3 l-candidats déjà checked, ncheckiw Select All otomatikiyen
        const checkInitialState = () => {
            if (checkboxes.length === 0) return;
            const allChecked = Array.from(checkboxes).every(cb => cb.checked);
            selectAll.checked = allChecked;
        };
        checkInitialState();

        // 2. Click 3la "Select All" l-fo9aniya
        selectAll.addEventListener('change', function() {
            checkboxes.forEach(cb => {
                cb.checked = this.checked;
                
                // Beddel l-lon dyal l-star (table-success)
                const tr = cb.closest('tr');
                if (this.checked) {
                    tr.classList.add('table-success');
                } else {
                    tr.classList.remove('table-success');
                }
            });
        });

        // 3. Click 3la ay check box dyal chi candidat bo7do
        checkboxes.forEach(cb => {
            cb.addEventListener('change', function() {
                const tr = this.closest('tr');
                if (this.checked) {
                    tr.classList.add('table-success');
                } else {
                    tr.classList.remove('table-success');
                }
                
                // Ila t-décochat ghir wa7da, n-décochiw "Select All" l-fo9aniya automatically
                const allChecked = Array.from(checkboxes).every(c => c.checked);
                selectAll.checked = allChecked;
            });
        });
    }
});
</script>
@yield('script')