@extends('layouts.admin')

@section('title', 'User')

@section('content')
    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">User</h2>
        @can('user.create')
            <button type="button" class="btn btn-primary" id="btn-add-user">
                <i class="icon-copy dw dw-add"></i> Tambah User
            </button>
        @endcan
    </div>

    <div class="card-box pd-20">
        <table class="data-table table stripe hover nowrap" id="dt-user">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Username</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Dibuat</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>

    @include('admin.user.partials.form-modal', ['roles' => $roles])
@endsection

@push('scripts')
<script>
$(function () {
    makeDataTable('#dt-user', {
        ajax: '{{ route('admin.user.datatable') }}',
        columns: [
            { data: 'id', name: 'id', width: '50px' },
            { data: 'username', name: 'username' },
            { data: 'name', name: 'name' },
            { data: 'email', name: 'email' },
            { data: 'roles_label', name: 'roles_label', orderable: false, searchable: false },
            { data: 'block_label', name: 'block', orderable: false, searchable: false, width: '90px' },
            { data: 'created_at', name: 'created_at', width: '120px' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '100px', className: 'text-right' },
        ],
        order: [[0, 'asc']],
    });

    const $modal = $('#modal-user');
    const $form = $('#form-user');

    $('#btn-add-user').on('click', () => openCreate());

    $(document).on('click', '.btn-edit-user', function () {
        const id = $(this).data('id');
        swalLoading('Memuat data');
        $.get('{{ url('admin/user') }}/' + id, function (res) {
            swalClose();
            if (!res.ok) return swalError();
            const d = res.data;
            $form[0].reset();
            $form.attr('data-id', d.id);
            $form.find('[name="username"]').val(d.username);
            $form.find('[name="name"]').val(d.name);
            $form.find('[name="email"]').val(d.email);
            $form.find('[name="no_telp"]').val(d.no_telp || '');
            $form.find('[name="bio"]').val(d.bio || '');
            $form.find('[name="block"]').prop('checked', !!d.block);
            $('input[name="roles[]"]', $form).prop('checked', false);
            d.roles.forEach(r => $('input[name="roles[]"][value="' + r + '"]', $form).prop('checked', true));
            $('#modal-user-title').text('Edit User');
            $modal.modal('show');
        }).fail(handleAjaxError);
    });

    $(document).on('click', '.btn-delete-user', function () {
        const id = $(this).data('id');
        const name = $(this).data('name');
        swalConfirm({ text: 'Hapus user ' + name + '?' }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({
                url: '{{ url('admin/user') }}/' + id,
                method: 'DELETE',
                success: res => { swalToast('success', res.message); reloadDataTable('#dt-user'); },
                error: handleAjaxError,
            });
        });
    });

    $(document).on('click', '.btn-block-user', function () {
        const id = $(this).data('id');
        $.ajax({
            url: '{{ url('admin/user') }}/' + id + '/toggle-block',
            method: 'POST',
            success: res => { swalToast('success', res.message); reloadDataTable('#dt-user'); },
            error: handleAjaxError,
        });
    });

    $form.on('submit', function (e) {
        e.preventDefault();
        const id = $form.attr('data-id');
        const url = id ? '{{ url('admin/user') }}/' + id : '{{ route('admin.user.store') }}';
        const method = id ? 'PUT' : 'POST';
        $.ajax({
            url, method,
            data: $form.serialize(),
            success: res => {
                $modal.modal('hide');
                swalToast('success', res.message);
                reloadDataTable('#dt-user');
            },
            error: handleAjaxError,
        });
    });

    function openCreate () {
        $form[0].reset();
        $form.removeAttr('data-id');
        $('#modal-user-title').text('Tambah User');
        $modal.modal('show');
    }
});
</script>
@endpush
