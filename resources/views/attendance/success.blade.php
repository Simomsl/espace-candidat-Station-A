<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Attendance validated') }} — {{ $session->training->title }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .card {
            background: #fff;
            border-radius: 24px;
            padding: 40px 36px;
            max-width: 440px;
            width: 100%;
            box-shadow: 0 25px 60px rgba(0,0,0,0.25);
            animation: slideUp 0.4s ease;
            text-align: center;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .icon-wrap {
            width: 80px; height: 80px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 24px;
            font-size: 2.5rem;
        }
        .icon-wrap.success { background: #f0fdf4; }
        .icon-wrap.warning { background: #fefce8; }
        h1 { font-size: 1.5rem; font-weight: 800; color: #111827; margin-bottom: 8px; }
        .subtitle { color: #6b7280; font-size: 0.9rem; margin-bottom: 28px; line-height: 1.6; }
        .session-info {
            background: linear-gradient(135deg, rgba(99,102,241,0.08), rgba(139,92,246,0.08));
            border: 1px solid rgba(99,102,241,0.2);
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 24px;
            text-align: left;
        }
        .session-info .badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(99,102,241,0.15); color: #6366f1;
            padding: 4px 12px; border-radius: 999px;
            font-size: 0.8rem; font-weight: 600; margin-bottom: 8px;
        }
        .session-info .title { font-size: 1rem; font-weight: 700; color: #1f2937; }
        .session-info .date { font-size: 0.82rem; color: #6b7280; margin-top: 4px; }
        .candidate-info {
            background: #f9fafb;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 24px;
            text-align: left;
        }
        .candidate-info .label { font-size: 0.78rem; color: #9ca3af; text-transform: uppercase; font-weight: 600; letter-spacing: 0.05em; }
        .candidate-info .value { font-size: 1rem; font-weight: 600; color: #111827; }
        .btn-done {
            display: inline-block;
            padding: 14px 32px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }
        .btn-done:hover { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(99,102,241,0.4); }
        .footer-note {
            text-align: center; margin-top: 20px;
            font-size: 0.78rem; color: #9ca3af;
        }
        .logo { text-align: center; margin-bottom: 24px; }
        .logo span {
            font-size: 1.1rem; font-weight: 800;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo"><span>{{ __('STATION A') }}</span></div>

        @if(isset($already) && $already)
            <div class="icon-wrap warning">
                <span>⚠️</span>
            </div>
            <h1>{{ __('Already validated') }}</h1>
            <p class="subtitle">{{ __('Your attendance for this session has already been recorded.') }}</p>
        @else
            <div class="icon-wrap success">
                <span>✅</span>
            </div>
            <h1>{{ __('Attendance confirmed!') }}</h1>
            <p class="subtitle">{{ __('Your attendance has been recorded successfully.') }}</p>
        @endif

        <div class="session-info">
            <div class="badge">🎓 {{ __('Session') }} {{ $session->session_number }}</div>
            <div class="title">{{ $training->title ?? $session->training->title }}</div>
            @if($session->session_date)
                <div class="date">
                    📅 {{ \Carbon\Carbon::parse($session->session_date)->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
                </div>
            @endif
        </div>

        <div class="candidate-info">
            <div class="label">{{ __('Candidate') }}</div>
            <div class="value">{{ $user->name ?? $candidature->full_name ?? '—' }}</div>
            @if(!empty($candidature->cin))
                <div style="font-size:0.82rem;color:#6b7280;margin-top:4px">{{ __('CIN') }}: {{ $candidature->cin }}</div>
            @endif
        </div>

        <a href="about:blank" onclick="window.close()" class="btn-done">
            <i class="fa-solid fa-check me-2"></i>{{ __('Close') }}
        </a>

        <div class="footer-note">
            {{ __('Station A — Candidate Space') }} &bull; {{ __('Attendance secured by unique QR code') }}
        </div>
    </div>
</body>
</html>
