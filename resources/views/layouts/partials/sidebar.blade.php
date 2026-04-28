@inject('menuService', 'App\Services\MenuService')

@php
    $menus = $menuService->forUser(auth()->user(), 'admin');
    $pmb = (object) \App\Models\Setting::cached();
@endphp

<div class="left-side-bar">
    <div class="brand-logo">
        <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center text-decoration-none">
            @if (!empty($pmb->logo))
                <img src="{{ asset('storage/settings/' . $pmb->logo) }}" alt="{{ $pmb->web_name ?? 'PMB' }}" class="sidebar-logo">
            @else
                <span style="color:#fff; font-weight:700; font-size:17px; letter-spacing:-0.01em;">{{ $pmb->web_name ?? 'PMB Admin' }}</span>
            @endif
        </a>
        <div class="close-sidebar" data-toggle="left-sidebar-close" style="color:#fff;">
            <i class="ion-close-round"></i>
        </div>
    </div>
    <div class="menu-block customscroll">
        <div class="sidebar-menu">
            <ul id="accordion-menu">
                @foreach ($menus as $menu)
                    @include('layouts.partials.menu-item', ['menu' => $menu])
                @endforeach
            </ul>
        </div>

        <div style="margin: 18px 16px 24px; padding: 14px 14px; background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.08); border-radius: 12px;">
            <div style="font-size: 11px; font-weight: 600; letter-spacing: 0.08em; color: var(--pmb-accent); text-transform: uppercase; margin-bottom: 8px;">
                Periode Aktif
            </div>
            <div style="color: #fff; font-weight: 600; font-size: 14px; line-height: 1.3;">
                TA {{ (int) ($pmb->tahun_ajaran_aktif ?? date('Y')) }}/{{ (int) ($pmb->tahun_ajaran_aktif ?? date('Y')) + 1 }}
            </div>
            <div style="color: rgba(255,255,255,0.65); font-size: 12px; margin-top: 2px;">
                Gelombang ke—{{ $pmb->gelombang_aktif ?? 1 }}
            </div>
            @php($regOpen = ($pmb->camaba_registration ?? 'Y') === 'Y')
            <div style="display:inline-flex; align-items:center; gap:6px; margin-top:10px; padding:4px 10px; border-radius:999px; background: {{ $regOpen ? 'rgba(74,222,128,0.15)' : 'rgba(239,68,68,0.18)' }}; color: {{ $regOpen ? '#4ade80' : '#fca5a5' }}; font-size:11px; font-weight:600; letter-spacing:0.04em;">
                <span style="width:6px; height:6px; border-radius:50%; background:currentColor;"></span>
                {{ $regOpen ? 'Pendaftaran Dibuka' : 'Pendaftaran Ditutup' }}
            </div>
        </div>
    </div>
</div>
