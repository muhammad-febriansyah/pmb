<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'PMB Admin') &mdash; {{ config('app.name') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('vendors/images/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('vendors/images/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('vendors/images/favicon-16x16.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/styles/core.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/styles/icon-font.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('src/plugins/datatables/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('src/plugins/datatables/css/responsive.bootstrap4.min.css') }}">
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
            --pmb-bg-soft: #fafaf7;
        }

        /* ===== Global font override ===== */
        body, .header, .left-side-bar, .menu-block, .sidebar-menu,
        .form-control, .btn, .card-box, .dropdown-menu, .modal,
        .dataTables_wrapper, table.dataTable, .swal2-popup,
        h1, h2, h3, h4, h5, h6, p, span, div, a, button, input, select, textarea, label {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
        }

        body { background: var(--pmb-bg-soft) !important; color: var(--pmb-text); }

        /* ===== SIDEBAR — green gradient ===== */
        .left-side-bar {
            background: linear-gradient(180deg, var(--pmb-primary-darker) 0%, var(--pmb-primary-dark) 100%) !important;
            border-right: 1px solid rgba(255,255,255,0.05) !important;
            box-shadow: 4px 0 16px rgba(5,46,26,0.12) !important;
        }
        .left-side-bar .brand-logo {
            background: transparent !important;
            border-bottom: 1px solid rgba(255,255,255,0.08) !important;
            padding: 18px 22px !important;
            height: auto !important;
        }
        .left-side-bar .brand-logo a { color: #fff !important; padding: 0 !important; }
        .left-side-bar .brand-logo a strong {
            color: #fff !important;
            font-weight: 700 !important; font-size: 17px !important;
            letter-spacing: -0.01em;
            display: flex; align-items: center; gap: 10px;
        }
        .left-side-bar .brand-logo a strong::before {
            content: 'A';
            width: 34px; height: 34px;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 17px;
            color: var(--pmb-accent);
        }

        .menu-block { background: transparent !important; }
        .sidebar-menu { padding: 14px 12px !important; }
        .sidebar-menu > ul { padding: 0 !important; margin: 0 !important; list-style: none; }
        .sidebar-menu ul li { margin-bottom: 2px !important; list-style: none; }

        /* Top-level menu item link */
        .sidebar-menu > ul > li > a,
        .sidebar-menu > ul > li > a.dropdown-toggle {
            display: flex !important;
            align-items: center !important;
            gap: 12px !important;
            color: rgba(255,255,255,0.72) !important;
            font-weight: 500 !important;
            font-size: 14px !important;
            padding: 11px 14px !important;
            border-radius: 10px !important;
            border-left: 0 !important;
            transition: background 0.2s, color 0.2s, padding 0.2s !important;
            text-decoration: none !important;
            position: relative !important;
            white-space: nowrap;
        }
        /* Reset DeskApp absolute positioning of icon span */
        .sidebar-menu > ul > li > a > span:first-child {
            position: static !important;
            top: auto !important;
            left: auto !important;
            transform: none !important;
            width: 22px !important;
            min-width: 22px !important;
            height: 22px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 17px !important;
            color: inherit !important;
            margin: 0 !important;
            padding: 0 !important;
            line-height: 1 !important;
            flex-shrink: 0;
        }
        .sidebar-menu > ul > li > a .mtext {
            margin: 0 !important; padding: 0 !important;
            font-weight: inherit; color: inherit;
            flex: 1;
            line-height: 1.3;
        }
        /* Dropdown caret — CSS-drawn chevron (override DeskApp's default ::after) */
        .sidebar-menu > ul > li > a.dropdown-toggle::after {
            content: '' !important;
            width: 8px !important; height: 8px !important;
            border: 0 !important;
            border-right: 1.8px solid rgba(255,255,255,0.45) !important;
            border-bottom: 1.8px solid rgba(255,255,255,0.45) !important;
            transform: rotate(45deg) translateY(-2px) !important;
            margin-left: auto !important;
            transition: transform 0.25s, border-color 0.2s !important;
            display: inline-block !important;
            background: transparent !important;
            font-size: 0 !important;
            line-height: 0 !important;
            flex-shrink: 0;
        }
        .sidebar-menu > ul > li.show > a.dropdown-toggle::after,
        .sidebar-menu > ul > li.dropdown.show > a.dropdown-toggle::after {
            transform: rotate(225deg) translateY(0) !important;
            border-color: var(--pmb-accent) !important;
        }
        .sidebar-menu > ul > li > a.no-arrow::after { display: none !important; }

        .sidebar-menu > ul > li > a:hover {
            background: rgba(255,255,255,0.08) !important;
            color: #fff !important;
            padding-left: 16px !important;
        }
        /* === Active state — current page === */
        .sidebar-menu > ul > li > a.active {
            background: linear-gradient(90deg, rgba(251,191,36,0.22) 0%, rgba(251,191,36,0.10) 100%) !important;
            color: #fff !important;
            font-weight: 600 !important;
            box-shadow: inset 3px 0 0 var(--pmb-accent) !important;
            padding-left: 18px !important;
        }
        .sidebar-menu > ul > li > a.active > span:first-child {
            color: var(--pmb-accent) !important;
        }
        .sidebar-menu > ul > li > a.active::after {
            content: '';
            position: absolute;
            right: 14px; top: 50%;
            width: 6px; height: 6px;
            border-radius: 50%;
            background: var(--pmb-accent);
            transform: translateY(-50%);
            box-shadow: 0 0 8px rgba(251,191,36,0.6);
            border: 0 !important;
            margin: 0 !important;
            transition: none !important;
        }

        /* === Open dropdown (parent containing active child) === */
        .sidebar-menu > ul > li.dropdown.show > a,
        .sidebar-menu > ul > li.selected > a {
            background: rgba(255,255,255,0.06) !important;
            color: #fff !important;
            font-weight: 600 !important;
        }
        .sidebar-menu > ul > li.dropdown.show > a > span:first-child,
        .sidebar-menu > ul > li.selected > a > span:first-child {
            color: var(--pmb-accent) !important;
        }

        /* Submenu */
        .sidebar-menu .submenu,
        .sidebar-menu .sidebar-submenu {
            background: rgba(0,0,0,0.2) !important;
            border-radius: 10px !important;
            margin: 4px 0 6px 14px !important;
            padding: 6px !important;
            list-style: none !important;
        }
        .sidebar-menu .submenu li a,
        .sidebar-menu .sidebar-submenu ul li a {
            display: flex !important;
            align-items: center !important;
            font-size: 13px !important;
            padding: 8px 14px 8px 28px !important;
            color: rgba(255,255,255,0.65) !important;
            border-radius: 8px !important;
            text-decoration: none !important;
            transition: all 0.2s !important;
            position: relative !important;
        }
        .sidebar-menu .submenu li a::before,
        .sidebar-menu .sidebar-submenu ul li a::before {
            content: '';
            position: absolute;
            left: 14px; top: 50%;
            width: 6px; height: 6px;
            border-radius: 50%;
            background: rgba(255,255,255,0.3);
            transform: translateY(-50%);
            transition: background 0.2s, width 0.2s;
        }
        .sidebar-menu .submenu li a:hover,
        .sidebar-menu .submenu li a.active,
        .sidebar-menu .sidebar-submenu ul li a:hover,
        .sidebar-menu .sidebar-submenu ul li a.active {
            background: rgba(251,191,36,0.12) !important;
            color: var(--pmb-accent) !important;
        }
        .sidebar-menu .submenu li a:hover::before,
        .sidebar-menu .submenu li a.active::before,
        .sidebar-menu .sidebar-submenu ul li a:hover::before,
        .sidebar-menu .sidebar-submenu ul li a.active::before {
            background: var(--pmb-accent);
            width: 10px;
            border-radius: 2px;
        }

        .menu-block.customscroll::-webkit-scrollbar { width: 5px; }
        .menu-block.customscroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.12); border-radius: 4px; }

        /* ===== HEADER / TOPBAR ===== */
        .header {
            background: #fff !important;
            border-bottom: 1px solid var(--pmb-border) !important;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03) !important;
            height: 64px !important;
            display: flex !important;
            align-items: center !important;
            padding: 0 20px !important;
        }
        .header-left {
            display: flex !important;
            align-items: center !important;
            height: 100% !important;
            flex: 1 !important;
            min-width: 0;
            position: static !important;
        }
        .header-right {
            display: flex !important;
            align-items: center !important;
            height: 100% !important;
            gap: 8px !important;
            position: static !important;
            margin-left: auto !important;
        }
        .header-left .menu-icon {
            color: var(--pmb-text-2) !important;
            font-size: 22px !important;
            cursor: pointer;
            transition: color 0.2s;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 38px !important; height: 38px !important;
            border-radius: 8px !important;
            margin: 0 !important;
            padding: 0 !important;
            position: static !important;
            float: none !important;
        }
        .header-left .menu-icon:hover {
            color: var(--pmb-primary) !important;
            background: var(--pmb-primary-softer) !important;
        }

        .user-info-dropdown { padding: 0 12px !important; }
        .user-info-dropdown .dropdown-toggle {
            color: var(--pmb-text) !important;
            font-weight: 500 !important;
            display: flex !important; align-items: center !important; gap: 10px !important;
            padding: 8px 14px !important;
            border-radius: 999px !important;
            border: 1px solid var(--pmb-border) !important;
            background: #fff !important;
            transition: all 0.2s !important;
        }
        .user-info-dropdown .dropdown-toggle:hover {
            border-color: var(--pmb-primary) !important;
            background: var(--pmb-primary-softer) !important;
        }
        .user-info-dropdown .dropdown-toggle::after { display: none !important; }
        .user-info-dropdown .user-icon {
            width: 34px !important; height: 34px !important;
            border-radius: 50% !important;
            overflow: hidden !important;
            border: 2px solid var(--pmb-primary-soft) !important;
            margin: 0 !important;
        }
        .user-info-dropdown .user-icon img { width: 100%; height: 100%; object-fit: cover; }
        .user-info-dropdown .user-name {
            font-size: 13.5px !important; font-weight: 600 !important;
            color: var(--pmb-text) !important;
        }
        .user-info-dropdown .dropdown-menu {
            border: 1px solid var(--pmb-border) !important;
            border-radius: 12px !important;
            box-shadow: 0 12px 32px rgba(13,124,63,0.10) !important;
            padding: 6px !important;
            margin-top: 8px !important;
        }
        .user-info-dropdown .dropdown-menu .dropdown-item {
            font-size: 13.5px !important;
            font-weight: 500 !important;
            padding: 9px 12px !important;
            border-radius: 8px !important;
            color: var(--pmb-text-2) !important;
            display: flex !important; align-items: center !important; gap: 8px !important;
        }
        .user-info-dropdown .dropdown-menu .dropdown-item:hover {
            background: var(--pmb-primary-softer) !important;
            color: var(--pmb-primary) !important;
        }
        .user-info-dropdown .dropdown-menu .dropdown-item i { font-size: 16px; }

        /* ===== Primary color overrides ===== */
        .text-primary, h1.text-primary, h2.text-primary, h3.text-primary,
        h4.text-primary, h5.text-primary, h6.text-primary,
        .title h2, .title h4 {
            color: var(--pmb-primary) !important;
        }
        .bg-primary { background: var(--pmb-primary) !important; }
        a { color: var(--pmb-primary); }
        a:hover { color: var(--pmb-primary-dark); }

        .btn-primary {
            background: var(--pmb-primary) !important;
            border-color: var(--pmb-primary) !important;
            color: #fff !important;
            font-weight: 600 !important;
            box-shadow: 0 2px 8px rgba(13,124,63,0.18) !important;
        }
        .btn-primary:hover, .btn-primary:focus, .btn-primary:active,
        .btn-primary:not(:disabled):not(.disabled):active {
            background: var(--pmb-primary-dark) !important;
            border-color: var(--pmb-primary-dark) !important;
            box-shadow: 0 4px 14px rgba(13,124,63,0.28) !important;
        }
        .btn-outline-primary {
            color: var(--pmb-primary) !important;
            border-color: var(--pmb-primary) !important;
            background: transparent !important;
        }
        .btn-outline-primary:hover {
            background: var(--pmb-primary) !important;
            color: #fff !important;
        }

        .form-control:focus {
            border-color: var(--pmb-primary) !important;
            box-shadow: 0 0 0 3px rgba(13,124,63,0.12) !important;
        }
        .form-control::placeholder {
            color: var(--pmb-text-3) !important;
            opacity: 0.85 !important;
        }
        .admin-form-field-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 600 !important;
            color: var(--pmb-text-2) !important;
            margin-bottom: 6px !important;
        }
        .admin-form-required-hint {
            font-size: 11px;
            font-weight: 600;
            color: #b45309;
            background: #fef3c7;
            border: 1px solid #fde68a;
            border-radius: 999px;
            padding: 1px 8px;
            line-height: 1.6;
        }
        .form-control.is-invalid,
        .form-control.is-invalid:focus {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 3px rgba(220,53,69,0.15) !important;
        }
        .custom-control-input:checked ~ .custom-control-label::before {
            background-color: var(--pmb-primary) !important;
            border-color: var(--pmb-primary) !important;
        }

        /* Page title / heading */
        .title h2, .title h4, .page-header h2,
        .pd-ltr-20 > h1, .pd-ltr-20 > h2 {
            color: var(--pmb-text) !important;
            font-weight: 700 !important;
            letter-spacing: -0.015em;
        }

        /* DeskApp text-blue → green */
        .text-blue { color: var(--pmb-primary) !important; }
        .bg-blue { background: var(--pmb-primary) !important; }
        .border-blue { border-color: var(--pmb-primary) !important; }

        /* Card box */
        .card-box {
            border: 1px solid var(--pmb-border) !important;
            box-shadow: 0 1px 3px rgba(13,124,63,0.04) !important;
            border-radius: 14px !important;
        }

        /* DataTables tweaks */
        table.dataTable thead th {
            font-weight: 600 !important;
            color: var(--pmb-text-2) !important;
            font-size: 12.5px !important;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: var(--pmb-primary) !important;
            border-color: var(--pmb-primary) !important;
            color: #fff !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: var(--pmb-primary-soft) !important;
            border-color: var(--pmb-primary) !important;
            color: var(--pmb-primary) !important;
        }

        /* Badges */
        .badge-primary { background: var(--pmb-primary) !important; }
        .badge-success { background: var(--pmb-primary-light) !important; }

        /* Scrollbar polish on submenus dropdown */
        .sidebar-menu .sidebar-submenu { box-shadow: inset 0 1px 0 rgba(255,255,255,0.04); }

        /* Footer */
        .fixed-footer-container .footer-wrap {
            color: var(--pmb-text-3) !important;
            font-size: 13px !important;
            border-top-color: var(--pmb-border) !important;
        }

        .main-container { padding-bottom: 80px !important; }
        @media (max-width: 1200px) {
            .fixed-footer-container { left: 0 !important; }
        }
    </style>

    @stack('styles')
</head>
<body>
    @include('layouts.partials.topbar')
    @include('layouts.partials.sidebar')

    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                @yield('content')
            </div>
            @include('layouts.partials.footer')
        </div>
    </div>

    <script src="{{ asset('vendors/scripts/core.js') }}"></script>
    <script src="{{ asset('vendors/scripts/script.min.js') }}"></script>
    <script src="{{ asset('vendors/scripts/process.js') }}"></script>
    <script src="{{ asset('vendors/scripts/layout-settings.js') }}"></script>
    <script src="{{ asset('src/plugins/datatables/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('src/plugins/datatables/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('src/plugins/datatables/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('src/plugins/datatables/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

    <script>
        window.__APP__ = {
            csrf: '{{ csrf_token() }}',
            baseUrl: '{{ url('/') }}',
        };
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': window.__APP__.csrf, 'Accept': 'application/json' } });

        (function () {
            const normalizeLabel = (raw) => {
                return (raw || '')
                    .replace(/\*/g, '')
                    .replace(/\s+/g, ' ')
                    .trim()
                    .replace(/\s*:\s*$/, '');
            };

            const sentenceCase = (value) => {
                if (!value) {
                    return '';
                }

                return value.charAt(0).toUpperCase() + value.slice(1);
            };

            const isOptionalField = (input) => {
                return input.classList.contains('optional') || input.dataset.optional === 'true';
            };

            const createPlaceholder = (input, labelText) => {
                const base = normalizeLabel(labelText) || normalizeLabel(input.getAttribute('name')) || 'data';
                const lowerBase = base.toLowerCase();

                if (input.tagName === 'SELECT') {
                    return `Pilih ${lowerBase}`;
                }

                if (input.tagName === 'TEXTAREA') {
                    return `Tulis ${lowerBase}`;
                }

                const type = (input.getAttribute('type') || 'text').toLowerCase();
                if (type === 'email') {
                    return 'contoh@email.com';
                }
                if (type === 'password') {
                    return 'Masukkan kata sandi';
                }
                if (type === 'number') {
                    return `Masukkan ${lowerBase}`;
                }
                if (type === 'date') {
                    return 'Pilih tanggal';
                }
                if (type === 'tel') {
                    return '08xxxxxxxxxx';
                }
                if (type === 'url') {
                    return 'https://contoh.com';
                }

                return `Masukkan ${lowerBase}`;
            };

            const decorateFieldLabel = (input, label) => {
                if (!label || label.dataset.enhancedLabel === 'true') {
                    return;
                }

                label.classList.add('admin-form-field-label');
                label.dataset.enhancedLabel = 'true';

                if (!input.required || isOptionalField(input) || label.querySelector('.admin-form-required-hint')) {
                    return;
                }

                const hint = document.createElement('span');
                hint.className = 'admin-form-required-hint';
                hint.textContent = 'Wajib';
                label.appendChild(hint);
            };

            const getLabelForField = (input) => {
                const id = input.getAttribute('id');
                if (id) {
                    const explicitLabel = document.querySelector(`label[for="${id}"]`);
                    if (explicitLabel) {
                        return explicitLabel;
                    }
                }

                return input.closest('.form-group')?.querySelector('label') || null;
            };

            const enhanceFields = (scope) => {
                const fields = scope.querySelectorAll('input.form-control, select.form-control, textarea.form-control');
                fields.forEach((input) => {
                    const inputType = (input.getAttribute('type') || '').toLowerCase();
                    if (['hidden', 'checkbox', 'radio', 'file'].includes(inputType)) {
                        return;
                    }

                    const label = getLabelForField(input);
                    const labelText = label ? label.textContent : '';
                    decorateFieldLabel(input, label);

                    if (!input.getAttribute('placeholder')) {
                        input.setAttribute('placeholder', sentenceCase(createPlaceholder(input, labelText)));
                    }
                });
            };

            document.addEventListener('DOMContentLoaded', function () {
                enhanceFields(document);

                const modalTargets = document.querySelectorAll('.modal');
                modalTargets.forEach((modal) => {
                    modal.addEventListener('shown.bs.modal', function () {
                        enhanceFields(modal);
                    });
                });
            });
        })();
    </script>
    <script src="{{ asset('js/helpers/swal.js') }}"></script>
    <script src="{{ asset('js/helpers/datatable.js') }}"></script>

    @stack('scripts')
</body>
</html>
