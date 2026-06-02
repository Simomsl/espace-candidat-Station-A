<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Invalid QR Code') }}</title>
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
            background: #fef2f2;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 24px;
            font-size: 2.5rem;
        }
        h1 { font-size: 1.5rem; font-weight: 800; color: #dc2626; margin-bottom: 8px; }
        .subtitle { color: #6b7280; font-size: 0.9rem; margin-bottom: 28px; line-height: 1.6; }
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
        <div class="icon-wrap">❌</div>
        <h1>{{ __('Invalid QR Code') }}</h1>
        <p class="subtitle">{{ $message ?? __('This QR code is not recognized. Please contact the administration.') }}</p>
    </div>
</body>
</html>
