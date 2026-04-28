<li data-id="{{ $node->id }}">
    <div class="menu-node">
        <div class="d-flex align-items-center">
            <i class="dw dw-menu drag-handle"></i>
            @if($node->icon)<i class="{{ $node->icon }} mr-2"></i>@endif
            <strong>{{ $node->title }}</strong>
            @if(! $node->active)<span class="badge badge-secondary ml-2">nonaktif</span>@endif
            @if($node->permission_name)<span class="badge badge-info ml-2">{{ $node->permission_name }}</span>@endif
        </div>
        <div>
            @can('menu.update')
                <button type="button" class="btn btn-sm btn-outline-primary btn-edit-menu" data-id="{{ $node->id }}">
                    <i class="dw dw-edit2"></i>
                </button>
            @endcan
            @can('menu.delete')
                <button type="button" class="btn btn-sm btn-outline-danger btn-delete-menu" data-id="{{ $node->id }}" data-title="{{ $node->title }}">
                    <i class="dw dw-delete-3"></i>
                </button>
            @endcan
        </div>
    </div>
    @if ($node->descendants->isNotEmpty())
        <ul>
            @foreach ($node->descendants as $child)
                @include('admin.menu.partials.tree-node', ['node' => $child])
            @endforeach
        </ul>
    @endif
</li>
