@php($isProtected = $row->name === 'superadmin')
<div class="dropdown">
    <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
        <i class="dw dw-more"></i>
    </a>
    <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
        @can('role.update')
            <a class="dropdown-item btn-edit-role" href="javascript:;" data-id="{{ $row->id }}">
                <i class="dw dw-edit2"></i> Edit
            </a>
        @endcan
        @can('role.delete')
            @unless($isProtected)
                <a class="dropdown-item btn-delete-role" href="javascript:;" data-id="{{ $row->id }}" data-name="{{ $row->name }}">
                    <i class="dw dw-delete-3"></i> Hapus
                </a>
            @endunless
        @endcan
    </div>
</div>
