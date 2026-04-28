@extends('layouts.camaba')

@section('title', 'Jadwal Wawancara')

@push('styles')
<style>
    .info-header { margin-bottom: 20px; }
    .info-header h2 { font-size: 20px; font-weight: 700; color: var(--pmb-text); margin: 0 0 4px; }
    .info-header .step-pill {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 2px 10px; border-radius: 5px; font-size: 11.5px; font-weight: 500;
        background: #f1f5f9; color: var(--pmb-text-3); border: 1px solid var(--pmb-border);
    }
    .info-card { background: #fff; border: 1px solid var(--pmb-border); border-radius: 10px; overflow: hidden; margin-bottom: 16px; }
    .status-block {
        display: flex; align-items: flex-start; gap: 14px;
        padding: 20px 24px;
    }
    .status-block.pending  { border-left: 4px solid #d97706; }
    .status-block.success  { border-left: 4px solid #16a34a; }
    .status-block.info     { border-left: 4px solid #0d7c3f; }
    .status-icon {
        width: 44px; height: 44px; border-radius: 10px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center; font-size: 20px;
    }
    .status-block.pending .status-icon { background: #fffbeb; color: #d97706; }
    .status-block.success .status-icon { background: #f0fdf4; color: #16a34a; }
    .status-block.info    .status-icon { background: #f0fdf4; color: #0d7c3f; }
    .status-body .stitle { font-size: 15px; font-weight: 700; margin: 0 0 4px; color: var(--pmb-text); }
    .status-body p { margin: 0; font-size: 13.5px; color: var(--pmb-text-2); line-height: 1.55; }

    .data-section { padding: 20px 24px; border-top: 1px solid var(--pmb-border); }
    .data-section h5 { font-size: 13px; font-weight: 600; color: var(--pmb-text-3); text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 14px; }
    .data-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; }
    @media (max-width: 575px) { .data-grid { grid-template-columns: 1fr; } }
    .data-field label { font-size: 11.5px; color: var(--pmb-text-3); display: block; margin-bottom: 3px; }
    .data-field strong { font-size: 14px; color: var(--pmb-text); }
    .data-field .big-val { font-size: 18px; font-weight: 700; color: var(--pmb-text); }

    .via-badge {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 3px 10px; border-radius: 5px; font-size: 12px; font-weight: 600;
        background: #f1f5f9; color: #475569; border: 1px solid var(--pmb-border);
    }
    .via-badge.online  { background: #eff6ff; color: #2563eb; border-color: #bfdbfe; }
    .via-badge.offline { background: #f8fafc; color: #475569; border-color: #e2e8f0; }

    .note-box {
        display: flex; gap: 12px; padding: 14px 18px;
        border-top: 1px solid var(--pmb-border); background: #f8fafc;
    }
    .note-box i { font-size: 16px; flex-shrink: 0; margin-top: 2px; color: #64748b; }
    .note-box.warning { background: #fffbeb; }
    .note-box.warning i { color: #d97706; }
    .note-box p { margin: 0; font-size: 13px; color: var(--pmb-text-2); line-height: 1.55; }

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
<div class="info-header">
    <h2>Jadwal Wawancara</h2>
    <span class="step-pill"><i class="dw dw-layers"></i> Tahap 5 dari 7</span>
</div>

@if (! $wawancara)
    <div class="info-card">
        <div class="status-block pending">
            <div class="status-icon"><i class="dw dw-wall-clock"></i></div>
            <div class="status-body">
                <div class="stitle">Belum Ada Jadwal</div>
                <p>Panitia akan menjadwalkan wawancara setelah Anda lulus tahap Tes TPA. Pantau halaman ini dan email Anda secara berkala.</p>
            </div>
        </div>
    </div>

@elseif ($wawancara->selesai)
    <div class="info-card">
        <div class="status-block success">
            <div class="status-icon"><i class="dw dw-check"></i></div>
            <div class="status-body">
                <div class="stitle">Wawancara Selesai</div>
                <p>Terima kasih atas partisipasi Anda. Pantau pengumuman hasil seleksi di tahap berikutnya.</p>
            </div>
        </div>
        <div class="data-section">
            <h5>Detail Wawancara</h5>
            <div class="data-grid">
                <div class="data-field">
                    <label>Tanggal</label>
                    <strong>{{ $wawancara->jadwal_tanggal?->format('d M Y') ?? '-' }}</strong>
                </div>
                <div class="data-field">
                    <label>Via</label>
                    <strong>{{ $wawancara->via }}</strong>
                </div>
                <div class="data-field">
                    <label>Tanggal Penilaian</label>
                    <strong>{{ $wawancara->tanggal_penilaian?->format('d M Y') ?? '-' }}</strong>
                </div>
                <div class="data-field">
                    <label>Penilai</label>
                    <strong>{{ $wawancara->userPenilai?->name ?? '-' }}</strong>
                </div>
            </div>
        </div>
    </div>

@else
    <div class="info-card">
        <div class="status-block info">
            <div class="status-icon"><i class="dw dw-calendar1"></i></div>
            <div class="status-body">
                <div class="stitle">Jadwal Wawancara Tersedia</div>
                <p>Anda sudah dijadwalkan untuk wawancara. Pastikan hadir tepat waktu sesuai detail di bawah.</p>
            </div>
        </div>
        <div class="data-section">
            <h5>Detail Jadwal</h5>
            <div class="data-grid">
                <div class="data-field">
                    <label>Tanggal</label>
                    <div class="big-val">{{ $wawancara->jadwal_tanggal?->format('l, d F Y') ?? '-' }}</div>
                </div>
                <div class="data-field">
                    <label>Via</label>
                    @php $viaLower = strtolower($wawancara->via ?? ''); @endphp
                    <span class="via-badge {{ $viaLower }}">
                        <i class="dw {{ $viaLower === 'online' ? 'dw-laptop' : 'dw-building' }}"></i>
                        {{ $wawancara->via }}
                    </span>
                </div>
            </div>
        </div>
        @if ($wawancara->via === 'OFFLINE')
            <div class="note-box warning">
                <i class="dw dw-information"></i>
                <p>Wawancara dilaksanakan offline. Datang ke kampus pada hari yang dijadwalkan dengan membawa dokumen identitas.</p>
            </div>
        @else
            <div class="note-box">
                <i class="dw dw-information"></i>
                <p>Wawancara via online. Link/aplikasi konferensi akan diinfokan oleh panitia melalui email atau WhatsApp Anda.</p>
            </div>
        @endif
    </div>
@endif

<a href="{{ route('camaba.dashboard') }}" class="btn-back-link">
    <i class="dw dw-left-arrow1" style="font-size:12px;"></i> Kembali ke Dashboard
</a>
@endsection
