@extends('layouts.admin')

@section('title', 'Master Golongan Darah')

@section('content')
    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">Master Golongan Darah</h2>
        @can('darah.create')
            <button type="button" class="btn btn-primary" id="btn-add-darah">
                <i class="icon-copy dw dw-add"></i> Tambah
            </button>
        @endcan
    </div>

    <div class="card-box pd-20">
        <table class="data-table table stripe hover nowrap" id="dt-darah">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Golongan Darah</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>

    <div class="modal fade" id="modal-darah" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="form-darah">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal-darah-title">Tambah Golongan Darah</h5>
                        <div class="modal-subtitle">Data golongan darah mahasiswa</div>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Golongan Darah <span class="text-danger">*</span></label>
                            <input type="text" name="golongan" class="form-control" maxlength="10" required>
                            <small class="field-hint">Contoh: A, B, AB, O, A+, B-</small>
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
    makeDataTable('#dt-darah', {
        ajax: '{{ route('admin.darah.datatable') }}',
        columns: [
            { data: 'id', name: 'id', width: '60px' },
            { data: 'golongan', name: 'golongan' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '90px', className: 'text-right' },
        ],
        order: [[1, 'asc']],
    });

    const $modal = $('#modal-darah');
    const $form = $('#form-darah');

    $('#btn-add-darah').on('click', () => {
        $form[0].reset(); $form.removeAttr('data-id');
        $('#modal-darah-title').text('Tambah Golongan Darah');
        $modal.modal('show');
    });

    $(document).on('click', '.btn-edit-darah', function () {
        const id = $(this).data('id');
        swalLoading('Memuat data');
        $.get('{{ url('admin/darah') }}/' + id, function (res) {
            swalClose();
            const d = res.data;
            $form.attr('data-id', d.id);
            $form.find('[name="golongan"]').val(d.golongan);
            $('#modal-darah-title').text('Edit Golongan Darah');
            $modal.modal('show');
        }).fail(handleAjaxError);
    });

    $(document).on('click', '.btn-delete-darah', function () {
        const id = $(this).data('id');
        const name = $(this).data('name');
        swalConfirm({ text: 'Hapus golongan darah "' + name + '"?' }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({ url: '{{ url('admin/darah') }}/' + id, method: 'DELETE',
                success: res => { swalToast('success', res.message); reloadDataTable('#dt-darah'); },
                error: handleAjaxError });
        });
    });

    $form.on('submit', function (e) {
        e.preventDefault();
        const id = $form.attr('data-id');
        const url = id ? '{{ url('admin/darah') }}/' + id : '{{ route('admin.darah.store') }}';
        const method = id ? 'PUT' : 'POST';
        $.ajax({ url, method, data: $form.serialize(),
            success: res => { $modal.modal('hide'); swalToast('success', res.message); reloadDataTable('#dt-darah'); },
            error: handleAjaxError });
    });
});
</script>
@endpush
