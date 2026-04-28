<div class="dropdown">
    <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
        <i class="dw dw-more"></i>
    </a>
    <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
        @can('user.update')
            <a class="dropdown-item btn-edit-user" href="javascript:;" data-id="{{ $row->id }}">
                <i class="dw dw-edit2"></i> Edit
            </a>
            <a class="dropdown-item btn-block-user" href="javascript:;" data-id="{{ $row->id }}">
                <i class="dw dw-{{ $row->block ? 'unlock' : 'lock' }}"></i> {{ $row->block ? 'Aktifkan' : 'Blokir' }}
            </a>
        @endcan
        @can('user.delete')
            <a class="dropdown-item btn-delete-user" href="javascript:;" data-id="{{ $row->id }}" data-name="{{ $row->username }}">
                <i class="dw dw-delete-3"></i> Hapus
            </a>
        @endcan
    </div>
</div>
