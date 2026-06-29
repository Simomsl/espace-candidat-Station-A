@extends('layouts.dashboard')

@section('title', __('Inscription - Fiche Projet INDH'))

@section('content')
<div class="mb-4">
    <h1 class="fw-bold text-dark mb-1">{{ __('استمارة المشروع - Fiche Projet') }}</h1>
    <p class="text-muted">{{ __('Mise à niveau dans le cadre de la Plateforme d\'Incubation - STATION A') }}</p>
</div>

@php
    $currentThemes = is_array($candidature->thematics) ? $candidature->thematics : [];
@endphp

<div class="card card-premium shadow-sm border-0" style="border-radius: 12px;">
    <div class="card-body p-4">
        <form action="{{ route('candidate.project.store') }}" method="POST">
            @csrf
            
            <!-- 1. Informations Personnelles & Projet -->
            <h5 class="fw-bold text-primary mb-3 border-bottom pb-2">1. Informations Générales / معلومات عامة</h5>
            
            <div class="row g-3 mb-4">
                <div class="col-md-12">
                    <label class="form-label fw-semibold small text-dark">Nom du porteur | اسم صاحب المشروع <span class="text-danger">*</span></label>
                    <input type="text" name="full_name" class="form-control form-control-premium" placeholder="الاسم الكامل" value="{{ old('full_name', $candidature->full_name ?? '') }}" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label fw-semibold small text-dark">Nom du projet | اسم المشروع <span class="text-danger">*</span></label>
                    <input type="text" name="project_name" class="form-control form-control-premium" placeholder="اسم المشروع" value="{{ old('project_name', $candidature->project_name ?? '') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small text-dark">Date de naissance | تاريخ الولادة <span class="text-danger">*</span></label>
                    <input type="date" name="birth_date" class="form-control form-control-premium" value="{{ old('birth_date', $candidature->birth_date ?? '') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small text-dark">CIN | رقم البطاقة الوطنية <span class="text-danger">*</span></label>
                    <input type="text" name="cin" class="form-control form-control-premium" placeholder="N° CIN" value="{{ old('cin', $candidature->cin ?? '') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small text-dark">Niveau d'étude | المستوى الدراسي <span class="text-danger">*</span></label>
                    <input type="text" name="education_level" class="form-control form-control-premium" placeholder="المستوى الدراسي" value="{{ old('education_level', $candidature->education_level ?? '') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small text-dark">Profession actuelle | المهنة الحالية <span class="text-danger">*</span></label>
                    <input type="text" name="profession" class="form-control form-control-premium" placeholder="المهنة الحالية" value="{{ old('profession', $candidature->profession ?? '') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small text-dark">Numéro de téléphone | رقم الهاتف <span class="text-danger">*</span></label>
                    <input type="tel" name="phone" class="form-control form-control-premium" placeholder="06XXXXXXXX" value="{{ old('phone', $candidature->phone ?? '') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small text-dark">Email | البريد الإلكتروني <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control form-control-premium" placeholder="example@mail.com" value="{{ old('email', $candidature->email ?? '') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small text-dark">Adresse | العنوان <span class="text-danger">*</span></label>
                    <input type="text" name="address" class="form-control form-control-premium" placeholder="العنوان كاملاً" value="{{ old('address', $candidature->address ?? '') }}" required>
                </div>
            </div>

            <!-- 2. Thématique principale -->
            <h5 class="fw-bold text-primary mb-3 border-bottom pb-2">2. Thématique principale de votre projet / مجال نشاط المشروع</h5>
            <p class="text-muted small mb-3">Vous pouvez choisir plus d'une thématique | يمكنك اختيار أكثر من فئة واحدة</p>
            
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="form-check card-check p-3 border rounded">
                        <input class="form-check-input ms-0 me-2" type="checkbox" name="thematics[]" value="Santé" id="theme1" {{ in_array('Santé', $currentThemes) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold text-dark" for="theme1">Santé / الصحة</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-check card-check p-3 border rounded">
                        <input class="form-check-input ms-0 me-2" type="checkbox" name="thematics[]" value="Agriculture" id="theme2" {{ in_array('Agriculture', $currentThemes) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold text-dark" for="theme2">Agriculture / الزراعة</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-check card-check p-3 border rounded">
                        <input class="form-check-input ms-0 me-2" type="checkbox" name="thematics[]" value="Environnement" id="theme3" {{ in_array('Environnement', $currentThemes) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold text-dark" for="theme3">Environnement / البيئة</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-check card-check p-3 border rounded">
                        <input class="form-check-input ms-0 me-2" type="checkbox" name="thematics[]" value="Éducation" id="theme4" {{ in_array('Éducation', $currentThemes) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold text-dark" for="theme4">Éducation / التربية والتعليم</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-check card-check p-3 border rounded">
                        <input class="form-check-input ms-0 me-2" type="checkbox" name="thematics[]" value="Énergie" id="theme5" {{ in_array('Énergie', $currentThemes) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold text-dark" for="theme5">Énergie / الطاقة</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-check card-check p-3 border rounded">
                        <input class="form-check-input ms-0 me-2" type="checkbox" name="thematics[]" value="Services de base" id="theme6" {{ in_array('Services de base', $currentThemes) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold text-dark" for="theme6">Accès aux services de base / الوصول إلى الخدمات</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-check card-check p-3 border rounded">
                        <input class="form-check-input ms-0 me-2" type="checkbox" name="thematics[]" value="Technologie" id="theme7" {{ in_array('Technologie', $currentThemes) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold text-dark" for="theme7">Technologie / التكنولوجيا</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-check card-check p-3 border rounded">
                        <input class="form-check-input ms-0 me-2" type="checkbox" name="thematics[]" value="Artisanat" id="theme8" {{ in_array('Artisanat', $currentThemes) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold text-dark" for="theme8">Artisanat / الحرف</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-check card-check p-3 border rounded">
                        <input class="form-check-input ms-0 me-2" type="checkbox" name="thematics[]" value="Autre" id="theme9" {{ in_array('Autre', $currentThemes) ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold text-dark" for="theme9">Autre / أخرى</label>
                    </div>
                </div>
            </div>

            <!-- 3. Etat d'avancement & Statut -->
            <h5 class="fw-bold text-primary mb-3 border-bottom pb-2">3. Situation Actuelle / الوضع الحالي للمشروع أو المقاولة</h5>
            
            <div class="row g-4 mb-4">
                <!-- Etat d'avancement -->
                <div class="col-md-6">
                    <label class="fw-bold small text-dark d-block mb-2">Etat d'avancement de votre projet / الوضع الحالي للمشروع</label>
                    <div class="p-3 border rounded bg-light bg-opacity-50">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="avancement" value="Idée" id="av1" {{ old('avancement', $candidature->avancement ?? '') === 'Idée' ? 'checked' : '' }} required>
                            <label class="form-check-label small text-dark" for="av1">Pas encore lancé / Idée (فكرة)</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="avancement" value="En cours d'étude" id="av2" {{ old('avancement', $candidature->avancement ?? '') === 'En cours d\'étude' ? 'checked' : '' }}>
                            <label class="form-check-label small text-dark" for="av2">En cours d'étude (جاري دراستها)</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="avancement" value="Economie informelle" id="av3" {{ old('avancement', $candidature->avancement ?? '') === 'Economie informelle' ? 'checked' : '' }}>
                            <label class="form-check-label small text-dark" for="av3">Economie informelle (اقتصاد غير مهيكل)</label>
                        </div>
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="radio" name="avancement" value="Nécessite de développement" id="av4" {{ old('avancement', $candidature->avancement ?? '') === 'Nécessite de développement' ? 'checked' : '' }}>
                            <label class="form-check-label small text-dark" for="av4">Entreprise nécessite de développement (مقاولة تحتاج إلى التطوير)</label>
                        </div>
                    </div>
                </div>

                <!-- Statut Juridique -->
                <div class="col-md-6">
                    <label class="fw-bold small text-dark d-block mb-2">Statut Juridique de l'entreprise / الاطار القانوني للمقاولة</label>
                    <div class="p-3 border rounded bg-light bg-opacity-50">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="statut_juridique" value="Auto Entrepreneur" id="sj1" {{ old('statut_juridique', $candidature->statut_juridique ?? '') === 'Auto Entrepreneur' ? 'checked' : '' }} required>
                            <label class="form-check-label small text-dark" for="sj1">Statut Auto Entrepreneur (مقاول ذاتي)</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="statut_juridique" value="SARL" id="sj2" {{ old('statut_juridique', $candidature->statut_juridique ?? '') === 'SARL' ? 'checked' : '' }}>
                            <label class="form-check-label small text-dark" for="sj2">Entreprise SARL (شركة ذات مسؤولية محددة)</label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="statut_juridique" value="Coopérative" id="sj3" {{ old('statut_juridique', $candidature->statut_juridique ?? '') === 'Coopérative' ? 'checked' : '' }}>
                            <label class="form-check-label small text-dark" for="sj3">Coopérative (تعاونية)</label>
                        </div>
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="radio" name="statut_juridique" value="Non-fixé" id="sj4" {{ old('statut_juridique', $candidature->statut_juridique ?? '') === 'Non-fixé' ? 'checked' : '' }}>
                            <label class="form-check-label small text-dark" for="sj4">Non-fixé (غير محدد بعد)</label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. Questions de description approfondie -->
            <h5 class="fw-bold text-primary mb-3 border-bottom pb-2">4. Description du Projet / وصف المشروع</h5>
            
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <label class="form-label fw-semibold small text-dark">
                        Décrire le projet entier, tout décrivant quel(s) produits/services/actions allez-vous proposer à travers votre projet, en expliquant le problème social rencontré et l'opportunité à saisir <br>
                        <span class="text-muted">وصف المشروع : صف المشروع بأكمله، مع وصف الخدمات والمنتجات التي يقترحها مشروعك ويمكن الاستفادة منها مع توضيح المشاكل التي يمكن حلها بفضله</span> <span class="text-danger">*</span>
                    </label>
                    <textarea name="description" class="form-control form-control-premium" rows="4" required>{{ old('description', $candidature->description ?? '') }}</textarea>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold small text-dark">
                        Quel sont les bénéficiaires directs et indirects de votre projet, en précisant leur nombre <br>
                        <span class="text-muted">من هم المستفيدون المباشرون وغير المباشرون من المشروع مع تحديد عددهم</span>
                    </label>
                    <textarea name="beneficiaires" class="form-control" rows="3">{{ old('beneficiaires', $candidature->beneficiaires ?? '') }}</textarea>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold small text-dark">
                        Quels sont les réalisations du projet jusqu'à présent? (Produits, chiffre d'affaire, partenaires...) <br>
                        <span class="text-muted">ما هي انجازات المشروع إلى حد الان ؟ (المنتجات, رقم المعاملات، الشركاء...)</span>
                    </label>
                    <textarea name="realisations" class="form-control" rows="3">{{ old('realisations', $candidature->realisations ?? '') }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold small text-dark">
                        Estimation du montant pour la réalisation de votre projet <br>
                        <span class="text-muted">المبلغ المقدر لانجاز المشروع</span>
                    </label>
                    <input type="text" name="budget_estimation" class="form-control form-control-premium" placeholder="مثال: 120.000 درهم" value="{{ old('budget_estimation', $candidature->budget_estimation ?? '') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold small text-dark">
                        Selon vous, quel est le côté d'innovation de votre projet ? <br>
                        <span class="text-muted">ما هو جانب الابتكار لمشروعك</span>
                    </label>
                    <input type="text" name="innovation_side" class="form-control form-control-premium" value="{{ old('innovation_side', $candidature->innovation_side ?? '') }}">
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold small text-dark">
                        Quelles sont vos attentes et vos motivations pour ce programme? <br>
                        <span class="text-muted">ماهي انتظاراتكم و الحوافز التي أدت إلى مشاركتكم في هذا البرنامج ؟</span>
                    </label>
                    <textarea name="expectations" class="form-control" rows="3">{{ old('expectations', $candidature->expectations ?? '') }}</textarea>
                </div>
            </div>

            <!-- Action buttons -->
            <div class="d-flex justify-content-end gap-2 border-top pt-3">
                <button type="reset" class="btn btn-light rounded-pill px-4">Réinitialiser / تفريغ</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4">Enregistrer / حفظ واستمرار</button>
            </div>
        </form>
    </div>
</div>
@endsection