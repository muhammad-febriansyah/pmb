@extends('layouts.admin')

@section('title', 'Master Jenjang Studi')

@section('content')
    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">Master Jenjang Studi</h2>
        @can('jenjang.create')
            <button type="button" class="btn btn-primary" id="btn-add-jenjang">
                <i class="icon-copy dw dw-add"></i> Tambah
            </button>
        @endcan
    </div>

    <div class="card-box pd-20">
        <table class="data-table table stripe hover nowrap" id="dt-jenjang">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kode</th>
                    <th>Singkatan</th>
                    <th>Nama</th>
                    <th>Jumlah Prodi</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>

    <div class="modal fade" id="modal-jenjang" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="form-jenjang">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal-jenjang-title">Tambah Jenjang</h5>
                        <div class="modal-subtitle">Level pendidikan perguruan tinggi (D3, S1, S2, dll)</div>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Kode</label>
                                <input type="text" name="kode" class="form-control" maxlength="5">
                                <div class="field-hint">Kode internal sistem</div>
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Singkatan</label>
                                <input type="text" name="singkatan" class="form-control" maxlength="5" placeholder="S1, S2, S3">
                                <div class="field-hint">Contoh: S1, S2, D3, S3</div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Nama <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="modal-toggle-row mt-3">
                            <div class="custom-control custom-switch mb-0">
                                <input type="checkbox" id="jenjang-aktif" name="aktif" value="1" class="custom-control-input">
                                <label class="custom-control-label" for="jenjang-aktif"></label>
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
    makeDataTable('#dt-jenjang', {
        ajax: '{{ route('admin.jenjang.datatable') }}',
        columns: [
            { data: 'id', name: 'id', width: '60px' },
            { data: 'kode', name: 'kode' },
            { data: 'singkatan', name: 'singkatan' },
            { data: 'nama', name: 'nama' },
            { data: 'program_studis_count', name: 'program_studis_count', width: '120px' },
            { data: 'aktif_label', name: 'aktif', orderable: false, width: '90px' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '90px', className: 'text-right' },
        ],
        order: [[0, 'asc']],
    });

    const $modal = $('#modal-jenjang');
    const $form = $('#form-jenjang');

    $('#btn-add-jenjang').on('click', () => {
        $form[0].reset(); $form.removeAttr('data-id');
        $form.find('[name="aktif"]').prop('checked', true);
        $('#modal-jenjang-title').text('Tambah Jenjang');
        $modal.modal('show');
    });

    $(document).on('click', '.btn-edit-jenjang', function () {
        const id = $(this).data('id');
        swalLoading('Memuat data');
        $.get('{{ url('admin/jenjang') }}/' + id, function (res) {
            swalClose();
            const d = res.data;
            $form.attr('data-id', d.id);
            $form.find('[name="kode"]').val(d.kode || '');
            $form.find('[name="singkatan"]').val(d.singkatan || '');
            $form.find('[name="nama"]').val(d.nama);
            $form.find('[name="aktif"]').prop('checked', !!d.aktif);
            $('#modal-jenjang-title').text('Edit Jenjang');
            $modal.modal('show');
        }).fail(handleAjaxError);
    });

    $(document).on('click', '.btn-delete-jenjang', function () {
        const id = $(this).data('id'); const name = $(this).data('name');
        swalConfirm({ text: 'Hapus jenjang "' + name + '"?' }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({ url: '{{ url('admin/jenjang') }}/' + id, method: 'DELETE',
                success: res => { swalToast('success', res.message); reloadDataTable('#dt-jenjang'); },
                error: handleAjaxError });
        });
    });

    $form.on('submit', function (e) {
        e.preventDefault();
        const id = $form.attr('data-id');
        const url = id ? '{{ url('admin/jenjang') }}/' + id : '{{ route('admin.jenjang.store') }}';
        const method = id ? 'PUT' : 'POST';
        $.ajax({ url, method, data: $form.serialize(),
            success: res => { $modal.modal('hide'); swalToast('success', res.message); reloadDataTable('#dt-jenjang'); },
            error: handleAjaxError });
    });
});
</script>
@endpush
