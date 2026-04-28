@extends('layouts.camaba')

@section('title', 'Hasil Tes TPA')

@push('styles')
<style>
    .hasil-card {
        background: #fff; border: 1px solid var(--pmb-border); border-radius: 10px;
        overflow: hidden; margin-bottom: 16px;
    }
    .hasil-header {
        padding: 24px; border-bottom: 1px solid var(--pmb-border);
        display: flex; align-items: center; gap: 16px;
    }
    .hasil-header.lulus  { border-left: 4px solid #16a34a; }
    .hasil-header.gagal  { border-left: 4px solid #d97706; }
    .hasil-icon {
        width: 48px; height: 48px; border-radius: 10px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center; font-size: 22px;
    }
    .hasil-header.lulus .hasil-icon { background: #f0fdf4; color: #16a34a; }
    .hasil-header.gagal  .hasil-icon { background: #fffbeb; color: #d97706; }
    .hasil-title { font-size: 18px; font-weight: 700; color: var(--pmb-text); margin: 0 0 3px; }
    .hasil-sub   { font-size: 13px; color: var(--pmb-text-3); margin: 0; }

    .stat-strip {
        display: grid; grid-template-columns: repeat(4, 1fr); gap: 0;
        border-bottom: 1px solid var(--pmb-border);
    }
    @media (max-width: 575px) { .stat-strip { grid-template-columns: repeat(2, 1fr); } }
    .stat-cell {
        padding: 16px 20px; border-right: 1px solid var(--pmb-border); text-align: center;
    }
    .stat-cell:last-child { border-right: none; }
    .stat-cell .sv { font-size: 22px; font-weight: 700; color: var(--pmb-text); line-height: 1; }
    .stat-cell .sl { font-size: 11.5px; color: #94a3b8; margin-top: 3px; }
    .sv.lulus { color: #16a34a; }
    .sv.gagal  { color: #d97706; }

    .note-block {
        display: flex; gap: 12px; padding: 16px 20px;
        border-top: 1px solid var(--pmb-border);
    }
    .note-block.info    { background: #f8fafc; }
    .note-block.warning { background: #fffbeb; }
    .note-block i { font-size: 16px; flex-shrink: 0; margin-top: 2px; color: #64748b; }
    .note-block.info i { color: #64748b; }
    .note-block.warning i { color: #d97706; }
    .note-block p { margin: 0; font-size: 13px; color: var(--pmb-text-2); line-height: 1.55; }

    .meta-row {
        padding: 14px 20px;
        font-size: 12.5px; color: var(--pmb-text-3);
        border-top: 1px solid var(--pmb-border);
    }

    .btn-back-link {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 8px 18px; border-radius: 7px; font-size: 13px; font-weight: 500;
        background: #fff; color: var(--pmb-text-2); border: 1px solid var(--pmb-border);
        text-decoration: none; transition: all 0.15s;
    }
    .btn-back-link:hover { border-color: #94a3b8; color: var(--pmb-text); }
</style>
@endpush

@section('content')
<div class="title pb-20">
    <h2 class="h4 mb-0">Hasil Tes TPA</h2>
</div>

<div class="hasil-card">
    <div class="hasil-header {{ $lulus ? 'lulus' : 'gagal' }}">
        <div class="hasil-icon">
            <i class="dw {{ $lulus ? 'dw-check' : 'dw-warning' }}"></i>
        </div>
        <div>
            <div class="hasil-title">{{ $lulus ? 'Selamat, Anda Lulus TPA!' : 'Tes TPA Selesai' }}</div>
            <div class="hasil-sub">{{ $lulus ? 'Nilai Anda mencapai batas kelulusan' : 'Nilai Anda di bawah batas minimal kelulusan' }}</div>
        </div>
    </div>

    <div class="stat-strip">
        <div class="stat-cell">
            <div class="sv {{ $lulus ? 'lulus' : 'gagal' }}">{{ rtrim(rtrim((string) $attempt->nilai_bobot, '0'), '.') }}</div>
            <div class="sl">Nilai Bobot</div>
        </div>
        <div class="stat-cell">
            <div class="sv">{{ rtrim(rtrim((string) $attempt->nilai, '0'), '.') }}</div>
            <div class="sl">Nilai Mentah</div>
        </div>
        <div class="stat-cell">
            <div class="sv">{{ $attempt->jml_benar }} <span style="font-size:14px; color:#94a3b8;">/ {{ $jumlahSoal }}</span></div>
            <div class="sl">Benar / Total</div>
        </div>
        <div class="stat-cell">
            <div class="sv" style="font-size:14px; margin-top:4px;">
                @if ($lulus)
                    <span style="color:#16a34a; font-weight:700;">LULUS</span>
                @else
                    <span style="color:#d97706; font-weight:700;">TIDAK LULUS</span>
                @endif
            </div>
            <div class="sl">Status</div>
        </div>
    </div>

    <div class="meta-row">
        Nilai minimal kelulusan: <strong style="color:var(--pmb-text);">{{ rtrim(rtrim((string) $setting->nilai_minimal, '0'), '.') }}</strong>
        &nbsp;&middot;&nbsp;
        Selesai: <strong style="color:var(--pmb-text);">{{ $attempt->tgl_selesai?->format('d M Y, H:i') }}</strong>
    </div>

    @if ($lulus)
        <div class="note-block info">
            <i class="dw dw-information"></i>
            <p><strong>Langkah selanjutnya:</strong> Pantau jadwal wawancara di dashboard. Panitia akan menjadwalkan setelah Anda lulus TPA.</p>
        </div>
    @else
        <div class="note-block warning">
            <i class="dw dw-information"></i>
            <p>Nilai Anda di bawah ambang minimal. Hubungi panitia untuk informasi lebih lanjut tentang opsi selanjutnya.</p>
        </div>
    @endif
</div>

<a href="{{ route('camaba.dashboard') }}" class="btn-back-link">
    <i class="dw dw-left-arrow1" style="font-size:12px;"></i> Kembali ke Dashboard
</a>
@endsection
