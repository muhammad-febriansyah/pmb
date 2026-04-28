@extends('layouts.admin')

@section('title', 'Master Agama')

@section('content')
    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">Master Agama</h2>
        @can('agama.create')
            <button type="button" class="btn btn-primary" id="btn-add-agama">
                <i class="icon-copy dw dw-add"></i> Tambah
            </button>
        @endcan
    </div>

    <div class="card-box pd-20">
        <table class="data-table table stripe hover nowrap" id="dt-agama">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kode Dikti</th>
                    <th>Nama Agama</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>

    <div class="modal fade" id="modal-agama" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="form-agama">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal-agama-title">Tambah Agama</h5>
                        <div class="modal-subtitle">Data referensi agama sesuai standar Dikti</div>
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
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="modal-toggle-row mt-3">
                            <div class="custom-control custom-switch mb-0">
                                <input type="checkbox" id="agama-aktif" name="aktif" value="1" class="custom-control-input">
                                <label class="custom-control-label" for="agama-aktif"></label>
                            </div>
                            <div>
                                <div class="toggle-label">Aktif</div>
                                <div class="toggle-sub">Data akan tersedia sebagai pilihan</div>
                            </div>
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
    makeDataTable('#dt-agama', {
        ajax: '{{ route('admin.agama.datatable') }}',
        columns: [
            { data: 'id', name: 'id', width: '60px' },
            { data: 'dikti_code', name: 'dikti_code' },
            { data: 'nama', name: 'nama' },
            { data: 'aktif_label', name: 'aktif', orderable: false, width: '90px' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '90px', className: 'text-right' },
        ],
        order: [[2, 'asc']],
    });

    const $modal = $('#modal-agama');
    const $form = $('#form-agama');

    $('#btn-add-agama').on('click', () => {
        $form[0].reset(); $form.removeAttr('data-id');
        $form.find('[name="aktif"]').prop('checked', true);
        $('#modal-agama-title').text('Tambah Agama');
        $modal.modal('show');
    });

    $(document).on('click', '.btn-edit-agama', function () {
        const id = $(this).data('id');
        swalLoading('Memuat data');
        $.get('{{ url('admin/agama') }}/' + id, function (res) {
            swalClose();
            const d = res.data;
            $form.attr('data-id', d.id);
            $form.find('[name="dikti_code"]').val(d.dikti_code || '');
            $form.find('[name="nama"]').val(d.nama);
            $form.find('[name="aktif"]').prop('checked', !!d.aktif);
            $('#modal-agama-title').text('Edit Agama');
            $modal.modal('show');
        }).fail(handleAjaxError);
    });

    $(document).on('click', '.btn-delete-agama', function () {
        const id = $(this).data('id');
        const name = $(this).data('name');
        swalConfirm({ text: 'Hapus agama "' + name + '"?' }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({ url: '{{ url('admin/agama') }}/' + id, method: 'DELETE',
                success: res => { swalToast('success', res.message); reloadDataTable('#dt-agama'); },
                error: handleAjaxError });
        });
    });

    $form.on('submit', function (e) {
        e.preventDefault();
        const id = $form.attr('data-id');
        const url = id ? '{{ url('admin/agama') }}/' + id : '{{ route('admin.agama.store') }}';
        const method = id ? 'PUT' : 'POST';
        $.ajax({ url, method, data: $form.serialize(),
            success: res => { $modal.modal('hide'); swalToast('success', res.message); reloadDataTable('#dt-agama'); },
            error: handleAjaxError });
    });
});
</script>
@endpush
