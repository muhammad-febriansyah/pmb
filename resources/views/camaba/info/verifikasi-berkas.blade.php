@extends('layouts.camaba')

@section('title', 'Verifikasi Berkas')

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
    .status-block.success  { border-left: 4px solid #16a34a; }
    .status-block.pending  { border-left: 4px solid #d97706; }
    .status-block.neutral  { border-left: 4px solid #94a3b8; }
    .status-icon {
        width: 44px; height: 44px; border-radius: 10px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center; font-size: 20px;
    }
    .status-block.success .status-icon { background: #f0fdf4; color: #16a34a; }
    .status-block.pending .status-icon { background: #fffbeb; color: #d97706; }
    .status-block.neutral .status-icon { background: #f1f5f9; color: #64748b; }
    .status-body .stitle { font-size: 15px; font-weight: 700; margin: 0 0 4px; color: var(--pmb-text); }
    .status-body p { margin: 0; font-size: 13.5px; color: var(--pmb-text-2); line-height: 1.55; }

    .data-section { padding: 18px 24px; border-top: 1px solid var(--pmb-border); }
    .data-section h5 { font-size: 13px; font-weight: 600; color: var(--pmb-text-3); text-transform: uppercase; letter-spacing: 0.04em; margin-bottom: 12px; }
    .data-field label { font-size: 11.5px; color: var(--pmb-text-3); display: block; margin-bottom: 3px; }
    .data-field strong { font-size: 14px; color: var(--pmb-text); }

    .doc-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 6px; }
    .doc-list li {
        display: flex; align-items: center; gap: 10px;
        padding: 9px 14px; background: #f8fafc; border: 1px solid #f1f5f9; border-radius: 7px;
        font-size: 13px; color: var(--pmb-text-2);
    }
    .doc-list li i { color: #94a3b8; font-size: 14px; flex-shrink: 0; }

    .note-box {
        display: flex; gap: 12px; padding: 14px 18px;
        border-top: 1px solid var(--pmb-border); background: #f8fafc;
    }
    .note-box i { font-size: 16px; flex-shrink: 0; margin-top: 2px; color: #64748b; }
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
    $status = $seleksi?->status_seleksi;
    $verif  = $seleksi?->verifikasi_berkas === true;
    $lulus  = $status === 'LULUS';
@endphp

<div class="info-header">
    <h2>Verifikasi Berkas</h2>
    <span class="step-pill"><i class="dw dw-layers"></i> Tahap 7 dari 7</span>
</div>

@if ($verif)
    <div class="info-card">
        <div class="status-block success">
            <div class="status-icon"><i class="dw dw-check"></i></div>
            <div class="status-body">
                <div class="stitle">Berkas Terverifikasi</div>
                <p>Selamat, proses pendaftaran Anda telah selesai. Tunggu informasi lebih lanjut dari panitia mengenai kegiatan kemahasiswaan berikutnya.</p>
            </div>
        </div>
        @if ($seleksi->tgl_verifikasi_berkas)
            <div class="data-section">
                <div class="data-field">
                    <label>Tanggal Verifikasi</label>
                    <strong>{{ \Illuminate\Support\Carbon::parse($seleksi->tgl_verifikasi_berkas)->format('d M Y') }}</strong>
                </div>
            </div>
        @endif
    </div>

@elseif (! $lulus)
    <div class="info-card">
        <div class="status-block neutral">
            <div class="status-icon"><i class="dw dw-file-3"></i></div>
            <div class="status-body">
                <div class="stitle">Belum Berlaku</div>
                <p>Verifikasi berkas hanya untuk peserta yang dinyatakan LULUS. Pantau halaman <a href="{{ route('camaba.seleksi') }}">pengumuman seleksi</a> untuk update status Anda.</p>
            </div>
        </div>
    </div>

@else
    <div class="info-card">
        <div class="status-block pending">
            <div class="status-icon"><i class="dw dw-wall-clock"></i></div>
            <div class="status-body">
                <div class="stitle">Belum Terverifikasi</div>
                <p>Silakan datang langsung ke kampus pada jam kerja untuk proses verifikasi berkas fisik.</p>
            </div>
        </div>
        <div class="data-section">
            <h5>Dokumen yang Harus Dibawa</h5>
            <ul class="doc-list">
                @php $docs = [
                    'Ijazah asli + fotokopi (legalisir)',
                    'SKHU/Transkrip nilai asli + fotokopi (legalisir)',
                    'KTP asli + fotokopi',
                    'Akta kelahiran asli + fotokopi',
                    'Kartu Keluarga (KK) asli + fotokopi',
                    'Pas foto berwarna 3×4 (4 lembar) dan 4×6 (2 lembar) — latar merah',
                    'Bukti pembayaran daftar ulang',
                    'Surat keterangan sehat dari dokter',
                ]; @endphp
                @foreach ($docs as $doc)
                    <li><i class="dw dw-file"></i> {{ $doc }}</li>
                @endforeach
            </ul>
        </div>
        <div class="note-box">
            <i class="dw dw-information"></i>
            <div>
                <p>
                    <strong>Lokasi & Jam Layanan:</strong><br>
                    {{ $pmb->sekretariat_alamat ?? 'Sekretariat PMB Kampus' }}<br>
                    {{ $pmb->sekretariat_jam ?? 'Senin–Jumat, 08.00–15.00' }}<br>
                    Bawa semua dokumen dalam <strong>map biru</strong>.
                    @if (!empty($pmb->panitia_wa))
                        <br>Kontak panitia: <strong>{{ $pmb->panitia_wa }}</strong>
                    @endif
                </p>
            </div>
        </div>
    </div>
@endif

<a href="{{ route('camaba.dashboard') }}" class="btn-back-link">
    <i class="dw dw-left-arrow1" style="font-size:12px;"></i> Kembali ke Dashboard
</a>
@endsection
