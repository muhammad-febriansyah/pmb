@extends('layouts.camaba')

@section('title', 'Info Pembayaran Formulir')

@section('content')
    <div class="card-box pd-30">
        <h2 class="text-primary mb-1">Info Pembayaran Formulir</h2>
        <p class="text-muted mb-4">Tahap 2 dari 7 — pembayaran biaya formulir pendaftaran</p>

        @if ($aktif)
            <div class="alert alert-success">
                <strong><i class="dw dw-check"></i> Akun Anda sudah aktif.</strong><br>
                Pembayaran formulir terkonfirmasi sejak {{ $mhs->tgl_konfirmasi_akun?->format('d M Y H:i') }}. Anda bisa melanjutkan ke tahap berikutnya.
            </div>

            @if ($keuangan?->va)
                <h5 class="mt-4">Detail Virtual Account</h5>
                <div class="border rounded pd-20 mb-3">
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <small class="text-muted d-block">Nomor VA</small>
                            <strong class="font-20">{{ $keuangan->va }}</strong>
                        </div>
                        @if ($keuangan->kode_unik)
                            <div class="col-md-6 mb-2">
                                <small class="text-muted d-block">Kode Unik</small>
                                <strong>{{ $keuangan->kode_unik }}</strong>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        @else
            <div class="alert alert-warning">
                <strong><i class="dw dw-time"></i> Akun Anda belum aktif.</strong><br>
                Lakukan pembayaran biaya formulir untuk mengaktifkan akun. Setelah panitia mengonfirmasi pembayaran, Anda dapat lanjut ke tahap 3.
            </div>

            <h5 class="mt-4">Cara Pembayaran</h5>
            <ol class="mb-4">
                <li>Cek inbox email Anda — kami sudah mengirim instruksi pembayaran lengkap dengan nomor rekening dan kode unik.</li>
                <li>Lakukan transfer ke rekening yang tertera (bisa via ATM, mobile banking, atau setor tunai).</li>
                <li>Konfirmasi pembayaran ke panitia dengan mengirim bukti transfer (foto/screenshot).</li>
                <li>Tunggu panitia memverifikasi (1×24 jam pada hari kerja).</li>
                <li>Setelah aktif, Anda akan menerima email notifikasi & bisa login untuk lanjut tahap 3.</li>
            </ol>

            <h5 class="mt-4">Data Pendaftaran Anda</h5>
            <div class="border rounded pd-20">
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <small class="text-muted d-block">No. Peserta</small>
                        <strong>{{ $mhs->no_peserta ?? '-' }}</strong>
                    </div>
                    <div class="col-md-6 mb-2">
                        <small class="text-muted d-block">Email</small>
                        <strong>{{ $mhs->email }}</strong>
                    </div>
                    <div class="col-md-6 mb-2">
                        <small class="text-muted d-block">Jenjang Studi</small>
                        <strong>{{ $mhs->jenjangStudi?->nama ?? '-' }}</strong>
                    </div>
                    <div class="col-md-6 mb-2">
                        <small class="text-muted d-block">Jalur Pendaftaran</small>
                        <strong>{{ $mhs->jalurPendaftaran?->nama ?? '-' }}</strong>
                    </div>
                </div>
            </div>
        @endif

        <a href="{{ route('camaba.dashboard') }}" class="btn btn-light mt-4">
            <i class="dw dw-left-arrow"></i> Kembali ke Dashboard
        </a>
    </div>
@endsection
