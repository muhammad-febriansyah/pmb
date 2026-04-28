@extends('layouts.camaba')

@section('title', 'Dashboard')

@push('styles')
    <style>
        .greet-card {
            background: linear-gradient(135deg, #f0eeff 0%, #fff 100%);
            border-radius: 12px; padding: 28px; margin-bottom: 24px;
            border-left: 4px solid #1b00ff;
        }
        .greet-card h3 { margin: 0 0 4px; color: #1b00ff; }
        .greet-card .meta { color: #555; font-size: 14px; }
        .greet-card .badges { margin-top: 10px; }
        .greet-card .badge { font-size: 12px; padding: 4px 10px; }

        .step-list { position: relative; }
        .step-list::before {
            content: ''; position: absolute; left: 22px; top: 0; bottom: 0;
            width: 2px; background: #e9ecef;
        }
        .step {
            position: relative; padding-left: 60px; padding-bottom: 24px;
        }
        .step:last-child { padding-bottom: 0; }
        .step .step-num {
            position: absolute; left: 0; top: 0;
            width: 46px; height: 46px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 18px;
            border: 2px solid #fff; box-shadow: 0 0 0 2px #e9ecef;
            background: #fff; color: #6c757d;
            z-index: 1;
        }
        .step.done .step-num { background: #28a745; color: #fff; box-shadow: 0 0 0 2px #28a745; }
        .step.active .step-num { background: #1b00ff; color: #fff; box-shadow: 0 0 0 2px #1b00ff; animation: pulse 1.5s infinite; }
        @keyframes pulse {
            0% { box-shadow: 0 0 0 2px #1b00ff, 0 0 0 0 rgba(27,0,255,0.4); }
            70% { box-shadow: 0 0 0 2px #1b00ff, 0 0 0 12px rgba(27,0,255,0); }
            100% { box-shadow: 0 0 0 2px #1b00ff, 0 0 0 0 rgba(27,0,255,0); }
        }
        .step .step-card {
            background: #fff; border: 1px solid #dee2e6; border-radius: 8px;
            padding: 16px 20px;
        }
        .step.done .step-card { border-color: #28a745; }
        .step.active .step-card { border-color: #1b00ff; box-shadow: 0 4px 12px rgba(27,0,255,0.08); }
        .step .step-card h5 {
            margin: 0 0 6px; font-size: 16px; font-weight: 600;
        }
        .step .step-card .desc { color: #555; font-size: 14px; }
        .step .step-card .action { margin-top: 10px; }
    </style>
@endpush

@section('content')
    <div class="greet-card">
        <h3>Halo, {{ $mhs->nama_lengkap }}</h3>
        <div class="meta">
            No. Peserta: <strong>{{ $mhs->no_peserta ?? '-' }}</strong> ·
            Tahun Ajaran: <strong>{{ $mhs->tahun_ajaran ?? '-' }}</strong>
        </div>
        <div class="badges">
            @if ($mhs->jenjangStudi)
                <span class="badge badge-primary">{{ $mhs->jenjangStudi->nama }}</span>
            @endif
            @if ($mhs->jalurPendaftaran)
                <span class="badge badge-info">{{ $mhs->jalurPendaftaran->nama }}</span>
            @endif
            @if ($mhs->tgl_konfirmasi_akun)
                <span class="badge badge-success"><i class="dw dw-check"></i> Akun Aktif</span>
            @else
                <span class="badge badge-warning"><i class="dw dw-time"></i> Belum Aktif</span>
            @endif
        </div>
        @if ($mhs->tgl_konfirmasi_akun)
            <div class="mt-3">
                <a href="{{ route('camaba.kartu') }}" target="_blank" class="btn btn-sm btn-outline-primary">
                    <i class="dw dw-printer"></i> Cetak Kartu Peserta (PDF)
                </a>
            </div>
        @endif
    </div>

    <h4 class="mb-3">Alur Pendaftaran</h4>
    <div class="step-list">
        @foreach ($tahapan as $t)
            <div class="step {{ $t['status'] }}">
                <div class="step-num">
                    @if ($t['status'] === 'done')
                        <i class="dw dw-check"></i>
                    @else
                        {{ $t['nomor'] }}
                    @endif
                </div>
                <div class="step-card">
                    <h5>{{ $t['judul'] }}</h5>
                    <div class="desc">{!! $t['deskripsi'] !!}</div>
                    @if (! empty($t['action_label']) && ! empty($t['action_url']))
                        <div class="action">
                            <a href="{{ $t['action_url'] }}" class="btn btn-sm btn-primary">
                                {{ $t['action_label'] }} <i class="dw dw-right-arrow"></i>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endsection
