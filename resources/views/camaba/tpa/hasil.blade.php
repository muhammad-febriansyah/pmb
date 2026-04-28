@extends('layouts.camaba')

@section('title', 'Hasil Tes TPA')

@section('content')
    <div class="card-box pd-30 text-center">
        @if ($lulus)
            <i class="dw dw-trophy text-success" style="font-size:96px;"></i>
            <h1 class="mt-3 text-success">Selamat, Anda Lulus TPA!</h1>
        @else
            <i class="dw dw-warning text-warning" style="font-size:96px;"></i>
            <h1 class="mt-3 text-warning">Tes TPA Selesai</h1>
        @endif

        <p class="text-muted">Berikut hasil pengerjaan Anda:</p>

        <div class="row mt-4 mb-3 justify-content-center">
            <div class="col-md-3 mb-3">
                <div class="border rounded pd-20">
                    <h5 class="text-muted mb-1">Nilai Anda</h5>
                    <p class="display-4 font-weight-bold mb-0 {{ $lulus ? 'text-success' : 'text-warning' }}">
                        {{ rtrim(rtrim((string) $attempt->nilai, '0'), '.') }}
                    </p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="border rounded pd-20">
                    <h5 class="text-muted mb-1">Nilai Bobot</h5>
                    <p class="display-4 font-weight-bold mb-0">
                        {{ rtrim(rtrim((string) $attempt->nilai_bobot, '0'), '.') }}
                    </p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="border rounded pd-20">
                    <h5 class="text-muted mb-1">Jawaban Benar</h5>
                    <p class="display-4 font-weight-bold mb-0">{{ $attempt->jml_benar }} <small class="text-muted">/ {{ $jumlahSoal }}</small></p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="border rounded pd-20">
                    <h5 class="text-muted mb-1">Status</h5>
                    <p class="h3 mt-2 mb-0">
                        @if ($lulus)
                            <span class="badge badge-success">LULUS</span>
                        @else
                            <span class="badge badge-warning">TIDAK LULUS</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <p class="text-muted">
            Nilai minimal kelulusan: <strong>{{ rtrim(rtrim((string) $setting->nilai_minimal, '0'), '.') }}</strong> ·
            Tes diselesaikan: <strong>{{ $attempt->tgl_selesai?->format('d M Y H:i') }}</strong>
        </p>

        @if ($lulus)
            <div class="alert alert-info mt-3">
                <strong>Langkah selanjutnya:</strong> Pantau jadwal wawancara di dashboard. Panitia akan menjadwalkan setelah Anda lulus TPA.
            </div>
        @else
            <div class="alert alert-warning mt-3">
                Sayangnya nilai Anda di bawah ambang minimal. Hubungi panitia untuk informasi lebih lanjut tentang opsi selanjutnya.
            </div>
        @endif

        <a href="{{ route('camaba.dashboard') }}" class="btn btn-primary mt-3">
            <i class="dw dw-left-arrow"></i> Kembali ke Dashboard
        </a>
    </div>
@endsection
