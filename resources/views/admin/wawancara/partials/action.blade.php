<div class="dropdown">
    <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
        <i class="dw dw-more"></i>
    </a>
    <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
        @can('wawancara.update')
            <a class="dropdown-item btn-edit-jadwal" href="javascript:;" data-id="{{ $row->id }}">
                <i class="dw dw-edit2"></i> Edit Jadwal
            </a>
            <a class="dropdown-item btn-input-nilai" href="javascript:;" data-id="{{ $row->id }}">
                <i class="dw dw-checked"></i> {{ $row->selesai ? 'Edit Nilai' : 'Input Nilai' }}
            </a>
        @endcan
        @can('wawancara.delete')
            <a class="dropdown-item btn-delete-jadwal" href="javascript:;"
               data-id="{{ $row->id }}" data-name="{{ $row->mahasiswa?->nama_lengkap ?? 'mahasiswa' }}">
                <i class="dw dw-delete-3"></i> Batalkan
            </a>
        @endcan
    </div>
</div>
