@extends('layouts.admin')

@section('title', 'Role & Permission')

@section('content')
    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">Role &amp; Permission</h2>
        @can('role.create')
            <button type="button" class="btn btn-primary" id="btn-add-role">
                <i class="icon-copy dw dw-add"></i> Tambah Role
            </button>
        @endcan
    </div>

    <div class="card-box pd-20">
        <table class="data-table table stripe hover nowrap" id="dt-role">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Jumlah Permission</th>
                    <th>Jumlah User</th>
                    <th>Dibuat</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>

    @include('admin.role.partials.form-modal', ['groupedPermissions' => $groupedPermissions])
@endsection

@push('scripts')
<script>
$(function () {
    const dt = makeDataTable('#dt-role', {
        ajax: '{{ route('admin.role.datatable') }}',
        columns: [
            { data: 'id', name: 'id', width: '50px' },
            { data: 'name', name: 'name' },
            { data: 'permissions_count', name: 'permissions_count', width: '160px' },
            { data: 'users_count', name: 'users_count', width: '120px' },
            { data: 'created_at', name: 'created_at', width: '150px' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '160px', className: 'text-right' },
        ],
        order: [[0, 'asc']],
    });

    const $modal = $('#modal-role');
    const $form = $('#form-role');

    $('#btn-add-role').on('click', () => openCreate());

    $(document).on('click', '.btn-edit-role', function () {
        const id = $(this).data('id');
        swalLoading('Memuat data');
        $.get('{{ url('admin/role') }}/' + id, function (res) {
            swalClose();
            if (!res.ok) return swalError();
            $form.find('input[name="name"]').val(res.data.name);
            $form.attr('data-id', res.data.id);
            $('input[name="permissions[]"]', $form).prop('checked', false);
            res.data.permissions.forEach(pid => {
                $('input[name="permissions[]"][value="' + pid + '"]', $form).prop('checked', true);
            });
            $('#modal-role-title').text('Edit Role');
            $modal.modal('show');
        }).fail(handleAjaxError);
    });

    $(document).on('click', '.btn-delete-role', function () {
        const id = $(this).data('id');
        const name = $(this).data('name');
        swalConfirm({ text: 'Hapus role ' + name + '?' }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({
                url: '{{ url('admin/role') }}/' + id,
                method: 'DELETE',
                success: res => { swalToast('success', res.message); reloadDataTable('#dt-role'); },
                error: handleAjaxError,
            });
        });
    });

    $form.on('submit', function (e) {
        e.preventDefault();
        const id = $form.attr('data-id');
        const url = id ? '{{ url('admin/role') }}/' + id : '{{ route('admin.role.store') }}';
        const method = id ? 'PUT' : 'POST';
        $.ajax({
            url, method,
            data: $form.serialize(),
            success: res => {
                $modal.modal('hide');
                swalToast('success', res.message);
                reloadDataTable('#dt-role');
            },
            error: handleAjaxError,
        });
    });

    function openCreate () {
        $form[0].reset();
        $form.removeAttr('data-id');
        $('#modal-role-title').text('Tambah Role');
        $modal.modal('show');
    }
});
</script>
@endpush
