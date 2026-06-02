<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Attendance Validation') }} — {{ $session->training->title }}</title>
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
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .icon-wrap {
            width: 72px; height: 72px;
            border-radius: 20px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 24px;
            font-size: 2rem;
        }
        h1 { font-size: 1.4rem; font-weight: 800; color: #111827; text-align: center; margin-bottom: 6px; }
        .subtitle { color: #6b7280; font-size: 0.9rem; text-align: center; margin-bottom: 32px; line-height: 1.5; }

        .session-info {
            background: linear-gradient(135deg, rgba(99,102,241,0.08), rgba(139,92,246,0.08));
            border: 1px solid rgba(99,102,241,0.2);
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 28px;
        }
        .session-info .badge {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(99,102,241,0.15); color: #6366f1;
            padding: 4px 12px; border-radius: 999px;
            font-size: 0.8rem; font-weight: 600; margin-bottom: 8px;
        }
        .session-info .title { font-size: 1rem; font-weight: 700; color: #1f2937; }
        .session-info .date { font-size: 0.82rem; color: #6b7280; margin-top: 4px; }

        label { font-size: 0.9rem; font-weight: 600; color: #374151; display: block; margin-bottom: 8px; }
        input[type="text"] {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            color: #111827;
            transition: all 0.2s;
            font-family: 'Inter', sans-serif;
            text-transform: uppercase;
        }
        input[type="text"]:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.15);
        }
        .error-msg {
            color: #dc2626; font-size: 0.82rem; font-weight: 500;
            margin-top: 8px; display: flex; align-items: center; gap: 6px;
        }
        .hint { font-size: 0.8rem; color: #9ca3af; margin-top: 8px; }

        .btn-submit {
            width: 100%;
            margin-top: 24px;
            padding: 15px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            letter-spacing: 0.01em;
        }
        .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(99,102,241,0.4); }
        .btn-submit:active { transform: translateY(0); }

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
        {{-- Logo --}}
        <div class="logo">
            <span>{{ __('STATION A') }}</span>
        </div>

        {{-- Icon --}}
        <div class="icon-wrap">
            <span>📋</span>
        </div>

        <h1>{{ __('Attendance Validation') }}</h1>
        <p class="subtitle">{{ __('Enter your national ID card number to validate your attendance for this session.') }}</p>
        @if(Auth::check())
            <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:12px 14px;margin-bottom:20px;font-size:0.85rem;color:#166534;display:flex;align-items:center;gap:8px;">
                <span>👤</span>
                <span>{!! __('Logged in as :name. You can adjust the CIN if needed.', ['name' => '<strong>' . e(Auth::user()->name) . '</strong>']) !!}</span>
            </div>
        @endif

        {{-- Session Info --}}
        <div class="session-info">
            <div class="badge">
                🎓 {{ __('Session') }} {{ $session->session_number }}
            </div>
            <div class="title">{{ $session->training->title }}</div>
            @if($session->session_date)
                <div class="date">
                    📅 {{ \Carbon\Carbon::parse($session->session_date)->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
                </div>
            @endif
        </div>

        {{-- CIN Form --}}
        <form action="{{ route('attendance.confirm', $token) }}" method="POST">
            @csrf
            <div>
                <label for="cin">{{ __('CIN Number') }}</label>
                <input type="text"
                       id="cin"
                       name="cin"
                       value="{{ old('cin', $prefilledCin ?? '') }}"
                       placeholder="{{ __('Example: AB123456') }}"
                       autofocus
                       autocomplete="off"
                       required>
                @if($errors->has('cin'))
                    <div class="error-msg">
                        ⚠️ {{ $errors->first('cin') }}
                    </div>
                @endif
                <div class="hint">{{ __('Your CIN is shown on your Moroccan national ID card.') }}</div>
            </div>

            <button type="submit" class="btn-submit">
                ✅ {{ __('Validate my attendance') }}
            </button>
        </form>

        <div class="footer-note">
            {{ __('Station A — Candidate Space') }} &bull; {{ __('Attendance secured by unique QR code') }}
        </div>
    </div>
</body>
</html>
