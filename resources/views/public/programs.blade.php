@extends('layouts.public')

@section('title', __('Incubation Programs - Station A'))

@section('style')
<style>
    .programs-header {
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.95) 0%, rgba(30, 41, 59, 0.9) 100%), 
                    url('https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 5rem 0;
    }

    .program-card-detailed {
        background: white;
        border-radius: 16px;
        border: 1px solid rgba(226, 232, 240, 0.8);
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.02);
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .program-card-detailed:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
    }

    .program-img-frame {
        height: 220px;
        position: relative;
        background-color: #cbd5e1;
        overflow: hidden;
    }

    .program-img-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .program-card-detailed:hover .program-img-frame img {
        transform: scale(1.06);
    }

    .action-admin-bar {
        position: absolute;
        top: 1rem;
        right: 1rem;
        z-index: 10;
        display: flex;
        gap: 0.5rem;
    }

    .btn-admin-action {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background-color: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(5px);
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #334155;
        transition: all 0.2s ease;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .btn-admin-action:hover {
        background-color: white;
        transform: scale(1.1);
    }

    .btn-admin-action.btn-edit:hover {
        color: var(--primary-color);
    }

    .btn-admin-action.btn-delete:hover {
        color: #dc2626;
    }

    .program-tag {
        position: absolute;
        top: 1rem;
        left: 1rem;
        background: var(--gradient-accent);
        color: white;
        font-weight: 700;
        font-size: 0.75rem;
        padding: 0.4rem 1rem;
        border-radius: 99px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .program-desc-full {
        line-height: 1.6;
        color: #64748b;
        margin-bottom: 2rem;
    }
</style>
@endsection

@section('content')

    <!-- Header Block -->
    <section class="programs-header">
        <div class="container d-flex flex-wrap align-items-center justify-content-between g-4">
            <div>
                <h1 class="fw-extrabold text-white mb-2">{{ __('Our Incubation Programs') }}</h1>
                <p class="lead text-white-50 mb-0">{{ __('Explore our dynamic range of selective cohort curricula tailored for ambitious founders.') }}</p>
            </div>
            
            @auth
                @if(auth()->user()->isAdmin())<button class="btn btn-gradient btn-lg px-4" data-bs-toggle="modal" data-bs-target="#addProgramModal">
                        <i class="fa-solid fa-plus me-2"></i>{{ __('Add Program') }}</button>
                @endif
            @endauth
        </div>
    </section>

    <!-- Programs Grid -->
    <section class="py-5 my-4">
        <div class="container">
            @if ($errors->any())<div class="alert alert-danger border-0 shadow-sm rounded-4 py-3 mb-5" role="alert">
                    <h5 class="fw-bold mb-2"><i class="fa-solid fa-circle-exclamation me-2"></i>{{ __('Input validation failed:') }}</h5>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row g-4">
                @forelse($programs as $program)
                    <div class="col-lg-4 col-md-6">
                        <div class="program-card-detailed">
                            <div class="program-img-frame">
                                @if($program->image)<img src="{{ asset('storage/' . $program->image) }}" alt="{{ $program->title }}">
                                @else
                                    <img src="https://images.unsplash.com/photo-1542744094-3a31f103e35f?auto=format&fit=crop&w=800&q=80" alt="Placeholder Program">
                                @endif
                                
                                <span class="program-tag">{{ __('Cohort 2026') }}</span>

                                @auth
                                    @if(auth()->user()->isAdmin())<!-- Inline Admin Quick Options -->
                                        <div class="action-admin-bar">
                                            <button type="button" 
                                                    class="btn-admin-action btn-edit" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editProgramModal" 
                                                    data-id="{{ $program->id }}" 
                                                    data-title="{{ $program->title }}" 
                                                    data-desc="{{ $program->description }}"
                                                    title="{{ __('Edit Program') }}">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>
                                            
                                            <form action="{{ route('programs.destroy', $program->id) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('Are you sure you want to delete this program? This action is permanent.') }}');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-admin-action btn-delete" title="{{ __('Delete Program') }}">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                @endauth
                            </div>
                            <div class="program-body p-4 d-flex flex-column flex-grow-1">
                                <h3 class="fw-bold text-dark mb-3">{{ $program->title }}</h3>
                                <p class="program-desc-full flex-grow-1">{{ $program->description }}</p>
                                
                                <div class="mt-auto border-top pt-3 d-flex align-items-center justify-content-between">
                                    <small class="text-muted"><i class="fa-solid fa-calendar-days me-2"></i>{{ __('Cohort begins Sept 2026') }}</small>
                                    @auth
                                        @if(!auth()->user()->isAdmin())<a href="{{ route('candidate.candidature') }}" class="btn btn-gradient btn-sm px-3 rounded-pill">{{ __('Apply') }}</a>
                                        @endif
                                    @else
                                        <a href="{{ route('register') }}" class="btn btn-gradient btn-sm px-3 rounded-pill">{{ __('Apply') }}</a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="card card-premium py-5 px-4 text-center">
                            <i class="fa-solid fa-graduation-cap fs-1 text-muted mb-3 d-block"></i>
                            <h3 class="fw-bold text-dark">{{ __('No Incubation Programs Registered') }}</h3>
                            <p class="text-muted max-width-600 mx-auto mt-2">{{ __('Incubation curriculums are currently being customized by our selection board. Check back soon or register to stay notified!') }}</p>
                            @guest
                                <a href="{{ route('register') }}" class="btn btn-gradient mt-3 px-4">{{ __('Register Account') }}</a>
                            @endguest
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    @auth
        @if(auth()->user()->isAdmin())<!-- ADD PROGRAM MODAL -->
            <div class="modal fade" id="addProgramModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 rounded-4 shadow">
                        <div class="modal-header bg-gradient bg-primary text-white py-3 rounded-top-4">
                            <h5 class="modal-title fw-bold"><i class="fa-solid fa-circle-plus me-2"></i>{{ __('Create New Program') }}</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                        </div>
                        <form action="{{ route('programs.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">{{ __('Program Title') }}</label>
                                    <input type="text" name="title" class="form-control form-control-premium" placeholder="{{ __('e.g. Fintech Acceleration Cohort') }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">{{ __('Description') }}</label>
                                    <textarea name="description" class="form-control form-control-premium" rows="5" placeholder="{{ __('Detail the timeline, mentor support, seed opportunities, and target companies...') }}" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">{{ __('Program Image Banner') }}</label>
                                    <input type="file" name="image" class="form-control form-control-premium">
                                    <small class="text-muted">{{ __('Allowed formats: JPG, PNG, GIF. Max 2MB.') }}</small>
                                </div>
                            </div>
                            <div class="modal-footer border-0 p-3 bg-light rounded-bottom-4">
                                <button type="button" class="btn btn-outline-custom rounded-pill" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                                <button type="submit" class="btn btn-gradient rounded-pill">{{ __('Create Program') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- EDIT PROGRAM MODAL -->
            <div class="modal fade" id="editProgramModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 rounded-4 shadow">
                        <div class="modal-header bg-dark text-white py-3 rounded-top-4">
                            <h5 class="modal-title fw-bold"><i class="fa-solid fa-pen-to-square me-2"></i>{{ __('Modify Program') }}</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
                        </div>
                        <form id="editForm" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">{{ __('Program Title') }}</label>
                                    <input type="text" id="editTitleInput" name="title" class="form-control form-control-premium" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">{{ __('Description') }}</label>
                                    <textarea id="editDescInput" name="description" class="form-control form-control-premium" rows="5" required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">{{ __('Replace Image Banner (Optional)') }}</label>
                                    <input type="file" name="image" class="form-control form-control-premium">
                                    <small class="text-muted">{{ __('Leave empty to retain existing banner. Max 2MB.') }}</small>
                                </div>
                            </div>
                            <div class="modal-footer border-0 p-3 bg-light rounded-bottom-4">
                                <button type="button" class="btn btn-outline-custom rounded-pill" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                                <button type="submit" class="btn btn-gradient rounded-pill bg-dark border-0">{{ __('Save Changes') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @endauth

@endsection

@section('script')
@auth
    @if(auth()->user()->isAdmin())<script>
            document.addEventListener('DOMContentLoaded', function () {
                const editModal = document.getElementById('editProgramModal');
                if (editModal) {
                    editModal.addEventListener('show.bs.modal', function (event) {
                        // Button that triggered the modal
                        const button = event.relatedTarget;
                        
                        // Extract info from data-* attributes
                        const id = button.getAttribute('data-id');
                        const title = button.getAttribute('data-title');
                        const desc = button.getAttribute('data-desc');
                        
                        // Set form action dynamically
                        const actionUrl = "{{ url('programs') }}/" + id;
                        editModal.querySelector('#editForm').setAttribute('action', actionUrl);
                        
                        // Populate inputs
                        editModal.querySelector('#editTitleInput').value = title;
                        editModal.querySelector('#editDescInput').value = desc;
                    });
                }
            });
        </script>
    @endif
@endauth
@endsection
