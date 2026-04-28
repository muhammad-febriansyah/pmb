@extends('layouts.admin')

@section('title', 'Master Warga Negara')

@section('content')
    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">Master Warga Negara</h2>
        @can('warga_negara.create')
            <button type="button" class="btn btn-primary" id="btn-add-warga-negara">
                <i class="icon-copy dw dw-add"></i> Tambah
            </button>
        @endcan
    </div>

    <div class="card-box pd-20">
        <table class="data-table table stripe hover nowrap" id="dt-warga-negara">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Negara</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>

    <div class="modal fade" id="modal-warga-negara" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="form-warga-negara">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal-warga-negara-title">Tambah Warga Negara</h5>
                        <div class="modal-subtitle">Data kewarganegaraan mahasiswa</div>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nama Negara <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" maxlength="50" required>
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
    makeDataTable('#dt-warga-negara', {
        ajax: '{{ route('admin.warga_negara.datatable') }}',
        columns: [
            { data: 'id', name: 'id', width: '60px' },
            { data: 'nama', name: 'nama' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '90px', className: 'text-right' },
        ],
        order: [[1, 'asc']],
    });

    const $modal = $('#modal-warga-negara');
    const $form = $('#form-warga-negara');

    $('#btn-add-warga-negara').on('click', () => {
        $form[0].reset(); $form.removeAttr('data-id');
        $('#modal-warga-negara-title').text('Tambah Warga Negara');
        $modal.modal('show');
    });

    $(document).on('click', '.btn-edit-warga-negara', function () {
        const id = $(this).data('id');
        swalLoading('Memuat data');
        $.get('{{ url('admin/warga-negara') }}/' + id, function (res) {
            swalClose();
            const d = res.data;
            $form.attr('data-id', d.id);
            $form.find('[name="nama"]').val(d.nama);
            $('#modal-warga-negara-title').text('Edit Warga Negara');
            $modal.modal('show');
        }).fail(handleAjaxError);
    });

    $(document).on('click', '.btn-delete-warga-negara', function () {
        const id = $(this).data('id');
        const name = $(this).data('name');
        swalConfirm({ text: 'Hapus warga negara "' + name + '"?' }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({ url: '{{ url('admin/warga-negara') }}/' + id, method: 'DELETE',
                success: res => { swalToast('success', res.message); reloadDataTable('#dt-warga-negara'); },
                error: handleAjaxError });
        });
    });

    $form.on('submit', function (e) {
        e.preventDefault();
        const id = $form.attr('data-id');
        const url = id ? '{{ url('admin/warga-negara') }}/' + id : '{{ route('admin.warga-negara.store') }}';
        const method = id ? 'PUT' : 'POST';
        $.ajax({ url, method, data: $form.serialize(),
            success: res => { $modal.modal('hide'); swalToast('success', res.message); reloadDataTable('#dt-warga-negara'); },
            error: handleAjaxError });
    });
});
</script>
@endpush
