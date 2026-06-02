<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('QR Codes') }} — {{ $training->title }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: #f5f5f0;
            padding: 24px;
        }
        .header {
            text-align: center;
            margin-bottom: 32px;
            padding-bottom: 16px;
            border-bottom: 2px solid #e5e7eb;
        }
        .header h1 { font-size: 1.4rem; font-weight: 800; color: #111827; }
        .header p { color: #6b7280; font-size: 0.9rem; margin-top: 4px; }
        .header .actions { margin-top: 12px; }
        .header .actions button {
            padding: 8px 24px;
            border: none;
            border-radius: 999px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
        }
        .header .actions button:hover { opacity: 0.9; }
        .header .actions .btn-outline {
            background: #fff;
            color: #6366f1;
            border: 2px solid #6366f1;
            margin-left: 8px;
        }
        .qr-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
        }
        .qr-card {
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            text-align: center;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            page-break-inside: avoid;
        }
        .qr-card canvas, .qr-card img {
            border-radius: 8px;
            margin: 12px auto;
        }
        .qr-session-label {
            font-size: 1rem;
            font-weight: 700;
            color: #6366f1;
            display: block;
        }
        .qr-date {
            font-size: 0.82rem;
            color: #6b7280;
            margin-top: 4px;
        }
        .qr-url {
            font-size: 0.65rem;
            color: #9ca3af;
            margin-top: 8px;
            word-break: break-all;
        }
        .focus-session {
            border: 3px solid #6366f1;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.2);
        }
        @media print {
            body { background: #fff; padding: 16px; }
            .no-print { display: none !important; }
            .qr-grid { grid-template-columns: repeat(2, 1fr); }
            .qr-card { break-inside: avoid; }
        }
    </style>
</head>
<body>
    <div class="header no-print">
        <h1>{{ __('QR Codes') }} — {{ $training->title }}</h1>
        <p>{{ $sessions->count() }} {{ __('sessions') }}</p>
        <div class="actions">
            <button onclick="window.print()"><i class="fa-solid fa-print"></i> {{ __('Print') }}</button>
            <button class="btn-outline" onclick="window.close()">{{ __('Close') }}</button>
        </div>
    </div>

    <div class="qr-grid">
        @foreach($sessions as $session)
            @php
                $scanUrl = route('attendance.scan', $session->qr_token);
                $isFocus = request('session') == $session->id;
            @endphp
            <div class="qr-card {{ $isFocus ? 'focus-session' : '' }}">
                <span class="qr-session-label">{{ __('Session') }} {{ $session->session_number }}</span>
                @if($session->session_date)
                    <div class="qr-date">{{ \Carbon\Carbon::parse($session->session_date)->format('d/m/Y') }}</div>
                @endif

                {{-- QR image from library --}}
                <div id="qr-{{ $session->id }}" style="display:flex;justify-content:center;margin:12px 0"></div>

                <div class="qr-url">{{ $scanUrl }}</div>
            </div>
        @endforeach
    </div>

    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
    <script>
        @foreach($sessions as $session)
            @php $scanUrl = route('attendance.scan', $session->qr_token); @endphp
            (function() {
                var el = document.getElementById('qr-{{ $session->id }}');
                if (el) {
                    QRCode.toCanvas(el, '{{ $scanUrl }}', {
                        width: 200,
                        margin: 1,
                        color: { dark: '#1e1b4b', light: '#ffffff' }
                    }, function(err) {
                        if (err) console.error(err);
                    });
                }
            })();
        @endforeach
    </script>
</body>
</html>
