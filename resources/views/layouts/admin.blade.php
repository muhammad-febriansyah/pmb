<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    @php
        $pmb    = (object) \App\Models\Setting::cached();
        $seoFav = !empty($pmb->favicon) ? asset('storage/settings/' . $pmb->favicon) : asset('vendors/images/favicon-32x32.png');
    @endphp
    <title>@yield('title', 'Admin') &mdash; {{ $pmb->web_name ?? config('app.name') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <link rel="icon" type="image/png" href="{{ $seoFav }}">
    <link rel="apple-touch-icon" href="{{ $seoFav }}">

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
            --pmb-bg-soft: #f1f5f9;
            --pmb-sidebar: #064e2a;
        }

        /* ===== Global font ===== */
        body, .header, .left-side-bar, .menu-block, .sidebar-menu,
        .form-control, .btn, .card-box, .dropdown-menu, .modal,
        .dataTables_wrapper, table.dataTable, .swal2-popup,
        h1, h2, h3, h4, h5, h6, p, span, div, a, button, input, select, textarea, label {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif !important;
        }

        body { background: var(--pmb-bg-soft) !important; color: var(--pmb-text); }

        /* ===== SIDEBAR — dark green ===== */
        .left-side-bar {
            background: linear-gradient(180deg, var(--pmb-primary-darker) 0%, var(--pmb-sidebar) 100%) !important;
            border-right: 1px solid rgba(255,255,255,0.04) !important;
            box-shadow: 1px 0 0 rgba(0,0,0,0.06) !important;
        }
        .left-side-bar .brand-logo {
            background: rgba(0,0,0,0.15) !important;
            border-bottom: 1px solid rgba(255,255,255,0.06) !important;
            padding: 18px 22px !important;
            height: auto !important;
        }
        .left-side-bar .brand-logo a { color: #fff !important; padding: 0 !important; }
        .left-side-bar .brand-logo a img.sidebar-logo {
            max-height: 40px; max-width: 150px; object-fit: contain;
        }

        .menu-block { background: transparent !important; }
        .menu-block.customscroll {
            height: calc(100vh - 86px) !important;
        }
        /* mCustomScrollbar scrollbar thumb on dark sidebar */
        .left-side-bar .mCS-dark-2.mCSB_scrollTools .mCSB_dragger .mCSB_dragger_bar { background: rgba(255,255,255,0.25) !important; }
        .left-side-bar .mCS-dark-2.mCSB_scrollTools .mCSB_draggerRail { background: rgba(255,255,255,0.08) !important; }
        .sidebar-menu { padding: 10px 10px !important; }
        .sidebar-menu > ul { padding: 0 !important; margin: 0 !important; list-style: none; }
        .sidebar-menu ul li { margin-bottom: 1px !important; list-style: none; }

        .sidebar-menu > ul > li > a,
        .sidebar-menu > ul > li > a.dropdown-toggle {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            color: rgba(255,255,255,0.6) !important;
            font-weight: 400 !important;
            font-size: 13.5px !important;
            padding: 9px 12px !important;
            border-radius: 7px !important;
            border-left: 0 !important;
            transition: background 0.15s, color 0.15s !important;
            text-decoration: none !important;
            position: relative !important;
            white-space: nowrap;
        }
        .sidebar-menu > ul > li > a > span:first-child {
            position: static !important;
            top: auto !important; left: auto !important; transform: none !important;
            width: 20px !important; min-width: 20px !important; height: 20px !important;
            display: inline-flex !important;
            align-items: center !important; justify-content: center !important;
            font-size: 16px !important;
            color: inherit !important;
            margin: 0 !important; padding: 0 !important; line-height: 1 !important;
            flex-shrink: 0;
        }
        .sidebar-menu > ul > li > a .mtext {
            margin: 0 !important; padding: 0 !important;
            font-weight: inherit; color: inherit; flex: 1; line-height: 1.3;
        }
        .sidebar-menu > ul > li > a.dropdown-toggle::after {
            content: '' !important;
            width: 7px !important; height: 7px !important;
            border: 0 !important;
            border-right: 1.5px solid rgba(255,255,255,0.3) !important;
            border-bottom: 1.5px solid rgba(255,255,255,0.3) !important;
            transform: rotate(45deg) translateY(-2px) !important;
            margin-left: auto !important;
            transition: transform 0.2s !important;
            display: inline-block !important;
            background: transparent !important;
            font-size: 0 !important; line-height: 0 !important; flex-shrink: 0;
        }
        .sidebar-menu > ul > li.show > a.dropdown-toggle::after,
        .sidebar-menu > ul > li.dropdown.show > a.dropdown-toggle::after {
            transform: rotate(225deg) translateY(0) !important;
            border-color: rgba(255,255,255,0.5) !important;
        }
        .sidebar-menu > ul > li > a.no-arrow::after { display: none !important; }

        .sidebar-menu > ul > li > a:hover {
            background: rgba(255,255,255,0.06) !important;
            color: rgba(255,255,255,0.9) !important;
        }
        .sidebar-menu > ul > li > a.active {
            background: rgba(255,255,255,0.1) !important;
            color: #fff !important;
            font-weight: 600 !important;
            box-shadow: inset 3px 0 0 var(--pmb-primary-light) !important;
            padding-left: 14px !important;
        }
        .sidebar-menu > ul > li > a.active > span:first-child { color: var(--pmb-primary-light) !important; }
        .sidebar-menu > ul > li > a.active::after { display: none !important; }

        .sidebar-menu > ul > li.dropdown.show > a,
        .sidebar-menu > ul > li.selected > a {
            background: rgba(255,255,255,0.05) !important;
            color: rgba(255,255,255,0.9) !important;
            font-weight: 500 !important;
        }

        .sidebar-menu .submenu,
        .sidebar-menu .sidebar-submenu {
            background: rgba(0,0,0,0.15) !important;
            border-radius: 6px !important;
            margin: 2px 0 4px 12px !important;
            padding: 4px !important;
            list-style: none !important;
        }
        .sidebar-menu .submenu li a,
        .sidebar-menu .sidebar-submenu ul li a {
            display: flex !important;
            align-items: center !important;
            font-size: 12.5px !important;
            padding: 7px 12px 7px 26px !important;
            color: rgba(255,255,255,0.5) !important;
            border-radius: 5px !important;
            text-decoration: none !important;
            transition: all 0.15s !important;
            position: relative !important;
        }
        .sidebar-menu .submenu li a::before,
        .sidebar-menu .sidebar-submenu ul li a::before {
            content: '';
            position: absolute; left: 12px; top: 50%;
            width: 5px; height: 5px; border-radius: 50%;
            background: rgba(255,255,255,0.25);
            transform: translateY(-50%);
            transition: background 0.15s;
        }
        .sidebar-menu .submenu li a:hover,
        .sidebar-menu .submenu li a.active,
        .sidebar-menu .sidebar-submenu ul li a:hover,
        .sidebar-menu .sidebar-submenu ul li a.active {
            background: rgba(255,255,255,0.07) !important;
            color: rgba(255,255,255,0.9) !important;
        }
        .sidebar-menu .submenu li a.active::before,
        .sidebar-menu .sidebar-submenu ul li a.active::before { background: var(--pmb-primary-light); }

        .menu-block.customscroll::-webkit-scrollbar { width: 4px; }
        .menu-block.customscroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.08); border-radius: 4px; }

        /* ===== HEADER ===== */
        .header {
            background: #fff !important;
            border-bottom: 1px solid var(--pmb-border) !important;
            box-shadow: 0 1px 0 rgba(0,0,0,0.04) !important;
            height: 60px !important;
            display: flex !important;
            align-items: center !important;
            padding: 0 20px !important;
        }
        .header-left {
            display: flex !important; align-items: center !important;
            height: 100% !important; flex: 1 !important; min-width: 0;
            position: static !important;
        }
        .header-right {
            display: flex !important; align-items: center !important;
            height: 100% !important; gap: 8px !important;
            position: static !important; margin-left: auto !important;
        }
        .header-left .menu-icon {
            color: var(--pmb-text-3) !important;
            font-size: 20px !important;
            cursor: pointer; transition: color 0.15s;
            display: inline-flex !important;
            align-items: center !important; justify-content: center !important;
            width: 36px !important; height: 36px !important;
            border-radius: 6px !important;
            margin: 0 !important; padding: 0 !important;
            position: static !important; float: none !important;
        }
        .header-left .menu-icon:hover { color: var(--pmb-text) !important; background: #f1f5f9 !important; }

        .user-info-dropdown { padding: 0 8px !important; }
        .user-info-dropdown .dropdown-toggle {
            color: var(--pmb-text) !important; font-weight: 500 !important;
            display: flex !important; align-items: center !important; gap: 9px !important;
            padding: 6px 12px !important; border-radius: 7px !important;
            border: 1px solid var(--pmb-border) !important;
            background: #fff !important; transition: all 0.15s !important;
        }
        .user-info-dropdown .dropdown-toggle:hover { background: #f8fafc !important; border-color: #cbd5e1 !important; }
        .user-info-dropdown .dropdown-toggle::after { display: none !important; }
        .user-info-dropdown .user-icon {
            width: 30px !important; height: 30px !important; border-radius: 50% !important;
            overflow: hidden !important; border: 2px solid #e2e8f0 !important; margin: 0 !important;
        }
        .user-info-dropdown .user-icon img { width: 100%; height: 100%; object-fit: cover; }
        .user-info-dropdown .user-name { font-size: 13px !important; font-weight: 500 !important; color: var(--pmb-text) !important; }
        .user-info-dropdown .dropdown-menu {
            border: 1px solid var(--pmb-border) !important;
            border-radius: 10px !important;
            box-shadow: 0 8px 24px rgba(0,0,0,0.08) !important;
            padding: 5px !important; margin-top: 6px !important;
        }
        .user-info-dropdown .dropdown-menu .dropdown-item {
            font-size: 13px !important; font-weight: 400 !important;
            padding: 8px 12px !important; border-radius: 6px !important;
            color: var(--pmb-text-2) !important;
            display: flex !important; align-items: center !important; gap: 8px !important;
        }
        .user-info-dropdown .dropdown-menu .dropdown-item:hover { background: #f8fafc !important; color: var(--pmb-text) !important; }

        /* ===== Primary overrides ===== */
        .text-primary, h1.text-primary, h2.text-primary, h3.text-primary,
        h4.text-primary, h5.text-primary, h6.text-primary { color: var(--pmb-primary) !important; }
        .bg-primary { background: var(--pmb-primary) !important; }
        a { color: var(--pmb-primary); }
        a:hover { color: var(--pmb-primary-dark); }

        .btn-primary {
            background: var(--pmb-primary) !important;
            border-color: var(--pmb-primary) !important;
            color: #fff !important; font-weight: 500 !important;
        }
        .btn-primary:hover, .btn-primary:focus, .btn-primary:active,
        .btn-primary:not(:disabled):not(.disabled):active {
            background: var(--pmb-primary-dark) !important;
            border-color: var(--pmb-primary-dark) !important;
            box-shadow: none !important;
        }
        .btn-outline-primary {
            color: var(--pmb-primary) !important; border-color: var(--pmb-primary) !important;
            background: transparent !important;
        }
        .btn-outline-primary:hover { background: var(--pmb-primary) !important; color: #fff !important; }

        .form-control:focus {
            border-color: var(--pmb-primary) !important;
            box-shadow: 0 0 0 3px rgba(13,124,63,0.1) !important;
        }
        .form-control::placeholder { color: #94a3b8 !important; opacity: 1 !important; }
        .form-control.admin-rupiah { text-align: right; font-variant-numeric: tabular-nums; }
        .admin-form-field-label {
            display: inline-flex; align-items: center; gap: 6px;
            font-weight: 600 !important; color: var(--pmb-text-2) !important; margin-bottom: 6px !important;
        }
        .admin-form-required-hint {
            font-size: 11px; font-weight: 600; color: #92400e;
            background: #fef3c7; border: 1px solid #fde68a;
            border-radius: 999px; padding: 1px 8px; line-height: 1.6;
        }
        .form-control.is-invalid,
        .form-control.is-invalid:focus {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 3px rgba(220,53,69,0.1) !important;
        }
        .custom-control-input:checked ~ .custom-control-label::before {
            background-color: var(--pmb-primary) !important;
            border-color: var(--pmb-primary) !important;
        }

        .title h2, .title h4, .page-header h2,
        .pd-ltr-20 > h1, .pd-ltr-20 > h2 {
            color: var(--pmb-text) !important; font-weight: 700 !important; letter-spacing: -0.015em;
        }
        .text-blue { color: var(--pmb-primary) !important; }
        .bg-blue { background: var(--pmb-primary) !important; }
        .border-blue { border-color: var(--pmb-primary) !important; }

        .card-box {
            background: #fff !important;
            border: 1px solid var(--pmb-border) !important;
            box-shadow: 0 1px 2px rgba(0,0,0,0.04) !important;
            border-radius: 10px !important;
        }

        table.dataTable thead th {
            font-weight: 600 !important;
            color: var(--pmb-text-2) !important;
            font-size: 12px !important;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            background: #f8fafc !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: var(--pmb-primary) !important;
            border-color: var(--pmb-primary) !important;
            color: #fff !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #f1f5f9 !important;
            border-color: var(--pmb-border) !important;
            color: var(--pmb-text) !important;
        }

        .badge-primary { background: var(--pmb-primary) !important; }
        .badge-success { background: #16a34a !important; }

        .fixed-footer-container .footer-wrap {
            color: var(--pmb-text-3) !important; font-size: 12.5px !important;
            border-top-color: var(--pmb-border) !important;
        }
        .main-container { padding-bottom: 80px !important; }
        @media (max-width: 1200px) { .fixed-footer-container { left: 0 !important; } }
    </style>

    @stack('styles')

    <style>
        /* ── Global modal scroll + UX ── */
        .modal { overflow-x: hidden !important; overflow-y: auto !important; }
        .modal-backdrop { z-index: 1040 !important; }
        .modal-open .left-side-bar { pointer-events: auto !important; }
        .modal-dialog {
            max-height: calc(100vh - 40px);
            margin-top: 20px; margin-bottom: 20px;
        }
        .modal-dialog.modal-dialog-centered {
            align-items: flex-start !important;
        }
        .modal-content {
            display: flex; flex-direction: column;
            overflow: hidden; max-height: calc(100vh - 40px);
        }
        /* form wrapper inside modal-content must also be flex column */
        .modal-content > form {
            display: flex; flex-direction: column;
            flex: 1 1 auto; min-height: 0; overflow: hidden;
        }
        .modal-header, .modal-footer { flex-shrink: 0; }
        .modal-body {
            flex: 1 1 auto; min-height: 0;
            overflow-y: auto; overflow-x: hidden;
            -webkit-overflow-scrolling: touch;
        }

        /* Header */
        .modal-header { padding: 15px 22px 13px; border-bottom: 1px solid #e9ecef; }
        .modal-title  { font-size: 15px; font-weight: 700; color: #212529; line-height: 1.3; }
        .modal-subtitle { font-size: 12px; color: #6c757d; margin-top: 2px; line-height: 1.4; }

        /* Footer */
        .modal-footer { padding: 11px 22px; background: #fafafa; border-top: 1px solid #e9ecef; }

        /* Form labels inside modals */
        .modal-body label {
            font-size: 13px; font-weight: 600;
            color: #495057; margin-bottom: 4px;
        }
        .modal-body .field-hint {
            font-size: 11.5px; color: #6c757d;
            margin-top: 3px; line-height: 1.4;
        }

        /* Section divider */
        .modal-section { padding-bottom: 16px; margin-bottom: 16px; border-bottom: 1px solid #f0f2f5; }
        .modal-section:last-child { border-bottom: none; padding-bottom: 0; margin-bottom: 0; }
        .modal-section-title {
            font-size: 10.5px; font-weight: 700;
            text-transform: uppercase; letter-spacing: .07em;
            color: #adb5bd; margin-bottom: 12px;
            display: flex; align-items: center; gap: 6px;
        }
        .modal-section-title::after { content: ''; flex: 1; height: 1px; background: #f0f2f5; }

        /* Status / toggle row */
        .modal-toggle-row {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 14px; background: #f8f9fa;
            border-radius: 8px; border: 1px solid #e9ecef;
            cursor: pointer;
        }
        .modal-toggle-row label { margin: 0; cursor: pointer; }
        .modal-toggle-row .toggle-label { font-size: 13px; font-weight: 600; color: #495057; line-height: 1.3; }
        .modal-toggle-row .toggle-sub   { font-size: 11.5px; color: #6c757d; margin-top: 1px; }

        /* Password wrap */
        .modal-pw-wrap { position: relative; }
        .modal-pw-wrap input { padding-right: 40px; }
        .modal-pw-toggle {
            position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
            background: none; border: none; padding: 0; color: #6c757d;
            cursor: pointer; font-size: 16px; line-height: 1;
        }
        .modal-pw-toggle:hover { color: #343a40; }
    </style>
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

            const hasCurrencyKeyword = (name) => {
                if (!name) {
                    return false;
                }

                const keywordPattern = /(biaya|nominal|rupiah|harga|tarif|total|amount)/i;
                return keywordPattern.test(name);
            };

            const formatRupiah = (rawValue) => {
                const digits = String(rawValue || '').replace(/[^\d]/g, '');
                if (!digits) {
                    return '';
                }

                return `Rp ${new Intl.NumberFormat('id-ID').format(Number.parseInt(digits, 10))}`;
            };

            const unformatRupiah = (rawValue) => {
                return String(rawValue || '').replace(/[^\d]/g, '');
            };

            const enhanceRupiahFields = (scope) => {
                const candidates = scope.querySelectorAll('input.form-control');
                candidates.forEach((input) => {
                    const type = (input.getAttribute('type') || 'text').toLowerCase();
                    if (!['number', 'text'].includes(type)) {
                        return;
                    }

                    const fieldName = input.getAttribute('name') || '';
                    if (!hasCurrencyKeyword(fieldName)) {
                        return;
                    }

                    const maxValue = Number.parseFloat(input.getAttribute('max') || '');
                    if (Number.isFinite(maxValue) && maxValue <= 100) {
                        return;
                    }

                    if (input.dataset.enhancedRupiah === 'true') {
                        return;
                    }

                    input.dataset.enhancedRupiah = 'true';
                    input.dataset.originalInputType = type;
                    input.classList.add('admin-rupiah');
                    input.setAttribute('type', 'text');
                    input.setAttribute('inputmode', 'numeric');
                    input.autocomplete = 'off';
                    input.value = formatRupiah(input.value);

                    input.addEventListener('input', function () {
                        const caretAtEnd = this.selectionStart === this.value.length;
                        this.value = formatRupiah(this.value);
                        if (caretAtEnd) {
                            this.setSelectionRange(this.value.length, this.value.length);
                        }
                    });
                });
            };

            const sanitizeRupiahBeforeSubmit = (scope) => {
                const forms = scope.querySelectorAll('form');
                forms.forEach((form) => {
                    if (form.dataset.rupiahSubmitBound === 'true') {
                        return;
                    }

                    form.dataset.rupiahSubmitBound = 'true';
                    form.addEventListener('submit', function () {
                        const rupiahFields = form.querySelectorAll('input[data-enhanced-rupiah="true"]');
                        rupiahFields.forEach((input) => {
                            input.value = unformatRupiah(input.value);
                        });
                    });
                });
            };

            const ensureDatePicker = (scope) => {
                const dateInputs = scope.querySelectorAll('input.form-control[type="date"], input.form-control[data-date-picker="true"]');
                dateInputs.forEach((input) => {
                    if (input.dataset.enhancedDatePicker === 'true') {
                        return;
                    }

                    input.dataset.enhancedDatePicker = 'true';
                    input.dataset.datePicker = 'true';
                    input.classList.add('date-picker');
                    input.setAttribute('autocomplete', 'off');
                    input.setAttribute('inputmode', 'none');
                    input.setAttribute('type', 'text');

                    if (typeof $(input).datepicker === 'function') {
                        $(input).datepicker({
                            language: 'en',
                            autoClose: true,
                            dateFormat: 'yyyy-mm-dd',
                        });
                    }
                });
            };

            const runAdminFormEnhancer = (scope) => {
                enhanceFields(scope);
                ensureDatePicker(scope);
                enhanceRupiahFields(scope);
                sanitizeRupiahBeforeSubmit(scope);
            };

            document.addEventListener('DOMContentLoaded', function () {
                runAdminFormEnhancer(document);

                const modalTargets = document.querySelectorAll('.modal');
                modalTargets.forEach((modal) => {
                    modal.addEventListener('shown.bs.modal', function () {
                        runAdminFormEnhancer(modal);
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
