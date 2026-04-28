<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Portal Camaba') &mdash; {{ config('app.name') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('vendors/images/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('vendors/images/favicon-32x32.png') }}">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/styles/core.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/styles/icon-font.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/styles/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        .camaba-topbar {
            background: linear-gradient(90deg, #1b00ff 0%, #4a3aff 100%);
            color: #fff; padding: 14px 24px;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .camaba-topbar .brand { font-weight: 700; font-size: 18px; color: #fff; text-decoration: none; }
        .camaba-topbar .brand:hover { opacity: 0.9; }
        .camaba-topbar .user-area { display: flex; gap: 16px; align-items: center; }
        .camaba-topbar .user-area .nm { font-weight: 500; }
        .camaba-topbar form button {
            background: rgba(255,255,255,0.2); color: #fff; border: 0;
            padding: 6px 12px; border-radius: 4px; cursor: pointer;
        }
        .camaba-topbar form button:hover { background: rgba(255,255,255,0.3); }
        .camaba-main { max-width: 1100px; margin: 24px auto; padding: 0 16px; }
    </style>

    @stack('styles')
</head>
<body>
    @auth('mahasiswa')
        <div class="camaba-topbar">
            <a href="{{ route('camaba.dashboard') }}" class="brand">
                <i class="dw dw-school"></i> Portal Pendaftar — {{ config('app.name', 'PMB') }}
            </a>
            <div class="user-area">
                <span class="nm">
                    <i class="dw dw-user1"></i> {{ Auth::guard('mahasiswa')->user()->nama_lengkap }}
                </span>
                <form action="{{ route('camaba.logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit"><i class="dw dw-logout"></i> Logout</button>
                </form>
            </div>
        </div>
    @endauth

    <div class="camaba-main">
        @if (session('flash_success'))
            <div class="alert alert-success">{{ session('flash_success') }}</div>
        @endif
        @if (session('flash_warning'))
            <div class="alert alert-warning">{{ session('flash_warning') }}</div>
        @endif
        @if (session('flash_error'))
            <div class="alert alert-danger">{{ session('flash_error') }}</div>
        @endif

        @yield('content')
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
