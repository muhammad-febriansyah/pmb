@extends('layouts.admin')

@section('title', 'Master Status Nikah')

@section('content')
    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">Master Status Nikah</h2>
        @can('status_nikah.create')
            <button type="button" class="btn btn-primary" id="btn-add-status-nikah">
                <i class="icon-copy dw dw-add"></i> Tambah
            </button>
        @endcan
    </div>

    <div class="card-box pd-20">
        <table class="data-table table stripe hover nowrap" id="dt-status-nikah">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Status Nikah</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>

    <div class="modal fade" id="modal-status-nikah" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="form-status-nikah">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal-status-nikah-title">Tambah Status Nikah</h5>
                        <div class="modal-subtitle">Status pernikahan mahasiswa</div>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nama <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" maxlength="100" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(function () {
    makeDataTable('#dt-status-nikah', {
        ajax: '{{ route('admin.status_nikah.datatable') }}',
        columns: [
            { data: 'id', name: 'id', width: '60px' },
            { data: 'nama', name: 'nama' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '90px', className: 'text-right' },
        ],
        order: [[1, 'asc']],
    });

    const $modal = $('#modal-status-nikah');
    const $form = $('#form-status-nikah');

    $('#btn-add-status-nikah').on('click', () => {
        $form[0].reset(); $form.removeAttr('data-id');
        $('#modal-status-nikah-title').text('Tambah Status Nikah');
        $modal.modal('show');
    });

    $(document).on('click', '.btn-edit-status-nikah', function () {
        const id = $(this).data('id');
        swalLoading('Memuat data');
        $.get('{{ url('admin/status-nikah') }}/' + id, function (res) {
            swalClose();
            const d = res.data;
            $form.attr('data-id', d.id);
            $form.find('[name="nama"]').val(d.nama);
            $('#modal-status-nikah-title').text('Edit Status Nikah');
            $modal.modal('show');
        }).fail(handleAjaxError);
    });

    $(document).on('click', '.btn-delete-status-nikah', function () {
        const id = $(this).data('id');
        const name = $(this).data('name');
        swalConfirm({ text: 'Hapus status nikah "' + name + '"?' }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({ url: '{{ url('admin/status-nikah') }}/' + id, method: 'DELETE',
                success: res => { swalToast('success', res.message); reloadDataTable('#dt-status-nikah'); },
                error: handleAjaxError });
        });
    });

    $form.on('submit', function (e) {
        e.preventDefault();
        const id = $form.attr('data-id');
        const url = id ? '{{ url('admin/status-nikah') }}/' + id : '{{ route('admin.status-nikah.store') }}';
        const method = id ? 'PUT' : 'POST';
        $.ajax({ url, method, data: $form.serialize(),
            success: res => { $modal.modal('hide'); swalToast('success', res.message); reloadDataTable('#dt-status-nikah'); },
            error: handleAjaxError });
    });
});
</script>
@endpush
