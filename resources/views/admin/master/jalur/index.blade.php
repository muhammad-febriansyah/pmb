@extends('layouts.admin')

@section('title', 'Master Jalur Pendaftaran')

@section('content')
    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">Master Jalur Pendaftaran</h2>
        @can('jalur.create')
            <button type="button" class="btn btn-primary" id="btn-add-jalur">
                <i class="icon-copy dw dw-add"></i> Tambah
            </button>
        @endcan
    </div>

    <div class="card-box pd-20">
        <table class="data-table table stripe hover nowrap" id="dt-jalur">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Jenjang</th>
                    <th>Nama</th>
                    <th>Subnama</th>
                    <th>Penjelasan</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>

    <div class="modal fade" id="modal-jalur" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form id="form-jalur">
                    <div class="modal-header">
                        <div>
                            <h5 class="modal-title" id="modal-jalur-title">Tambah Jalur</h5>
                            <div class="modal-subtitle">Jalur penerimaan mahasiswa baru (reguler, mandiri, beasiswa, dll)</div>
                        </div>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="modal-section">
                            <div class="modal-section-title">Identitas Jalur</div>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label>Nama <span class="text-danger">*</span></label>
                                    <input type="text" name="nama" class="form-control" required>
                                    <small class="form-text text-muted">Nama resmi jalur pendaftaran</small>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label>Subnama</label>
                                    <input type="text" name="subnama" class="form-control">
                                    <small class="form-text text-muted">Nama tambahan (opsional)</small>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label>Jenjang Studi</label>
                                    <select name="jenjang_studi_id" class="form-control">
                                        <option value="">— Semua —</option>
                                        @foreach ($jenjangList as $j)
                                            <option value="{{ $j->id }}">{{ $j->nama }}</option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Kosongkan jika berlaku untuk semua jenjang</small>
                                </div>
                            </div>
                        </div>
                        <div class="modal-section">
                            <div class="modal-section-title">Konten</div>
                            <div class="row">
                                <div class="col-md-8 form-group">
                                    <label>Penjelasan Singkat</label>
                                    <input type="text" name="penjelasan" class="form-control" maxlength="200">
                                    <small class="form-text text-muted">Kalimat singkat, maks 200 karakter</small>
                                </div>
                                <div class="col-12 form-group">
                                    <label>Deskripsi</label>
                                    <textarea name="deskripsi" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-section">
                            <div class="modal-section-title">SEO &amp; Status</div>
                            <div class="row">
                                <div class="col-md-8 form-group">
                                    <label>SEO Slug</label>
                                    <input type="text" name="seo" class="form-control">
                                    <small class="form-text text-muted">Slug URL, contoh: jalur-reguler</small>
                                </div>
                                <div class="col-12">
                                    <div class="modal-toggle-row">
                                        <div class="custom-control custom-switch mb-0">
                                            <input type="checkbox" id="jalur-aktif" name="aktif" value="1" class="custom-control-input">
                                            <label class="custom-control-label" for="jalur-aktif"></label>
                                        </div>
                                        <div><div class="toggle-label">Aktif</div><div class="toggle-sub">Jalur tersedia untuk pendaftaran</div></div>
                                    </div>
                                </div>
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
    makeDataTable('#dt-jalur', {
        ajax: '{{ route('admin.jalur.datatable') }}',
        columns: [
            { data: 'id', name: 'id', width: '60px' },
            { data: 'jenjang_label', name: 'jenjangStudi.singkatan', width: '80px' },
            { data: 'nama', name: 'nama' },
            { data: 'subnama', name: 'subnama' },
            { data: 'penjelasan', name: 'penjelasan' },
            { data: 'aktif_label', name: 'aktif', orderable: false, width: '90px' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '90px', className: 'text-right' },
        ],
        order: [[0, 'asc']],
    });

    const $modal = $('#modal-jalur');
    const $form = $('#form-jalur');

    $('#btn-add-jalur').on('click', () => {
        $form[0].reset(); $form.removeAttr('data-id');
        $form.find('[name="aktif"]').prop('checked', true);
        $('#modal-jalur-title').text('Tambah Jalur');
        $modal.modal('show');
    });

    $(document).on('click', '.btn-edit-jalur', function () {
        const id = $(this).data('id');
        swalLoading('Memuat data');
        $.get('{{ url('admin/jalur') }}/' + id, function (res) {
            swalClose();
            const d = res.data;
            $form.attr('data-id', d.id);
            $form.find('[name="nama"]').val(d.nama);
            $form.find('[name="subnama"]').val(d.subnama || '');
            $form.find('[name="jenjang_studi_id"]').val(d.jenjang_studi_id || '');
            $form.find('[name="seo"]').val(d.seo || '');
            $form.find('[name="penjelasan"]').val(d.penjelasan || '');
            $form.find('[name="deskripsi"]').val(d.deskripsi || '');
            $form.find('[name="aktif"]').prop('checked', !!d.aktif);
            $('#modal-jalur-title').text('Edit Jalur');
            $modal.modal('show');
        }).fail(handleAjaxError);
    });

    $(document).on('click', '.btn-delete-jalur', function () {
        const id = $(this).data('id'); const name = $(this).data('name');
        swalConfirm({ text: 'Hapus jalur "' + name + '"?' }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({ url: '{{ url('admin/jalur') }}/' + id, method: 'DELETE',
                success: res => { swalToast('success', res.message); reloadDataTable('#dt-jalur'); },
                error: handleAjaxError });
        });
    });

    $form.on('submit', function (e) {
        e.preventDefault();
        const id = $form.attr('data-id');
        const url = id ? '{{ url('admin/jalur') }}/' + id : '{{ route('admin.jalur.store') }}';
        const method = id ? 'PUT' : 'POST';
        $.ajax({ url, method, data: $form.serialize(),
            success: res => { $modal.modal('hide'); swalToast('success', res.message); reloadDataTable('#dt-jalur'); },
            error: handleAjaxError });
    });
});
</script>
@endpush
