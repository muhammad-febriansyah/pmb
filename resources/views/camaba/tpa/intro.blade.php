@extends('layouts.camaba')

@section('title', 'Tes TPA — Petunjuk')

@section('content')
    <div class="card-box pd-30">
        <h2 class="text-primary mb-1">Tes Potensi Akademik (TPA)</h2>
        <p class="text-muted mb-4">Tahap 4 dari 7 — kerjakan tes secara online</p>

        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="text-center pd-20 border rounded">
                    <i class="dw dw-edit text-primary" style="font-size:36px;"></i>
                    <h3 class="mt-2 mb-0">{{ $setting->jumlah_soal }}</h3>
                    <p class="text-muted mb-0">Jumlah Soal</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="text-center pd-20 border rounded">
                    <i class="dw dw-time text-warning" style="font-size:36px;"></i>
                    <h3 class="mt-2 mb-0">{{ $setting->durasi_menit }} mnt</h3>
                    <p class="text-muted mb-0">Durasi Pengerjaan</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="text-center pd-20 border rounded">
                    <i class="dw dw-trophy text-success" style="font-size:36px;"></i>
                    <h3 class="mt-2 mb-0">{{ rtrim(rtrim((string) $setting->nilai_minimal, '0'), '.') }}</h3>
                    <p class="text-muted mb-0">Nilai Minimal Lulus</p>
                </div>
            </div>
        </div>

        <h5>Petunjuk Pengerjaan</h5>
        <div class="bg-light pd-20 rounded mb-4">
            @if ($setting->info)
                {!! nl2br(e($setting->info)) !!}
            @else
                <ul class="mb-0 pl-3">
                    <li>Soal akan ditampilkan satu halaman penuh, Anda dapat menggulir dan memilih jawaban.</li>
                    <li>Timer akan berjalan otomatis setelah Anda menekan tombol "Mulai Tes".</li>
                    <li>Jawaban tersimpan otomatis setiap kali Anda memilih opsi.</li>
                    <li>Jika waktu habis sebelum Anda menekan "Selesaikan", jawaban yang sudah ada akan otomatis disimpan.</li>
                    <li>Anda hanya bisa mengerjakan tes <strong>satu kali</strong> — pastikan Anda siap.</li>
                </ul>
            @endif
        </div>

        @if ($soalAktif < $setting->jumlah_soal)
            <div class="alert alert-warning">
                Saat ini bank soal aktif hanya {{ $soalAktif }} soal (dibutuhkan {{ $setting->jumlah_soal }}).
                Hubungi panitia jika Anda ingin tetap memulai tes.
            </div>
        @endif

        @if (! $setting->aktif)
            <div class="alert alert-danger"><strong>Tes TPA sedang ditutup oleh panitia.</strong> Coba lagi nanti.</div>
        @endif

        <div class="border-top pt-3 d-flex justify-content-between">
            <a href="{{ route('camaba.dashboard') }}" class="btn btn-light">
                <i class="dw dw-left-arrow"></i> Kembali
            </a>
            <form action="{{ route('camaba.tpa.start') }}" method="POST" id="form-mulai" class="m-0">
                @csrf
                <button type="submit" class="btn btn-primary btn-lg" {{ $setting->aktif ? '' : 'disabled' }}>
                    <i class="dw dw-play-1"></i> Mulai Tes Sekarang
                </button>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(function () {
    $('#form-mulai').on('submit', function (e) {
        e.preventDefault();
        const $f = $(this);
        Swal.fire({
            title: 'Mulai Tes?',
            text: 'Setelah dimulai, timer akan berjalan dan tidak bisa dijeda. Lanjutkan?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, mulai',
            cancelButtonText: 'Batal',
        }).then(r => { if (r.isConfirmed) $f.off('submit').submit(); });
    });
});
</script>
@endpush
