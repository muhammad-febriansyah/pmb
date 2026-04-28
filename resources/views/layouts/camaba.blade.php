<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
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
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    @if ($seoDesc)<meta name="description" content="{{ $seoDesc }}">@endif
    @if ($seoKeys)<meta name="keywords" content="{{ $seoKeys }}">@endif

    <meta property="og:type"        content="website">
    <meta property="og:url"         content="{{ $seoUrl }}">
    <meta property="og:title"       content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDesc }}">
    <meta property="og:image"       content="{{ $seoLogo }}">
    <meta property="og:site_name"   content="{{ $siteName }}">
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDesc }}">
    <meta name="twitter:image"       content="{{ $seoLogo }}">

    <link rel="icon" type="image/png" href="{{ $seoFav }}">
    <link rel="apple-touch-icon"      href="{{ $seoLogo }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/styles/core.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/styles/icon-font.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/styles/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        :root {
            --pmb-primary: #0d7c3f;
            --pmb-primary-dark: #064e2a;
            --pmb-primary-darker: #052e1a;
            --pmb-primary-light: #16a34a;
            --pmb-primary-soft: #dcfce7;
            --pmb-primary-softer: #f0fdf4;
            --pmb-accent: #fbbf24;
            --pmb-text: #0f172a;
            --pmb-text-2: #475569;
            --pmb-text-3: #64748b;
            --pmb-border: #e2e8f0;
            --pmb-bg-soft: #f1f5f9;
            --pmb-sidebar: #064e2a;
        }

        body, .header, .left-side-bar, .menu-block, .sidebar-menu,
        .form-control, .btn, .card-box, .dropdown-menu,
        h1, h2, h3, h4, h5, h6, p, span, div, a, button, input, select, textarea, label {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
        }

        body { background: var(--pmb-bg-soft) !important; color: var(--pmb-text); }

        /* ── SIDEBAR — dark green ── */
        .left-side-bar {
            background: linear-gradient(180deg, var(--pmb-primary-darker) 0%, var(--pmb-sidebar) 100%) !important;
            border-right: 1px solid rgba(255,255,255,0.04) !important;
            box-shadow: 1px 0 0 rgba(0,0,0,0.06) !important;
        }
        .left-side-bar .brand-logo {
            background: rgba(0,0,0,0.15) !important;
            border-bottom: 1px solid rgba(255,255,255,0.06) !important;
            padding: 18px 20px !important; height: auto !important;
        }
        .left-side-bar .brand-logo a { color: #fff !important; padding: 0 !important; }
        .left-side-bar .brand-logo a img.sidebar-logo { max-height: 40px; max-width: 150px; object-fit: contain; }

        .menu-block { background: transparent !important; }
        .menu-block.customscroll { height: calc(100vh - 86px) !important; }
        /* mCustomScrollbar scrollbar thumb on dark sidebar */
        .left-side-bar .mCS-dark-2.mCSB_scrollTools .mCSB_dragger .mCSB_dragger_bar { background: rgba(255,255,255,0.25) !important; }
        .left-side-bar .mCS-dark-2.mCSB_scrollTools .mCSB_draggerRail { background: rgba(255,255,255,0.08) !important; }
        .sidebar-menu { padding: 10px 10px !important; }
        .sidebar-menu > ul { padding: 0 !important; margin: 0 !important; list-style: none; }
        .sidebar-menu ul li { margin-bottom: 1px !important; list-style: none; }

        .sidebar-menu > ul > li > a {
            display: flex !important; align-items: center !important; gap: 10px !important;
            color: rgba(255,255,255,0.58) !important;
            font-weight: 400 !important; font-size: 13px !important;
            padding: 9px 12px !important; border-radius: 7px !important;
            border-left: 0 !important; transition: background 0.15s, color 0.15s !important;
            text-decoration: none !important; white-space: nowrap;
        }
        .sidebar-menu > ul > li > a .nav-icon {
            width: 26px; height: 26px; border-radius: 6px;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; flex-shrink: 0;
            background: rgba(255,255,255,0.07);
            color: rgba(255,255,255,0.5);
        }
        .sidebar-menu > ul > li > a .nav-step {
            width: 24px; height: 24px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 700; flex-shrink: 0;
            background: rgba(255,255,255,0.08);
            color: rgba(255,255,255,0.55);
            border: 1px solid rgba(255,255,255,0.12);
        }
        .sidebar-menu > ul > li > a .nav-step.done { background: rgba(34,197,94,0.15); color: #4ade80; border-color: rgba(34,197,94,0.3); }
        .sidebar-menu > ul > li > a .nav-step.active-step { background: rgba(255,255,255,0.15); color: #fff; border-color: rgba(255,255,255,0.25); }

        .sidebar-menu > ul > li > a:hover { background: rgba(255,255,255,0.06) !important; color: rgba(255,255,255,0.85) !important; }
        .sidebar-menu > ul > li > a.active {
            background: rgba(255,255,255,0.1) !important;
            color: #fff !important; font-weight: 600 !important;
            box-shadow: inset 3px 0 0 var(--pmb-primary-light) !important;
        }
        .sidebar-menu > ul > li > a.active .nav-icon { background: rgba(22,163,74,0.25); color: var(--pmb-primary-light); }
        .sidebar-menu > ul > li > a.active .nav-step { background: rgba(255,255,255,0.15); color: #fff; border-color: rgba(255,255,255,0.3); }

        .menu-block.customscroll::-webkit-scrollbar { width: 4px; }
        .menu-block.customscroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.08); border-radius: 4px; }

        /* ── HEADER ── */
        .header {
            background: #fff !important;
            border-bottom: 1px solid var(--pmb-border) !important;
            box-shadow: 0 1px 0 rgba(0,0,0,0.04) !important;
            height: 60px !important;
            display: flex !important; align-items: center !important;
            padding: 0 20px !important;
        }
        .header-left {
            display: flex !important; align-items: center !important;
            height: 100% !important; flex: 1 !important; min-width: 0; position: static !important;
        }
        .header-right {
            display: flex !important; align-items: center !important;
            height: 100% !important; gap: 8px !important;
            position: static !important; margin-left: auto !important;
        }
        .header-left .menu-icon {
            color: var(--pmb-text-3) !important; font-size: 20px !important;
            cursor: pointer; display: inline-flex !important;
            align-items: center !important; justify-content: center !important;
            width: 36px !important; height: 36px !important;
            border-radius: 6px !important; margin: 0 !important;
            padding: 0 !important; position: static !important; float: none !important;
            transition: all 0.15s;
        }
        .header-left .menu-icon:hover { color: var(--pmb-text) !important; background: #f1f5f9 !important; }

        .topbar-user {
            display: flex; align-items: center; gap: 8px;
            padding: 5px 12px 5px 6px;
            border: 1px solid var(--pmb-border); border-radius: 7px;
            background: #fff;
        }
        .topbar-avatar {
            width: 28px; height: 28px; border-radius: 50%;
            background: #334155; color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 600; flex-shrink: 0;
        }
        .topbar-name { font-size: 13px; font-weight: 500; color: var(--pmb-text); max-width: 160px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .topbar-logout {
            display: flex; align-items: center; gap: 6px;
            padding: 6px 12px; border-radius: 6px;
            background: transparent; border: 1px solid var(--pmb-border);
            color: var(--pmb-text-3); font-size: 12.5px; font-weight: 400;
            cursor: pointer; transition: all 0.15s;
        }
        .topbar-logout:hover { background: #fef2f2; color: #dc2626; border-color: #fca5a5; }

        .main-container { padding-bottom: 80px !important; }
        .card-box {
            background: #fff !important;
            border: 1px solid var(--pmb-border) !important;
            box-shadow: 0 1px 2px rgba(0,0,0,0.04) !important;
            border-radius: 10px !important;
        }
        .btn-primary {
            background: var(--pmb-primary) !important; border-color: var(--pmb-primary) !important;
            color: #fff !important; font-weight: 500 !important;
        }
        .btn-primary:hover { background: var(--pmb-primary-dark) !important; border-color: var(--pmb-primary-dark) !important; box-shadow: none !important; }
        .text-primary { color: var(--pmb-primary) !important; }
        .form-control:focus {
            border-color: var(--pmb-primary) !important;
            box-shadow: 0 0 0 3px rgba(13,124,63,0.1) !important;
        }
        a { color: var(--pmb-primary); }
        a:hover { color: var(--pmb-primary-dark); }

        .camaba-flash { margin-bottom: 14px; }

        .fixed-footer-container .footer-wrap {
            color: var(--pmb-text-3) !important; font-size: 12.5px !important;
            border-top-color: var(--pmb-border) !important;
        }
        @media (max-width: 1200px) { .fixed-footer-container { left: 0 !important; } }
    </style>

    @stack('styles')
</head>
<body>
    @php
        $mhsUser  = Auth::guard('mahasiswa')->user();
        $initials = $mhsUser ? strtoupper(substr($mhsUser->nama_lengkap, 0, 1)) : '?';
        $currentRoute = Route::currentRouteName();

        $navItems = [
            ['label' => 'Dashboard',          'route' => 'camaba.dashboard',    'icon' => 'dw-home',      'step' => null],
            ['label' => 'Pembayaran Formulir', 'route' => 'camaba.pembayaran',   'icon' => null,           'step' => 2],
            ['label' => 'Lengkapi Biodata',    'route' => 'camaba.biodata',      'icon' => null,           'step' => 3],
            ['label' => 'Tes TPA',             'route' => 'camaba.tpa.intro',    'icon' => null,           'step' => 4],
            ['label' => 'Wawancara',           'route' => 'camaba.wawancara',    'icon' => null,           'step' => 5],
            ['label' => 'Hasil Seleksi',       'route' => 'camaba.seleksi',      'icon' => null,           'step' => 6],
            ['label' => 'Verifikasi Berkas',   'route' => 'camaba.verifikasi-berkas', 'icon' => null,       'step' => 7],
        ];
    @endphp

    <div class="main-wrapper">
        {{-- ── Sidebar ── --}}
        <div class="left-side-bar">
            <div class="brand-logo">
                <a href="{{ route('camaba.dashboard') }}" class="d-flex align-items-center text-decoration-none">
                    @if (!empty($pmb->logo))
                        <img src="{{ asset('storage/settings/' . $pmb->logo) }}" alt="{{ $pmb->web_name ?? 'PMB' }}" class="sidebar-logo">
                    @else
                        <span style="color:#fff; font-weight:700; font-size:17px; letter-spacing:-0.01em;">{{ $pmb->web_name ?? 'PMB' }}</span>
                    @endif
                </a>
                <div class="close-sidebar" data-toggle="left-sidebar-close" style="color:#fff;">
                    <i class="ion-close-round"></i>
                </div>
            </div>

            <div class="menu-block customscroll">
                <div class="sidebar-menu">
                    <ul>
                        @foreach ($navItems as $item)
                            @php
                                $isActive = $currentRoute === $item['route'];
                            @endphp
                            <li>
                                <a href="{{ route($item['route']) }}"
                                   class="{{ $isActive ? 'active' : '' }} no-arrow">
                                    @if ($item['step'])
                                        <span class="nav-step {{ $isActive ? 'active-step' : '' }}">
                                            {{ $item['step'] }}
                                        </span>
                                    @else
                                        <span class="nav-icon">
                                            <i class="dw {{ $item['icon'] }}"></i>
                                        </span>
                                    @endif
                                    <span class="mtext">{{ $item['label'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                @auth('mahasiswa')
                    <div style="margin:18px 16px 24px; padding:14px; background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.08); border-radius:12px;">
                        <div style="font-size:11px; font-weight:600; letter-spacing:0.08em; color:var(--pmb-accent); text-transform:uppercase; margin-bottom:8px;">
                            Peserta
                        </div>
                        <div style="color:#fff; font-weight:600; font-size:13px; line-height:1.4; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                            {{ Str::words($mhsUser->nama_lengkap, 3, '…') }}
                        </div>
                        <div style="color:rgba(255,255,255,0.55); font-size:11px; margin-top:2px;">
                            {{ $mhsUser->no_peserta ?? 'No. Peserta belum ada' }}
                        </div>
                        @php($aktifMhs = $mhsUser->tgl_konfirmasi_akun !== null)
                        <div style="display:inline-flex; align-items:center; gap:5px; margin-top:8px; padding:3px 10px; border-radius:999px; background:{{ $aktifMhs ? 'rgba(74,222,128,0.15)' : 'rgba(251,191,36,0.15)' }}; color:{{ $aktifMhs ? '#4ade80' : 'var(--pmb-accent)' }}; font-size:11px; font-weight:600;">
                            <span style="width:5px; height:5px; border-radius:50%; background:currentColor;"></span>
                            {{ $aktifMhs ? 'Akun Aktif' : 'Belum Aktif' }}
                        </div>
                    </div>
                @endauth
            </div>
        </div>

        {{-- ── Topbar ── --}}
        <div class="header">
            <div class="header-left">
                <div class="menu-icon dw dw-menu" data-toggle="left-sidebar"></div>
                <div class="d-none d-md-block ml-3" style="font-size:14px; font-weight:600; color:var(--pmb-text-2);">
                    Portal Pendaftar
                </div>
            </div>
            <div class="header-right">
                @auth('mahasiswa')
                    <div class="topbar-user">
                        <div class="topbar-avatar">{{ $initials }}</div>
                        <div class="topbar-name d-none d-md-block">{{ Str::words($mhsUser->nama_lengkap, 2, '…') }}</div>
                    </div>
                    <form action="{{ route('camaba.logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="topbar-logout">
                            <i class="dw dw-logout"></i>
                            <span class="d-none d-sm-inline">Logout</span>
                        </button>
                    </form>
                @endauth
            </div>
        </div>

        {{-- ── Content ── --}}
        <div class="main-container">
            <div class="pd-ltr-20 xs-pd-20-10">

                @if (session('impersonating'))
                    <div style="display:flex; align-items:center; gap:12px; background:#fef3c7; border:1px solid #f59e0b; border-radius:10px; padding:10px 16px; margin-bottom:16px;">
                        <i class="dw dw-eye" style="color:#d97706; font-size:18px; flex-shrink:0;"></i>
                        <div style="flex:1; font-size:13px; font-weight:500; color:#92400e;">
                            Mode pratinjau — Anda sedang melihat portal sebagai <strong>{{ Auth::guard('mahasiswa')->user()?->nama_lengkap }}</strong>
                        </div>
                        <form action="{{ route('camaba.impersonate.exit') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" style="background:#d97706; color:#fff; border:none; padding:5px 14px; border-radius:7px; font-size:12px; font-weight:600; cursor:pointer; white-space:nowrap;">
                                <i class="dw dw-logout" style="margin-right:4px;"></i> Kembali ke Admin
                            </button>
                        </form>
                    </div>
                @endif

                @if (session('flash_success'))
                    <div class="alert alert-success camaba-flash">{{ session('flash_success') }}</div>
                @endif
                @if (session('flash_warning'))
                    <div class="alert alert-warning camaba-flash">{{ session('flash_warning') }}</div>
                @endif
                @if (session('flash_error'))
                    <div class="alert alert-danger camaba-flash">{{ session('flash_error') }}</div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('vendors/scripts/core.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script>
        window.__APP__ = { csrf: '{{ csrf_token() }}', baseUrl: '{{ url('/') }}' };
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': window.__APP__.csrf, 'Accept': 'application/json' } });
    </script>
    <script src="{{ asset('js/helpers/swal.js') }}"></script>
    @stack('scripts')
</body>
</html>
