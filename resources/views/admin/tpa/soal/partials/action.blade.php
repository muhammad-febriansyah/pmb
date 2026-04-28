<div class="dropdown">
    <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
        <i class="dw dw-more"></i>
    </a>
    <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
        <a class="dropdown-item btn-detail-soal" href="javascript:;" data-id="{{ $row->id }}">
            <i class="dw dw-eye"></i> Lihat
        </a>
        @can('tpa.update')
            <a class="dropdown-item btn-edit-soal" href="javascript:;" data-id="{{ $row->id }}">
                <i class="dw dw-edit2"></i> Edit
            </a>
            <a class="dropdown-item btn-toggle-soal" href="javascript:;" data-id="{{ $row->id }}">
                <i class="dw dw-{{ $row->aktif ? 'unchecked' : 'check' }}"></i>
                {{ $row->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
            </a>
        @endcan
        @can('tpa.delete')
            <a class="dropdown-item btn-delete-soal" href="javascript:;"
               data-id="{{ $row->id }}" data-name="Soal #{{ $row->id }}">
                <i class="dw dw-delete-3"></i> Hapus
            </a>
        @endcan
    </div>
</div>
