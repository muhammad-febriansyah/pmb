@php
    $pmb = (object) \App\Models\Setting::cached();
    $regOpen = ($pmb->camaba_registration ?? 'Y') === 'Y';
    $crumbs = [];
    $rname = optional(request()->route())->getName();
    if ($rname) {
        $parts = explode('.', $rname);
        foreach ($parts as $p) {
            if (in_array($p, ['admin', 'index', 'show', 'edit', 'create', 'datatable'])) continue;
            $crumbs[] = ucwords(str_replace(['_', '-'], ' ', $p));
        }
    }
@endphp
<div class="header">
    <div class="header-left">
        <div class="menu-icon dw dw-menu" title="Toggle sidebar"></div>

        <nav class="topbar-crumbs d-none d-md-flex">
            <a href="{{ route('admin.dashboard') }}" class="crumb-home" title="Dashboard">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 11l9-8 9 8v10a1 1 0 0 1-1 1h-5v-7H10v7H5a1 1 0 0 1-1-1z"/>
                </svg>
            </a>
            @foreach ($crumbs as $i => $c)
                <span class="crumb-sep">›</span>
                <span class="crumb {{ $i === count($crumbs) - 1 ? 'crumb-active' : '' }}">{{ $c }}</span>
            @endforeach
        </nav>
    </div>

    <div class="header-right">
        <div class="topbar-period d-none d-xl-inline-flex">
            <span class="dot {{ $regOpen ? 'on' : 'off' }}"></span>
            <span class="lbl">TA {{ (int) ($pmb->tahun_ajaran_aktif ?? date('Y')) }}/{{ (int) ($pmb->tahun_ajaran_aktif ?? date('Y')) + 1 }} · Gel.{{ $pmb->gelombang_aktif ?? 1 }}</span>
        </div>

        <a href="{{ url('/') }}" target="_blank" title="Buka landing page" class="topbar-btn d-none d-lg-inline-flex">
            <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <path d="M2 12h20M12 2a15 15 0 0 1 0 20a15 15 0 0 1 0-20z"/>
            </svg>
            <span>Lihat Situs</span>
        </a>

        <button type="button" class="topbar-icon-btn d-none d-md-inline-flex" title="Notifikasi" aria-label="Notifikasi">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9z"/>
                <path d="M10 21a2 2 0 0 0 4 0"/>
            </svg>
            <span class="badge-dot"></span>
        </button>

        <div class="user-info-dropdown">
            <div class="dropdown">
                <a class="dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="user-icon">
                        <img src="{{ auth()->user()?->picture ? asset('storage/'.auth()->user()->picture) : asset('vendors/images/photo1.jpg') }}" alt="">
                    </span>
                    <span class="user-name-wrap d-none d-sm-flex">
                        <span class="user-name">{{ auth()->user()?->name ?? 'Guest' }}</span>
                        <span class="user-role">{{ auth()->user()?->roles?->first()?->name ?? 'Administrator' }}</span>
                    </span>
                    <svg class="user-caret" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9"/>
                    </svg>
                </a>
                <div class="dropdown-menu dropdown-menu-right">
                    <div class="dd-header">
                        <div class="dd-avatar">
                            <img src="{{ auth()->user()?->picture ? asset('storage/'.auth()->user()->picture) : asset('vendors/images/photo1.jpg') }}" alt="">
                        </div>
                        <div class="dd-meta">
                            <strong>{{ auth()->user()?->name ?? 'Guest' }}</strong>
                            <small>{{ auth()->user()?->email ?? '—' }}</small>
                            <span class="dd-badge">{{ auth()->user()?->roles?->first()?->name ?? 'Administrator' }}</span>
                        </div>
                    </div>
                    <a class="dropdown-item" href="#"><i class="dw dw-user1"></i> Profil Saya</a>
                    <a class="dropdown-item" href="{{ url('/') }}" target="_blank"><i class="dw dw-earth-globe"></i> Buka Landing Page</a>
                    @canany(['setting.update'])
                        <a class="dropdown-item" href="{{ route('admin.setting.index') }}"><i class="dw dw-settings"></i> Pengaturan</a>
                    @endcanany
                    <div class="dd-sep"></div>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline" style="margin:0;">
                        @csrf
                        <button type="submit" class="dropdown-item dd-logout border-0 bg-transparent w-100 text-left">
                            <i class="dw dw-logout"></i> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* ===== Breadcrumb ===== */
    .topbar-crumbs {
        align-items: center;
        gap: 8px;
        padding-left: 14px;
        height: 100%;
        min-width: 0;
    }
    .topbar-crumbs .crumb-home {
        display: inline-flex; align-items: center; justify-content: center;
        width: 32px; height: 32px;
        border-radius: 8px;
        color: var(--pmb-text-3);
        transition: all 0.2s;
        text-decoration: none;
    }
    .topbar-crumbs .crumb-home:hover {
        background: var(--pmb-primary-softer);
        color: var(--pmb-primary);
    }
    .topbar-crumbs .crumb-sep {
        color: var(--pmb-border);
        font-size: 16px; line-height: 1;
        font-weight: 400;
    }
    .topbar-crumbs .crumb {
        font-size: 13.5px; font-weight: 500;
        color: var(--pmb-text-3);
        white-space: nowrap;
    }
    .topbar-crumbs .crumb.crumb-active {
        color: var(--pmb-text);
        font-weight: 600;
    }

    /* ===== Period chip ===== */
    .topbar-period {
        align-items: center;
        gap: 8px;
        height: 38px;
        padding: 0 14px;
        border-radius: 999px;
        background: var(--pmb-primary-softer);
        border: 1px solid var(--pmb-primary-soft);
        line-height: 1;
    }
    .topbar-period .dot {
        width: 8px; height: 8px; border-radius: 50%;
        flex-shrink: 0;
    }
    .topbar-period .dot.on  { background: var(--pmb-primary-light); box-shadow: 0 0 0 3px rgba(22,163,74,0.18); }
    .topbar-period .dot.off { background: #dc2626; box-shadow: 0 0 0 3px rgba(220,38,38,0.16); }
    .topbar-period .lbl {
        font-size: 12.5px; font-weight: 600;
        color: var(--pmb-primary-dark);
        letter-spacing: 0.01em;
        white-space: nowrap;
    }

    /* ===== Topbar text button ===== */
    .topbar-btn {
        align-items: center;
        gap: 7px;
        height: 38px;
        padding: 0 14px;
        border-radius: 999px;
        border: 1px solid var(--pmb-border);
        background: #fff;
        font-size: 13px; font-weight: 500;
        color: var(--pmb-text-2);
        text-decoration: none;
        transition: all 0.2s;
        line-height: 1;
        white-space: nowrap;
    }
    .topbar-btn:hover {
        border-color: var(--pmb-primary);
        color: var(--pmb-primary);
        background: var(--pmb-primary-softer);
        text-decoration: none;
    }

    /* ===== Icon button (bell, etc) ===== */
    .topbar-icon-btn {
        position: relative;
        align-items: center;
        justify-content: center;
        width: 38px; height: 38px;
        background: #fff;
        border: 1px solid var(--pmb-border);
        border-radius: 50%;
        color: var(--pmb-text-2);
        cursor: pointer;
        transition: all 0.2s;
        padding: 0;
        flex-shrink: 0;
    }
    .topbar-icon-btn:hover {
        border-color: var(--pmb-primary);
        background: var(--pmb-primary-softer);
        color: var(--pmb-primary);
    }
    .topbar-icon-btn .badge-dot {
        position: absolute; top: 6px; right: 7px;
        width: 9px; height: 9px;
        border-radius: 50%;
        background: var(--pmb-accent);
        border: 2px solid #fff;
    }

    /* ===== User dropdown ===== */
    .user-info-dropdown {
        padding: 0 !important;
        margin: 0 !important;
        height: 38px !important;
        position: static !important;
        float: none !important;
    }
    .user-info-dropdown .dropdown { height: 100%; }
    .user-info-dropdown .dropdown-toggle {
        display: inline-flex !important;
        align-items: center !important;
        gap: 10px !important;
        height: 100% !important;
        padding: 0 12px 0 5px !important;
        background: #fff !important;
        border: 1px solid var(--pmb-border) !important;
        border-radius: 999px !important;
        color: var(--pmb-text) !important;
        text-decoration: none !important;
        transition: all 0.2s !important;
        line-height: 1 !important;
    }
    .user-info-dropdown .dropdown-toggle::after { display: none !important; }
    .user-info-dropdown .dropdown-toggle:hover {
        border-color: var(--pmb-primary) !important;
        background: var(--pmb-primary-softer) !important;
    }
    .user-info-dropdown .user-icon {
        width: 30px !important; height: 30px !important;
        border-radius: 50% !important;
        overflow: hidden !important;
        border: 0 !important;
        margin: 0 !important;
        flex-shrink: 0;
    }
    .user-info-dropdown .user-icon img { width: 100%; height: 100%; object-fit: cover; }
    .user-info-dropdown .user-name-wrap {
        flex-direction: column;
        align-items: flex-start;
        line-height: 1.15;
        max-width: 160px;
        text-align: left;
    }
    .user-info-dropdown .user-name {
        font-size: 13px !important;
        font-weight: 600 !important;
        color: var(--pmb-text) !important;
        white-space: nowrap; text-overflow: ellipsis; overflow: hidden;
        max-width: 100%;
    }
    .user-info-dropdown .user-role {
        font-size: 10.5px;
        color: var(--pmb-text-3);
        font-weight: 500;
        text-transform: capitalize;
        letter-spacing: 0.02em;
        margin-top: 1px;
    }
    .user-info-dropdown .user-caret {
        color: var(--pmb-text-3);
        flex-shrink: 0;
    }

    /* Dropdown menu */
    .user-info-dropdown .dropdown-menu {
        min-width: 280px !important;
        padding: 8px !important;
        margin-top: 8px !important;
        border: 1px solid var(--pmb-border) !important;
        border-radius: 12px !important;
        box-shadow: 0 12px 32px rgba(13,124,63,0.10) !important;
    }
    .user-info-dropdown .dd-header {
        display: flex; align-items: center; gap: 12px;
        padding: 10px 12px 14px;
        border-bottom: 1px solid var(--pmb-border);
        margin-bottom: 6px;
    }
    .user-info-dropdown .dd-avatar {
        width: 44px; height: 44px;
        border-radius: 50%;
        overflow: hidden;
        border: 2px solid var(--pmb-primary-soft);
        flex-shrink: 0;
    }
    .user-info-dropdown .dd-avatar img { width: 100%; height: 100%; object-fit: cover; }
    .user-info-dropdown .dd-meta { flex: 1; min-width: 0; }
    .user-info-dropdown .dd-meta strong {
        display: block;
        font-size: 14px; font-weight: 600;
        color: var(--pmb-text);
        line-height: 1.2;
        margin-bottom: 2px;
        white-space: nowrap; text-overflow: ellipsis; overflow: hidden;
    }
    .user-info-dropdown .dd-meta small {
        display: block;
        font-size: 12px;
        color: var(--pmb-text-3);
        white-space: nowrap; text-overflow: ellipsis; overflow: hidden;
        margin-bottom: 4px;
    }
    .user-info-dropdown .dd-badge {
        display: inline-block;
        font-size: 10.5px; font-weight: 600;
        padding: 2px 8px;
        background: var(--pmb-primary-soft);
        color: var(--pmb-primary-dark);
        border-radius: 999px;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }
    .user-info-dropdown .dd-sep {
        height: 1px;
        background: var(--pmb-border);
        margin: 6px 8px;
    }
    .user-info-dropdown .dd-logout { color: #dc2626 !important; }
    .user-info-dropdown .dd-logout:hover { background: #fef2f2 !important; color: #dc2626 !important; }
</style>
