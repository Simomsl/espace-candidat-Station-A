@extends('layouts.dashboard')

@section('title', __('Upload Documents - Station A'))

@section('content')
<div class="mb-4">
    <h1 class="fw-bold text-dark mb-1">{{ __('Company Documents Room') }}</h1>
    <p class="text-muted">{{ __('Upload and manage support files (pitch deck, commercial registry, financial forecast) for the incubation committee review.') }}</p>
</div>

{{-- Tasks context banner --}}
@if(isset($pendingTasks) && $pendingTasks->isNotEmpty())
<div class="alert border-0 shadow-sm rounded-4 mb-4 d-flex align-items-start gap-3" style="background: rgba(99,102,241,0.08); border-left: 4px solid #6366f1 !important;">
    <span class="fs-4 mt-1" style="color:#6366f1;"><i class="fa-solid fa-clipboard-list"></i></span>
    <div>
        <h6 class="fw-bold mb-1" style="color:#4338ca;">{{ __('Tâches en attente — Documents') }}</h6>
        <p class="mb-2 text-muted small">{{ __('Ces tâches seront automatiquement marquées comme complétées après votre prochain upload :') }}</p>
        <div class="d-flex flex-wrap gap-2">
            @foreach($pendingTasks as $t)
                <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background:rgba(99,102,241,0.15);color:#4338ca;">
                    <i class="fa-solid fa-file-arrow-up me-1"></i>{{ $t->title }}
                </span>
            @endforeach
        </div>
    </div>
</div>
@endif

<div class="row g-4">
    <!-- Upload Form -->
    <div class="col-lg-4">
        <div class="card card-premium p-4">
            <h4 class="fw-bold text-dark mb-4"><i class="fa-solid fa-cloud-arrow-up text-primary me-2"></i>{{ __('Upload File') }}</h4>
            
            <form action="{{ route('candidate.documents.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="form-label fw-semibold">{{ __('Document Title') }}</label>
                    <input type="text" name="title" class="form-control form-control-premium" placeholder="{{ __('e.g. Pitch Deck Q3') }}" required>
                </div>
                
                <div class="mb-4">
                    <label class="form-label fw-semibold">{{ __('Select File') }}</label>
                    <input type="file" name="file" class="form-control form-control-premium" required>
                    <div class="form-text text-muted">{{ __('Supported formats: PDF, DOC, DOCX, JPG, JPEG, PNG.') }}<br>{{ __('Max file size: 5 MB.') }}</div>
                </div>
                
                <button type="submit" class="btn btn-gradient w-100 py-2.5 rounded-3 fw-bold">
                    <i class="fa-solid fa-paper-plane me-2"></i>{{ __('Upload Document') }}</button>
            </form>
        </div>
    </div>
    
    <!-- Uploaded Files List -->
    <div class="col-lg-8">
        <div class="card card-premium p-4">
            <h4 class="fw-bold text-dark mb-4"><i class="fa-solid fa-folder-open text-cyan me-2"></i>{{ __('Uploaded Credentials') }}</h4>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('Document Title') }}</th>
                            <th>{{ __('Uploaded At') }}</th>
                            <th>{{ __('File Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($documents as $doc)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="fs-3 text-danger"><i class="fa-regular fa-file-pdf"></i></span>
                                        <div>
                                            <h6 class="fw-bold mb-0 text-dark">{{ $doc->title }}</h6>
                                            <small class="text-muted">{{ __('ID') }}: #DOC-{{ $doc->id }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-muted small"><i class="fa-regular fa-clock me-1"></i>{{ $doc->created_at->format('M d, Y H:i') }}</span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ asset('storage/' . $doc->file) }}" target="_blank" class="btn btn-outline-custom btn-sm rounded-pill py-1 px-3" title="{{ __('View or Download') }}">
                                            <i class="fa-solid fa-download me-1"></i>{{ __('Get File') }}</a>
                                        
                                        <form action="{{ route('candidate.documents.destroy', $doc->id) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('Are you sure you want to delete this document? This action cannot be undone.') }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill py-1 px-3" title="{{ __('Delete') }}">
                                                <i class="fa-solid fa-trash me-1"></i>{{ __('Remove') }}</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-folder-open fs-2 mb-3"></i>
                                    <p class="mb-0">{{ __('No documents have been uploaded yet.') }}</p>
                                    <small>{{ __('Submit your first file using the panel on the left.') }}</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
