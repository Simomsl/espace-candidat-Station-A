@extends('layouts.dashboard')

@section('title', __('Manage Tasks - Station A'))

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="fw-bold text-dark mb-1"><i class="fa-solid fa-list-check me-2 text-primary"></i>{{ __('Manage Tasks') }}</h1>
        <p class="text-muted mb-0">{{ __('Create and assign tasks to all participants of a program in one operation.') }}</p>
    </div>
    <button class="btn btn-primary rounded-pill px-4 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#createTaskModal">
        <i class="fa-solid fa-plus me-2"></i>{{ __('New Task') }}
    </button>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
        <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@forelse($programs as $program)
    <div class="card card-premium p-4 mb-3">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="fw-bold text-dark mb-0">
                <i class="fa-solid fa-graduation-cap me-2 text-primary"></i>{{ $program->title }}
            </h5>
            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">
                {{ $program->tasks->count() }} {{ __('tâche(s)') }}
            </span>
        </div>

        @if($program->tasks->isNotEmpty())
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('Tâche') }}</th>
                            <th>{{ __('Type') }}</th>
                            <th>{{ __('Échéance') }}</th>
                            <th class="text-end">{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($program->tasks as $task)
                            <tr>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $task->title }}</div>
                                    @if($task->description)
                                        <div class="text-muted small">{{ $task->description }}</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3">
                                        @switch($task->action_type)
                                            @case('upload_document') <i class="fa-solid fa-file-arrow-up me-1"></i>{{ __('Upload') }} @break
                                            @case('complete_profile') <i class="fa-solid fa-user-gear me-1"></i>{{ __('Profil') }} @break
                                            @case('submit_project') <i class="fa-solid fa-lightbulb me-1"></i>{{ __('Projet') }} @break
                                            @default <i class="fa-solid fa-circle-check me-1"></i>{{ __('Autre') }}
                                        @endswitch
                                    </span>
                                </td>
                                <td class="text-muted small">
                                    @if($task->due_date)
                                        <i class="fa-regular fa-calendar me-1"></i>{{ $task->due_date->format('d/m/Y') }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="text-end">
                                    <form action="{{ route('admin.tasks.destroy', $task->id) }}" method="POST"
                                          onsubmit="return confirm('{{ __('Supprimer cette tâche pour tous les candidats ?') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                            <i class="fa-solid fa-trash me-1"></i>{{ __('Supprimer') }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-4 text-muted">
                <i class="fa-solid fa-clipboard-list fs-2 mb-2 d-block"></i>
                <p class="mb-0">{{ __('Aucune tâche pour ce programme.') }}</p>
            </div>
        @endif
    </div>
@empty
    <div class="card card-premium p-5 text-center">
        <i class="fa-solid fa-graduation-cap fs-1 text-muted mb-3 d-block"></i>
        <h5 class="fw-bold text-dark">{{ __('Aucun programme') }}</h5>
        <p class="text-muted mb-0">{{ __('Créez d\'abord un programme d\'incubation.') }}</p>
    </div>
@endforelse

{{-- Create Task Modal --}}
<div class="modal fade" id="createTaskModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header bg-dark text-white py-3 rounded-top-4">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-plus-circle me-2"></i>{{ __('Nouvelle tâche') }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
            </div>
            <form action="{{ route('admin.tasks.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">{{ __('Programme') }}</label>
                        <select name="program_id" class="form-select form-control-premium" required>
                            <option value="">{{ __('-- Choisir un programme --') }}</option>
                            @foreach($programs as $p)
                                <option value="{{ $p->id }}">{{ $p->title }}</option>
                            @endforeach
                        </select>
                        <div class="form-text text-muted">{{ __('La tâche sera assignée à tous les candidats de ce programme.') }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">{{ __('Titre de la tâche') }}</label>
                        <input type="text" name="title" class="form-control form-control-premium" placeholder="{{ __('Ex: Télécharger le business plan') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">{{ __('Description (optionnelle)') }}</label>
                        <textarea name="description" class="form-control form-control-premium" rows="3" placeholder="{{ __('Détails de la tâche...') }}"></textarea>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('Type d\'action') }}</label>
                            <select name="action_type" class="form-select form-control-premium" required>
                                <option value="upload_document">{{ __('Télécharger document') }}</option>
                                <option value="complete_profile">{{ __('Compléter le profil') }}</option>
                                <option value="submit_project">{{ __('Soumettre le projet') }}</option>
                                <option value="other">{{ __('Autre') }}</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('Date d\'échéance') }}</label>
                            <input type="date" name="due_date" class="form-control form-control-premium">
                        </div>
                    </div>
                    <div class="alert alert-info border-0 rounded-3 mb-0 py-2 small">
                        <i class="fa-solid fa-info-circle me-1"></i>{{ __('La tâche sera automatiquement assignée à tous les candidats inscrits au programme sélectionné.') }}
                    </div>
                </div>
                <div class="modal-footer border-0 p-3 bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-outline-custom rounded-pill" data-bs-dismiss="modal">{{ __('Annuler') }}</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">{{ __('Créer & Assigner') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
