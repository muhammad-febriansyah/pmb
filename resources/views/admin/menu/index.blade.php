@extends('layouts.admin')

@section('title', 'Menu Manager')

@push('styles')
<style>
    .menu-tree, .menu-tree ul { list-style: none; padding-left: 25px; }
    .menu-tree > li { list-style: none; padding-left: 0; }
    .menu-node {
        display: flex; align-items: center; justify-content: space-between;
        padding: 8px 12px; margin-bottom: 6px; background: #fff;
        border: 1px solid #e6e9ed; border-radius: 4px;
        cursor: grab;
    }
    .menu-node:hover { background: #f9fafb; }
    .menu-node .drag-handle { color: #9aa0a6; margin-right: 8px; }
    .menu-tree .sortable-ghost { opacity: 0.4; background: #cfe2ff; }
</style>
@endpush

@section('content')
    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">Menu Manager</h2>
        <div>
            @can('menu.create')
                <button type="button" class="btn btn-primary" id="btn-add-menu">
                    <i class="icon-copy dw dw-add"></i> Tambah Menu
                </button>
            @endcan
        </div>
    </div>

    <div class="card-box pd-20">
        <div class="d-flex align-items-center mb-3">
            <label class="mb-0 mr-2">Grup:</label>
            <select id="select-group" class="form-control" style="max-width:240px">
                @foreach ($groups as $g)
                    <option value="{{ $g->slug }}" @selected($activeGroup && $g->id === $activeGroup->id)>{{ $g->title }}</option>
                @endforeach
            </select>
            <small class="ml-3 text-muted">Drag &amp; drop untuk mengubah urutan/parent.</small>
        </div>

        <ul class="menu-tree" id="menu-tree" data-group-id="{{ $activeGroup?->id }}">
            @foreach ($tree as $node)
                @include('admin.menu.partials.tree-node', ['node' => $node])
            @endforeach
        </ul>
    </div>

    @include('admin.menu.partials.form-modal', [
        'groups' => $groups,
        'permissions' => $permissions,
        'menusFlat' => $menusFlat,
    ])
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script>
$(function () {
    const $modal = $('#modal-menu');
    const $form = $('#form-menu');

    initSortable();

    $('#select-group').on('change', function () {
        window.location = '?group=' + this.value;
    });

    $('#btn-add-menu').on('click', () => openCreate());

    $(document).on('click', '.btn-edit-menu', function () {
        const id = $(this).data('id');
        swalLoading('Memuat data');
        $.get('{{ url('admin/menu') }}/' + id, function (res) {
            swalClose();
            if (!res.ok) return swalError();
            const d = res.data;
            $form[0].reset();
            $form.attr('data-id', d.id);
            $form.find('[name="group_id"]').val(d.group_id);
            $form.find('[name="parent_id"]').val(d.parent_id || '');
            $form.find('[name="title"]').val(d.title);
            $form.find('[name="icon"]').val(d.icon || '');
            $form.find('[name="route_name"]').val(d.route_name || '');
            $form.find('[name="url"]').val(d.url || '');
            $form.find('[name="permission_name"]').val(d.permission_name || '');
            $form.find('[name="position"]').val(d.position);
            $form.find('[name="target"]').val(d.target);
            $form.find('[name="active"]').prop('checked', !!d.active);
            $('#modal-menu-title').text('Edit Menu');
            $modal.modal('show');
        }).fail(handleAjaxError);
    });

    $(document).on('click', '.btn-delete-menu', function () {
        const id = $(this).data('id');
        const title = $(this).data('title');
        swalConfirm({ text: 'Hapus menu "' + title + '" beserta semua child-nya?' }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({
                url: '{{ url('admin/menu') }}/' + id,
                method: 'DELETE',
                success: res => { swalToast('success', res.message); location.reload(); },
                error: handleAjaxError,
            });
        });
    });

    $form.on('submit', function (e) {
        e.preventDefault();
        const id = $form.attr('data-id');
        const url = id ? '{{ url('admin/menu') }}/' + id : '{{ route('admin.menu.store') }}';
        const method = id ? 'PUT' : 'POST';
        $.ajax({
            url, method,
            data: $form.serialize(),
            success: res => {
                $modal.modal('hide');
                swalToast('success', res.message);
                location.reload();
            },
            error: handleAjaxError,
        });
    });

    function openCreate () {
        $form[0].reset();
        $form.removeAttr('data-id');
        $form.find('[name="group_id"]').val('{{ $activeGroup?->id }}');
        $form.find('[name="active"]').prop('checked', true);
        $form.find('[name="target"]').val('_self');
        $('#modal-menu-title').text('Tambah Menu');
        $modal.modal('show');
    }

    function initSortable () {
        document.querySelectorAll('.menu-tree, .menu-tree ul').forEach(el => {
            new Sortable(el, {
                group: 'menu',
                animation: 150,
                fallbackOnBody: true,
                handle: '.drag-handle',
                onEnd: () => collectAndSave(),
            });
        });
    }

    function collectAndSave () {
        const items = [];
        function walk ($ul, parentId) {
            $ul.children('li').each(function (idx) {
                const id = +$(this).data('id');
                items.push({ id, parent_id: parentId, position: idx + 1 });
                const $sub = $(this).children('ul');
                if ($sub.length) walk($sub, id);
            });
        }
        walk($('#menu-tree'), null);

        $.ajax({
            url: '{{ route('admin.menu.reorder') }}',
            method: 'POST',
            data: { items },
            success: res => swalToast('success', res.message),
            error: handleAjaxError,
        });
    }
});
</script>
@endpush
