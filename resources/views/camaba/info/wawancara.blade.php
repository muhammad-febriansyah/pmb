@extends('layouts.camaba')

@section('title', 'Jadwal Wawancara')

@section('content')
    <div class="card-box pd-30">
        <h2 class="text-primary mb-1">Jadwal Wawancara</h2>
        <p class="text-muted mb-4">Tahap 5 dari 7 — wawancara dengan panitia PMB</p>

        @if (! $wawancara)
            <div class="alert alert-info">
                <strong><i class="dw dw-time"></i> Belum ada jadwal wawancara.</strong><br>
                Panitia akan menjadwalkan wawancara setelah Anda lulus tahap Tes TPA. Pantau halaman ini dan email Anda secara berkala.
            </div>
        @elseif ($wawancara->selesai)
            <div class="alert alert-success">
                <strong><i class="dw dw-check"></i> Wawancara selesai.</strong> Terima kasih atas partisipasi Anda.
            </div>

            <h5 class="mt-4">Detail Wawancara</h5>
            <div class="border rounded pd-20">
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <small class="text-muted d-block">Tanggal Wawancara</small>
                        <strong>{{ $wawancara->jadwal_tanggal?->format('d M Y') }}</strong>
                    </div>
                    <div class="col-md-6 mb-2">
                        <small class="text-muted d-block">Via</small>
                        <strong>{{ $wawancara->via }}</strong>
                    </div>
                    <div class="col-md-6 mb-2">
                        <small class="text-muted d-block">Tanggal Penilaian</small>
                        <strong>{{ $wawancara->tanggal_penilaian?->format('d M Y') ?? '-' }}</strong>
                    </div>
                    <div class="col-md-6 mb-2">
                        <small class="text-muted d-block">Penilai</small>
                        <strong>{{ $wawancara->userPenilai?->name ?? '-' }}</strong>
                    </div>
                </div>
            </div>
        @else
            <div class="alert alert-primary">
                <strong><i class="dw dw-calendar"></i> Anda sudah dijadwalkan untuk wawancara.</strong><br>
                Pastikan hadir tepat waktu sesuai detail di bawah.
            </div>

            <h5 class="mt-4">Detail Jadwal</h5>
            <div class="border rounded pd-20">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <small class="text-muted d-block">Tanggal</small>
                        <p class="font-20 font-weight-bold mb-0">{{ $wawancara->jadwal_tanggal?->format('l, d F Y') }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <small class="text-muted d-block">Via</small>
                        <p class="font-20 font-weight-bold mb-0">
                            @if ($wawancara->via === 'ONLINE')
                                <span class="badge badge-info">ONLINE</span>
                            @else
                                <span class="badge badge-secondary">OFFLINE (datang ke kampus)</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            @if ($wawancara->via === 'OFFLINE')
                <div class="alert alert-warning mt-3">
                    <strong>Catatan:</strong> Wawancara dilaksanakan offline. Datang ke kampus pada hari yang dijadwalkan dengan membawa dokumen identitas.
                </div>
            @else
                <div class="alert alert-info mt-3">
                    <strong>Catatan:</strong> Wawancara via online. Link/aplikasi konferensi akan diinfokan oleh panitia melalui email/WhatsApp Anda.
                </div>
            @endif
        @endif

        <a href="{{ route('camaba.dashboard') }}" class="btn btn-light mt-4">
            <i class="dw dw-left-arrow"></i> Kembali ke Dashboard
        </a>
    </div>
@endsection
