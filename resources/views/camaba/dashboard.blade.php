@extends('layouts.camaba')

@section('title', 'Dashboard')

@push('styles')
<style>
    /* ── Hero card — clean white ── */
    .hero-card {
        background: #fff; border: 1px solid var(--pmb-border);
        border-radius: 10px; padding: 24px 28px; margin-bottom: 20px;
        border-left: 4px solid var(--pmb-primary);
    }
    .hero-top { display: flex; align-items: flex-start; gap: 16px; flex-wrap: wrap; }
    .hero-avatar {
        width: 46px; height: 46px; border-radius: 10px;
        background: #334155; color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px; font-weight: 700; flex-shrink: 0;
    }
    .hero-info { flex: 1; min-width: 0; }
    .hero-info .greeting { font-size: 12.5px; color: var(--pmb-text-3); margin-bottom: 2px; }
    .hero-info .name { font-size: 18px; font-weight: 700; color: var(--pmb-text); line-height: 1.3; margin-bottom: 6px; word-break: break-word; }
    .hero-info .meta-row { display: flex; flex-wrap: wrap; gap: 12px; font-size: 12.5px; color: var(--pmb-text-3); }
    .hero-info .meta-row span { display: flex; align-items: center; gap: 4px; }
    .hero-badges { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 14px; }
    .hero-badge {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 3px 10px; border-radius: 5px; font-size: 12px; font-weight: 500;
        background: #f1f5f9; color: var(--pmb-text-2); border: 1px solid var(--pmb-border);
    }
    .hero-badge.aktif   { background: #f0fdf4; color: #16a34a; border-color: #bbf7d0; }
    .hero-badge.pending { background: #fffbeb; color: #d97706; border-color: #fde68a; }
    .hero-actions { margin-top: 16px; display: flex; gap: 8px; flex-wrap: wrap; }
    .btn-hero {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 7px 16px; border-radius: 7px; font-size: 13px; font-weight: 500;
        border: none; cursor: pointer; text-decoration: none; transition: all 0.15s;
    }
    .btn-hero-outline { background: #fff; color: var(--pmb-text-2); border: 1px solid var(--pmb-border); }
    .btn-hero-outline:hover { border-color: var(--pmb-primary); color: var(--pmb-primary); background: #fff; }

    /* ── Progress bar ── */
    .progress-section {
        background: #fff; border: 1px solid var(--pmb-border);
        border-radius: 10px; padding: 18px 22px; margin-bottom: 20px;
    }
    .progress-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
    .progress-header .label { font-size: 13px; font-weight: 600; color: var(--pmb-text); }
    .progress-header .count { font-size: 12.5px; color: var(--pmb-text-3); }
    .progress-track { height: 6px; background: #f1f5f9; border-radius: 999px; overflow: hidden; }
    .progress-fill { height: 100%; background: var(--pmb-primary); border-radius: 999px; transition: width 0.4s ease; }
    .progress-steps { display: flex; justify-content: space-between; margin-top: 8px; }
    .progress-steps span { font-size: 11px; color: #94a3b8; }

    /* ── Step list ── */
    .step-section-title {
        font-size: 13.5px; font-weight: 600; color: var(--pmb-text-3);
        text-transform: uppercase; letter-spacing: 0.05em;
        margin-bottom: 12px; display: flex; align-items: center; gap: 8px;
    }
    .step-section-title::after { content: ''; flex: 1; height: 1px; background: var(--pmb-border); }

    .steps-wrap { display: flex; flex-direction: column; gap: 6px; }
    .step-item {
        display: flex; gap: 14px; align-items: flex-start;
        background: #fff; border: 1px solid var(--pmb-border);
        border-radius: 8px; padding: 14px 18px;
    }
    .step-item.done    { border-left: 3px solid var(--pmb-primary); }
    .step-item.active  { border-left: 3px solid #d97706; background: #fffcf0; }
    .step-item.upcoming { opacity: 0.6; }

    .step-icon {
        width: 36px; height: 36px; border-radius: 8px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        font-size: 14px; font-weight: 700; margin-top: 1px;
        background: #f1f5f9; color: #94a3b8; border: 1px solid #e2e8f0;
    }
    .step-item.done   .step-icon { background: #f0fdf4; color: var(--pmb-primary); border-color: #bbf7d0; }
    .step-item.active .step-icon { background: #fffbeb; color: #d97706; border-color: #fde68a; }

    .step-body { flex: 1; min-width: 0; }
    .step-body-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; flex-wrap: wrap; }
    .step-title { font-size: 14px; font-weight: 600; color: var(--pmb-text); margin: 0 0 3px; line-height: 1.3; }
    .step-item.done .step-title { color: var(--pmb-primary); }
    .step-desc { font-size: 12.5px; color: var(--pmb-text-2); line-height: 1.55; margin: 0; }
    .step-status-badge {
        display: inline-flex; align-items: center; gap: 4px; padding: 2px 9px;
        border-radius: 5px; font-size: 11px; font-weight: 600; white-space: nowrap; flex-shrink: 0;
        border: 1px solid;
    }
    .step-status-badge.done   { background: #f0fdf4; color: #16a34a; border-color: #bbf7d0; }
    .step-status-badge.active { background: #fffbeb; color: #d97706; border-color: #fde68a; }
    .step-cta { margin-top: 10px; }
    .btn-step-action {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 8px 18px; border-radius: 7px; font-size: 13px; font-weight: 500;
        background: var(--pmb-primary); color: #fff; border: none;
        text-decoration: none; transition: background 0.15s; cursor: pointer;
    }
    .btn-step-action:hover { background: var(--pmb-primary-dark); color: #fff; }

    @media (max-width: 575px) {
        .hero-card { padding: 18px 18px; }
        .hero-info .name { font-size: 16px; }
        .step-item { padding: 12px 14px; }
    }
</style>
@endpush

@section('content')
@php
    $doneCount   = collect($tahapan)->where('status', 'done')->count();
    $totalSteps  = count($tahapan);
    $pct         = $totalSteps > 0 ? round(($doneCount / $totalSteps) * 100) : 0;
    $initial     = strtoupper(mb_substr($mhs->nama_lengkap, 0, 1));
@endphp

{{-- ── Hero card ── --}}
<div class="hero-card">
    <div class="hero-top">
        <div class="hero-avatar">{{ $initial }}</div>
        <div class="hero-info">
            <div class="greeting">Selamat datang,</div>
            <div class="name">{{ $mhs->nama_lengkap }}</div>
            <div class="meta-row">
                @if ($mhs->no_peserta)
                    <span><i class="dw dw-id-card"></i> {{ $mhs->no_peserta }}</span>
                @endif
                @if ($mhs->tahun_ajaran)
                    <span><i class="dw dw-calendar1"></i> TA {{ $mhs->tahun_ajaran }}/{{ $mhs->tahun_ajaran + 1 }}</span>
                @endif
            </div>
        </div>
    </div>
    <div class="hero-badges">
        @if ($mhs->jenjangStudi)
            <span class="hero-badge"><i class="dw dw-certificate"></i> {{ $mhs->jenjangStudi->nama }}</span>
        @endif
        @if ($mhs->jalurPendaftaran)
            <span class="hero-badge"><i class="dw dw-tag"></i> {{ $mhs->jalurPendaftaran->nama }}</span>
        @endif
        @if ($mhs->tgl_konfirmasi_akun)
            <span class="hero-badge aktif"><i class="dw dw-check"></i> Akun Aktif</span>
        @else
            <span class="hero-badge pending"><i class="dw dw-watch"></i> Menunggu Aktivasi</span>
        @endif
    </div>
    @if ($mhs->tgl_konfirmasi_akun)
        <div class="hero-actions">
            <a href="{{ route('camaba.kartu') }}" target="_blank" class="btn-hero btn-hero-outline">
                <i class="dw dw-print"></i> Cetak Kartu Peserta
            </a>
        </div>
    @endif
</div>

{{-- ── Progress ── --}}
<div class="progress-section">
    <div class="progress-header">
        <span class="label"><i class="dw dw-pie-chart mr-1" style="color:var(--pmb-primary)"></i> Progress Pendaftaran</span>
        <span class="count"><strong style="color:var(--pmb-primary)">{{ $doneCount }}</strong> / {{ $totalSteps }} tahap selesai</span>
    </div>
    <div class="progress-track">
        <div class="progress-fill" style="width:{{ $pct }}%"></div>
    </div>
    <div class="progress-steps">
        <span>Buat Akun</span>
        <span>Verifikasi Berkas</span>
    </div>
</div>

{{-- ── Step timeline ── --}}
<div class="step-section-title">Alur Pendaftaran</div>
<div class="steps-wrap">
    @foreach ($tahapan as $t)
        <div class="step-item {{ $t['status'] }}">
            <div class="step-icon">
                @if ($t['status'] === 'done')
                    <i class="dw dw-check"></i>
                @else
                    {{ $t['nomor'] }}
                @endif
            </div>
            <div class="step-body">
                <div class="step-body-top">
                    <h5 class="step-title">{{ $t['judul'] }}</h5>
                    @if ($t['status'] === 'done')
                        <span class="step-status-badge done"><i class="dw dw-check"></i> Selesai</span>
                    @elseif ($t['status'] === 'active')
                        <span class="step-status-badge active">▶ Aktif Sekarang</span>
                    @endif
                </div>
                <p class="step-desc">{!! $t['deskripsi'] !!}</p>
                @if (! empty($t['action_label']) && ! empty($t['action_url']))
                    <div class="step-cta">
                        <a href="{{ $t['action_url'] }}" class="btn-step-action">
                            {{ $t['action_label'] }} <i class="dw dw-right-arrow"></i>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    @endforeach
</div>
@endsection
