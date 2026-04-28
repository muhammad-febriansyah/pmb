@extends('layouts.camaba')

@section('title', 'Daftar Ulang')

@section('content')
    <div class="card-box pd-30">
        <h2 class="text-primary mb-1">Daftar Ulang</h2>
        <p class="text-muted mb-4">Pembayaran biaya daftar ulang untuk mengamankan kursi Anda</p>

        @php
            $status = $seleksi?->status_seleksi;
            $isLulus = $status === 'LULUS';
            $sudahBayar = $seleksi?->daftar_ulang === true;
            $batas = $seleksi?->batas_bayar_daftarulang;
        @endphp

        @if (! $isLulus)
            <div class="alert alert-light">
                <strong>Daftar ulang hanya untuk peserta yang LULUS seleksi.</strong><br>
                Pantau halaman <a href="{{ route('camaba.seleksi') }}">pengumuman seleksi</a> untuk update status Anda.
            </div>
        @elseif ($sudahBayar)
            <div class="text-center py-4">
                <i class="dw dw-check text-success" style="font-size: 96px;"></i>
                <h2 class="mt-3 text-success">Daftar Ulang Selesai!</h2>
                <p class="text-muted">Pembayaran Anda sudah dikonfirmasi panitia. Selamat bergabung!</p>
            </div>

            <div class="border rounded pd-20">
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <small class="text-muted d-block">Tanggal Konfirmasi</small>
                        <strong>{{ $seleksi->daftar_ulang_tgl?->format('d M Y') ?? '-' }}</strong>
                    </div>
                    <div class="col-md-6 mb-2">
                        <small class="text-muted d-block">Diterima di Prodi</small>
                        <strong>{{ $seleksi->prodiLulus?->nama ?? '-' }}</strong>
                    </div>
                </div>
            </div>
        @elseif (! $keuangan?->va)
            <div class="alert alert-warning">
                <strong><i class="dw dw-time"></i> VA belum tersedia.</strong><br>
                Panitia sedang memproses Virtual Account untuk Anda. Pantau halaman ini secara berkala atau hubungi panitia jika lebih dari 1×24 jam belum ada VA.
            </div>
        @else
            <div class="alert alert-primary">
                <strong><i class="dw dw-card"></i> Selesaikan Pembayaran Daftar Ulang</strong><br>
                Lakukan transfer ke Virtual Account di bawah sebelum batas waktu.
            </div>

            <div class="bg-light pd-20 rounded mb-3 text-center">
                @if (! empty($pmb->du_bank_nama))
                    <small class="text-muted d-block mb-1">{{ $pmb->du_bank_nama }} — VIRTUAL ACCOUNT</small>
                @else
                    <small class="text-muted d-block mb-1">VIRTUAL ACCOUNT</small>
                @endif
                <p class="display-4 font-weight-bold text-primary mb-0" style="font-family: 'Courier New', monospace; letter-spacing: 4px;">
                    {{ $keuangan->va }}
                </p>
                @if ($keuangan->kode_unik)
                    <p class="mt-2 mb-0">
                        <small class="text-muted">+ Kode Unik Tambahan:</small>
                        <strong class="text-warning">{{ $keuangan->kode_unik }}</strong>
                    </p>
                @endif
                @if (! empty($pmb->du_bank_atas_nama))
                    <p class="mt-2 mb-0 small text-muted">a.n. {{ $pmb->du_bank_atas_nama }}</p>
                @endif
            </div>

            <div class="row mb-3">
                <div class="col-md-6 mb-2">
                    <div class="border rounded pd-15">
                        <small class="text-muted d-block">Atas Nama</small>
                        <strong>{{ $mhs->nama_lengkap }}</strong>
                        <br><small class="text-muted">{{ $mhs->no_peserta }}</small>
                    </div>
                </div>
                <div class="col-md-6 mb-2">
                    <div class="border rounded pd-15">
                        <small class="text-muted d-block">Batas Pembayaran</small>
                        @if ($batas)
                            <strong class="text-danger">{{ $batas->format('l, d M Y H:i') }}</strong>
                            <br><small class="text-muted">
                                @if ($batas->isPast())
                                    <span class="text-danger">⚠ Sudah lewat batas — segera hubungi panitia</span>
                                @else
                                    Sisa: {{ $batas->diffForHumans(now(), ['parts' => 2]) }}
                                @endif
                            </small>
                        @else
                            <strong class="text-muted">Belum ditentukan</strong>
                        @endif
                    </div>
                </div>
            </div>

            <h5 class="mt-4">Cara Pembayaran</h5>
            <ol class="mb-3">
                <li>Buka aplikasi mobile banking / ATM bank Anda.</li>
                <li>Pilih menu <strong>Transfer → Virtual Account</strong>.</li>
                <li>Masukkan nomor VA di atas (<code>{{ $keuangan->va }}</code>).</li>
                <li>Pastikan nama yang muncul cocok dengan nama Anda.</li>
                <li>Masukkan jumlah pembayaran sesuai info dari panitia (jika ada kode unik, jumlah akan ditambahkan).</li>
                <li>Konfirmasi & lakukan pembayaran.</li>
                <li>Simpan bukti pembayaran. Konfirmasi otomatis akan diproses dalam 1×24 jam kerja.</li>
            </ol>

            <div class="alert alert-info">
                @if (! empty($pmb->du_info_pembayaran))
                    {!! nl2br(e($pmb->du_info_pembayaran)) !!}
                @else
                    <strong>Catatan:</strong> Jika setelah 1×24 jam status di halaman ini belum berubah, hubungi panitia dengan melampirkan bukti transfer.
                @endif
                @if (! empty($pmb->panitia_wa))
                    <br><small>Kontak panitia: <strong>{{ $pmb->panitia_wa }}</strong></small>
                @endif
            </div>
        @endif

        <a href="{{ route('camaba.dashboard') }}" class="btn btn-light mt-4">
            <i class="dw dw-left-arrow"></i> Kembali ke Dashboard
        </a>
    </div>
@endsection
