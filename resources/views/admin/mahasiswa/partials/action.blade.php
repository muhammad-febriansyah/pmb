@php($verif = $row->seleksi?->verifikasi_berkas ?? false)
<div class="dropdown">
    <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
        <i class="dw dw-more"></i>
    </a>
    <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
        <a class="dropdown-item btn-detail-mhs" href="javascript:;" data-id="{{ $row->id }}">
            <i class="dw dw-eye"></i> Detail
        </a>
        <a class="dropdown-item" href="{{ route('admin.mahasiswa.kartu', $row) }}" target="_blank">
            <i class="dw dw-print"></i> Cetak Kartu
        </a>
        @can('mahasiswa.update')
            <a class="dropdown-item" href="{{ route('admin.mahasiswa.edit', $row) }}">
                <i class="dw dw-edit2"></i> Edit
            </a>
        @endcan
        @can('verifikasiberkas.update')
            <a class="dropdown-item btn-verifikasi-mhs" href="javascript:;"
               data-id="{{ $row->id }}" data-approved="{{ $verif ? 0 : 1 }}">
                <i class="dw dw-{{ $verif ? 'cancel' : 'check' }}"></i>
                {{ $verif ? 'Cabut Verifikasi' : 'Verifikasi Berkas' }}
            </a>
        @endcan
        @can('seleksi.update')
            <a class="dropdown-item btn-seleksi-mhs" href="javascript:;" data-id="{{ $row->id }}">
                <i class="dw dw-checked"></i> Input Seleksi
            </a>
        @endcan
        @can('mahasiswa.update')
            @if (!$row->tgl_konfirmasi_akun)
                <a class="dropdown-item btn-konfirmasi-akun text-success" href="javascript:;"
                   data-id="{{ $row->id }}" data-nama="{{ $row->nama_lengkap }}">
                    <i class="dw dw-check"></i> Aktifkan Akun
                </a>
            @endif
            <a class="dropdown-item btn-block-mhs" href="javascript:;" data-id="{{ $row->id }}">
                <i class="dw dw-{{ $row->block ? 'unlock' : 'lock' }}"></i>
                {{ $row->block ? 'Pulihkan' : 'Blokir' }}
            </a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item btn-impersonate-mhs text-info" href="javascript:;"
               data-id="{{ $row->id }}" data-nama="{{ $row->nama_lengkap }}">
                <i class="dw dw-eye"></i> Lihat Portal
            </a>
        @endcan
    </div>
</div>
