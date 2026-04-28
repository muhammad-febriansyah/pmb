@extends('layouts.admin')

@section('title', 'Master Jurusan SMTA')

@push('styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('src/plugins/select2/dist/css/select2.min.css') }}">
@endpush

@section('content')
    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">Master Jurusan SMTA</h2>
        @can('jurusan.create')
            <button type="button" class="btn btn-primary" id="btn-add-jurusan">
                <i class="icon-copy dw dw-add"></i> Tambah
            </button>
        @endcan
    </div>

    <div class="card-box pd-20">
        <table class="data-table table stripe hover nowrap" id="dt-jurusan">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Jurusan SMTA</th>
                    <th>Jumlah Prodi Terkait</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>

    <div class="modal fade" id="modal-jurusan" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <form id="form-jurusan">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal-jurusan-title">Tambah Jurusan SMTA</h5>
                        <div class="modal-subtitle">Jurusan asal sekolah calon mahasiswa</div>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nama Jurusan SMTA <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" maxlength="150" required>
                            <div class="field-hint">Nama jurusan/peminatan di SMTA</div>
                        </div>
                        <div class="form-group">
                            <label>Program Studi Terkait</label>
                            <select name="program_studi_ids[]" class="form-control select2" multiple="multiple" style="width: 100%;">
                                @foreach($prodiList as $prodi)
                                    <option value="{{ $prodi->id }}">{{ $prodi->nama }}</option>
                                @endforeach
                            </select>
                            <div class="field-hint">Pilih program studi yang menerima lulusan jurusan ini</div>
                        </div>
                        <div class="modal-toggle-row mt-3">
                            <div class="custom-control custom-switch mb-0">
                                <input type="checkbox" id="jurusan-aktif" name="aktif" value="1" class="custom-control-input">
                                <label class="custom-control-label" for="jurusan-aktif"></label>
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
<script src="{{ asset('src/plugins/select2/dist/js/select2.min.js') }}"></script>
<script>
$(function () {
    $('.select2').select2({
        placeholder: 'Pilih Program Studi',
        allowClear: true
    });

    makeDataTable('#dt-jurusan', {
        ajax: '{{ route('admin.jurusan_smta.datatable') }}',
        columns: [
            { data: 'id', name: 'id', width: '60px' },
            { data: 'nama', name: 'nama' },
            { data: 'prodi_count', name: 'prodi_count', width: '150px' },
            { data: 'aktif_label', name: 'aktif', orderable: false, width: '90px' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '90px', className: 'text-right' },
        ],
        order: [[1, 'asc']],
    });

    const $modal = $('#modal-jurusan');
    const $form = $('#form-jurusan');

    $('#btn-add-jurusan').on('click', () => {
        $form[0].reset(); $form.removeAttr('data-id');
        $form.find('.select2').val(null).trigger('change');
        $form.find('[name="aktif"]').prop('checked', true);
        $('#modal-jurusan-title').text('Tambah Jurusan SMTA');
        $modal.modal('show');
    });

    $(document).on('click', '.btn-edit-jurusan', function () {
        const id = $(this).data('id');
        swalLoading('Memuat data');
        $.get('{{ url('admin/jurusan-smta') }}/' + id, function (res) {
            swalClose();
            const d = res.data;
            $form.attr('data-id', d.id);
            $form.find('[name="nama"]').val(d.nama);
            $form.find('[name="aktif"]').prop('checked', !!d.aktif);
            $form.find('.select2').val(res.prodi_ids).trigger('change');
            $('#modal-jurusan-title').text('Edit Jurusan SMTA');
            $modal.modal('show');
        }).fail(handleAjaxError);
    });

    $(document).on('click', '.btn-delete-jurusan', function () {
        const id = $(this).data('id');
        const name = $(this).data('name');
        swalConfirm({ text: 'Hapus jurusan SMTA "' + name + '"?' }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({ url: '{{ url('admin/jurusan-smta') }}/' + id, method: 'DELETE',
                success: res => { swalToast('success', res.message); reloadDataTable('#dt-jurusan'); },
                error: handleAjaxError });
        });
    });

    $form.on('submit', function (e) {
        e.preventDefault();
        const id = $form.attr('data-id');
        const url = id ? '{{ url('admin/jurusan-smta') }}/' + id : '{{ route('admin.jurusan-smta.store') }}';
        const method = id ? 'PUT' : 'POST';
        $.ajax({ url, method, data: $form.serialize(),
            success: res => { $modal.modal('hide'); swalToast('success', res.message); reloadDataTable('#dt-jurusan'); },
            error: handleAjaxError });
    });
});
</script>
@endpush
