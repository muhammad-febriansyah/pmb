@extends('layouts.admin')

@section('title', 'Role & Permission')

@section('content')
    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">Role &amp; Permission</h2>
        @can('role.create')
            <a href="{{ route('admin.role.create') }}" class="btn btn-primary">
                <i class="icon-copy dw dw-add"></i> Tambah Role
            </a>
        @endcan
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif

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
@endsection

@push('scripts')
<script>
$(function () {
    makeDataTable('#dt-role', {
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

    $(document).on('click', '.btn-delete-role', function () {
        const id   = $(this).data('id');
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
});
</script>
@endpush
