@extends('layouts.camaba')

@section('title', 'Pengumuman Hasil Seleksi')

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
    .status-block.belum { border-left: 4px solid #d97706; }
    .status-block.lulus { border-left: 4px solid #16a34a; }
    .status-block.cadangan { border-left: 4px solid #d97706; }
    .status-block.tidak-lulus { border-left: 4px solid #dc2626; }
    .status-icon {
        width: 44px; height: 44px; border-radius: 10px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center; font-size: 20px;
    }
    .status-block.belum .status-icon { background: #fffbeb; color: #d97706; }
    .status-block.lulus .status-icon { background: #f0fdf4; color: #16a34a; }
    .status-block.cadangan .status-icon { background: #fffbeb; color: #d97706; }
    .status-block.tidak-lulus .status-icon { background: #fef2f2; color: #dc2626; }
    .status-body .stitle { font-size: 16px; font-weight: 700; margin: 0 0 4px; }
    .status-body .belum .stitle { color: #92400e; }
    .status-body .lulus .stitle { color: #15803d; }
    .status-body p { margin: 0; font-size: 13.5px; color: var(--pmb-text-2); line-height: 1.55; }

    .data-section { padding: 20px 24px; border-top: 1px solid var(--pmb-border); }
    .data-section h5 { font-size: 13px; font-weight: 600; color: var(--pmb-text-3); text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 14px; }
    .data-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; }
    @media (max-width: 575px) { .data-grid { grid-template-columns: 1fr; } }
    .data-field label { font-size: 11.5px; color: var(--pmb-text-3); display: block; margin-bottom: 2px; }
    .data-field strong { font-size: 14px; color: var(--pmb-text); }
    .data-field .prodi-val { font-size: 16px; font-weight: 700; color: var(--pmb-primary); }

    .prodi-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 6px; }
    .prodi-list li {
        display: flex; align-items: center; justify-content: space-between; gap: 10px;
        padding: 10px 14px; background: #f8fafc; border: 1px solid #f1f5f9; border-radius: 7px;
        font-size: 13.5px; color: var(--pmb-text);
    }
    .badge-lulus-prodi {
        font-size: 11px; font-weight: 600; padding: 2px 9px; border-radius: 4px;
        background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; white-space: nowrap;
    }

    .note-box {
        display: flex; gap: 12px; padding: 14px 18px;
        border-top: 1px solid var(--pmb-border);
    }
    .note-box.info { background: #f8fafc; }
    .note-box.warning { background: #fffbeb; }
    .note-box.neutral { background: #f8fafc; }
    .note-box i { font-size: 16px; flex-shrink: 0; margin-top: 2px; color: #64748b; }
    .note-box.warning i { color: #d97706; }
    .note-box p { margin: 0; font-size: 13px; color: var(--pmb-text-2); line-height: 1.55; }
    .note-box ol { margin: 6px 0 0; padding-left: 20px; font-size: 13px; color: var(--pmb-text-2); }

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
    <h2>Pengumuman Hasil Seleksi</h2>
    <span class="step-pill"><i class="dw dw-layers"></i> Tahap 6 dari 7</span>
</div>

@if (! $seleksi || ! $seleksi->status_seleksi)
    <div class="info-card">
        <div class="status-block belum">
            <div class="status-icon"><i class="dw dw-wall-clock"></i></div>
            <div class="status-body">
                <div class="stitle" style="color:#92400e;">Belum Diumumkan</div>
                <p>Panitia masih dalam tahap penilaian. Hasil seleksi akan ditampilkan di halaman ini segera setelah diumumkan. Pantau email dan halaman ini secara berkala.</p>
            </div>
        </div>
    </div>
@else
    @php
        $status     = $seleksi->status_seleksi;
        $isLulus    = $status === 'LULUS';
        $isCadangan = $status === 'CADANGAN';
        $blkCls     = $isLulus ? 'lulus' : ($isCadangan ? 'cadangan' : 'tidak-lulus');
        $icon       = $isLulus ? 'dw-check' : ($isCadangan ? 'dw-wall-clock' : 'dw-warning');
        $title      = $isLulus ? 'Selamat, Anda LULUS Seleksi!' : ($isCadangan ? 'Status: CADANGAN' : 'Belum Lulus Seleksi');
        $desc       = $isLulus
            ? 'Anda dinyatakan lulus seleksi PMB. Segera selesaikan tahap daftar ulang dan verifikasi berkas.'
            : ($isCadangan
                ? 'Anda berstatus cadangan. Panitia akan menghubungi jika ada kuota tersedia.'
                : 'Pendaftaran Anda belum berhasil pada periode ini. Hubungi panitia untuk informasi lebih lanjut.');
    @endphp
    <div class="info-card">
        <div class="status-block {{ $blkCls }}">
            <div class="status-icon"><i class="dw {{ $icon }}"></i></div>
            <div class="status-body">
                <div class="stitle" style="color:{{ $isLulus ? '#15803d' : ($isCadangan ? '#92400e' : '#991b1b') }};">{{ $title }}</div>
                <p>{{ $desc }}</p>
            </div>
        </div>

        <div class="data-section">
            <h5>Detail Seleksi</h5>
            <div class="data-grid">
                <div class="data-field">
                    <label>Status</label>
                    <strong>{{ $status }}</strong>
                </div>
                <div class="data-field">
                    <label>Tanggal Pengumuman</label>
                    <strong>{{ $seleksi->tgl_input_seleksi?->format('d M Y, H:i') ?? '-' }}</strong>
                </div>
                @if ($isLulus && $seleksi->prodiLulus)
                    <div class="data-field" style="grid-column: span 2;">
                        <label>Diterima di Program Studi</label>
                        <div class="prodi-val">{{ $seleksi->prodiLulus->nama }}</div>
                    </div>
                @endif
            </div>
        </div>

        @if ($mhs->pilihanProdi->isNotEmpty())
            <div class="data-section">
                <h5>Pilihan Prodi Saat Mendaftar</h5>
                <ul class="prodi-list">
                    @foreach ($mhs->pilihanProdi as $p)
                        <li>
                            <span>{{ $p->programStudi?->nama ?? '-' }}</span>
                            @if ($isLulus && $seleksi->prodi_lulus_id === $p->program_studi_id)
                                <span class="badge-lulus-prodi"><i class="dw dw-check"></i> Diterima</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($isLulus)
            <div class="note-box info">
                <i class="dw dw-information"></i>
                <div>
                    <p><strong>Langkah selanjutnya:</strong></p>
                    <ol>
                        <li>Selesaikan <a href="{{ route('camaba.daftar-ulang') }}">pembayaran daftar ulang</a> sebelum batas waktu.</li>
                        <li>Datang ke kampus untuk <a href="{{ route('camaba.verifikasi-berkas') }}">verifikasi berkas</a> dengan membawa dokumen asli.</li>
                    </ol>
                </div>
            </div>
        @elseif ($isCadangan)
            <div class="note-box warning">
                <i class="dw dw-information"></i>
                <p>Panitia akan menghubungi Anda melalui email atau WhatsApp jika ada kuota yang tersedia.</p>
            </div>
        @else
            <div class="note-box neutral">
                <i class="dw dw-information"></i>
                <p>Sayangnya pendaftaran Anda belum berhasil pada periode ini. Silakan hubungi panitia untuk informasi periode pendaftaran berikutnya.</p>
            </div>
        @endif
    </div>
@endif

<a href="{{ route('camaba.dashboard') }}" class="btn-back-link">
    <i class="dw dw-left-arrow1" style="font-size:12px;"></i> Kembali ke Dashboard
</a>
@endsection
