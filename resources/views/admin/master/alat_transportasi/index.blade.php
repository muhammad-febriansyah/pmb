@extends('layouts.admin')

@section('title', 'Master Alat Transportasi')

@section('content')
    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">Master Alat Transportasi</h2>
        @can('alat_transportasi.create')
            <button type="button" class="btn btn-primary" id="btn-add-alat-transportasi">
                <i class="icon-copy dw dw-add"></i> Tambah
            </button>
        @endcan
    </div>

    <div class="card-box pd-20">
        <table class="data-table table stripe hover nowrap" id="dt-alat-transportasi">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kode Dikti</th>
                    <th>Nama Alat Transportasi</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>

    <div class="modal fade" id="modal-alat-transportasi" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="form-alat-transportasi">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal-alat-transportasi-title">Tambah Alat Transportasi</h5>
                        <div class="modal-subtitle">Alat transportasi yang digunakan mahasiswa</div>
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
    makeDataTable('#dt-alat-transportasi', {
        ajax: '{{ route('admin.alat_transportasi.datatable') }}',
        columns: [
            { data: 'id', name: 'id', width: '60px' },
            { data: 'dikti_code', name: 'dikti_code' },
            { data: 'nama', name: 'nama' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '90px', className: 'text-right' },
        ],
        order: [[2, 'asc']],
    });

    const $modal = $('#modal-alat-transportasi');
    const $form = $('#form-alat-transportasi');

    $('#btn-add-alat-transportasi').on('click', () => {
        $form[0].reset(); $form.removeAttr('data-id');
        $('#modal-alat-transportasi-title').text('Tambah Alat Transportasi');
        $modal.modal('show');
    });

    $(document).on('click', '.btn-edit-alat-transportasi', function () {
        const id = $(this).data('id');
        swalLoading('Memuat data');
        $.get('{{ url('admin/alat-transportasi') }}/' + id, function (res) {
            swalClose();
            const d = res.data;
            $form.attr('data-id', d.id);
            $form.find('[name="dikti_code"]').val(d.dikti_code || '');
            $form.find('[name="nama"]').val(d.nama);
            $('#modal-alat-transportasi-title').text('Edit Alat Transportasi');
            $modal.modal('show');
        }).fail(handleAjaxError);
    });

    $(document).on('click', '.btn-delete-alat-transportasi', function () {
        const id = $(this).data('id');
        const name = $(this).data('name');
        swalConfirm({ text: 'Hapus alat transportasi "' + name + '"?' }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({ url: '{{ url('admin/alat-transportasi') }}/' + id, method: 'DELETE',
                success: res => { swalToast('success', res.message); reloadDataTable('#dt-alat-transportasi'); },
                error: handleAjaxError });
        });
    });

    $form.on('submit', function (e) {
        e.preventDefault();
        const id = $form.attr('data-id');
        const url = id ? '{{ url('admin/alat-transportasi') }}/' + id : '{{ route('admin.alat-transportasi.store') }}';
        const method = id ? 'PUT' : 'POST';
        $.ajax({ url, method, data: $form.serialize(),
            success: res => { $modal.modal('hide'); swalToast('success', res.message); reloadDataTable('#dt-alat-transportasi'); },
            error: handleAjaxError });
    });
});
</script>
@endpush
