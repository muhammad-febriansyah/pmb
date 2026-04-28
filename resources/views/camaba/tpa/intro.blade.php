@extends('layouts.camaba')

@section('title', 'Tes TPA — Petunjuk')

@push('styles')
<style>
    .tpa-hero {
        background: #fff; border: 1px solid var(--pmb-border);
        border-left: 4px solid var(--pmb-primary);
        border-radius: 10px; padding: 24px 28px; margin-bottom: 24px;
    }
    .tpa-hero-badge {
        display: inline-flex; align-items: center; gap: 6px;
        background: #f1f5f9; border: 1px solid var(--pmb-border);
        color: var(--pmb-text-3); border-radius: 5px; padding: 3px 12px;
        font-size: 11.5px; font-weight: 600; margin-bottom: 12px;
        letter-spacing: 0.04em;
    }
    .tpa-hero h2 {
        font-size: 22px; font-weight: 700; color: var(--pmb-text);
        margin: 0 0 6px; letter-spacing: -0.01em;
    }
    .tpa-hero p { color: var(--pmb-text-3); font-size: 13.5px; margin: 0; }

    .tpa-stats {
        display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px;
        margin-bottom: 20px;
    }
    .tpa-stat {
        background: #fff; border: 1px solid var(--pmb-border);
        border-radius: 8px; padding: 16px 12px;
        display: flex; flex-direction: column; align-items: center; gap: 8px;
    }
    .tpa-stat-icon {
        width: 40px; height: 40px; border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 18px; background: #f1f5f9; color: #64748b;
    }
    .tpa-stat-value { font-size: 24px; font-weight: 700; color: var(--pmb-text); line-height: 1; }
    .tpa-stat-label { font-size: 12px; color: var(--pmb-text-3); font-weight: 500; text-align: center; }

    .petunjuk-card {
        background: #fff; border: 1px solid var(--pmb-border);
        border-radius: 8px; overflow: hidden; margin-bottom: 16px;
    }
    .petunjuk-header {
        display: flex; align-items: center; gap: 10px;
        padding: 12px 18px; border-bottom: 1px solid var(--pmb-border);
        background: #f8fafc;
    }
    .petunjuk-header .ph-icon {
        width: 28px; height: 28px; border-radius: 6px;
        background: #f1f5f9; color: #64748b;
        display: flex; align-items: center; justify-content: center; font-size: 14px;
    }
    .petunjuk-header h6 { margin: 0; font-size: 13px; font-weight: 600; color: var(--pmb-text); }
    .petunjuk-body { padding: 18px; }
    .petunjuk-item {
        display: flex; gap: 12px; align-items: flex-start;
        padding: 10px 0; border-bottom: 1px solid #f8fafc;
    }
    .petunjuk-item:last-child { border-bottom: none; padding-bottom: 0; }
    .petunjuk-num {
        width: 22px; height: 22px; border-radius: 5px; flex-shrink: 0;
        background: #f1f5f9; color: #64748b;
        font-size: 11px; font-weight: 700;
        display: flex; align-items: center; justify-content: center;
        margin-top: 2px;
    }
    .petunjuk-text { font-size: 13px; color: var(--pmb-text-2); line-height: 1.6; }
    .petunjuk-text strong { color: var(--pmb-text); }

    .tpa-warning {
        display: flex; gap: 12px; align-items: flex-start;
        background: #fffbeb; border: 1px solid #fde68a;
        border-radius: 8px; padding: 12px 16px; margin-bottom: 16px;
    }
    .tpa-warning .tw-icon { font-size: 18px; color: #d97706; flex-shrink: 0; margin-top: 2px; }
    .tpa-warning p { margin: 0; font-size: 13px; color: #92400e; line-height: 1.5; }

    .tpa-closed {
        display: flex; gap: 12px; align-items: flex-start;
        background: #fef2f2; border: 1px solid #fecaca;
        border-radius: 8px; padding: 12px 16px; margin-bottom: 16px;
    }
    .tpa-closed .tc-icon { font-size: 18px; color: #dc2626; flex-shrink: 0; margin-top: 2px; }
    .tpa-closed p { margin: 0; font-size: 13px; color: #991b1b; line-height: 1.5; }

    .tpa-actions {
        display: flex; justify-content: space-between; align-items: center;
        padding-top: 16px; border-top: 1px solid var(--pmb-border);
        gap: 12px;
    }
    .btn-tpa-back {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 8px 18px; border-radius: 7px;
        background: #fff; color: var(--pmb-text-2);
        font-size: 13px; font-weight: 500;
        border: 1px solid var(--pmb-border); text-decoration: none;
        transition: all 0.15s;
    }
    .btn-tpa-back:hover { border-color: #94a3b8; color: var(--pmb-text); text-decoration: none; }
    .btn-tpa-start {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 10px 26px; border-radius: 7px;
        background: var(--pmb-primary); color: #fff;
        font-size: 14px; font-weight: 600; border: none; cursor: pointer;
        transition: background 0.15s;
    }
    .btn-tpa-start:hover:not(:disabled) { background: var(--pmb-primary-dark); }
    .btn-tpa-start:disabled { opacity: 0.45; cursor: not-allowed; }
    @media (max-width: 575px) {
        .tpa-stats { gap: 8px; }
        .tpa-stat { padding: 12px 8px; }
        .tpa-stat-value { font-size: 20px; }
        .tpa-hero { padding: 18px 18px; }
        .tpa-hero h2 { font-size: 18px; }
    }
</style>
@endpush

@section('content')
    {{-- Hero --}}
    <div class="tpa-hero">
        <div class="tpa-hero-badge">
            <i class="dw dw-checked"></i> Tahap 4 dari 7
        </div>
        <h2>Tes Potensi Akademik (TPA)</h2>
        <p>Kerjakan tes secara online &mdash; baca petunjuk dengan seksama sebelum memulai</p>
    </div>

    {{-- Stats --}}
    <div class="tpa-stats">
        <div class="tpa-stat">
            <div class="tpa-stat-icon green">
                <i class="dw dw-edit"></i>
            </div>
            <div class="tpa-stat-value">{{ $setting->jumlah_soal }}</div>
            <div class="tpa-stat-label">Jumlah Soal</div>
        </div>
        <div class="tpa-stat">
            <div class="tpa-stat-icon">
                <i class="dw dw-wall-clock"></i>
            </div>
            <div class="tpa-stat-value">{{ $setting->durasi_menit }}<span style="font-size:16px; font-weight:600; color:var(--pmb-text-3);"> mnt</span></div>
            <div class="tpa-stat-label">Durasi Pengerjaan</div>
        </div>
        <div class="tpa-stat">
            <div class="tpa-stat-icon">
                <i class="dw dw-star-1"></i>
            </div>
            <div class="tpa-stat-value">{{ rtrim(rtrim((string) $setting->nilai_minimal, '0'), '.') }}</div>
            <div class="tpa-stat-label">Nilai Minimal Lulus</div>
        </div>
    </div>

    {{-- Petunjuk --}}
    <div class="petunjuk-card">
        <div class="petunjuk-header">
            <div class="ph-icon"><i class="dw dw-information"></i></div>
            <h6>Petunjuk Pengerjaan</h6>
        </div>
        <div class="petunjuk-body">
            @if ($setting->info)
                <div style="font-size:13.5px; color:var(--pmb-text-2); line-height:1.7;">
                    {!! nl2br(e($setting->info)) !!}
                </div>
            @else
                @php
                    $petunjuk = [
                        'Soal akan ditampilkan satu halaman penuh, Anda dapat menggulir dan memilih jawaban.',
                        'Timer akan berjalan otomatis setelah Anda menekan tombol "Mulai Tes".',
                        'Jawaban tersimpan otomatis setiap kali Anda memilih opsi.',
                        'Jika waktu habis sebelum Anda menekan "Selesaikan", jawaban yang sudah ada akan otomatis disimpan.',
                        ['text' => 'Anda hanya bisa mengerjakan tes <strong>satu kali</strong> — pastikan Anda benar-benar siap sebelum memulai.', 'raw' => true],
                    ];
                @endphp
                @foreach ($petunjuk as $i => $p)
                    <div class="petunjuk-item">
                        <div class="petunjuk-num">{{ $i + 1 }}</div>
                        <div class="petunjuk-text">
                            @if (is_array($p))
                                {!! $p['text'] !!}
                            @else
                                {{ $p }}
                            @endif
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    {{-- Warnings --}}
    @if ($soalAktif < $setting->jumlah_soal)
        <div class="tpa-warning">
            <div class="tw-icon"><i class="dw dw-warning"></i></div>
            <p>Bank soal aktif saat ini hanya <strong>{{ $soalAktif }} soal</strong> (dibutuhkan {{ $setting->jumlah_soal }}). Hubungi panitia jika Anda ingin tetap memulai tes.</p>
        </div>
    @endif

    @if (! $setting->aktif)
        <div class="tpa-closed">
            <div class="tc-icon"><i class="dw dw-cancel"></i></div>
            <p><strong>Tes TPA sedang ditutup oleh panitia.</strong> Silakan coba lagi nanti atau hubungi panitia untuk informasi lebih lanjut.</p>
        </div>
    @endif

    {{-- Actions --}}
    <div class="tpa-actions">
        <a href="{{ route('camaba.dashboard') }}" class="btn-tpa-back">
            <i class="dw dw-left-arrow1" style="font-size:12px;"></i> Kembali
        </a>
        <form action="{{ route('camaba.tpa.start') }}" method="POST" id="form-mulai" class="m-0">
            @csrf
            <button type="submit" class="btn-tpa-start" {{ $setting->aktif ? '' : 'disabled' }}>
                Mulai Tes Sekarang
                <i class="dw dw-next" style="font-size:14px;"></i>
            </button>
        </form>
    </div>
@endsection

@push('scripts')
<script>
$(function () {
    $('#form-mulai').on('submit', function (e) {
        e.preventDefault();
        const $f = $(this);
        Swal.fire({
            title: 'Siap Mulai Tes?',
            html: '<p style="color:#475569; font-size:14px; margin:0;">Timer akan berjalan dan <strong>tidak bisa dijeda</strong>.<br>Pastikan koneksi internet Anda stabil.</p>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Mulai Sekarang',
            cancelButtonText: 'Belum Siap',
            confirmButtonColor: '#0d7c3f',
        }).then(r => { if (r.isConfirmed) $f.off('submit').submit(); });
    });
});
</script>
@endpush
