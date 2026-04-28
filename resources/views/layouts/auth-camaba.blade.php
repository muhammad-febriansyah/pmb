<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    @php
        $siteName  = $pmb->web_name ?? config('app.name');
        $pageTitle = $__env->yieldContent('title') ?: 'Portal Camaba';
        $seoTitle  = $pageTitle . ' — ' . $siteName;
        $seoDesc   = $pmb->web_meta ?? '';
        $seoKeys   = $pmb->web_keyword ?? '';
        $seoLogo   = !empty($pmb->logo)    ? asset('storage/settings/' . $pmb->logo)    : asset('vendors/images/favicon-32x32.png');
        $seoFav    = !empty($pmb->favicon) ? asset('storage/settings/' . $pmb->favicon) : asset('vendors/images/favicon-32x32.png');
        $seoUrl    = url()->current();
    @endphp
    <title>{{ $seoTitle }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @if ($seoDesc)<meta name="description" content="{{ $seoDesc }}">@endif
    @if ($seoKeys)<meta name="keywords" content="{{ $seoKeys }}">@endif

    {{-- Open Graph --}}
    <meta property="og:type"        content="website">
    <meta property="og:url"         content="{{ $seoUrl }}">
    <meta property="og:title"       content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDesc }}">
    <meta property="og:image"       content="{{ $seoLogo }}">
    <meta property="og:site_name"   content="{{ $siteName }}">

    {{-- Twitter Card --}}
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDesc }}">
    <meta name="twitter:image"       content="{{ $seoLogo }}">

    <link rel="icon" type="image/png" href="{{ $seoFav }}">
    <link rel="apple-touch-icon"      href="{{ $seoLogo }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        :root {
            --primary: #0d7c3f;
            --primary-dark: #064e2a;
            --primary-darker: #052e1a;
            --primary-light: #16a34a;
            --primary-soft: #dcfce7;
            --primary-softer: #f0fdf4;
            --accent: #fbbf24;
            --bg: #ffffff;
            --bg-soft: #fafaf7;
            --text: #0f172a;
            --text-2: #475569;
            --text-3: #64748b;
            --border: #e2e8f0;
            --border-strong: #cbd5e1;
            --danger: #dc2626;
            --danger-soft: #fef2f2;
            --warning-bg: #fef3c7;
            --warning-text: #92400e;
            --shadow: 0 4px 14px rgba(13,124,63,0.08);
            --shadow-lg: 0 12px 32px rgba(13,124,63,0.12);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-soft);
            color: var(--text);
            font-size: 14.5px;
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            min-height: 100vh;
        }
        a { color: inherit; text-decoration: none; }
        button { font-family: inherit; cursor: pointer; border: none; background: none; }

        /* ===== Icon ===== */
        .icon {
            width: 1em; height: 1em;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
            display: inline-block;
            vertical-align: middle;
            flex-shrink: 0;
        }

        /* ===== Auth shell ===== */
        .auth-shell {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 100vh;
        }
        @media (max-width: 960px) { .auth-shell { grid-template-columns: 1fr; } }

        /* ===== Left brand panel ===== */
        .auth-brand {
            position: relative;
            background: linear-gradient(160deg, var(--primary-darker) 0%, var(--primary-dark) 50%, var(--primary) 100%);
            color: #fff;
            padding: 56px 56px 48px;
            display: flex; flex-direction: column; justify-content: space-between;
            overflow: hidden;
        }
        .auth-brand::before {
            content: ''; position: absolute;
            top: -120px; right: -120px;
            width: 420px; height: 420px;
            background: radial-gradient(circle, rgba(251,191,36,0.18) 0%, transparent 70%);
            border-radius: 50%;
        }
        .auth-brand::after {
            content: ''; position: absolute;
            bottom: -150px; left: -100px;
            width: 380px; height: 380px;
            background: radial-gradient(circle, rgba(255,255,255,0.06) 0%, transparent 70%);
            border-radius: 50%;
        }
        .ab-top, .ab-mid, .ab-bot { position: relative; z-index: 1; }

        .ab-brand {
            display: flex; align-items: center; gap: 12px;
            margin-bottom: 12px;
        }
        .ab-logo {
            max-height: 44px; max-width: 180px;
            object-fit: contain;
        }
        .ab-logo-fallback {
            color: #fff; font-weight: 700; font-size: 18px;
            letter-spacing: -0.01em;
        }

        .ab-tagline {
            font-size: clamp(28px, 3.4vw, 42px);
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -0.02em;
            margin-bottom: 18px;
        }
        .ab-tagline em { font-style: normal; color: var(--accent); }
        .ab-lead {
            font-size: 15.5px;
            opacity: 0.85;
            line-height: 1.6;
            max-width: 460px;
        }

        .ab-features {
            display: flex; flex-direction: column; gap: 12px;
            margin-top: 28px;
        }
        .ab-feat {
            display: flex; align-items: flex-start; gap: 12px;
            font-size: 14px;
            opacity: 0.92;
        }
        .ab-feat .ic {
            flex-shrink: 0;
            width: 32px; height: 32px;
            background: rgba(251,191,36,0.18);
            color: var(--accent);
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
        }
        .ab-feat strong { display: block; font-weight: 600; color: #fff; }
        .ab-feat small { display: block; opacity: 0.75; font-size: 12.5px; margin-top: 1px; }

        .ab-meta {
            display: flex; gap: 28px; flex-wrap: wrap;
            padding-top: 24px;
            border-top: 1px solid rgba(255,255,255,0.18);
        }
        .ab-meta div small {
            display: block; font-size: 11px; opacity: 0.7;
            letter-spacing: 0.06em; text-transform: uppercase;
            margin-bottom: 2px;
        }
        .ab-meta div strong { font-weight: 600; font-size: 14.5px; color: var(--accent); }

        @media (max-width: 960px) {
            .auth-brand { padding: 36px 28px 32px; }
            .ab-features, .ab-meta { display: none; }
        }
        @media (max-width: 540px) {
            .auth-brand { padding: 28px 22px 24px; }
            .ab-tagline { font-size: 24px; }
            .ab-lead { font-size: 14px; }
        }

        /* ===== Right form panel ===== */
        .auth-form-area {
            display: flex; align-items: center; justify-content: center;
            padding: 56px;
            background: var(--bg);
        }
        .auth-form-card { width: 100%; max-width: 460px; }
        .auth-form-card.wide { max-width: 580px; }

        .af-back {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 13px; font-weight: 500;
            color: var(--text-3);
            margin-bottom: 28px;
            transition: color 0.2s;
        }
        .af-back .icon { font-size: 16px; transition: transform 0.2s; }
        .af-back:hover { color: var(--primary); }
        .af-back:hover .icon { transform: translateX(-3px); }

        .af-head { margin-bottom: 32px; }
        .af-eyebrow {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 11.5px; font-weight: 600;
            color: var(--primary);
            background: var(--primary-soft);
            padding: 5px 12px;
            border-radius: 999px;
            letter-spacing: 0.04em;
            margin-bottom: 14px;
        }
        .af-title {
            font-size: 26px; font-weight: 700;
            color: var(--text);
            letter-spacing: -0.015em;
            line-height: 1.2;
            margin-bottom: 6px;
        }
        .af-sub { font-size: 14px; color: var(--text-2); }

        @media (max-width: 960px) { .auth-form-area { padding: 36px 28px; } }
        @media (max-width: 540px) {
            .auth-form-area { padding: 28px 22px 40px; }
            .af-title { font-size: 22px; }
        }

        /* ===== Alert ===== */
        .alert-box {
            background: var(--danger-soft);
            border: 1px solid #fecaca;
            color: var(--danger);
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 13.5px;
            margin-bottom: 20px;
            display: flex; gap: 10px; align-items: flex-start;
        }
        .alert-box .ic { flex-shrink: 0; width: 20px; height: 20px; font-size: 14px; }
        .alert-box ul { margin: 0; padding-left: 18px; }
        .alert-box li { line-height: 1.5; }

        .alert-flash {
            padding: 12px 14px; border-radius: 10px; font-size: 13.5px;
            margin-bottom: 16px;
            display: flex; gap: 10px; align-items: center;
        }
        .alert-flash .icon { font-size: 18px; flex-shrink: 0; }
        .alert-flash.success { background: var(--primary-softer); color: var(--primary-dark); border: 1px solid var(--primary-soft); }
        .alert-flash.warning { background: var(--warning-bg); color: var(--warning-text); border: 1px solid #fde68a; }
        .alert-flash.danger { background: var(--danger-soft); color: var(--danger); border: 1px solid #fecaca; }

        /* ===== Form ===== */
        .form-row { display: grid; gap: 14px; }
        .form-row.cols-2 { grid-template-columns: 1fr 1fr; }
        @media (max-width: 540px) { .form-row.cols-2 { grid-template-columns: 1fr; } }

        .field { margin-bottom: 16px; display: block; }
        .field label {
            display: flex; align-items: center; justify-content: space-between;
            gap: 8px;
            font-size: 13px; font-weight: 600;
            color: var(--text);
            margin-bottom: 6px;
        }
        .field label .req { color: var(--danger); margin-left: 2px; font-weight: 700; }
        .field label .hint { font-weight: 400; font-size: 12px; color: var(--text-3); }
        .field label .hint a { color: var(--primary); font-weight: 500; }
        .field label .hint a:hover { text-decoration: underline; }

        .input-wrap { position: relative; }
        .input-wrap .ic-l {
            position: absolute;
            top: 50%; left: 14px;
            transform: translateY(-50%);
            color: var(--text-3);
            font-size: 18px;
            pointer-events: none;
            display: flex; align-items: center;
        }
        .field input,
        .field select {
            width: 100%;
            padding: 12px 14px;
            font-family: inherit;
            font-size: 14px; font-weight: 400;
            color: var(--text);
            background: var(--bg);
            border: 1.5px solid var(--border);
            border-radius: 10px;
            transition: border-color 0.2s, box-shadow 0.2s;
            line-height: 1.4;
        }
        .input-wrap.has-icon input { padding-left: 42px; }
        .input-wrap.has-toggle input { padding-right: 44px; }
        .field input::placeholder { color: var(--text-3); opacity: 0.7; }
        .field input:focus,
        .field select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(13,124,63,0.12);
        }
        .field input:hover:not(:focus),
        .field select:hover:not(:focus) { border-color: var(--border-strong); }
        .field input.error,
        .field select.error { border-color: var(--danger); box-shadow: 0 0 0 3px rgba(220,38,38,0.10); }
        .field .err-msg {
            display: none;
            margin-top: 6px;
            font-size: 12.5px;
            color: var(--danger);
            line-height: 1.4;
            font-weight: 500;
        }
        .field.has-err .err-msg { display: block; }

        .field select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 16px;
            padding-right: 40px;
            cursor: pointer;
        }
        .field .help { display: block; margin-top: 5px; font-size: 12px; color: var(--text-3); line-height: 1.4; }

        .pw-toggle {
            position: absolute;
            top: 50%; right: 10px;
            transform: translateY(-50%);
            width: 32px; height: 32px;
            color: var(--text-3);
            font-size: 18px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.2s;
        }
        .pw-toggle:hover { color: var(--primary); background: var(--primary-softer); }
        .pw-toggle .icon-eye-off { display: none; }
        .pw-toggle.shown .icon-eye { display: none; }
        .pw-toggle.shown .icon-eye-off { display: inline-block; }

        /* ===== Checkbox ===== */
        .check-row {
            display: flex; align-items: center; justify-content: space-between;
            gap: 12px;
            margin-bottom: 22px;
            font-size: 13.5px;
        }
        .check {
            display: inline-flex; align-items: center; gap: 8px;
            cursor: pointer; user-select: none;
            color: var(--text-2);
        }
        .check input { display: none; }
        .check .box {
            width: 18px; height: 18px;
            border: 1.5px solid var(--border-strong);
            border-radius: 5px;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.2s;
            flex-shrink: 0;
        }
        .check input:checked + .box { background: var(--primary); border-color: var(--primary); }
        .check input:checked + .box::after {
            content: ''; width: 10px; height: 6px;
            border-left: 2px solid #fff;
            border-bottom: 2px solid #fff;
            transform: rotate(-45deg) translate(1px, -1px);
        }
        .check:hover .box { border-color: var(--primary); }
        .forgot { font-size: 13px; font-weight: 500; color: var(--primary); }
        .forgot:hover { text-decoration: underline; }

        /* ===== Button ===== */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 13px 22px;
            font-size: 14.5px; font-weight: 600;
            border-radius: 10px;
            transition: all 0.25s cubic-bezier(0.2,0.8,0.2,1);
        }
        .btn .icon { font-size: 18px; transition: transform 0.25s; }
        .btn:hover .icon-arrow-r { transform: translateX(3px); }
        .btn-block { width: 100%; }
        .btn-primary {
            background: var(--primary);
            color: #fff;
            box-shadow: 0 4px 14px rgba(13,124,63,0.22);
        }
        .btn-primary:hover { background: var(--primary-dark); transform: translateY(-2px); box-shadow: 0 8px 20px rgba(13,124,63,0.32); }
        .btn-primary:active { transform: translateY(0); }
        .btn-primary:disabled { opacity: 0.7; cursor: not-allowed; transform: none !important; box-shadow: 0 4px 14px rgba(13,124,63,0.22) !important; }
        .btn-ghost { background: var(--bg); color: var(--text); border: 1.5px solid var(--border-strong); }
        .btn-ghost:hover { border-color: var(--primary); color: var(--primary); }

        .spinner {
            width: 16px; height: 16px;
            border: 2px solid rgba(255,255,255,0.4);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
            display: none;
        }
        .btn.loading .spinner { display: inline-block; }
        .btn.loading .icon { display: none; }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* ===== Footer ===== */
        .auth-foot {
            margin-top: 26px;
            padding-top: 22px;
            border-top: 1px solid var(--border);
            text-align: center;
            font-size: 13.5px;
            color: var(--text-2);
        }
        .auth-foot a { color: var(--primary); font-weight: 600; }
        .auth-foot a:hover { text-decoration: underline; }

        /* ===== Step indicator ===== */
        .step-indicator {
            display: flex; gap: 4px;
            margin-bottom: 16px;
        }
        .step-indicator .s {
            flex: 1; height: 4px;
            background: var(--border);
            border-radius: 2px;
            transition: background 0.3s;
        }
        .step-indicator .s.active { background: var(--primary); }
    </style>

    @stack('styles')
</head>
<body>

@if (! isset($pmb) || ! $pmb)
    @php($pmb = (object) \App\Models\Setting::cached())
@endif

{{-- ==== Inline icon sprite ==== --}}
<svg width="0" height="0" style="position:absolute;" aria-hidden="true">
    <defs>
        <symbol id="i-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></symbol>
        <symbol id="i-lock" viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></symbol>
        <symbol id="i-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-7 8-7s8 3 8 7"/></symbol>
        <symbol id="i-phone" viewBox="0 0 24 24"><rect x="6" y="2" width="12" height="20" rx="2.5"/><path d="M11 18h2"/></symbol>
        <symbol id="i-arrow-l" viewBox="0 0 24 24"><line x1="20" y1="12" x2="4" y2="12"/><polyline points="10 6 4 12 10 18"/></symbol>
        <symbol id="i-arrow-r" viewBox="0 0 24 24"><line x1="4" y1="12" x2="20" y2="12"/><polyline points="14 6 20 12 14 18"/></symbol>
        <symbol id="i-check" viewBox="0 0 24 24"><polyline points="4 12 10 18 20 6"/></symbol>
        <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 3l8 3v6c0 5-4 8-8 9-4-1-8-4-8-9V6l8-3z"/><polyline points="9 12 11 14 15 10"/></symbol>
        <symbol id="i-zap" viewBox="0 0 24 24"><polygon points="13 2 4 14 11 14 11 22 20 10 13 10 13 2"/></symbol>
        <symbol id="i-star" viewBox="0 0 24 24"><polygon points="12 2 15 9 22 10 17 15 18 22 12 18 6 22 7 15 2 10 9 9 12 2"/></symbol>
        <symbol id="i-eye" viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></symbol>
        <symbol id="i-eye-off" viewBox="0 0 24 24"><path d="M3 3l18 18"/><path d="M10.6 6.1A9.7 9.7 0 0 1 12 6c6.5 0 10 6 10 6a17 17 0 0 1-3.5 4.4M6.1 6.1C3.4 7.7 2 10 2 10s3.5 7 10 7a9.6 9.6 0 0 0 3-.5"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></symbol>
        <symbol id="i-alert" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="13"/><circle cx="12" cy="16.5" r="0.6" fill="currentColor"/></symbol>
        <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 16 14"/></symbol>
        <symbol id="i-home" viewBox="0 0 24 24"><path d="M3 11l9-8 9 8v10a1 1 0 0 1-1 1h-5v-7H10v7H5a1 1 0 0 1-1-1z"/></symbol>
        <symbol id="i-info" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="11" x2="12" y2="16"/><circle cx="12" cy="8" r="0.6" fill="currentColor"/></symbol>
        <symbol id="i-message" viewBox="0 0 24 24"><path d="M21 12a8 8 0 0 1-12 7l-5 1 1-4a8 8 0 1 1 16-4z"/></symbol>
    </defs>
</svg>

<div class="auth-shell">

    {{-- ==== LEFT BRAND PANEL ==== --}}
    <aside class="auth-brand">
        <div class="ab-top">
            <a href="{{ url('/') }}" class="ab-brand">
                @if (!empty($pmb->logo))
                    <img src="{{ asset('storage/settings/' . $pmb->logo) }}" alt="{{ $pmb->web_name ?? 'PMB' }}" class="ab-logo">
                @else
                    <span class="ab-logo-fallback">{{ $pmb->web_name ?? 'PMB' }}</span>
                @endif
            </a>
        </div>

        <div class="ab-mid">
            <h1 class="ab-tagline">@yield('brand-title', 'Wujudkan masa depan, mulai dari kampus terbaik.')</h1>
            <p class="ab-lead">@yield('brand-lead', 'Bergabunglah dengan ribuan mahasiswa STIE AMKOP. Tujuh tahap pendaftaran terstruktur, proses transparan, dan dukungan penuh dari panitia.')</p>

            <div class="ab-features">
                <div class="ab-feat">
                    <div class="ic"><svg class="icon"><use href="#i-check"/></svg></div>
                    <div>
                        <strong>Verifikasi instan</strong>
                        <small>Konfirmasi pembayaran otomatis terdeteksi</small>
                    </div>
                </div>
                <div class="ab-feat">
                    <div class="ic"><svg class="icon"><use href="#i-shield"/></svg></div>
                    <div>
                        <strong>Akreditasi resmi</strong>
                        <small>Terdaftar BAN-PT &amp; LLDIKTI Wilayah IX</small>
                    </div>
                </div>
                <div class="ab-feat">
                    <div class="ic"><svg class="icon"><use href="#i-zap"/></svg></div>
                    <div>
                        <strong>Proses cepat</strong>
                        <small>Tujuh tahap, didampingi panitia hingga selesai</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="ab-bot ab-meta">
            <div>
                <small>Tahun Akademik</small>
                <strong>{{ (int) ($pmb->tahun_ajaran_aktif ?? date('Y')) }}/{{ (int) ($pmb->tahun_ajaran_aktif ?? date('Y')) + 1 }}</strong>
            </div>
            <div>
                <small>Gelombang</small>
                <strong>Ke—{{ $pmb->gelombang_aktif ?? 1 }}</strong>
            </div>
            <div>
                <small>Bantuan</small>
                <strong>{{ $pmb->panitia_wa ?? '0811-4444-1965' }}</strong>
            </div>
        </div>
    </aside>

    {{-- ==== RIGHT FORM ==== --}}
    <main class="auth-form-area">
        <div class="auth-form-card @yield('card-class')">
            <a href="{{ url('/') }}" class="af-back">
                <svg class="icon"><use href="#i-arrow-l"/></svg>
                Kembali ke beranda
            </a>

            @if (session('flash_success'))
                <div class="alert-flash success">
                    <svg class="icon"><use href="#i-check"/></svg>
                    <div>{{ session('flash_success') }}</div>
                </div>
            @endif
            @if (session('flash_warning'))
                <div class="alert-flash warning">
                    <svg class="icon"><use href="#i-alert"/></svg>
                    <div>{{ session('flash_warning') }}</div>
                </div>
            @endif
            @if (session('flash_error'))
                <div class="alert-flash danger">
                    <svg class="icon"><use href="#i-alert"/></svg>
                    <div>{{ session('flash_error') }}</div>
                </div>
            @endif

            @yield('form')
        </div>
    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<script>
    // ===== Password show/hide toggle =====
    document.querySelectorAll('.pw-toggle').forEach(btn => {
        btn.addEventListener('click', () => {
            const target = document.querySelector(btn.dataset.target);
            if (!target) return;
            const isPw = target.type === 'password';
            target.type = isPw ? 'text' : 'password';
            btn.classList.toggle('shown', isPw);
            btn.setAttribute('aria-label', isPw ? 'Sembunyikan password' : 'Tampilkan password');
        });
    });

    // ===== AJAX form helper =====
    window.ajaxAuthForm = function (formEl, opts = {}) {
        const submitBtn = formEl.querySelector('[type="submit"]');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        const clearErrors = () => {
            formEl.querySelectorAll('.field.has-err').forEach(f => f.classList.remove('has-err'));
            formEl.querySelectorAll('input.error, select.error').forEach(i => i.classList.remove('error'));
            formEl.querySelectorAll('.err-msg').forEach(e => e.textContent = '');
        };

        const showErrors = (errors) => {
            clearErrors();
            Object.entries(errors).forEach(([key, msgs]) => {
                const inp = formEl.querySelector(`[name="${key}"]`);
                if (!inp) return;
                inp.classList.add('error');
                const wrap = inp.closest('.field');
                if (wrap) {
                    wrap.classList.add('has-err');
                    let errEl = wrap.querySelector('.err-msg');
                    if (!errEl) {
                        errEl = document.createElement('small');
                        errEl.className = 'err-msg';
                        wrap.appendChild(errEl);
                    }
                    errEl.textContent = Array.isArray(msgs) ? msgs[0] : msgs;
                }
            });
            const firstErr = formEl.querySelector('input.error, select.error');
            if (firstErr) firstErr.focus();
        };

        formEl.addEventListener('submit', async (ev) => {
            ev.preventDefault();
            clearErrors();
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;

            try {
                const fd = new FormData(formEl);
                const res = await fetch(formEl.action, {
                    method: 'POST',
                    body: fd,
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    credentials: 'same-origin',
                });

                if (res.ok) {
                    const data = await res.json();
                    if (opts.onSuccess) {
                        opts.onSuccess(data);
                    } else {
                        if (data.redirect) window.location.href = data.redirect;
                    }
                    return;
                }

                if (res.status === 422) {
                    const data = await res.json();
                    showErrors(data.errors || {});
                    if (opts.onValidationError) opts.onValidationError(data);
                    Swal.fire({
                        icon: 'error',
                        title: 'Periksa kembali isian Anda',
                        text: data.message || 'Beberapa data belum valid.',
                        confirmButtonColor: '#0d7c3f',
                    });
                    return;
                }

                if (res.status === 419) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Sesi kedaluwarsa',
                        text: 'Halaman akan dimuat ulang.',
                        confirmButtonColor: '#0d7c3f',
                    }).then(() => window.location.reload());
                    return;
                }

                let msg = 'Terjadi kesalahan. Coba lagi sebentar.';
                try {
                    const data = await res.json();
                    if (data.message) msg = data.message;
                } catch (_) {}
                Swal.fire({ icon: 'error', title: 'Gagal', text: msg, confirmButtonColor: '#0d7c3f' });
            } catch (err) {
                Swal.fire({
                    icon: 'error',
                    title: 'Koneksi gagal',
                    text: 'Periksa koneksi internet Anda.',
                    confirmButtonColor: '#0d7c3f',
                });
            } finally {
                submitBtn.classList.remove('loading');
                submitBtn.disabled = false;
            }
        });
    };
</script>
@stack('scripts')
</body>
</html>
