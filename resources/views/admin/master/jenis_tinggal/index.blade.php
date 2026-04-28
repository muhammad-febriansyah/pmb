@extends('layouts.admin')

@section('title', 'Master Jenis Tinggal')

@section('content')
    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">Master Jenis Tinggal</h2>
        @can('jenis_tinggal.create')
            <button type="button" class="btn btn-primary" id="btn-add-jenis-tinggal">
                <i class="icon-copy dw dw-add"></i> Tambah
            </button>
        @endcan
    </div>

    <div class="card-box pd-20">
        <table class="data-table table stripe hover nowrap" id="dt-jenis-tinggal">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kode Dikti</th>
                    <th>Nama Jenis Tinggal</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>

    <div class="modal fade" id="modal-jenis-tinggal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="form-jenis-tinggal">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal-jenis-tinggal-title">Tambah Jenis Tinggal</h5>
                        <div class="modal-subtitle">Data jenis tempat tinggal mahasiswa</div>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Kode Dikti</label>
                            <input type="text" name="dikti_code" class="form-control" maxlength="10">
                            <small class="field-hint">Kode sesuai standar Dikti (opsional)</small>
                        </div>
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
    makeDataTable('#dt-jenis-tinggal', {
        ajax: '{{ route('admin.jenis_tinggal.datatable') }}',
        columns: [
            { data: 'id', name: 'id', width: '60px' },
            { data: 'dikti_code', name: 'dikti_code' },
            { data: 'nama', name: 'nama' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '90px', className: 'text-right' },
        ],
        order: [[2, 'asc']],
    });

    const $modal = $('#modal-jenis-tinggal');
    const $form = $('#form-jenis-tinggal');

    $('#btn-add-jenis-tinggal').on('click', () => {
        $form[0].reset(); $form.removeAttr('data-id');
        $('#modal-jenis-tinggal-title').text('Tambah Jenis Tinggal');
        $modal.modal('show');
    });

    $(document).on('click', '.btn-edit-jenis-tinggal', function () {
        const id = $(this).data('id');
        swalLoading('Memuat data');
        $.get('{{ url('admin/jenis-tinggal') }}/' + id, function (res) {
            swalClose();
            const d = res.data;
            $form.attr('data-id', d.id);
            $form.find('[name="dikti_code"]').val(d.dikti_code || '');
            $form.find('[name="nama"]').val(d.nama);
            $('#modal-jenis-tinggal-title').text('Edit Jenis Tinggal');
            $modal.modal('show');
        }).fail(handleAjaxError);
    });

    $(document).on('click', '.btn-delete-jenis-tinggal', function () {
        const id = $(this).data('id');
        const name = $(this).data('name');
        swalConfirm({ text: 'Hapus jenis tinggal "' + name + '"?' }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({ url: '{{ url('admin/jenis-tinggal') }}/' + id, method: 'DELETE',
                success: res => { swalToast('success', res.message); reloadDataTable('#dt-jenis-tinggal'); },
                error: handleAjaxError });
        });
    });

    $form.on('submit', function (e) {
        e.preventDefault();
        const id = $form.attr('data-id');
        const url = id ? '{{ url('admin/jenis-tinggal') }}/' + id : '{{ route('admin.jenis-tinggal.store') }}';
        const method = id ? 'PUT' : 'POST';
        $.ajax({ url, method, data: $form.serialize(),
            success: res => { $modal.modal('hide'); swalToast('success', res.message); reloadDataTable('#dt-jenis-tinggal'); },
            error: handleAjaxError });
    });
});
</script>
@endpush
