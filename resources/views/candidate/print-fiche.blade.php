<!DOCTYPE html>
<html lang="fr" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiche Projet INDH - Station A</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --brand-green: #1b4d3e;
            --brand-red: #991b1b;
            --brand-gold: #ff9900;
            --text-dark: #0f172a;
            --text-muted: #64748b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Cairo', sans-serif;
            background-color: #cbd5e1;
            color: var(--text-dark);
            margin: 0;
            padding: 40px 0;
            direction: ltr; /* Document layout flows LTR: French on left, Arabic on right */
            text-align: left;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /* Fixed container width to ensure identical render on all devices */
        #pdf-content {
            width: 210mm;
            margin: 0 auto;
            background-color: transparent;
            direction: ltr;
            text-align: left;
        }

        /* A4 Page Container (Screen mode) */
        .page-container {
            position: relative;
            width: 210mm;
            height: 297mm;
            padding: 20mm 20mm;
            background-color: #ffffff;
            margin: 0 auto 25px;
            box-shadow: 0 4px 25px rgba(15, 23, 42, 0.15);
            overflow: hidden;
            box-sizing: border-box;
        }

        /* Strict PDF mode overrides to prevent extra blank pages */
        .pdf-mode .page-container {
            margin: 0 !important;
            box-shadow: none !important;
            border: none !important;
            height: 296.5mm !important;
            page-break-inside: avoid !important;
        }

        .pdf-mode .page-container:not(:last-child) {
            page-break-after: always !important;
        }

        /* Top navigation header */
        .admin-nav {
            max-width: 210mm;
            margin: 0 auto 20px;
            background: #ffffff;
            padding: 15px 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        /* Decorative Cover Elements (Page 1) */
        .top-right-stripe-h {
            position: absolute;
            top: 0;
            right: 0;
            width: 60%;
            height: 38px;
            background-color: var(--brand-green);
            z-index: 5;
        }

        .top-right-stripe-v {
            position: absolute;
            top: 0;
            right: 0;
            width: 38px;
            height: 80%;
            background-color: var(--brand-green);
            z-index: 5;
        }

        .bottom-left-stripe-h {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60%;
            height: 38px;
            background-color: var(--brand-red);
            z-index: 5;
        }

        .bottom-left-stripe-v {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 38px;
            height: 22%;
            background-color: var(--brand-red);
            z-index: 5;
        }

        /* Moroccan Zellij watermark background */
        .zellij-watermark {
            position: absolute;
            bottom: 30px;
            right: 30px;
            width: 300px;
            height: 300px;
            opacity: 0.08;
            pointer-events: none;
            z-index: 1;
        }

        .header-watermark-top {
            position: absolute;
            top: 10px;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            height: 80px;
            opacity: 0.04;
            pointer-events: none;
            z-index: 1;
        }

        /* Page Headers */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1.5px solid rgba(27, 77, 62, 0.15);
            padding-bottom: 12px;
            margin-bottom: 25px;
            z-index: 10;
            position: relative;
        }

        .brand-logo-left {
            display: flex;
            align-items: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            font-size: 20px;
            color: #000;
            letter-spacing: -0.5px;
        }

        .brand-logo-left span {
            color: var(--brand-gold);
            margin-left: 2px;
        }

        .indh-logo-right {
            text-align: center;
            font-family: 'Cairo', sans-serif;
            direction: rtl;
        }

        .indh-logo-right .ar-txt {
            color: var(--brand-green);
            font-weight: 800;
            font-size: 13.5px;
            line-height: 1.1;
        }

        .indh-logo-right .fr-txt {
            color: var(--brand-green);
            font-size: 8px;
            font-weight: 600;
            letter-spacing: 0.1px;
            margin-top: 1px;
        }

        .indh-logo-right .red-bar {
            height: 2.5px;
            background-color: var(--brand-red);
            margin-top: 3px;
            width: 100%;
        }

        /* Cover Title styling */
        .cover-title-ar {
            font-family: 'Cairo', sans-serif;
            font-size: 34px;
            font-weight: 800;
            color: var(--brand-green);
            margin-bottom: 10px;
            text-align: center;
        }

        .cover-title-fr {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 26px;
            font-weight: 700;
            color: var(--brand-green);
            margin-bottom: 40px;
            text-align: center;
        }

        .cover-dotted-box {
            background-color: var(--brand-green);
            width: 100%;
            max-width: 500px;
            border-radius: 4px;
            padding: 30px 40px;
            display: flex;
            flex-direction: column;
            gap: 22px;
            box-shadow: 0 10px 25px rgba(27, 77, 62, 0.2);
        }

        .cover-dotted-line {
            border-bottom: 1.5px dotted rgba(255, 255, 255, 0.7);
            height: 0;
            width: 100%;
        }

        /* Info row design with standard middle dotted-border lines */
        .info-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            margin-bottom: 12px;
            font-size: 13.5px;
        }

        .info-row .fr-label {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 600;
            color: #334155;
            padding-right: 8px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .info-row .ar-label {
            font-family: 'Cairo', sans-serif;
            font-weight: 700;
            color: #0f172a;
            padding-left: 8px;
            white-space: nowrap;
            flex-shrink: 0;
            direction: rtl;
        }

        .info-row .value {
            font-weight: 700;
            color: var(--brand-green);
            font-size: 14.5px;
            padding: 0 6px;
            text-align: center;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .info-row .dots-spacer {
            flex-grow: 1;
            border-bottom: 2px dotted #cbd5e1;
            margin: 0 10px;
            height: 14px;
        }

        /* Checkbox circles on outer margins */
        .thematique-header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 700;
            color: var(--brand-green);
            font-size: 14px;
            border-bottom: 2px solid var(--brand-green);
            padding-bottom: 6px;
            margin-top: 25px;
            margin-bottom: 15px;
        }

        .thematique-header-row span:last-child {
            font-family: 'Cairo', sans-serif;
        }

        .checkbox-grid {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .checkbox-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 2px 0;
        }

        .checkbox-container-left {
            display: flex;
            align-items: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 12.5px;
            color: #334155;
            width: 48%;
        }

        .checkbox-container-right {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            font-family: 'Cairo', sans-serif;
            font-size: 12.5px;
            color: #0f172a;
            width: 48%;
            direction: rtl;
        }

        .checkbox-circle {
            width: 17px;
            height: 17px;
            border: 2px solid var(--brand-green);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-sizing: border-box;
        }

        .checkbox-circle.checked::after {
            content: "";
            width: 9px;
            height: 9px;
            background-color: var(--brand-green);
            border-radius: 50%;
            display: block;
        }

        .checkbox-container-left .checkbox-circle {
            margin-right: 10px;
        }

        .checkbox-container-right .checkbox-circle {
            margin-left: 10px;
        }

        /* Page Sections */
        .section-header-row {
            display: flex;
            justify-content: space-between;
            font-weight: 700;
            color: var(--brand-green);
            font-size: 14.5px;
            border-bottom: 2px solid var(--brand-green);
            padding-bottom: 6px;
            margin-top: 25px;
            margin-bottom: 12px;
        }

        .section-header-row span:last-child {
            font-family: 'Cairo', sans-serif;
        }

        .separator-line {
            border-bottom: 1.5px solid rgba(27, 77, 62, 0.12);
            margin: 25px 0;
            width: 100%;
        }

        /* Lined paper dotted background via repeating SVG data URI */
        .dotted-textbox-wrapper {
            margin-top: 15px;
            z-index: 10;
            position: relative;
        }

        .dotted-lines-box {
            position: relative;
            line-height: 28px;
            font-size: 13.5px;
            font-weight: 600;
            color: #1e3a8a;
            text-align: justify;
            word-wrap: break-word;
            padding: 0 4px;
            direction: rtl; /* Description text written inside lined box remains RTL right-aligned */
            text-align: right;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="28"><line x1="0" y1="27" x2="100" y2="27" stroke="%23cbd5e1" stroke-dasharray="1.5, 3" stroke-width="1.5"/></svg>');
            background-size: 100% 28px;
        }

        .dotted-lines-placeholder {
            display: flex;
            flex-direction: column;
            width: 100%;
        }

        .dotted-placeholder-line {
            height: 28px;
            border-bottom: 1.5px dotted #cbd5e1;
            width: 100%;
        }

        /* Footers (Pages 2-4) */
        .page-footer {
            position: absolute;
            bottom: 20mm;
            left: 20mm;
            right: 20mm;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid rgba(27, 77, 62, 0.1);
            padding-top: 8px;
            font-size: 10px;
            color: var(--text-muted);
            z-index: 10;
        }

        .page-footer strong {
            color: var(--brand-green);
        }

        /* Print styling overrides */
        @media print {
            body {
                background-color: #ffffff;
                padding: 0;
                margin: 0;
            }

            #pdf-content {
                width: 210mm !important;
                margin: 0 !important;
            }

            .page-container {
                margin: 0 !important;
                border: none !important;
                box-shadow: none !important;
                width: 210mm !important;
                height: 297mm !important;
                page-break-inside: avoid !important;
            }
            
            .page-container:not(:last-child) {
                page-break-after: always !important;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>

@php
    // Smart case-insensitive thematic checker helper
    $hasTheme = function($theme) use ($thematics_array) {
        foreach ($thematics_array as $t) {
            if (stripos($t, $theme) !== false) {
                return true;
            }
        }
        return false;
    };

    // Smart avancement matching helper
    $hasAvancement = function($val) use ($candidature) {
        $dbVal = $candidature->avancement ?? '';
        return stripos($dbVal, $val) !== false || stripos($val, $dbVal) !== false;
    };

    // Smart statut matching helper
    $hasStatut = function($val) use ($candidature) {
        $dbVal = $candidature->statut_juridique ?? '';
        return stripos($dbVal, $val) !== false || stripos($val, $dbVal) !== false;
    };
@endphp

<!-- Navigation and Status header -->
<div class="admin-nav no-print">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            @if(isset($admin_preview) && $admin_preview)
                <div class="alert alert-info py-2 px-4 m-0 d-inline-block rounded-pill shadow-sm" style="font-size: 13.5px; font-weight: 600;">
                    <i class="fa-solid fa-user-shield me-2"></i>
                    Aperçu de la fiche projet en mode Administrateur (Lecture seule)
                </div>
            @else
                <div class="alert alert-success py-2 px-4 m-0 d-inline-block rounded-pill shadow-sm" style="font-size: 13.5px; font-weight: 600;">
                    <i class="fa-solid fa-circle-check me-2"></i>
                    Le projet a été enregistré avec succès dans le système !
                </div>
            @endif
        </div>
        <div class="d-flex gap-2">
            <button onclick="generatePDF()" class="btn btn-success px-4 rounded-pill shadow-sm">
                <i class="fa-solid fa-download me-2"></i>
                Télécharger PDF
            </button>
            @if(isset($admin_preview) && $admin_preview)
                <a href="{{ route('admin.candidates.show', $candidature->user_id) }}" class="btn btn-outline-secondary px-4 rounded-pill shadow-sm">
                    <i class="fa-solid fa-chevron-left me-2"></i>
                    Retour au Dossier Candidat
                </a>
            @else
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary px-4 rounded-pill shadow-sm">
                    <i class="fa-solid fa-house me-2"></i>
                    Retour au Tableau de bord
                </a>
            @endif
        </div>
    </div>
</div>

<div id="pdf-content" dir="ltr">

    <!-- ==================== PAGE 1 (COVER PAGE) ==================== -->
    <div class="page-container" style="padding: 25mm 20mm;">
        <!-- Top-right green frames -->
        <div class="top-right-stripe-h"></div>
        <div class="top-right-stripe-v"></div>

        <!-- Bottom-left red frames -->
        <div class="bottom-left-stripe-h"></div>
        <div class="bottom-left-stripe-v"></div>

        <!-- Watermark Zellij bottom right -->
        <div class="zellij-watermark">
            <svg viewBox="0 0 100 100" fill="none" stroke="#cbd5e1" stroke-width="0.35">
                <path d="M50 5 L95 50 L50 95 L5 50 Z" />
                <path d="M50 5 L5 50 L50 95 L95 50 Z" />
                <rect x="18.3" y="18.3" width="63.4" height="63.4" transform="rotate(45 50 50)" />
                <rect x="18.3" y="18.3" width="63.4" height="63.4" />
                <circle cx="50" cy="50" r="10" />
                <circle cx="50" cy="50" r="18" />
                <path d="M50 0 L50 100 M0 50 L100 50" />
                <path d="M15 15 L85 85 M15 85 L85 15" />
            </svg>
        </div>

        <!-- Logos Header (Page 1 - Station A on left, INDH on right) -->
        <div class="d-flex justify-content-between align-items-center w-100" style="margin-bottom: 50mm; z-index: 10; position: relative;">
            <div class="brand-logo-left">
                STATION <span>A</span>
            </div>
            <div class="indh-logo-right">
                <div class="ar-txt">المبادرة الوطنية للتنمية البشرية</div>
                <div class="fr-txt">Initiative Nationale pour le Développement Humain</div>
                <div class="red-bar"></div>
            </div>
        </div>

        <!-- Centered Cover Titles and Box -->
        <div class="d-flex flex-column align-items-center justify-content-center w-100" style="z-index: 10; position: relative;">
            <h1 class="cover-title-ar">استمارة المشروع</h1>
            <h2 class="cover-title-fr">Fiche Projet</h2>

            <!-- Lined green box with project name -->
            <div class="cover-dotted-box">
                <div class="cover-dotted-line"></div>
                <div style="font-weight: 800; color: #fff; text-align: center; font-size: 18px; padding: 6px 0; font-family: 'Plus Jakarta Sans', sans-serif;">{{ $candidature->project_name ?? '' }}</div>
                <div class="cover-dotted-line"></div>
            </div>
        </div>
    </div>

    <!-- ==================== PAGE 2 (GENERAL INFORMATION) ==================== -->
    <div class="page-container">
        <!-- Header (Station A on left, INDH on right) -->
        <div class="page-header">
            <div class="brand-logo-left">
                STATION <span>A</span>
            </div>
            <div class="indh-logo-right">
                <div class="ar-txt">المبادرة الوطنية للتنمية البشرية</div>
                <div class="fr-txt">Initiative Nationale pour le Développement Humain</div>
                <div class="red-bar"></div>
            </div>
        </div>

        <!-- Section 1 Title -->
        <div class="section-header-row">
            <span>Nom du projet / Nom et Prénom</span>
            <span>اسم المشروع / الاسم الكامل</span>
        </div>

        <!-- Info rows (Bulletproof double border spacing - French on left, Arabic on right) -->
        <div class="info-row">
            <span class="fr-label">Nom du projet</span>
            <span class="dots-spacer"></span>
            <span class="value">{{ $candidature->project_name ?? '' }}</span>
            <span class="dots-spacer"></span>
            <span class="ar-label">اسم المشروع</span>
        </div>

        <div class="info-row">
            <span class="fr-label">Nom et Prénom du porteur de projet</span>
            <span class="dots-spacer"></span>
            <span class="value">{{ $candidature->full_name ?? '' }}</span>
            <span class="dots-spacer"></span>
            <span class="ar-label">اسم صاحب المشروع</span>
        </div>

        <div class="info-row">
            <span class="fr-label">Adresse</span>
            <span class="dots-spacer"></span>
            <span class="value">{{ $candidature->address ?? '' }}</span>
            <span class="dots-spacer"></span>
            <span class="ar-label">العنوان</span>
        </div>

        <div class="info-row">
            <span class="fr-label">Numéro de téléphone</span>
            <span class="dots-spacer"></span>
            <span class="value" style="font-family: 'Plus Jakarta Sans', sans-serif;">{{ $candidature->phone ?? '' }}</span>
            <span class="dots-spacer"></span>
            <span class="ar-label">رقم الهاتف</span>
        </div>

        <div class="info-row">
            <span class="fr-label">Adresse Mail</span>
            <span class="dots-spacer"></span>
            <span class="value" style="font-family: 'Plus Jakarta Sans', sans-serif;">{{ $candidature->email ?? '' }}</span>
            <span class="dots-spacer"></span>
            <span class="ar-label">البريد الالكتروني</span>
        </div>

        <div class="info-row">
            <span class="fr-label">Date de Naissance</span>
            <span class="dots-spacer"></span>
            <span class="value" style="font-family: 'Plus Jakarta Sans', sans-serif;">
                {{ $candidature->birth_date ? \Carbon\Carbon::parse($candidature->birth_date)->format('d/m/Y') : '' }}
            </span>
            <span class="dots-spacer"></span>
            <span class="ar-label">تاريخ الازدياد</span>
        </div>

        <div class="info-row">
            <span class="fr-label">Niveau d'étude</span>
            <span class="dots-spacer"></span>
            <span class="value">{{ $candidature->education_level ?? '' }}</span>
            <span class="dots-spacer"></span>
            <span class="ar-label">المستوى الدراسي</span>
        </div>

        <div class="info-row">
            <span class="fr-label">Numéro de la Carte Nationa</span>
            <span class="dots-spacer"></span>
            <span class="value" style="font-family: 'Plus Jakarta Sans', sans-serif;">{{ $candidature->cin ?? '' }}</span>
            <span class="dots-spacer"></span>
            <span class="ar-label">رقم البطاقة الوطنية</span>
        </div>

        <div class="info-row">
            <span class="fr-label">Profession</span>
            <span class="dots-spacer"></span>
            <span class="value">{{ $candidature->profession ?? '' }}</span>
            <span class="dots-spacer"></span>
            <span class="ar-label">المهنة</span>
        </div>

        <!-- Section 2: Thematique Title -->
        <div class="thematique-header-row">
            <span>Thématique principale de votre projet (vous pouvez choisir plus d'une thématique)</span>
            <span>مجال نشاط المشروع (يمكنك اختيار أكثر من فئة واحدة)</span>
        </div>

        <!-- Checkbox grid (French circles on left, Arabic circles on right) -->
        <div class="checkbox-grid">
            <div class="checkbox-row">
                <div class="checkbox-container-left">
                    <div class="checkbox-circle {{ $hasTheme('Santé') ? 'checked' : '' }}"></div>
                    <span>Santé</span>
                </div>
                <div class="checkbox-container-right">
                    <span>الصحة</span>
                    <div class="checkbox-circle {{ $hasTheme('Santé') ? 'checked' : '' }}"></div>
                </div>
            </div>

            <div class="checkbox-row">
                <div class="checkbox-container-left">
                    <div class="checkbox-circle {{ $hasTheme('Agriculture') ? 'checked' : '' }}"></div>
                    <span>Agriculture / Irrigation</span>
                </div>
                <div class="checkbox-container-right">
                    <span>الزراعة / الري</span>
                    <div class="checkbox-circle {{ $hasTheme('Agriculture') ? 'checked' : '' }}"></div>
                </div>
            </div>

            <div class="checkbox-row">
                <div class="checkbox-container-left">
                    <div class="checkbox-circle {{ $hasTheme('Éducation') ? 'checked' : '' }}"></div>
                    <span>Éducation</span>
                </div>
                <div class="checkbox-container-right">
                    <span>التربية والتعليم</span>
                    <div class="checkbox-circle {{ $hasTheme('Éducation') ? 'checked' : '' }}"></div>
                </div>
            </div>

            <div class="checkbox-row">
                <div class="checkbox-container-left">
                    <div class="checkbox-circle {{ $hasTheme('Environnement') ? 'checked' : '' }}"></div>
                    <span>Environnement</span>
                </div>
                <div class="checkbox-container-right">
                    <span>البيئة</span>
                    <div class="checkbox-circle {{ $hasTheme('Environnement') ? 'checked' : '' }}"></div>
                </div>
            </div>

            <div class="checkbox-row">
                <div class="checkbox-container-left">
                    <div class="checkbox-circle {{ $hasTheme('Énergie') ? 'checked' : '' }}"></div>
                    <span>Énergie</span>
                </div>
                <div class="checkbox-container-right">
                    <span>الطاقة المتجددة</span>
                    <div class="checkbox-circle {{ $hasTheme('Énergie') ? 'checked' : '' }}"></div>
                </div>
            </div>

            <div class="checkbox-row">
                <div class="checkbox-container-left">
                    <div class="checkbox-circle {{ ($hasTheme('Services de base') || $hasTheme('Accès aux services')) ? 'checked' : '' }}"></div>
                    <span>Accès aux services de base : Eau, Electricité, Transport, Logement</span>
                </div>
                <div class="checkbox-container-right">
                    <span>الوصول إلى الخدمات الأساسية (المياه والكهرباء والنقل والإسكان)</span>
                    <div class="checkbox-circle {{ ($hasTheme('Services de base') || $hasTheme('Accès aux services')) ? 'checked' : '' }}"></div>
                </div>
            </div>

            <div class="checkbox-row">
                <div class="checkbox-container-left">
                    <div class="checkbox-circle {{ $hasTheme('Technologie') ? 'checked' : '' }}"></div>
                    <span>Technologie</span>
                </div>
                <div class="checkbox-container-right">
                    <span>التكنولوجيا</span>
                    <div class="checkbox-circle {{ $hasTheme('Technologie') ? 'checked' : '' }}"></div>
                </div>
            </div>

            <div class="checkbox-row">
                <div class="checkbox-container-left">
                    <div class="checkbox-circle {{ $hasTheme('Artisanat') ? 'checked' : '' }}"></div>
                    <span>Artisanat</span>
                </div>
                <div class="checkbox-container-right">
                    <span>الحرف</span>
                    <div class="checkbox-circle {{ $hasTheme('Artisanat') ? 'checked' : '' }}"></div>
                </div>
            </div>

            <div class="checkbox-row">
                <div class="checkbox-container-left">
                    <div class="checkbox-circle {{ $hasTheme('Autre') ? 'checked' : '' }}"></div>
                    <span>Autre</span>
                </div>
                <div class="checkbox-container-right">
                    <span>أخرى</span>
                    <div class="checkbox-circle {{ $hasTheme('Autre') ? 'checked' : '' }}"></div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="page-footer">
            <span>Dossier Officiel — <strong>STATION A</strong></span>
            <span>Page 2 sur 4</span>
        </div>
    </div>

    <!-- ==================== PAGE 3 (SITUATION & DESCRIPTION) ==================== -->
    <div class="page-container">
        <!-- Header -->
        <div class="page-header">
            <div class="brand-logo-left">
                STATION <span>A</span>
            </div>
            <div class="indh-logo-right">
                <div class="ar-txt">المبادرة الوطنية للتنمية البشرية</div>
                <div class="fr-txt">Initiative Nationale pour le Développement Humain</div>
                <div class="red-bar"></div>
            </div>
        </div>

        <!-- Section 3: Etat d'avancement -->
        <div class="section-header-row">
            <span>Etat d'avancement votre projet</span>
            <span>الوضع الحالي للمشروع أو المقاولة</span>
        </div>

        <div class="checkbox-grid">
            <div class="checkbox-row">
                <div class="checkbox-container-left">
                    <div class="checkbox-circle {{ $hasAvancement('Idée') ? 'checked' : '' }}"></div>
                    <span>Pas encore lancé / Idée</span>
                </div>
                <div class="checkbox-container-right">
                    <span>فكرة</span>
                    <div class="checkbox-circle {{ $hasAvancement('Idée') ? 'checked' : '' }}"></div>
                </div>
            </div>

            <div class="checkbox-row">
                <div class="checkbox-container-left">
                    <div class="checkbox-circle {{ $hasAvancement('étude') ? 'checked' : '' }}"></div>
                    <span>En cours d'étude</span>
                </div>
                <div class="checkbox-container-right">
                    <span>جاري دراستها</span>
                    <div class="checkbox-circle {{ $hasAvancement('étude') ? 'checked' : '' }}"></div>
                </div>
            </div>

            <div class="checkbox-row">
                <div class="checkbox-container-left">
                    <div class="checkbox-circle {{ $hasAvancement('informelle') ? 'checked' : '' }}"></div>
                    <span>Economie informelle</span>
                </div>
                <div class="checkbox-container-right">
                    <span>اقتصاد غير مهيكل</span>
                    <div class="checkbox-circle {{ $hasAvancement('informelle') ? 'checked' : '' }}"></div>
                </div>
            </div>

            <div class="checkbox-row">
                <div class="checkbox-container-left">
                    <div class="checkbox-circle {{ $hasAvancement('développement') ? 'checked' : '' }}"></div>
                    <span>Entreprise nécessite de développement</span>
                </div>
                <div class="checkbox-container-right">
                    <span>مقاولة تحتاج إلى التطوير</span>
                    <div class="checkbox-circle {{ $hasAvancement('développement') ? 'checked' : '' }}"></div>
                </div>
            </div>
        </div>

        <div class="separator-line"></div>

        <!-- Section 4: Statut Juridique -->
        <div class="section-header-row">
            <span>Statut Juridique de l'entreprise</span>
            <span>الاطار القانوني للمقاولة</span>
        </div>

        <div class="checkbox-grid">
            <div class="checkbox-row">
                <div class="checkbox-container-left">
                    <div class="checkbox-circle {{ $hasStatut('Auto Entrepreneur') ? 'checked' : '' }}"></div>
                    <span>Statut Auto Entrepreneur</span>
                </div>
                <div class="checkbox-container-right">
                    <span>مقاول ذاتي</span>
                    <div class="checkbox-circle {{ $hasStatut('Auto Entrepreneur') ? 'checked' : '' }}"></div>
                </div>
            </div>

            <div class="checkbox-row">
                <div class="checkbox-container-left">
                    <div class="checkbox-circle {{ $hasStatut('SARL') ? 'checked' : '' }}"></div>
                    <span>Entreprise SARL</span>
                </div>
                <div class="checkbox-container-right">
                    <span>شركة ذات مسؤولية محددة</span>
                    <div class="checkbox-circle {{ $hasStatut('SARL') ? 'checked' : '' }}"></div>
                </div>
            </div>

            <div class="checkbox-row">
                <div class="checkbox-container-left">
                    <div class="checkbox-circle {{ $hasStatut('Coopérative') ? 'checked' : '' }}"></div>
                    <span>Coopérative</span>
                </div>
                <div class="checkbox-container-right">
                    <span>تعاونية</span>
                    <div class="checkbox-circle {{ $hasStatut('Coopérative') ? 'checked' : '' }}"></div>
                </div>
            </div>

            <div class="checkbox-row">
                <div class="checkbox-container-left">
                    <div class="checkbox-circle {{ $hasStatut('Non-fixé') ? 'checked' : '' }}"></div>
                    <span>Non-fixé</span>
                </div>
                <div class="checkbox-container-right">
                    <span>غير محدد بعد</span>
                    <div class="checkbox-circle {{ $hasStatut('Non-fixé') ? 'checked' : '' }}"></div>
                </div>
            </div>
        </div>

        <div class="separator-line"></div>

        <!-- Section 5: Description Détaillée (Page 3 Bottom) -->
        <div style="font-size: 11.5px; font-weight: 700; color: var(--brand-green); line-height: 1.5; margin-bottom: 5px;">
            <div class="d-flex justify-content-between">
                <span style="text-align: left; width: 48%;">Décrire le projet entier, tout décrivant quel(s) produits/services/actions allez-vous proposer à travers votre projet, en expliquant le problème social rencontré et l'opportunité à saisir</span>
                <span style="text-align: right; width: 48%; font-family: 'Cairo', sans-serif;">وصف المشروع: صف المشروع بأكمله، مع وصف الخدمات والمنتجات التي يقترحها مشروعك ويمكن الاستفادة منها، مع توضيح المشاكل التي يمكن حلها بفضله</span>
            </div>
        </div>

        <!-- Lined text block for description -->
        <div class="dotted-textbox-wrapper">
            @if(!empty($candidature->description))
                <div class="dotted-lines-box" style="min-height: 280px;">
                    {!! nl2br(e($candidature->description)) !!}
                </div>
            @else
                <div class="dotted-lines-placeholder">
                    @for ($i = 0; $i < 10; $i++)
                        <div class="dotted-placeholder-line"></div>
                    @endfor
                </div>
            @endif
        </div>

        <!-- Footer -->
        <div class="page-footer">
            <span>Dossier Officiel — <strong>STATION A</strong></span>
            <span>Page 3 sur 4</span>
        </div>
    </div>

    <!-- ==================== PAGE 4 (ADDITIONAL PROJECT DESCRIPTION) ==================== -->
    <div class="page-container">
        <!-- Header -->
        <div class="page-header">
            <div class="brand-logo-left">
                STATION <span>A</span>
            </div>
            <div class="indh-logo-right">
                <div class="ar-txt">المبادرة الوطنية للتنمية البشرية</div>
                <div class="fr-txt">Initiative Nationale pour le Développement Humain</div>
                <div class="red-bar"></div>
            </div>
        </div>

        <!-- Section 6: Bénéficiaires -->
        <div style="font-size: 11.5px; font-weight: 700; color: var(--brand-green); margin-bottom: 5px;">
            <div class="d-flex justify-content-between">
                <span>Quel sont les bénéficiaires directs et indirects de votre projet, en précisant leur nombre</span>
                <span style="font-family: 'Cairo', sans-serif;">من هم المستفيدون المباشرون وغير المباشرون من المشروع مع تحديد عددهم</span>
            </div>
        </div>
        <div class="dotted-textbox-wrapper" style="margin-bottom: 20px;">
            @if(!empty($candidature->beneficiaires))
                <div class="dotted-lines-box" style="min-height: 84px;">
                    {!! nl2br(e($candidature->beneficiaires)) !!}
                </div>
            @else
                <div class="dotted-lines-placeholder">
                    @for ($i = 0; $i < 3; $i++)
                        <div class="dotted-placeholder-line"></div>
                    @endfor
                </div>
            @endif
        </div>

        <!-- Section 7: Réalisations -->
        <div style="font-size: 11.5px; font-weight: 700; color: var(--brand-green); margin-bottom: 5px;">
            <div class="d-flex justify-content-between">
                <span>Quels sont les réalisations du projet jusqu'à présent ? (Produits, chiffre d'affaire, partenaires...)</span>
                <span style="font-family: 'Cairo', sans-serif;">ما هي انجازات المشروع إلى حد الان ؟ (المنتجات، رقم المعاملات، الشركاء...)</span>
            </div>
        </div>
        <div class="dotted-textbox-wrapper" style="margin-bottom: 20px;">
            @if(!empty($candidature->realisations))
                <div class="dotted-lines-box" style="min-height: 84px;">
                    {!! nl2br(e($candidature->realisations)) !!}
                </div>
            @else
                <div class="dotted-lines-placeholder">
                    @for ($i = 0; $i < 3; $i++)
                        <div class="dotted-placeholder-line"></div>
                    @endfor
                </div>
            @endif
        </div>

        <!-- Section 8: Budget -->
        <div style="font-size: 11.5px; font-weight: 700; color: var(--brand-green); margin-bottom: 5px;">
            <div class="d-flex justify-content-between">
                <span>Estimation du montant pour la réalisation de votre projet</span>
                <span style="font-family: 'Cairo', sans-serif;">المبلغ المقدر لانجاز المشروع</span>
            </div>
        </div>
        <div class="dotted-textbox-wrapper" style="margin-bottom: 20px;">
            @if(!empty($candidature->budget_estimation))
                <div class="dotted-lines-box" style="min-height: 56px;">
                    {!! nl2br(e($candidature->budget_estimation)) !!}
                </div>
            @else
                <div class="dotted-lines-placeholder">
                    @for ($i = 0; $i < 2; $i++)
                        <div class="dotted-placeholder-line"></div>
                    @endfor
                </div>
            @endif
        </div>

        <!-- Section 9: Innovation -->
        <div style="font-size: 11.5px; font-weight: 700; color: var(--brand-green); margin-bottom: 5px;">
            <div class="d-flex justify-content-between">
                <span>Selon vous, quel est le côté d'innovation de votre projet ?</span>
                <span style="font-family: 'Cairo', sans-serif;">ما هو جانب الابتكار لمشروعك</span>
            </div>
        </div>
        <div class="dotted-textbox-wrapper" style="margin-bottom: 20px;">
            @if(!empty($candidature->innovation_side))
                <div class="dotted-lines-box" style="min-height: 56px;">
                    {!! nl2br(e($candidature->innovation_side)) !!}
                </div>
            @else
                <div class="dotted-lines-placeholder">
                    @for ($i = 0; $i < 2; $i++)
                        <div class="dotted-placeholder-line"></div>
                    @endfor
                </div>
            @endif
        </div>

        <!-- Section 10: Attentes -->
        <div style="font-size: 11.5px; font-weight: 700; color: var(--brand-green); margin-bottom: 5px;">
            <div class="d-flex justify-content-between">
                <span>Quelles sont vos attentes et vos motivations pour ce programme ?</span>
                <span style="font-family: 'Cairo', sans-serif;">ماهي انتظاراتكم و الحوافز التي أدت إلى مشاركتكم في هذا البرنامج ؟</span>
            </div>
        </div>
        <div class="dotted-textbox-wrapper" style="margin-bottom: 20px;">
            @if(!empty($candidature->expectations))
                <div class="dotted-lines-box" style="min-height: 112px;">
                    {!! nl2br(e($candidature->expectations)) !!}
                </div>
            @else
                <div class="dotted-lines-placeholder">
                    @for ($i = 0; $i < 4; $i++)
                        <div class="dotted-placeholder-line"></div>
                    @endfor
                </div>
            @endif
        </div>

        <!-- Footer -->
        <div class="page-footer">
            <span>Dossier Officiel — ID Projet: #{{ $candidature->id ?? '0' }} — <strong>STATION A</strong></span>
            <span>Page 4 sur 4</span>
        </div>
    </div>

</div>

<!-- PDF generation library and script -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function generatePDF() {
    const element = document.getElementById('pdf-content');

    // Force strict class styling mode to strip margins and enforce strict A4 boundaries during capture
    element.classList.add('pdf-mode');

    // Hide controls before capture
    document.querySelectorAll('.no-print').forEach(el => el.style.display = 'none');

    const opt = {
        margin: 0,          
        filename: 'Fiche-Projet-INDH-{{ $candidature->id ?? 1 }}.pdf',
        image: {
            type: 'jpeg',
            quality: 1.0 
        },
        html2canvas: {
            scale: 2.0,                      
            useCORS: true,
            letterRendering: true,
            scrollY: 0,
            logging: false
        },
        jsPDF: {
            unit: 'mm',
            format: 'a4',
            orientation: 'portrait'
        },
        pagebreak: {
            mode: ['css', 'legacy']
        }
    };

    html2pdf()
        .set(opt)
        .from(element)
        .save()
        .then(() => {
            // Restore native UI state and screen margins after download
            element.classList.remove('pdf-mode');
            document.querySelectorAll('.no-print').forEach(el => el.style.display = '');
        });
}
</script>

</body>
</html>