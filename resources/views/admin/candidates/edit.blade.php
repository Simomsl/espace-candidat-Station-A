@extends('layouts.dashboard')

@section('title', __('Modifier la Candidature - Station A'))

@section('content')
<div class="container py-2">
    <div class="mb-4">
        <a href="{{ route('admin.candidates.show', $candidature->user_id) }}" class="btn btn-outline-custom btn-sm rounded-pill px-3 mb-3">
            <i class="fa-solid fa-chevron-left me-2"></i>{{ __('Retour au Profil') }}
        </a>
        <h3 class="fw-bold text-dark mb-1">{{ __('Modifier le Dossier de Candidature') }}</h3>
        <p class="text-muted">{{ __('Mise à jour des informations pour le projet de :') }} <strong>{{ $candidature->full_name }}</strong></p>
    </div>

    @php
        $currentThemes = is_array($candidature->thematics) ? $candidature->thematics : [];
    @endphp

    <div class="card card-premium shadow-sm border-0 rounded-4">
        <div class="card-body p-4">
            <form action="{{ route('admin.candidature.update', $candidature->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- SECTION 1 : INFORMATIONS PERSONNELLES -->
                <h5 class="fw-bold text-primary mb-3 border-bottom pb-2">
                    <i class="fa-solid fa-user me-2"></i>1. Informations Générales / معلومات عامة
                </h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Nom du porteur | اسم صاحب المشروع <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" class="form-control form-control-premium" value="{{ old('full_name', $candidature->full_name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Nom du projet | اسم المشروع <span class="text-danger">*</span></label>
                        <input type="text" name="project_name" class="form-control form-control-premium" value="{{ old('project_name', $candidature->project_name) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Date de naissance | تاريخ الولادة <span class="text-danger">*</span></label>
                        <input type="date" name="birth_date" class="form-control form-control-premium" value="{{ old('birth_date', $candidature->birth_date) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">CIN | رقم البطاقة الوطنية <span class="text-danger">*</span></label>
                        <input type="text" name="cin" class="form-control form-control-premium" value="{{ old('cin', $candidature->cin) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Niveau d'étude | المستوى الدراسي <span class="text-danger">*</span></label>
                        <input type="text" name="education_level" class="form-control form-control-premium" value="{{ old('education_level', $candidature->education_level) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Profession actuelle | المهنة الحالية <span class="text-danger">*</span></label>
                        <input type="text" name="profession" class="form-control form-control-premium" value="{{ old('profession', $candidature->profession) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Numéro de téléphone | رقم الهاتف <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control form-control-premium" value="{{ old('phone', $candidature->phone) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Email | البريد الإلكتروني <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control form-control-premium" value="{{ old('email', $candidature->email) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Adresse | العنوان <span class="text-danger">*</span></label>
                        <input type="text" name="address" class="form-control form-control-premium" value="{{ old('address', $candidature->address) }}" required>
                    </div>
                </div>

                <!-- SECTION 2 : THÉMATIQUES -->
                <h5 class="fw-bold text-primary mb-3 border-bottom pb-2">
                    <i class="fa-solid fa-tags me-2"></i>2. Thématiques / مجالات نشاط المشروع
                </h5>
                <div class="row g-3 mb-4">
                    <div class="col-12">
                        <label class="form-label fw-semibold text-muted d-block mb-3">Sélectionnez les domaines applicables :</label>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach (['Santé', 'Agriculture', 'Environnement', 'Éducation', 'Énergie', 'Services de base', 'Technologie', 'Artisanat', 'Autre'] as $theme)
                                <div class="form-check form-check-inline p-3 border rounded-3 bg-light bg-opacity-50 flex-grow-1" style="min-width: 200px;">
                                    <input class="form-check-input ms-0 me-2" type="checkbox" name="thematics[]" value="{{ $theme }}" id="theme-{{ $loop->index }}" {{ in_array($theme, $currentThemes) ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold text-dark small" for="theme-{{ $loop->index }}">{{ $theme }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- SECTION 3 : CONTEXTE ET SITUATION -->
                <h5 class="fw-bold text-primary mb-3 border-bottom pb-2">
                    <i class="fa-solid fa-building me-2"></i>3. Situation Actuelle & Statut / الوضع الحالي والاطار القانوني
                </h5>
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark mb-2">Etat d'avancement du projet <span class="text-danger">*</span></label>
                        <select name="avancement" class="form-select form-control-premium" required>
                            <option value="Idée" {{ old('avancement', $candidature->avancement) === 'Idée' ? 'selected' : '' }}>Pas encore lancé / Idée (فكرة)</option>
                            <option value="En cours d'étude" {{ old('avancement', $candidature->avancement) === 'En cours d\'étude' ? 'selected' : '' }}>En cours d'étude (جاري دراستها)</option>
                            <option value="Economie informelle" {{ old('avancement', $candidature->avancement) === 'Economie informelle' ? 'selected' : '' }}>Economie informelle (اقتصاد غير مهيكل)</option>
                            <option value="Nécessite de développement" {{ old('avancement', $candidature->avancement) === 'Nécessite de développement' ? 'selected' : '' }}>Entreprise nécessite de développement (مقاولة تحتاج إلى التطوير)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark mb-2">Statut Juridique <span class="text-danger">*</span></label>
                        <select name="statut_juridique" class="form-select form-control-premium" required>
                            <option value="Auto Entrepreneur" {{ old('statut_juridique', $candidature->statut_juridique) === 'Auto Entrepreneur' ? 'selected' : '' }}>Statut Auto Entrepreneur (مقاول ذاتي)</option>
                            <option value="SARL" {{ old('statut_juridique', $candidature->statut_juridique) === 'SARL' ? 'selected' : '' }}>Entreprise SARL (شركة ذات مسؤولية محددة)</option>
                            <option value="Coopérative" {{ old('statut_juridique', $candidature->statut_juridique) === 'Coopérative' ? 'selected' : '' }}>Coopérative (تعاونية)</option>
                            <option value="Non-fixé" {{ old('statut_juridique', $candidature->statut_juridique) === 'Non-fixé' ? 'selected' : '' }}>Non-fixé (غير محدد بعد)</option>
                        </select>
                    </div>
                </div>

                <!-- SECTION 4 : DESCRIPTION DU PROJET -->
                <h5 class="fw-bold text-primary mb-3 border-bottom pb-2">
                    <i class="fa-solid fa-file-invoice me-2"></i>4. Description du Projet / وصف المشروع
                </h5>
                <div class="row g-3 mb-4">
                    <div class="col-12">
                        <label class="form-label fw-semibold text-dark">Description globale du projet <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control form-control-premium" rows="4" required>{{ old('description', $candidature->description) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold text-dark">Bénéficiaires du projet</label>
                        <textarea name="beneficiaires" class="form-control form-control-premium" rows="2">{{ old('beneficiaires', $candidature->beneficiaires) }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold text-dark">Réalisations antérieures</label>
                        <textarea name="realisations" class="form-control form-control-premium" rows="2">{{ old('realisations', $candidature->realisations) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Budget estimé</label>
                        <input type="text" name="budget_estimation" class="form-control form-control-premium" value="{{ old('budget_estimation', $candidature->budget_estimation) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Aspect d'innovation</label>
                        <input type="text" name="innovation_side" class="form-control form-control-premium" value="{{ old('innovation_side', $candidature->innovation_side) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold text-dark">Attentes & Motivations</label>
                        <textarea name="expectations" class="form-control form-control-premium" rows="3">{{ old('expectations', $candidature->expectations) }}</textarea>
                    </div>
                </div>

                <!-- SECTION 5 : PIPELINE & DOSSIER STATUS -->
                <h5 class="fw-bold text-danger mb-3 border-bottom pb-2">
                    <i class="fa-solid fa-gears me-2"></i>5. Statut & Décision d'Incubation / حالة الملف
                </h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Statut de la Candidature <span class="text-danger">*</span></label>
                        <select name="status" class="form-select form-control-premium" required>
                            <option value="pending" {{ old('status', $candidature->status) === 'pending' ? 'selected' : '' }}>En attente / En cours d'examen</option>
                            <option value="accepted" {{ old('status', $candidature->status) === 'accepted' ? 'selected' : '' }}>Accepté / Cohorte Intégrée</option>
                            <option value="rejected" {{ old('status', $candidature->status) === 'rejected' ? 'selected' : '' }}>Refusé</option>
                        </select>
                    </div>
                </div>

                <!-- Action buttons -->
                <div class="d-flex justify-content-end gap-2 border-top pt-3">
                    <a href="{{ route('admin.candidates.show', $candidature->user_id) }}" class="btn btn-light rounded-pill px-4">{{ __('Annuler') }}</a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">{{ __('Enregistrer les modifications') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
