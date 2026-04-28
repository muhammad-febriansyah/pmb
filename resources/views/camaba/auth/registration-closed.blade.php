@extends('layouts.auth-camaba')

@section('title', 'Pendaftaran Ditutup')

@section('brand-title')
    Periode pendaftaran <em>sedang ditutup</em>.
@endsection

@section('brand-lead')
    Jangan khawatir — pantau terus situs ini atau hubungi panitia untuk informasi gelombang berikutnya. Anda yang sudah punya akun tetap bisa masuk untuk melanjutkan proses.
@endsection

@push('styles')
<style>
    .closed-icon {
        width: 72px; height: 72px;
        background: var(--warning-bg);
        color: var(--warning-text);
        border-radius: 18px;
        display: flex; align-items: center; justify-content: center;
        font-size: 32px;
        margin-bottom: 22px;
    }
    .closed-info {
        background: var(--bg-soft);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 6px 18px;
        margin: 22px 0;
    }
    .closed-info-row {
        display: flex; justify-content: space-between; align-items: center;
        gap: 12px;
        padding: 14px 0;
        font-size: 14px;
    }
    .closed-info-row + .closed-info-row { border-top: 1px solid var(--border); }
    .closed-info-row .l {
        display: inline-flex; align-items: center; gap: 8px;
        color: var(--text-3); font-size: 13px;
    }
    .closed-info-row .l .icon { font-size: 16px; color: var(--text-2); }
    .closed-info-row strong { color: var(--text); font-weight: 600; }
    .closed-info-row a { color: var(--primary); }
    .closed-info-row a:hover { text-decoration: underline; }
</style>
@endpush

@section('form')
    <div class="closed-icon">
        <svg class="icon"><use href="#i-clock"/></svg>
    </div>

    <div class="af-head">
        <span class="af-eyebrow" style="background:var(--warning-bg); color:var(--warning-text);">Status: Ditutup</span>
        <h1 class="af-title">Pendaftaran sedang ditutup</h1>
        <p class="af-sub">
            Pendaftaran calon mahasiswa baru saat ini sedang tidak menerima pendaftar baru.
            Silakan hubungi panitia untuk mengetahui kapan periode berikutnya akan dibuka.
        </p>
    </div>

    @if ($panitiaWa || $panitiaEmail)
        <div class="closed-info">
            @if ($panitiaWa)
                <div class="closed-info-row">
                    <span class="l">
                        <svg class="icon"><use href="#i-message"/></svg>
                        WhatsApp Panitia
                    </span>
                    <strong><a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $panitiaWa) }}" target="_blank">{{ $panitiaWa }}</a></strong>
                </div>
            @endif
            @if ($panitiaEmail)
                <div class="closed-info-row">
                    <span class="l">
                        <svg class="icon"><use href="#i-mail"/></svg>
                        Email Panitia
                    </span>
                    <strong><a href="mailto:{{ $panitiaEmail }}">{{ $panitiaEmail }}</a></strong>
                </div>
            @endif
        </div>
    @endif

    <a href="{{ route('camaba.login') }}" class="btn btn-primary btn-block">
        Sudah Punya Akun? Masuk
        <svg class="icon icon-arrow-r"><use href="#i-arrow-r"/></svg>
    </a>

    <a href="{{ url('/') }}" class="btn btn-ghost btn-block" style="margin-top:10px;">
        <svg class="icon"><use href="#i-home"/></svg>
        Kembali ke Beranda
    </a>
@endsection
