<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attestation de Réussite - {{ $attestation->user->name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700;900&family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --gold: #c5a880;
            --gold-light: #e5d5be;
            --dark: #0f172a;
            --accent: #AAFF00;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f1f5f9;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .no-print-bar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background-color: var(--dark);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            z-index: 1000;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        }

        .btn-print {
            background: linear-gradient(135deg, #AAFF00 0%, #CCFF33 100%);
            color: black;
            border: none;
            padding: 0.6rem 1.5rem;
            font-weight: 700;
            border-radius: 9999px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-print:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        /* Certificate Container */
        .certificate-wrapper {
            margin-top: 80px;
            margin-bottom: 40px;
            background: white;
            width: 100%;
            max-width: 900px;
            height: auto;
            min-height: 620px;
            padding: 40px;
            box-sizing: border-box;
            position: relative;
            box-shadow: 0 25px 50px -12px rgb(0 0 0 / 0.15);
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            overflow: hidden;
        }

        /* Border Details */
        .certificate-border-outer {
            border: 4px solid var(--gold);
            height: 100%;
            width: 100%;
            position: relative;
            box-sizing: border-box;
            padding: 20px;
        }

        .certificate-border-inner {
            border: 1px solid var(--gold-light);
            height: 100%;
            width: 100%;
            box-sizing: border-box;
            padding: 40px 30px;
            text-align: center;
            position: relative;
        }

        /* Decorative Corners */
        .corner-element {
            position: absolute;
            width: 25px;
            height: 25px;
            border: 3px solid var(--gold);
        }
        .corner-tl { top: -4px; left: -4px; border-right: none; border-bottom: none; }
        .corner-tr { top: -4px; right: -4px; border-left: none; border-bottom: none; }
        .corner-bl { bottom: -4px; left: -4px; border-right: none; border-top: none; }
        .corner-br { bottom: -4px; right: -4px; border-left: none; border-top: none; }

        /* Content elements */
        .cert-header {
            margin-bottom: 25px;
        }

        .cert-logo {
            height: 50px;
            margin-bottom: 15px;
        }

        .cert-title {
            font-family: 'Cinzel', serif;
            font-weight: 900;
            color: var(--dark);
            font-size: 2.2rem;
            letter-spacing: 2px;
            margin: 0;
            text-transform: uppercase;
        }

        .cert-subtitle {
            font-family: 'Cinzel', serif;
            font-size: 1.1rem;
            color: var(--gold);
            font-weight: 700;
            letter-spacing: 4px;
            margin-top: 5px;
            text-transform: uppercase;
        }

        .cert-present {
            font-size: 0.95rem;
            color: #64748b;
            font-style: italic;
            margin: 20px 0;
        }

        .cert-recipient {
            font-family: 'Cinzel', serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark);
            border-bottom: 2px solid #f1f5f9;
            display: inline-block;
            padding-bottom: 5px;
            margin: 10px 0;
        }

        .cert-text {
            font-size: 1.05rem;
            line-height: 1.8;
            color: #334155;
            max-width: 650px;
            margin: 20px auto;
        }

        .cert-highlight {
            font-weight: 700;
            color: var(--dark);
        }

        .cert-footer {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 50px;
            padding: 0 40px;
        }

        .cert-signature-block {
            text-align: center;
            width: 200px;
        }

        .cert-signature-line {
            border-top: 1px solid var(--gold);
            margin-top: 10px;
            padding-top: 5px;
            font-size: 0.85rem;
            color: #64748b;
            font-weight: 600;
        }

        .signature-img {
            height: 60px;
            object-fit: contain;
            margin-bottom: -5px;
        }

        .stamp-block {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .cert-stamp {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            border: 3px double var(--gold);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold);
            font-weight: 900;
            font-size: 0.8rem;
            font-family: 'Cinzel', serif;
            transform: rotate(-15deg);
            opacity: 0.85;
            margin-bottom: 5px;
        }

        .cert-meta {
            margin-top: 30px;
            font-size: 0.75rem;
            color: #94a3b8;
            letter-spacing: 1px;
        }

        /* Print Media Styles */
        @media print {
            body {
                background: white;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .no-print-bar {
                display: none !important;
            }

            .certificate-wrapper {
                margin: 0;
                box-shadow: none;
                border: none;
                padding: 0;
            }

            .certificate-border-outer {
                border-color: #000;
            }

            .certificate-border-inner {
                border-color: #ddd;
            }
        }
    </style>
</head>
<body>

    <!-- Top Action Bar (Hidden during Print) -->
    <div class="no-print-bar">
        <div>
            <span style="font-weight: 700; font-size: 1.1rem;"><i class="fa-solid fa-medal text-warning me-2"></i>Attestation Officielle</span>
        </div>
        <div style="display: flex; gap: 1rem;">
            <a href="{{ route('candidate.formations') }}" class="btn-print" style="background: transparent; color: white; border: 1px solid white;">
                <i class="fa-solid fa-arrow-left"></i> Retour
            </a>
            <button onclick="window.print()" class="btn-print">
                <i class="fa-solid fa-download"></i> Imprimer / Enregistrer PDF
            </button>
        </div>
    </div>

    <!-- Certificate -->
    <div class="certificate-wrapper">
        <div class="certificate-border-outer">
            <div class="corner-element corner-tl"></div>
            <div class="corner-element corner-tr"></div>
            <div class="corner-element corner-bl"></div>
            <div class="corner-element corner-br"></div>
            
            <div class="certificate-border-inner">
                <div class="cert-header">
                    <!-- Logo Station A placeholder or text -->
                    <div style="font-family: 'Cinzel', serif; font-size: 1.8rem; font-weight: 900; color: var(--dark); margin-bottom: 10px;">
                        STATION <span style="color: var(--gold);">A</span>
                    </div>
                    <div class="cert-title">Attestation de Réussite</div>
                    <div class="cert-subtitle">Certificat Officiel</div>
                </div>

                <div class="cert-present">Ce certificat est fièrement décerné à</div>
                <div class="cert-recipient">{{ $attestation->user->name }}</div>

                <div class="cert-text">
                    Pour avoir participé activement et validé avec succès
                    @if($attestation->training)
                        la formation professionnelle intitulée <span class="cert-highlight">"{{ $attestation->training->title }}"</span>
                    @else
                        le programme complet d'incubation et d'accélération <span class="cert-highlight">"{{ $attestation->program->title }}"</span>
                    @endif
                    dispensé au sein des espaces d'incubation de <span class="cert-highlight">Station A</span>.
                </div>

                <div class="cert-text" style="font-size: 0.9rem; margin-top: 10px;">
                    Délivré le <span class="cert-highlight">{{ $attestation->issued_at->format('d/m/Y') }}</span> à Station A, Casablanca.
                </div>

                <div class="cert-footer">
                    <div class="cert-signature-block">
                        <div class="stamp-block">
                            <!-- Circular Stamp -->
                            <div class="cert-stamp">
                                <div>STATION A<br>OFFICIEL</div>
                            </div>
                        </div>
                        <div class="cert-signature-line">Cachet de l'Établissement</div>
                    </div>

                    <div class="cert-signature-block">
                        <div style="height: 60px; display: flex; align-items: center; justify-content: center;">
                            <span style="font-family: 'Cinzel', serif; font-size: 1.4rem; font-style: italic; color: #475569;">Directeur Station A</span>
                        </div>
                        <div class="cert-signature-line">Signature de la Direction</div>
                    </div>
                </div>

                <div class="cert-meta">
                    ID Vérification : {{ $attestation->uuid }} &bull; Empreinte de Sécurité : {{ substr($attestation->hash, 0, 16) }}
                </div>
            </div>
        </div>
    </div>

</body>
</html>
