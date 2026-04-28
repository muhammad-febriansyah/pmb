{{--
    @param object $row
    @param string $permission   e.g. 'pengumuman' | 'informasi'
    @param string $editClass    e.g. 'btn-edit-pengumuman'
    @param string $deleteClass  e.g. 'btn-delete-pengumuman'
--}}
<div class="dropdown">
    <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
        <i class="dw dw-more"></i>
    </a>
    <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
        @can("{$permission}.update")
            <a class="dropdown-item {{ $editClass }}" href="javascript:;" data-id="{{ $row->id }}">
                <i class="dw dw-edit2"></i> Edit
            </a>
        @endcan
        @can("{$permission}.delete")
            <a class="dropdown-item {{ $deleteClass }}" href="javascript:;"
               data-id="{{ $row->id }}" data-name="{{ $row->judul ?? $row->id }}">
                <i class="dw dw-delete-3"></i> Hapus
            </a>
        @endcan
    </div>
</div>
