@extends('layouts.camaba')

@section('title', 'Verifikasi Berkas')

@section('content')
    <div class="card-box pd-30">
        <h2 class="text-primary mb-1">Verifikasi Berkas</h2>
        <p class="text-muted mb-4">Tahap 7 dari 7 — verifikasi dokumen fisik di kampus</p>

        @php
            $status = $seleksi?->status_seleksi;
            $verif = $seleksi?->verifikasi_berkas === true;
            $lulus = $status === 'LULUS';
        @endphp

        @if ($verif)
            <div class="text-center py-4">
                <i class="dw dw-check text-success" style="font-size: 96px;"></i>
                <h1 class="mt-3 text-success">Berkas Anda Terverifikasi!</h1>
                <p class="text-muted">
                    Selamat, proses pendaftaran Anda <strong>telah selesai</strong>.<br>
                    Tunggu informasi lebih lanjut dari panitia mengenai kegiatan kemahasiswaan berikutnya.
                </p>
            </div>

            @if ($seleksi->tgl_verifikasi_berkas)
                <div class="border rounded pd-20 mb-3">
                    <small class="text-muted d-block">Tanggal Verifikasi</small>
                    <strong>{{ \Illuminate\Support\Carbon::parse($seleksi->tgl_verifikasi_berkas)->format('d M Y') }}</strong>
                </div>
            @endif
        @elseif (! $lulus)
            <div class="alert alert-light">
                <strong>Verifikasi berkas hanya untuk peserta yang dinyatakan LULUS.</strong>
                Pantau halaman <a href="{{ route('camaba.seleksi') }}">pengumuman seleksi</a> untuk update status Anda.
            </div>
        @else
            <div class="alert alert-warning">
                <strong><i class="dw dw-time"></i> Berkas Anda belum diverifikasi.</strong><br>
                Silakan datang langsung ke kampus pada jam kerja untuk proses verifikasi.
            </div>

            <h5 class="mt-4">Dokumen yang Harus Dibawa</h5>
            <ul class="mb-4">
                <li>Ijazah asli + fotokopi (legalisir)</li>
                <li>SKHU/Transkrip nilai asli + fotokopi (legalisir)</li>
                <li>KTP asli + fotokopi</li>
                <li>Akta kelahiran asli + fotokopi</li>
                <li>Kartu Keluarga (KK) asli + fotokopi</li>
                <li>Pas foto berwarna 3×4 (4 lembar) dan 4×6 (2 lembar) — latar merah</li>
                <li>Bukti pembayaran daftar ulang (jika sudah membayar)</li>
                <li>Surat keterangan sehat dari dokter</li>
            </ul>

            <div class="alert alert-info">
                <strong>Lokasi & Jam Layanan:</strong><br>
                {{ $pmb->sekretariat_alamat ?? 'Sekretariat PMB Kampus' }}<br>
                <em>{{ $pmb->sekretariat_jam ?? 'Senin–Jumat, 08.00–15.00' }}</em><br>
                Bawa semua dokumen di atas dalam <strong>map biru</strong>.
                @if (! empty($pmb->panitia_wa))
                    <br>Kontak panitia: <strong>{{ $pmb->panitia_wa }}</strong>
                @endif
            </div>
        @endif

        <a href="{{ route('camaba.dashboard') }}" class="btn btn-light mt-4">
            <i class="dw dw-left-arrow"></i> Kembali ke Dashboard
        </a>
    </div>
@endsection
