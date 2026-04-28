<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $siteName = $pmb->web_name ?? 'STIE AMKOP';
        $seoTitle = $siteName . ' — Penerimaan Mahasiswa Baru ' . $tahunAjaran . '/' . ($tahunAjaran + 1);
        $seoDesc  = $pmb->web_meta ?? ('Pendaftaran mahasiswa baru ' . $siteName . ' tahun akademik ' . $tahunAjaran . '/' . ($tahunAjaran + 1) . '.');
        $seoKeys  = $pmb->web_keyword ?? '';
        $seoLogo  = !empty($pmb->logo)    ? asset('storage/settings/' . $pmb->logo)    : asset('vendors/images/favicon-32x32.png');
        $seoFav   = !empty($pmb->favicon) ? asset('storage/settings/' . $pmb->favicon) : asset('vendors/images/favicon-32x32.png');
    @endphp
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDesc }}">
    @if ($seoKeys)<meta name="keywords" content="{{ $seoKeys }}">@endif

    {{-- Open Graph --}}
    <meta property="og:type"        content="website">
    <meta property="og:url"         content="{{ url()->current() }}">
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
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/styles/icon-font.min.css') }}">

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
            --bg-cream: #f5f5f0;
            --text: #0f172a;
            --text-2: #475569;
            --text-3: #64748b;
            --border: #e2e8f0;
            --border-strong: #cbd5e1;
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.04);
            --shadow: 0 4px 14px rgba(13,124,63,0.08);
            --shadow-lg: 0 12px 32px rgba(13,124,63,0.12);
            --radius: 14px;
            --radius-lg: 22px;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg);
            color: var(--text);
            font-size: 15.5px;
            line-height: 1.6;
            font-weight: 400;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overflow-x: hidden;
        }
        a { color: inherit; text-decoration: none; }
        img { display: block; max-width: 100%; }
        button { font-family: inherit; cursor: pointer; border: none; background: none; }

        /* ===== Container ===== */
        .container {
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 40px;
        }
        @media (max-width: 768px) { .container { padding: 0 28px; } }
        @media (max-width: 480px) { .container { padding: 0 20px; } }

        /* ===== Top announcement bar ===== */
        .top-bar {
            background: var(--primary-darker);
            color: #fff;
            font-size: 13px;
            padding: 11px 0;
        }
        .top-bar-inner {
            display: flex; justify-content: space-between; align-items: center;
            gap: 16px; flex-wrap: wrap;
        }
        .top-bar .status {
            display: inline-flex; align-items: center; gap: 8px;
            font-weight: 500;
        }
        .top-bar .dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: #4ade80;
            box-shadow: 0 0 8px #4ade80;
            animation: pulse 2s infinite;
        }
        .top-bar .dot.closed { background: #ef4444; box-shadow: 0 0 8px #ef4444; }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        .top-bar-meta {
            display: flex; gap: 20px;
            font-size: 12.5px; opacity: 0.85;
        }
        .top-bar-meta a:hover { color: var(--accent); }
        @media (max-width: 700px) {
            .top-bar { font-size: 12px; }
            .top-bar-meta { gap: 12px; font-size: 11.5px; }
        }
        @media (max-width: 540px) {
            .top-bar-meta .hide-sm { display: none; }
        }

        /* ===== Nav ===== */
        .nav {
            background: var(--bg);
            border-bottom: 1px solid var(--border);
            padding: 20px 0;
            position: sticky; top: 0; z-index: 100;
            backdrop-filter: blur(10px);
            background: rgba(255,255,255,0.95);
        }
        .nav-inner {
            display: flex; justify-content: space-between; align-items: center;
            gap: 16px;
        }
        .brand {
            display: flex; align-items: center; gap: 12px;
        }
        .brand-logo-img {
            max-height: 44px; max-width: 180px;
            object-fit: contain;
        }
        .brand-logo-fallback {
            font-weight: 700; font-size: 18px;
            color: var(--text); letter-spacing: -0.01em;
        }
        .nav-menu {
            display: flex; gap: 4px; align-items: center;
        }
        .nav-menu a {
            padding: 9px 16px;
            font-size: 14px; font-weight: 500;
            color: var(--text-2);
            border-radius: 999px;
            transition: all 0.2s;
        }
        .nav-menu a:hover { color: var(--primary); background: var(--primary-softer); }
        .nav-cta { display: flex; gap: 10px; align-items: center; }

        .btn {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 11px 20px;
            font-size: 14px; font-weight: 600;
            border-radius: 999px;
            border: 1.5px solid transparent;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.2,0.8,0.2,1);
            white-space: nowrap;
        }
        .btn-ghost {
            background: transparent;
            color: var(--text);
            border-color: var(--border-strong);
        }
        .btn-ghost:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-softer);
        }
        .btn-primary {
            background: var(--primary);
            color: #fff;
            box-shadow: 0 4px 14px rgba(13,124,63,0.25);
        }
        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(13,124,63,0.35);
        }
        .btn-arrow { transition: transform 0.25s; font-size: 16px; }
        .btn:hover .btn-arrow { transform: translateX(3px); }
        .btn-lg { padding: 14px 26px; font-size: 14.5px; }

        @media (max-width: 900px) {
            .nav-menu { display: none; }
        }
        @media (max-width: 540px) {
            .nav-cta .btn-ghost { display: none; }
            .brand-text small { display: none; }
            .brand-logo-img { max-height: 36px; }
        }

        /* ===== Hero ===== */
        .hero {
            position: relative;
            padding: 88px 0 108px;
            background: var(--bg);
            overflow: hidden;
        }
        /* Dot grid background */
        .hero::before {
            content: ''; position: absolute;
            inset: 0;
            background-image: radial-gradient(circle, rgba(13,124,63,0.12) 1px, transparent 1px);
            background-size: 28px 28px;
            z-index: 0;
            mask-image: radial-gradient(ellipse 80% 80% at 50% 50%, black 30%, transparent 100%);
            -webkit-mask-image: radial-gradient(ellipse 80% 80% at 50% 50%, black 30%, transparent 100%);
        }
        /* Gradient blob — top right */
        .hero-blob-tr {
            position: absolute;
            top: -120px; right: -80px;
            width: 560px; height: 560px;
            background: radial-gradient(circle, var(--primary-soft) 0%, transparent 65%);
            border-radius: 50%;
            opacity: 0.9;
            z-index: 0;
            pointer-events: none;
        }
        /* Gradient blob — bottom left */
        .hero-blob-bl {
            position: absolute;
            bottom: -160px; left: -120px;
            width: 440px; height: 440px;
            background: radial-gradient(circle, rgba(251,191,36,0.18) 0%, transparent 65%);
            border-radius: 50%;
            z-index: 0;
            pointer-events: none;
        }
        .hero-grid {
            position: relative; z-index: 1;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 72px;
            align-items: center;
        }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 8px 16px 8px 12px;
            background: var(--primary-soft);
            color: var(--primary-dark);
            border: 1px solid rgba(13,124,63,0.2);
            border-radius: 999px;
            font-size: 12.5px; font-weight: 600;
            margin-bottom: 28px;
        }
        .hero-badge .dot { width: 7px; height: 7px; border-radius: 50%; background: var(--primary-light); animation: pulse 2s infinite; }
        .hero h1 {
            font-size: clamp(36px, 5vw, 60px);
            font-weight: 800;
            line-height: 1.08;
            letter-spacing: -0.03em;
            color: var(--text);
            margin-bottom: 28px;
        }
        .hero h1 .highlight {
            color: var(--primary);
            position: relative;
            display: inline-block;
        }
        .hero h1 .highlight::after {
            content: ''; position: absolute;
            bottom: 3px; left: -2px; right: -2px;
            height: 12px;
            background: linear-gradient(90deg, var(--accent), rgba(251,191,36,0.5));
            opacity: 0.4;
            z-index: -1;
            border-radius: 4px;
            transform: skewX(-2deg);
        }
        .hero-lead {
            font-size: 17px;
            line-height: 1.7;
            color: var(--text-2);
            max-width: 520px;
            margin-bottom: 36px;
        }
        .hero-actions { display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 48px; align-items: center; }

        /* Pulse ring on primary CTA */
        .btn-primary-hero {
            position: relative;
        }
        .btn-primary-hero::before {
            content: ''; position: absolute;
            inset: -4px;
            border-radius: 999px;
            border: 2px solid var(--primary);
            opacity: 0;
            animation: ring-pulse 2.4s ease-out infinite;
        }
        @keyframes ring-pulse {
            0% { opacity: 0.6; transform: scale(1); }
            100% { opacity: 0; transform: scale(1.18); }
        }

        .hero-trust {
            display: flex; gap: 32px; flex-wrap: wrap;
            padding-top: 32px;
            border-top: 1px solid var(--border);
        }
        .trust-item {
            display: flex; align-items: center; gap: 12px;
        }
        .trust-icon {
            width: 38px; height: 38px; border-radius: 10px;
            background: var(--primary-softer);
            border: 1px solid rgba(13,124,63,0.15);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            color: var(--primary);
        }
        .trust-icon svg { width: 16px; height: 16px; }
        .trust-item small {
            font-size: 11.5px; color: var(--text-3);
            font-weight: 500;
            display: block; margin-bottom: 1px;
            line-height: 1;
        }
        .trust-item strong {
            font-size: 15px; font-weight: 700;
            color: var(--text);
            line-height: 1.2;
        }
        .trust-item strong span { color: var(--primary); }

        /* Hero visual card */
        .hero-visual {
            position: relative;
            padding: 28px 32px 56px 48px;
        }
        .hero-card {
            background: linear-gradient(150deg, #064e2a 0%, #0d7c3f 55%, #16a34a 100%);
            color: #fff;
            border-radius: var(--radius-lg);
            padding: 40px 36px 36px;
            box-shadow: 0 20px 48px rgba(13,124,63,0.22), 0 4px 12px rgba(13,124,63,0.12);
            position: relative;
            overflow: hidden;
        }
        /* Decorative circle in card */
        .hero-card::before {
            content: ''; position: absolute;
            top: -60px; right: -60px;
            width: 240px; height: 240px;
            background: radial-gradient(circle, rgba(255,255,255,0.12) 0%, transparent 70%);
            border-radius: 50%;
        }
        .hero-card::after {
            content: ''; position: absolute;
            bottom: -80px; left: -40px;
            width: 200px; height: 200px;
            background: radial-gradient(circle, rgba(251,191,36,0.12) 0%, transparent 70%);
            border-radius: 50%;
        }
        .hero-card-label {
            font-size: 11.5px; font-weight: 600;
            letter-spacing: 0.12em; text-transform: uppercase;
            opacity: 0.65;
            margin-bottom: 14px;
            display: flex; align-items: center; gap: 10px;
        }
        .hero-card-label::before { content: ''; width: 20px; height: 1.5px; background: var(--accent); flex-shrink: 0; }
        .hero-card h3 {
            font-size: 24px; font-weight: 700;
            line-height: 1.25;
            margin-bottom: 24px;
            position: relative;
            letter-spacing: -0.01em;
        }
        .hero-card h3 em { font-style: normal; color: var(--accent); }

        /* Wave dots indicator */
        .wave-dots {
            display: flex; gap: 6px; align-items: center;
            margin-bottom: 22px;
            position: relative;
        }
        .wave-dot {
            height: 4px; border-radius: 999px;
            background: rgba(255,255,255,0.25);
            transition: all 0.3s;
        }
        .wave-dot.active {
            background: var(--accent);
            width: 24px;
        }
        .wave-dot:not(.active) { width: 8px; }

        .hero-card-meta {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 20px;
            padding: 24px 0;
            border-top: 1px solid rgba(255,255,255,0.15);
            border-bottom: 1px solid rgba(255,255,255,0.15);
            margin-bottom: 28px;
            position: relative;
        }
        .hero-card-meta-item { position: relative; }
        .hero-card-meta-item small {
            font-size: 11px; opacity: 0.65; font-weight: 500;
            display: block; margin-bottom: 4px;
            letter-spacing: 0.02em;
        }
        .hero-card-meta-item strong {
            font-size: 22px; font-weight: 800;
            letter-spacing: -0.02em;
        }
        .hero-card-meta-item strong span { color: var(--accent); }
        .hero-card .btn-card {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            width: 100%;
            padding: 14px;
            background: rgba(255,255,255,0.95); color: var(--primary-dark);
            border-radius: 999px;
            font-weight: 700; font-size: 14px;
            transition: all 0.25s cubic-bezier(0.2,0.8,0.2,1);
            position: relative;
            letter-spacing: -0.01em;
        }
        .hero-card .btn-card:hover {
            background: var(--accent);
            color: #1a0a00;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
        }
        .hero-card .btn-card svg {
            width: 16px; height: 16px;
            transition: transform 0.25s;
        }
        .hero-card .btn-card:hover svg { transform: translateX(4px); }

        /* Floating badges */
        .floating-badge {
            position: absolute;
            background: rgba(255,255,255,0.97);
            border-radius: 14px;
            padding: 12px 16px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.10), 0 2px 8px rgba(0,0,0,0.06);
            display: flex; align-items: center; gap: 11px;
            font-size: 13px;
            animation: float 4s ease-in-out infinite;
            border: 1px solid rgba(255,255,255,0.8);
            backdrop-filter: blur(8px);
        }
        .floating-badge.b1 {
            top: -20px; left: 24px;
        }
        .floating-badge.b2 {
            bottom: 0; right: 0;
            animation-delay: 1.5s;
        }
        .floating-badge .fb-icon {
            width: 34px; height: 34px; border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .floating-badge.b1 .fb-icon {
            background: var(--primary-soft);
            color: var(--primary);
        }
        .floating-badge.b2 .fb-icon {
            background: #fef3c7;
            color: #d97706;
        }
        .floating-badge .fb-icon svg { width: 16px; height: 16px; }
        .floating-badge strong { display: block; color: var(--text); font-weight: 600; font-size: 12.5px; line-height: 1.2; }
        .floating-badge small { color: var(--text-3); font-size: 11px; margin-top: 1px; display: block; }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        @media (max-width: 960px) {
            .hero { padding: 64px 0 80px; }
            .hero-grid { grid-template-columns: 1fr; gap: 48px; }
            .hero-visual { padding: 24px 24px 48px 36px; }
        }
        @media (max-width: 560px) {
            .hero { padding: 48px 0 64px; }
            .hero-visual { padding: 20px 16px 44px 28px; }
            .hero-trust { gap: 20px; }
            .floating-badge { padding: 10px 14px; font-size: 12px; }
            .floating-badge .fb-icon { width: 28px; height: 28px; }
        }

        /* ===== Stats ===== */
        .stats {
            background: var(--primary-darker);
            padding: 72px 0;
            color: #fff;
            position: relative;
            overflow: hidden;
        }
        .stats::before {
            content: ''; position: absolute; inset: 0;
            background-image: radial-gradient(rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 24px 24px;
            opacity: 0.5;
        }
        .stats-grid {
            position: relative;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
        }
        .stat-card {
            text-align: center;
            padding: 28px 20px;
        }
        .stat-num {
            font-size: clamp(36px, 5vw, 56px);
            font-weight: 800;
            color: var(--accent);
            line-height: 1;
            margin-bottom: 14px;
            letter-spacing: -0.03em;
        }
        .stat-label {
            font-size: 13.5px;
            opacity: 0.85;
            font-weight: 500;
            line-height: 1.5;
        }
        .stat-label b { display: block; opacity: 1; font-weight: 600; }
        @media (max-width: 700px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 4px; }
        }

        /* ===== Section base ===== */
        section.bloc { padding: 104px 0; }
        @media (max-width: 768px) { section.bloc { padding: 72px 0; } }
        .sec-head { text-align: center; max-width: 720px; margin: 0 auto 64px; }
        .sec-eyebrow {
            display: inline-block;
            font-size: 12px; font-weight: 600;
            color: var(--primary);
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 6px 16px;
            background: var(--primary-soft);
            border-radius: 999px;
            margin-bottom: 20px;
        }
        .sec-title {
            font-size: clamp(28px, 4vw, 42px);
            font-weight: 700;
            line-height: 1.18;
            letter-spacing: -0.02em;
            margin-bottom: 16px;
        }
        .sec-title em { color: var(--primary); font-style: normal; }
        .sec-sub {
            font-size: 16.5px;
            color: var(--text-2);
            line-height: 1.65;
        }
        @media (max-width: 768px) { .sec-head { margin-bottom: 48px; } }

        /* ===== Alur 7 tahap ===== */
        .alur { background: var(--bg-soft); }
        .alur-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            position: relative;
        }
        .alur-row-2 {
            grid-template-columns: repeat(3, 1fr);
            margin-top: 24px;
            max-width: 75%;
            margin-left: auto;
            margin-right: auto;
        }
        .alur-step {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 32px 28px;
            transition: all 0.3s cubic-bezier(0.2,0.8,0.2,1);
            position: relative;
        }
        .alur-step:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow);
            border-color: var(--primary-light);
        }
        .alur-num {
            display: inline-flex; align-items: center; justify-content: center;
            width: 48px; height: 48px;
            background: var(--primary-soft);
            color: var(--primary-dark);
            border-radius: 13px;
            font-weight: 700; font-size: 17px;
            margin-bottom: 20px;
            transition: all 0.3s;
        }
        .alur-step:hover .alur-num {
            background: var(--primary);
            color: #fff;
            transform: rotate(-6deg) scale(1.05);
        }
        .alur-step h3 {
            font-size: 17px; font-weight: 600;
            margin-bottom: 10px;
            letter-spacing: -0.01em;
        }
        .alur-step p {
            font-size: 13.5px;
            color: var(--text-2);
            line-height: 1.6;
            margin-bottom: 18px;
        }
        .alur-tag {
            display: inline-block;
            font-size: 11px; font-weight: 500;
            padding: 4px 10px;
            background: var(--bg-soft);
            border: 1px solid var(--border);
            color: var(--text-3);
            border-radius: 999px;
        }
        @media (max-width: 980px) {
            .alur-grid { grid-template-columns: repeat(2, 1fr); }
            .alur-row-2 { grid-template-columns: repeat(2, 1fr); max-width: none; }
        }
        @media (max-width: 540px) {
            .alur-grid, .alur-row-2 { grid-template-columns: 1fr; }
        }

        /* ===== Programs ===== */
        .programs { background: var(--bg); }
        .fakultas-tabs {
            display: flex; flex-wrap: wrap; gap: 8px;
            justify-content: center;
            margin-bottom: 36px;
        }
        .fakultas-tab {
            padding: 9px 18px;
            background: var(--bg-soft);
            border: 1px solid var(--border);
            color: var(--text-2);
            border-radius: 999px;
            font-size: 13.5px; font-weight: 500;
            transition: all 0.2s;
        }
        .fakultas-tab:hover { border-color: var(--primary); color: var(--primary); }
        .fakultas-tab.active { background: var(--primary); color: #fff; border-color: var(--primary); }

        .fakultas-block {
            margin-bottom: 64px;
        }
        .fakultas-block:last-child { margin-bottom: 0; }
        .fakultas-head {
            display: flex; justify-content: space-between; align-items: end;
            margin-bottom: 28px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--border);
            gap: 16px;
        }
        .fakultas-head h3 {
            font-size: 22px;
            font-weight: 700;
            color: var(--text);
            letter-spacing: -0.01em;
            display: flex; align-items: center; gap: 12px;
        }
        .fakultas-head h3::before {
            content: ''; width: 6px; height: 24px;
            background: var(--primary);
            border-radius: 3px;
        }
        .fakultas-head .count {
            font-size: 12.5px; color: var(--text-3);
            font-weight: 500;
        }
        .prodi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 16px;
        }
        .prodi-card {
            display: flex; justify-content: space-between; align-items: center;
            gap: 14px;
            padding: 20px 24px;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            transition: all 0.25s;
        }
        .prodi-card:hover {
            border-color: var(--primary-light);
            background: var(--primary-softer);
            transform: translateX(3px);
        }
        .prodi-card .info strong {
            display: block; font-size: 15px; font-weight: 600;
            color: var(--text);
            line-height: 1.3;
            margin-bottom: 3px;
        }
        .prodi-card .info small {
            font-size: 12px; color: var(--text-3);
            font-weight: 500;
        }
        .jenjang-chip {
            font-size: 11px; font-weight: 600;
            padding: 4px 10px;
            background: var(--primary-soft);
            color: var(--primary-dark);
            border-radius: 6px;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: var(--text-3);
            font-style: italic;
        }

        /* ===== News / Pengumuman ===== */
        .news { background: var(--bg-soft); }
        .news-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 28px;
        }
        .news-card {
            background: #fff;
            border-radius: var(--radius);
            border: 1px solid var(--border);
            padding: 32px;
            transition: all 0.3s cubic-bezier(0.2,0.8,0.2,1);
            display: flex; flex-direction: column;
        }
        .news-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary-light);
        }
        .news-date {
            display: inline-flex; align-items: center; gap: 10px;
            font-size: 12px; font-weight: 600;
            color: var(--primary);
            margin-bottom: 16px;
        }
        .news-date::before {
            content: ''; width: 8px; height: 8px; border-radius: 50%;
            background: var(--primary);
        }
        .news-title {
            font-size: 18px; font-weight: 600;
            line-height: 1.35;
            color: var(--text);
            margin-bottom: 10px;
            letter-spacing: -0.01em;
        }
        .news-excerpt {
            font-size: 13.5px;
            color: var(--text-2);
            line-height: 1.55;
            display: -webkit-box;
            -webkit-line-clamp: 3; -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 16px;
            flex: 1;
        }
        .news-link {
            font-size: 13px; font-weight: 600;
            color: var(--primary);
            display: inline-flex; align-items: center; gap: 6px;
            transition: gap 0.25s;
        }
        .news-card:hover .news-link { gap: 10px; }
        @media (max-width: 880px) { .news-grid { grid-template-columns: 1fr; } }

        /* ===== FAQ ===== */
        .faq { background: var(--bg); }
        .faq-grid {
            max-width: 880px;
            margin: 0 auto;
            display: flex; flex-direction: column;
            gap: 14px;
        }
        .faq-item {
            background: var(--bg-soft);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 24px 28px;
            cursor: pointer;
            transition: all 0.25s;
        }
        .faq-item:hover { border-color: var(--primary-light); }
        .faq-item.open {
            background: var(--primary-softer);
            border-color: var(--primary-light);
        }
        .faq-q {
            display: flex; justify-content: space-between; align-items: center;
            gap: 16px;
        }
        .faq-q-text {
            font-size: 15.5px; font-weight: 600;
            color: var(--text);
            line-height: 1.4;
        }
        .faq-toggle {
            width: 30px; height: 30px;
            border-radius: 50%;
            background: #fff;
            border: 1.5px solid var(--border-strong);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            font-size: 18px; font-weight: 600;
            color: var(--text-2);
            transition: all 0.3s;
        }
        .faq-item.open .faq-toggle {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
            transform: rotate(45deg);
        }
        .faq-a {
            max-height: 0; overflow: hidden;
            transition: max-height 0.4s cubic-bezier(0.2,0.8,0.2,1), padding 0.3s;
            font-size: 14px;
            color: var(--text-2);
            line-height: 1.65;
        }
        .faq-item.open .faq-a {
            max-height: 400px;
            padding-top: 16px;
        }

        /* ===== CTA banner ===== */
        .cta {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 60%, var(--primary-light) 100%);
            color: #fff;
            padding: 96px 0;
            position: relative;
            overflow: hidden;
        }
        .cta::before, .cta::after {
            content: ''; position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,0.05);
        }
        .cta::before { top: -100px; left: -100px; width: 360px; height: 360px; }
        .cta::after { bottom: -100px; right: -100px; width: 360px; height: 360px; }
        .cta-inner {
            max-width: 720px; margin: 0 auto;
            text-align: center; position: relative;
        }
        .cta-eyebrow {
            display: inline-block;
            padding: 7px 16px;
            background: rgba(255,255,255,0.15);
            border-radius: 999px;
            font-size: 12px; font-weight: 600;
            letter-spacing: 0.08em; text-transform: uppercase;
            margin-bottom: 28px;
        }
        .cta h2 {
            font-size: clamp(30px, 4.5vw, 48px);
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -0.02em;
            margin-bottom: 20px;
        }
        .cta h2 span { color: var(--accent); }
        .cta p {
            font-size: 16.5px; opacity: 0.9;
            max-width: 540px; margin: 0 auto 40px;
            line-height: 1.65;
        }
        .cta-actions { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
        .cta-actions .btn-primary { background: #fff; color: var(--primary-dark); }
        .cta-actions .btn-primary:hover { background: var(--accent); color: var(--text); }
        .cta-actions .btn-ghost { color: #fff; border-color: rgba(255,255,255,0.4); }
        .cta-actions .btn-ghost:hover { background: rgba(255,255,255,0.1); border-color: #fff; color: #fff; }

        /* ===== Footer ===== */
        footer {
            background: var(--primary-darker);
            color: rgba(255,255,255,0.8);
            padding: 80px 0 32px;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr 1fr;
            gap: 52px;
            padding-bottom: 52px;
            border-bottom: 1px solid rgba(255,255,255,0.12);
        }
        .footer-brand .brand-text strong { color: #fff; }
        .footer-brand .brand-text small { color: rgba(255,255,255,0.55); }
        .footer-tagline {
            margin-top: 20px;
            font-size: 14.5px;
            line-height: 1.65;
            max-width: 320px;
        }
        .footer-col h4 {
            font-size: 12px; font-weight: 600;
            letter-spacing: 0.1em; text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 20px;
        }
        .footer-col ul { list-style: none; }
        .footer-col li {
            margin-bottom: 13px;
            font-size: 14.5px;
        }
        .footer-col a { transition: color 0.2s; }
        .footer-col a:hover { color: var(--accent); }
        .footer-col li strong {
            display: block;
            color: #fff;
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 2px;
        }
        .footer-bottom {
            display: flex; justify-content: space-between; align-items: center;
            padding-top: 32px;
            font-size: 12.5px;
            color: rgba(255,255,255,0.5);
            gap: 16px; flex-wrap: wrap;
        }
        @media (max-width: 880px) {
            .footer-grid { grid-template-columns: 1fr 1fr; }
            .footer-brand { grid-column: 1 / -1; }
        }
        @media (max-width: 540px) {
            .footer-grid { grid-template-columns: 1fr; gap: 32px; }
        }

        /* ===== Reveal animation ===== */
        .reveal {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.7s cubic-bezier(0.2,0.8,0.2,1), transform 0.7s cubic-bezier(0.2,0.8,0.2,1);
        }
        .reveal.in { opacity: 1; transform: translateY(0); }
        .reveal-stagger > * {
            opacity: 0; transform: translateY(20px);
            transition: opacity 0.6s cubic-bezier(0.2,0.8,0.2,1), transform 0.6s cubic-bezier(0.2,0.8,0.2,1);
        }
        .reveal-stagger.in > *:nth-child(1) { opacity: 1; transform: translateY(0); transition-delay: 0.05s; }
        .reveal-stagger.in > *:nth-child(2) { opacity: 1; transform: translateY(0); transition-delay: 0.1s; }
        .reveal-stagger.in > *:nth-child(3) { opacity: 1; transform: translateY(0); transition-delay: 0.15s; }
        .reveal-stagger.in > *:nth-child(4) { opacity: 1; transform: translateY(0); transition-delay: 0.2s; }
        .reveal-stagger.in > *:nth-child(5) { opacity: 1; transform: translateY(0); transition-delay: 0.25s; }
        .reveal-stagger.in > *:nth-child(6) { opacity: 1; transform: translateY(0); transition-delay: 0.3s; }
        .reveal-stagger.in > *:nth-child(7) { opacity: 1; transform: translateY(0); transition-delay: 0.35s; }
    </style>
</head>
<body>

{{-- ============ TOP BAR ============ --}}
<div class="top-bar">
    <div class="container">
        <div class="top-bar-inner">
            <div class="status">
                <span class="dot {{ $registrationOpen ? '' : 'closed' }}"></span>
                {{ $registrationOpen ? 'Pendaftaran Dibuka' : 'Pendaftaran Ditutup' }} · TA {{ $tahunAjaran }}/{{ $tahunAjaran + 1 }} · Gelombang {{ $gelombang }}
            </div>
            <div class="top-bar-meta">
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $pmb->panitia_wa ?? '6281144441965') }}" target="_blank">
                    <i class="dw dw-smartphone hide-sm"></i> {{ $pmb->panitia_wa ?? '0811-4444-1965' }}
                </a>
                <a href="mailto:{{ $pmb->panitia_email ?? 'pmb@stieamkop.ac.id' }}" class="hide-sm">
                    <i class="dw dw-mail"></i> {{ $pmb->panitia_email ?? 'pmb@stieamkop.ac.id' }}
                </a>
            </div>
        </div>
    </div>
</div>

{{-- ============ NAV ============ --}}
<nav class="nav">
    <div class="container">
        <div class="nav-inner">
            <a href="/" class="brand">
                @if (!empty($pmb->logo))
                    <img src="{{ asset('storage/settings/' . $pmb->logo) }}" alt="{{ $pmb->web_name ?? 'PMB' }}" class="brand-logo-img">
                @else
                    <span class="brand-logo-fallback">{{ $pmb->web_name ?? 'PMB' }}</span>
                @endif
            </a>
            <div class="nav-menu">
                <a href="#alur">Alur Pendaftaran</a>
                <a href="#prodi">Program Studi</a>
                <a href="#pengumuman">Pengumuman</a>
                <a href="#info">FAQ</a>
                <a href="#kontak">Kontak</a>
            </div>
            <div class="nav-cta">
                <a href="{{ route('camaba.login') }}" class="btn btn-ghost">Masuk</a>
                @if ($registrationOpen)
                    <a href="{{ route('camaba.register') }}" class="btn btn-primary">Daftar <span class="btn-arrow">→</span></a>
                @endif
            </div>
        </div>
    </div>
</nav>

{{-- ============ HERO ============ --}}
<section class="hero">
    <div class="hero-blob-tr"></div>
    <div class="hero-blob-bl"></div>
    <div class="container">
        <div class="hero-grid">
            <div class="reveal">
                <div class="hero-badge">
                    <span class="dot"></span>
                    Penerimaan Mahasiswa Baru {{ $tahunAjaran }}/{{ $tahunAjaran + 1 }}
                </div>
                <h1>
                    Wujudkan masa depan, mulai dari <span class="highlight">kampus terbaik</span> di Indonesia Timur.
                </h1>
                <p class="hero-lead">
                    Bergabunglah dengan ribuan mahasiswa {{ $pmb->web_name ?? 'STIE AMKOP Makassar' }}. Tujuh tahap pendaftaran terstruktur, proses transparan, dan dukungan penuh dari panitia hingga Anda resmi diterima.
                </p>
                <div class="hero-actions">
                    @if ($registrationOpen)
                        <a href="{{ route('camaba.register') }}" class="btn btn-primary btn-lg btn-primary-hero">Daftar Sekarang
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </a>
                        <a href="#alur" class="btn btn-ghost btn-lg">Lihat Alur Pendaftaran</a>
                    @else
                        <a href="#kontak" class="btn btn-primary btn-lg btn-primary-hero">Hubungi Panitia
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </a>
                        <a href="#alur" class="btn btn-ghost btn-lg">Pelajari Alurnya</a>
                    @endif
                </div>
                <div class="hero-trust">
                    <div class="trust-item">
                        <div class="trust-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        </div>
                        <div>
                            <small>Pendaftar aktif</small>
                            <strong><span>{{ number_format($stats['mahasiswa']) }}+</span> camaba</strong>
                        </div>
                    </div>
                    <div class="trust-item">
                        <div class="trust-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                        </div>
                        <div>
                            <small>Program studi</small>
                            <strong><span>{{ $stats['prodi'] }}</span> prodi terakreditasi</strong>
                        </div>
                    </div>
                    <div class="trust-item">
                        <div class="trust-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                        </div>
                        <div>
                            <small>Jenjang studi</small>
                            <strong>D3 sampai <span>S3</span></strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hero-visual reveal">
                <div class="floating-badge b1">
                    <div class="fb-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                    </div>
                    <div>
                        <strong>Verifikasi instan</strong>
                        <small>Konfirmasi otomatis</small>
                    </div>
                </div>
                <div class="hero-card">
                    <div class="hero-card-label">Status Periode</div>
                    <h3>Gelombang <em>ke—{{ $gelombang }}</em> sedang dibuka untuk umum.</h3>
                    <div class="wave-dots">
                        @for ($i = 1; $i <= 3; $i++)
                            <div class="wave-dot {{ $i == $gelombang ? 'active' : '' }}"></div>
                        @endfor
                    </div>
                    <div class="hero-card-meta">
                        <div class="hero-card-meta-item">
                            <small>Tahun Akademik</small>
                            <strong>{{ $tahunAjaran }}/<span>{{ substr($tahunAjaran + 1, -2) }}</span></strong>
                        </div>
                        <div class="hero-card-meta-item">
                            <small>Pendaftar</small>
                            <strong><span>{{ number_format($stats['mahasiswa']) }}</span></strong>
                        </div>
                        <div class="hero-card-meta-item">
                            <small>Fakultas</small>
                            <strong>{{ $stats['fakultas'] }}</strong>
                        </div>
                        <div class="hero-card-meta-item">
                            <small>Program Studi</small>
                            <strong><span>{{ $stats['prodi'] }}</span></strong>
                        </div>
                    </div>
                    @if ($registrationOpen)
                        <a href="{{ route('camaba.register') }}" class="btn-card">
                            Buat Akun Camaba
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </a>
                    @else
                        <a href="{{ route('camaba.login') }}" class="btn-card">
                            Masuk Portal Camaba
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </a>
                    @endif
                </div>
                <div class="floating-badge b2">
                    <div class="fb-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    </div>
                    <div>
                        <strong>Akreditasi resmi</strong>
                        <small>BAN-PT &amp; LLDIKTI</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ STATS ============ --}}
<section class="stats">
    <div class="container">
        <div class="stats-grid reveal-stagger reveal">
            <div class="stat-card">
                <div class="stat-num" data-count="{{ $stats['mahasiswa'] }}">{{ number_format($stats['mahasiswa']) }}</div>
                <div class="stat-label">Calon mahasiswa<br><b>terdaftar {{ $tahunAjaran }}</b></div>
            </div>
            <div class="stat-card">
                <div class="stat-num" data-count="{{ $stats['prodi'] }}">{{ $stats['prodi'] }}</div>
                <div class="stat-label">Program studi<br><b>aktif &amp; terakreditasi</b></div>
            </div>
            <div class="stat-card">
                <div class="stat-num" data-count="{{ $stats['fakultas'] }}">{{ $stats['fakultas'] }}</div>
                <div class="stat-label">Fakultas /<br><b>klaster keilmuan</b></div>
            </div>
            <div class="stat-card">
                <div class="stat-num" data-count="{{ $stats['jenjang'] }}">{{ $stats['jenjang'] }}</div>
                <div class="stat-label">Jenjang studi<br><b>D3 sampai S3</b></div>
            </div>
        </div>
    </div>
</section>

{{-- ============ ALUR ============ --}}
<section class="bloc alur" id="alur">
    <div class="container">
        <div class="sec-head reveal">
            <span class="sec-eyebrow">Alur Pendaftaran</span>
            <h2 class="sec-title">Tujuh tahap menuju <em>resmi diterima</em></h2>
            <p class="sec-sub">Setiap langkah memiliki batas waktu yang jelas dan dipantau panitia. Anda akan dipandu dari awal hingga selesai daftar ulang.</p>
        </div>

        @php
            $alur = [
                ['n' => '1', 'title' => 'Buat Akun', 'desc' => 'Daftarkan email & nomor WhatsApp aktif. Anda akan menerima nomor peserta unik.', 'tag' => 'Online · 5 menit'],
                ['n' => '2', 'title' => 'Bayar Formulir', 'desc' => 'Lakukan pembayaran formulir via virtual account. Konfirmasi otomatis aktif.', 'tag' => 'Virtual Account'],
                ['n' => '3', 'title' => 'Login Portal', 'desc' => 'Masuk ke portal camaba untuk lengkapi biodata, riwayat, dan unggah berkas.', 'tag' => 'Lengkapi data'],
                ['n' => '4', 'title' => 'Tes TPA', 'desc' => 'Tes Potensi Akademik online dengan timer otomatis. Hasil langsung tampil.', 'tag' => 'Online · 60 menit'],
                ['n' => '5', 'title' => 'Wawancara', 'desc' => 'Sesi wawancara bersama dosen prodi untuk menggali motivasi dan kesiapan.', 'tag' => 'Tatap muka / Daring'],
                ['n' => '6', 'title' => 'Pengumuman', 'desc' => 'Status kelulusan diumumkan via portal serta notifikasi email & WhatsApp.', 'tag' => 'Lewat portal'],
                ['n' => '7', 'title' => 'Daftar Ulang', 'desc' => 'Verifikasi berkas asli, pembayaran daftar ulang, dan terima NIM resmi.', 'tag' => 'Final · NIM'],
            ];
            $row1 = array_slice($alur, 0, 4);
            $row2 = array_slice($alur, 4);
        @endphp

        <div class="alur-grid reveal-stagger reveal">
            @foreach ($row1 as $step)
                <div class="alur-step">
                    <div class="alur-num">{{ $step['n'] }}</div>
                    <h3>{{ $step['title'] }}</h3>
                    <p>{{ $step['desc'] }}</p>
                    <span class="alur-tag">{{ $step['tag'] }}</span>
                </div>
            @endforeach
        </div>
        <div class="alur-grid alur-row-2 reveal-stagger reveal">
            @foreach ($row2 as $step)
                <div class="alur-step">
                    <div class="alur-num">{{ $step['n'] }}</div>
                    <h3>{{ $step['title'] }}</h3>
                    <p>{{ $step['desc'] }}</p>
                    <span class="alur-tag">{{ $step['tag'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ PROGRAMS ============ --}}
<section class="bloc programs" id="prodi">
    <div class="container">
        <div class="sec-head reveal">
            <span class="sec-eyebrow">Program Studi</span>
            <h2 class="sec-title">{{ $stats['prodi'] }} program studi <em>siap menerima</em> Anda</h2>
            <p class="sec-sub">Pilih jurusan yang sesuai dengan minat dan masa depan karir yang Anda inginkan.</p>
        </div>

        <div class="reveal">
            @forelse ($fakultasGroups as $group)
                <div class="fakultas-block">
                    <div class="fakultas-head">
                        <h3>{{ $group['fakultas']->nama }}</h3>
                        <span class="count">{{ count($group['prodi']) }} program studi tersedia</span>
                    </div>
                    <div class="prodi-grid">
                        @foreach ($group['prodi'] as $prodi)
                            <div class="prodi-card">
                                <div class="info">
                                    <strong>{{ $prodi->nama }}</strong>
                                    @if ($prodi->singkatan)
                                        <small>{{ $prodi->singkatan }}</small>
                                    @endif
                                </div>
                                <div class="jenjang-chip">{{ $prodi->jenjangStudi?->singkatan ?? $prodi->jenjangStudi?->nama ?? '—' }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="empty-state">— Belum ada program studi yang tersedia. Silakan hubungi panitia PMB. —</div>
            @endforelse
        </div>
    </div>
</section>

{{-- ============ NEWS ============ --}}
<section class="bloc news" id="pengumuman">
    <div class="container">
        <div class="sec-head reveal">
            <span class="sec-eyebrow">Pengumuman</span>
            <h2 class="sec-title">Kabar resmi <em>terbaru</em></h2>
            <p class="sec-sub">Pantau pengumuman penting seputar jadwal, kebijakan, dan informasi akademik.</p>
        </div>

        <div class="news-grid reveal-stagger reveal">
            @forelse ($pengumuman as $item)
                <article class="news-card">
                    <div class="news-date">
                        {{ \Carbon\Carbon::parse($item->publish_date)->isoFormat('DD MMM YYYY') }}
                    </div>
                    <h3 class="news-title">{{ $item->judul }}</h3>
                    <p class="news-excerpt">{{ \Illuminate\Support\Str::limit(strip_tags($item->content), 160) }}</p>
                    <span class="news-link">Selengkapnya <span class="btn-arrow">→</span></span>
                </article>
            @empty
                <div class="empty-state" style="grid-column:1/-1; background:#fff; border-radius:14px; border:1px dashed var(--border-strong);">
                    Belum ada pengumuman aktif untuk periode ini.
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ============ FAQ ============ --}}
<section class="bloc faq" id="info">
    <div class="container">
        <div class="sec-head reveal">
            <span class="sec-eyebrow">FAQ</span>
            <h2 class="sec-title">Pertanyaan yang <em>sering ditanyakan</em></h2>
            <p class="sec-sub">Hal-hal penting yang perlu Anda ketahui sebelum mendaftar.</p>
        </div>

        @php
            $faqs = [
                ['q' => 'Berapa biaya pendaftaran formulir?', 'a' => 'Biaya formulir pendaftaran sebesar Rp 250.000 untuk semua jenjang studi. Pembayaran dilakukan melalui virtual account yang akan otomatis terbentuk setelah Anda membuat akun camaba.'],
                ['q' => 'Apakah ada beasiswa untuk mahasiswa baru?', 'a' => 'Tersedia beasiswa prestasi akademik, beasiswa hafidz Quran, dan beasiswa kurang mampu. Informasi lengkap dan persyaratan dapat dilihat di portal camaba setelah Anda login.'],
                ['q' => 'Bagaimana jika saya tidak lulus tes TPA?', 'a' => 'Calon mahasiswa yang tidak memenuhi nilai minimum TPA dapat mengikuti remedial pada gelombang berikutnya tanpa biaya pendaftaran ulang, selama masih dalam tahun akademik berjalan.'],
                ['q' => 'Berkas apa saja yang harus disiapkan?', 'a' => 'Scan KTP/KK, ijazah & transkrip terakhir, foto formal 3×4, akta lahir, surat keterangan sehat, dan pas foto berwarna. Detail lengkap muncul di portal setelah login.'],
                ['q' => 'Apakah wawancara wajib hadir di kampus?', 'a' => 'Wawancara dapat dilakukan secara tatap muka di kampus Makassar atau secara daring via video call (Zoom/Google Meet) sesuai kesepakatan dengan panitia. Jadwal akan diinformasikan via WhatsApp.'],
                ['q' => 'Berapa lama proses dari daftar sampai mendapat NIM?', 'a' => 'Total proses dari pembuatan akun hingga penerbitan NIM resmi rata-rata memakan waktu 4–6 minggu, tergantung kelengkapan berkas dan jadwal gelombang yang dipilih.'],
                ['q' => 'Bisakah saya pindah pilihan program studi setelah daftar?', 'a' => 'Bisa, selama tahap pembayaran formulir belum dilakukan dan masih dalam masa pengisian biodata. Setelah lolos seleksi, perpindahan prodi tidak dapat dilakukan.'],
                ['q' => 'Bagaimana cara mengetahui status pendaftaran saya?', 'a' => 'Login ke portal camaba dengan email & password Anda — semua status tahap (akun, pembayaran, TPA, wawancara, kelulusan, daftar ulang) ditampilkan di dashboard secara real-time.'],
            ];
        @endphp

        <div class="faq-grid reveal">
            @foreach ($faqs as $faq)
                <div class="faq-item">
                    <div class="faq-q">
                        <div class="faq-q-text">{{ $faq['q'] }}</div>
                        <div class="faq-toggle">+</div>
                    </div>
                    <div class="faq-a">{{ $faq['a'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ CTA ============ --}}
<section class="cta">
    <div class="container">
        <div class="cta-inner reveal">
            <span class="cta-eyebrow">Edisi {{ $tahunAjaran }}/{{ $tahunAjaran + 1 }} · Gelombang {{ $gelombang }}</span>
            <h2>Saatnya memulai <span>perjalananmu</span><br>jadi mahasiswa baru.</h2>
            <p>Bergabunglah hari ini juga dengan {{ number_format($stats['mahasiswa']) }}+ calon mahasiswa lainnya. Proses cepat, transparan, dan didampingi penuh oleh panitia.</p>
            <div class="cta-actions">
                @if ($registrationOpen)
                    <a href="{{ route('camaba.register') }}" class="btn btn-primary btn-lg">Daftar Sekarang <span class="btn-arrow">→</span></a>
                    <a href="{{ route('camaba.login') }}" class="btn btn-ghost btn-lg">Sudah punya akun? Masuk</a>
                @else
                    <a href="#kontak" class="btn btn-primary btn-lg">Hubungi Panitia <span class="btn-arrow">→</span></a>
                    <a href="#alur" class="btn btn-ghost btn-lg">Lihat Alur Pendaftaran</a>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- ============ FOOTER ============ --}}
<footer id="kontak">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <div class="brand">
                    @if (!empty($pmb->logo))
                        <img src="{{ asset('storage/settings/' . $pmb->logo) }}" alt="{{ $pmb->web_name ?? 'PMB' }}" class="brand-logo-img">
                    @else
                        <span class="brand-logo-fallback" style="color:#fff;">{{ $pmb->web_name ?? 'PMB' }}</span>
                    @endif
                </div>
                <p class="footer-tagline">
                    Kampus yang membentuk pemimpin baru ekonomi Indonesia Timur. Bergabunglah dengan kami dan wujudkan masa depanmu.
                </p>
            </div>

            <div class="footer-col">
                <h4>Sekretariat</h4>
                <ul>
                    <li><strong>Alamat</strong>{{ $pmb->sekretariat_alamat ?? $pmb->address ?? 'Jl. Meranti No.1, Panaikang, Panakkukang, Makassar' }}</li>
                    <li>{{ $pmb->sekretariat_jam ?? 'Senin–Jumat · 08.00–16.00 WITA' }}</li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Hubungi Kami</h4>
                <ul>
                    <li><strong>WhatsApp</strong><a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $pmb->panitia_wa ?? '6281144441965') }}">{{ $pmb->panitia_wa ?? '0811-4444-1965' }}</a></li>
                    <li><strong>Email</strong><a href="mailto:{{ $pmb->panitia_email ?? 'pmb@stieamkop.ac.id' }}">{{ $pmb->panitia_email ?? 'pmb@stieamkop.ac.id' }}</a></li>
                    <li><strong>Telepon</strong><a href="tel:{{ $pmb->telephone ?? '0411-123456' }}">{{ $pmb->telephone ?? '0411-123456' }}</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Pintasan</h4>
                <ul>
                    @if ($registrationOpen)
                        <li><a href="{{ route('camaba.register') }}">Daftar Camaba</a></li>
                    @endif
                    <li><a href="{{ route('camaba.login') }}">Masuk Portal</a></li>
                    <li><a href="#alur">Alur Pendaftaran</a></li>
                    <li><a href="#prodi">Program Studi</a></li>
                    <li><a href="#info">FAQ</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <div>© {{ date('Y') }} {{ $pmb->web_name ?? 'STIE AMKOP Makassar' }} — Sistem PMB</div>
            <div>Edisi {{ $tahunAjaran }}/{{ $tahunAjaran + 1 }} · Gelombang {{ $gelombang }}</div>
        </div>
    </div>
</footer>

<script>
    // Reveal on scroll
    const io = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.classList.add('in');
                io.unobserve(e.target);
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -50px 0px' });
    document.querySelectorAll('.reveal').forEach(el => io.observe(el));

    // Count up
    const countUp = (el) => {
        const target = parseInt(el.dataset.count, 10);
        if (isNaN(target) || target === 0) { el.textContent = '0'; return; }
        const dur = 1400;
        const start = performance.now();
        const fmt = (n) => n.toLocaleString('id-ID');
        const tick = (t) => {
            const p = Math.min(1, (t - start) / dur);
            const eased = 1 - Math.pow(1 - p, 3);
            el.textContent = fmt(Math.floor(eased * target));
            if (p < 1) requestAnimationFrame(tick);
            else el.textContent = fmt(target);
        };
        requestAnimationFrame(tick);
    };
    const statIo = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                countUp(e.target);
                statIo.unobserve(e.target);
            }
        });
    }, { threshold: 0.4 });
    document.querySelectorAll('.stat-num[data-count]').forEach(el => statIo.observe(el));

    // FAQ accordion
    document.querySelectorAll('.faq-item').forEach(item => {
        item.addEventListener('click', () => {
            const wasOpen = item.classList.contains('open');
            document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));
            if (!wasOpen) item.classList.add('open');
        });
    });
</script>

</body>
</html>
