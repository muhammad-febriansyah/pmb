@extends('layouts.camaba')

@section('title', 'Pengumuman Hasil Seleksi')

@section('content')
    <div class="card-box pd-30">
        <h2 class="text-primary mb-1">Pengumuman Hasil Seleksi</h2>
        <p class="text-muted mb-4">Tahap 6 dari 7 — pengumuman kelulusan</p>

        @if (! $seleksi || ! $seleksi->status_seleksi)
            <div class="text-center py-5">
                <i class="dw dw-time text-warning" style="font-size: 96px; opacity: 0.4;"></i>
                <h3 class="mt-3">Hasil Seleksi Belum Diumumkan</h3>
                <p class="text-muted">
                    Panitia masih dalam tahap penilaian. Hasil seleksi akan ditampilkan di halaman ini segera setelah diumumkan.<br>
                    Pantau email & halaman ini secara berkala.
                </p>
            </div>
        @else
            @php
                $status = $seleksi->status_seleksi;
                $isLulus = $status === 'LULUS';
                $isCadangan = $status === 'CADANGAN';
            @endphp
            <div class="text-center py-4">
                @if ($isLulus)
                    <i class="dw dw-trophy text-success" style="font-size: 96px;"></i>
                    <h1 class="mt-3 text-success">SELAMAT, ANDA LULUS!</h1>
                @elseif ($isCadangan)
                    <i class="dw dw-time text-warning" style="font-size: 96px;"></i>
                    <h1 class="mt-3 text-warning">CADANGAN</h1>
                @else
                    <i class="dw dw-warning text-danger" style="font-size: 96px;"></i>
                    <h1 class="mt-3 text-danger">BELUM LULUS</h1>
                @endif
            </div>

            <div class="border rounded pd-20 mb-3">
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <small class="text-muted d-block">Status Seleksi</small>
                        <strong class="font-18">
                            @if ($isLulus)
                                <span class="badge badge-success">LULUS</span>
                            @elseif ($isCadangan)
                                <span class="badge badge-warning">CADANGAN</span>
                            @else
                                <span class="badge badge-danger">TIDAK LULUS</span>
                            @endif
                        </strong>
                    </div>
                    <div class="col-md-6 mb-2">
                        <small class="text-muted d-block">Tanggal Pengumuman</small>
                        <strong>{{ $seleksi->tgl_input_seleksi?->format('d M Y H:i') ?? '-' }}</strong>
                    </div>
                    @if ($isLulus && $seleksi->prodiLulus)
                        <div class="col-md-12 mb-2">
                            <small class="text-muted d-block">Diterima di Program Studi</small>
                            <strong class="font-20 text-primary">{{ $seleksi->prodiLulus->nama }}</strong>
                        </div>
                    @endif
                </div>
            </div>

            <h5 class="mt-4">Pilihan Prodi Saat Mendaftar</h5>
            <ol class="mb-3">
                @forelse ($mhs->pilihanProdi as $p)
                    <li>
                        {{ $p->programStudi?->nama ?? '-' }}
                        @if ($isLulus && $seleksi->prodi_lulus_id === $p->program_studi_id)
                            <span class="badge badge-success ml-2">DITERIMA</span>
                        @endif
                    </li>
                @empty
                    <li class="text-muted">Tidak ada data pilihan prodi.</li>
                @endforelse
            </ol>

            @if ($isLulus)
                <div class="alert alert-info mt-3">
                    <strong>Langkah selanjutnya:</strong>
                    <ol class="mb-0 mt-2">
                        <li>Selesaikan <a href="{{ route('camaba.daftar-ulang') }}"><strong>pembayaran daftar ulang</strong></a> sebelum batas waktu untuk mengamankan kursi Anda.</li>
                        <li>Datang ke kampus untuk <a href="{{ route('camaba.verifikasi-berkas') }}"><strong>verifikasi berkas</strong></a>. Bawa semua dokumen asli sesuai persyaratan.</li>
                    </ol>
                </div>
            @elseif ($isCadangan)
                <div class="alert alert-warning mt-3">
                    Anda berstatus cadangan. Panitia akan menghubungi Anda jika ada kuota yang tersedia.
                </div>
            @else
                <div class="alert alert-light mt-3">
                    Sayangnya pendaftaran Anda belum berhasil pada periode ini. Silakan hubungi panitia untuk informasi periode pendaftaran berikutnya.
                </div>
            @endif
        @endif

        <a href="{{ route('camaba.dashboard') }}" class="btn btn-light mt-4">
            <i class="dw dw-left-arrow"></i> Kembali ke Dashboard
        </a>
    </div>
@endsection
