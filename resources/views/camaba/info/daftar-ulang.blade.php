@extends('layouts.camaba')

@section('title', 'Daftar Ulang')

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
    .status-block.success { border-left: 4px solid #16a34a; }
    .status-block.pending { border-left: 4px solid #d97706; }
    .status-block.neutral { border-left: 4px solid #94a3b8; }
    .status-icon {
        width: 44px; height: 44px; border-radius: 10px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center; font-size: 20px;
    }
    .status-block.success .status-icon { background: #f0fdf4; color: #16a34a; }
    .status-block.pending .status-icon { background: #fffbeb; color: #d97706; }
    .status-block.neutral .status-icon { background: #f1f5f9; color: #64748b; }
    .status-body .stitle { font-size: 15px; font-weight: 700; margin: 0 0 4px; color: var(--pmb-text); }
    .status-body p { margin: 0; font-size: 13.5px; color: var(--pmb-text-2); line-height: 1.55; }

    .va-block {
        margin: 0 24px 0; padding: 20px 24px;
        border: 1px solid var(--pmb-border); border-radius: 8px;
        background: #f8fafc; text-align: center; margin-bottom: 20px;
    }
    .va-block .va-label { font-size: 12px; color: var(--pmb-text-3); margin-bottom: 6px; }
    .va-block .va-number {
        font-size: 28px; font-weight: 800; color: var(--pmb-text);
        letter-spacing: 3px; font-variant-numeric: tabular-nums;
        font-family: 'Courier New', monospace;
    }
    .va-block .kode-unik { margin-top: 8px; font-size: 13px; color: var(--pmb-text-2); }
    .va-block .atas-nama { margin-top: 4px; font-size: 12.5px; color: var(--pmb-text-3); }

    .data-section { padding: 18px 24px; border-top: 1px solid var(--pmb-border); }
    .data-section h5 { font-size: 13px; font-weight: 600; color: var(--pmb-text-3); text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 12px; }
    .data-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; }
    @media (max-width: 575px) { .data-grid { grid-template-columns: 1fr; } }
    .data-field label { font-size: 11.5px; color: var(--pmb-text-3); display: block; margin-bottom: 3px; }
    .data-field strong { font-size: 14px; color: var(--pmb-text); }
    .batas-expired { color: #dc2626 !important; }

    .steps-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 8px; }
    .steps-list li {
        display: flex; gap: 12px; align-items: flex-start;
        font-size: 13px; color: var(--pmb-text-2);
    }
    .steps-list .step-num {
        width: 22px; height: 22px; border-radius: 5px; flex-shrink: 0;
        background: #f1f5f9; color: #64748b; font-size: 11px; font-weight: 700;
        display: flex; align-items: center; justify-content: center; margin-top: 1px;
    }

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
@php
    $status     = $seleksi?->status_seleksi;
    $isLulus    = $status === 'LULUS';
    $sudahBayar = $seleksi?->daftar_ulang === true;
    $batas      = $seleksi?->batas_bayar_daftarulang;
@endphp

<div class="info-header">
    <h2>Daftar Ulang</h2>
    <span class="step-pill"><i class="dw dw-layers"></i> Pembayaran Daftar Ulang</span>
</div>

@if (! $isLulus)
    <div class="info-card">
        <div class="status-block neutral">
            <div class="status-icon"><i class="dw dw-file-3"></i></div>
            <div class="status-body">
                <div class="stitle">Belum Berlaku</div>
                <p>Daftar ulang hanya untuk peserta yang LULUS seleksi. Pantau halaman <a href="{{ route('camaba.seleksi') }}">pengumuman seleksi</a> untuk update status Anda.</p>
            </div>
        </div>
    </div>

@elseif ($sudahBayar)
    <div class="info-card">
        <div class="status-block success">
            <div class="status-icon"><i class="dw dw-check"></i></div>
            <div class="status-body">
                <div class="stitle">Daftar Ulang Selesai</div>
                <p>Pembayaran Anda sudah dikonfirmasi panitia. Selamat bergabung!</p>
            </div>
        </div>
        <div class="data-section">
            <div class="data-grid">
                <div class="data-field">
                    <label>Tanggal Konfirmasi</label>
                    <strong>{{ $seleksi->daftar_ulang_tgl?->format('d M Y') ?? '-' }}</strong>
                </div>
                <div class="data-field">
                    <label>Diterima di Prodi</label>
                    <strong>{{ $seleksi->prodiLulus?->nama ?? '-' }}</strong>
                </div>
            </div>
        </div>
    </div>

@elseif (! $keuangan?->va)
    <div class="info-card">
        <div class="status-block pending">
            <div class="status-icon"><i class="dw dw-wall-clock"></i></div>
            <div class="status-body">
                <div class="stitle">VA Belum Tersedia</div>
                <p>Panitia sedang memproses Virtual Account untuk Anda. Pantau halaman ini atau hubungi panitia jika lebih dari 1×24 jam belum ada VA.</p>
            </div>
        </div>
    </div>

@else
    <div class="info-card">
        <div class="status-block pending">
            <div class="status-icon"><i class="dw dw-credit-card"></i></div>
            <div class="status-body">
                <div class="stitle">Selesaikan Pembayaran</div>
                <p>Transfer ke Virtual Account di bawah sebelum batas waktu untuk mengamankan kursi Anda.</p>
            </div>
        </div>

        <div class="data-section">
            <div class="va-block">
                @if (!empty($pmb->du_bank_nama))
                    <div class="va-label">{{ $pmb->du_bank_nama }} — Virtual Account</div>
                @else
                    <div class="va-label">Virtual Account</div>
                @endif
                <div class="va-number">{{ $keuangan->va }}</div>
                @if ($keuangan->kode_unik)
                    <div class="kode-unik">+ Kode Unik: <strong>{{ $keuangan->kode_unik }}</strong></div>
                @endif
                @if (!empty($pmb->du_bank_atas_nama))
                    <div class="atas-nama">a.n. {{ $pmb->du_bank_atas_nama }}</div>
                @endif
            </div>

            <div class="data-grid" style="margin-top:16px;">
                <div class="data-field">
                    <label>Atas Nama</label>
                    <strong>{{ $mhs->nama_lengkap }}</strong>
                    <div style="font-size:12px; color:var(--pmb-text-3);">{{ $mhs->no_peserta }}</div>
                </div>
                <div class="data-field">
                    <label>Batas Pembayaran</label>
                    @if ($batas)
                        <strong class="{{ $batas->isPast() ? 'batas-expired' : '' }}">
                            {{ $batas->format('d M Y, H:i') }}
                        </strong>
                        <div style="font-size:12px; color:var(--pmb-text-3);">
                            @if ($batas->isPast())
                                <span style="color:#dc2626;">Sudah lewat — segera hubungi panitia</span>
                            @else
                                Sisa: {{ $batas->diffForHumans(now(), ['parts' => 2]) }}
                            @endif
                        </div>
                    @else
                        <strong style="color:var(--pmb-text-3);">Belum ditentukan</strong>
                    @endif
                </div>
            </div>
        </div>

        <div class="data-section">
            <h5>Cara Pembayaran</h5>
            <ul class="steps-list">
                @php $caraPay = [
                    'Buka aplikasi mobile banking / ATM bank Anda.',
                    'Pilih menu Transfer → Virtual Account.',
                    'Masukkan nomor VA: ' . $keuangan->va,
                    'Pastikan nama yang muncul cocok dengan nama Anda.',
                    'Masukkan jumlah pembayaran sesuai info dari panitia.',
                    'Konfirmasi & lakukan pembayaran, lalu simpan bukti.',
                    'Konfirmasi otomatis diproses dalam 1×24 jam kerja.',
                ]; @endphp
                @foreach ($caraPay as $i => $step)
                    <li>
                        <span class="step-num">{{ $i + 1 }}</span>
                        <span>{{ $step }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        @if (!empty($pmb->du_info_pembayaran) || !empty($pmb->panitia_wa))
            <div class="note-box">
                <i class="dw dw-information"></i>
                <p>
                    @if (!empty($pmb->du_info_pembayaran))
                        {!! nl2br(e($pmb->du_info_pembayaran)) !!}
                    @else
                        Jika setelah 1×24 jam status belum berubah, hubungi panitia dengan melampirkan bukti transfer.
                    @endif
                    @if (!empty($pmb->panitia_wa))
                        <br>Kontak panitia: <strong>{{ $pmb->panitia_wa }}</strong>
                    @endif
                </p>
            </div>
        @endif
    </div>
@endif

<a href="{{ route('camaba.dashboard') }}" class="btn-back-link">
    <i class="dw dw-left-arrow1" style="font-size:12px;"></i> Kembali ke Dashboard
</a>
@endsection
