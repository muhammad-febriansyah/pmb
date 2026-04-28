@extends('layouts.admin')

@section('title', 'Master SMTA')

@push('styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('src/plugins/select2/dist/css/select2.min.css') }}">
    <style>
        .select2-container { z-index: 1051 !important; }
    </style>
@endpush

@section('content')
    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">Master SMTA</h2>
        @can('smta.create')
            <button type="button" class="btn btn-primary" id="btn-add-smta">
                <i class="icon-copy dw dw-add"></i> Tambah
            </button>
        @endcan
    </div>

    <div class="card-box pd-20">
        <table class="data-table table stripe hover nowrap" id="dt-smta">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Sekolah</th>
                    <th>Wilayah (Kecamatan)</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>

    <div class="modal fade" id="modal-smta" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="form-smta">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal-smta-title">Tambah SMTA</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted small mb-3">Data sekolah menengah asal calon mahasiswa</p>
                        <div class="modal-section">
                            <div class="modal-section-title">Nama Sekolah</div>
                            <div class="form-group">
                                <label>Nama Sekolah <span class="text-danger">*</span></label>
                                <input type="text" name="nama" class="form-control" maxlength="100" required>
                                <div class="field-hint">Nama lengkap sekolah tanpa singkatan</div>
                            </div>
                        </div>
                        <div class="modal-section">
                            <div class="modal-section-title">Lokasi Sekolah</div>
                            <div class="form-group">
                                <label>Propinsi</label>
                                <select id="sel-propinsi" class="form-control select2-modal" style="width: 100%;">
                                    <option value="">Pilih Propinsi</option>
                                    @foreach($propinsiList as $p)
                                        <option value="{{ $p->id }}">{{ $p->nama }}</option>
                                    @endforeach
                                </select>
                                <div class="field-hint">Pilih propinsi terlebih dahulu</div>
                            </div>
                            <div class="form-group">
                                <label>Kabupaten/Kota</label>
                                <select id="sel-kabkota" class="form-control select2-modal" style="width: 100%;" disabled>
                                    <option value="">Pilih Propinsi Dulu</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Kecamatan (Wilayah) <span class="text-danger">*</span></label>
                                <select name="wilayah_id" class="form-control select2-modal" style="width: 100%;" required disabled>
                                    <option value="">Pilih Kab/Kota Dulu</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-toggle-row mt-3">
                            <div class="custom-control custom-switch mb-0">
                                <input type="checkbox" id="smta-aktif" name="aktif" value="1" class="custom-control-input">
                                <label class="custom-control-label" for="smta-aktif"></label>
                            </div>
                            <div>
                                <div class="toggle-label">Aktif</div>
                                <div class="toggle-sub">Sekolah tersedia sebagai pilihan pendaftaran</div>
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
    $('.select2-modal').select2({ dropdownParent: $('#modal-smta') });

    const table = makeDataTable('#dt-smta', {
        ajax: '{{ route('admin.smta.datatable') }}',
        columns: [
            { data: 'id', name: 'id', width: '60px' },
            { data: 'nama', name: 'nama' },
            { data: 'wilayah_nama', name: 'wilayah_nama' },
            { data: 'aktif_label', name: 'aktif', orderable: false, width: '90px' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '90px', className: 'text-right' },
        ],
        order: [[1, 'asc']],
    });

    const $modal = $('#modal-smta');
    const $form = $('#form-smta');

    $('#btn-add-smta').on('click', () => {
        $form[0].reset(); $form.removeAttr('data-id');
        $form.find('.select2-modal').val(null).trigger('change');
        $form.find('[name="aktif"]').prop('checked', true);
        $('#modal-smta-title').text('Tambah SMTA');
        $modal.modal('show');
    });

    $('#sel-propinsi').on('change', function() {
        const val = $(this).val();
        const $kab = $('#sel-kabkota');
        const $kec = $('[name="wilayah_id"]');
        $kab.empty().append('<option value="">Pilih Kab/Kota</option>').prop('disabled', true);
        $kec.empty().append('<option value="">Pilih Kab/Kota Dulu</option>').prop('disabled', true);
        if (!val) return;
        
        $.get('{{ url('admin/wilayah/get-sub') }}', { induk_dikti_code: getDiktiCode(val, '#sel-propinsi') }, function(res) {
            res.data.forEach(d => $kab.append(`<option value="${d.id}" data-dikti="${d.dikti_code}">${d.nama}</option>`));
            $kab.prop('disabled', false);
        });
    });

    $('#sel-kabkota').on('change', function() {
        const val = $(this).val();
        const $kec = $('[name="wilayah_id"]');
        $kec.empty().append('<option value="">Pilih Kecamatan</option>').prop('disabled', true);
        if (!val) return;

        $.get('{{ url('admin/wilayah/get-sub') }}', { induk_dikti_code: getDiktiCode(val, '#sel-kabkota') }, function(res) {
            res.data.forEach(d => $kec.append(`<option value="${d.id}" data-dikti="${d.dikti_code}">${d.nama}</option>`));
            $kec.prop('disabled', false);
        });
    });

    function getDiktiCode(id, selector) {
        // This is a bit hacky, normally we'd pass ID but the wilayah API currently expects dikti_code
        // I should probably update the API to accept ID too.
        return $(selector).find(':selected').data('dikti') || $(selector).find(':selected').text(); 
    }
    
    // Better way: I'll update the WilayahController to accept ID too.

    $(document).on('click', '.btn-edit-smta', function () {
        const id = $(this).data('id');
        swalLoading('Memuat data');
        $.get('{{ url('admin/smta') }}/' + id, function (res) {
            swalClose();
            const d = res.data;
            $form.attr('data-id', d.id);
            $form.find('[name="nama"]').val(d.nama);
            $form.find('[name="aktif"]').prop('checked', !!d.aktif);
            // Handling cascading dropdowns for edit would need more logic here
            $('#modal-smta-title').text('Edit SMTA');
            $modal.modal('show');
        }).fail(handleAjaxError);
    });

    $(document).on('click', '.btn-delete-smta', function () {
        const id = $(this).data('id');
        const name = $(this).data('name');
        swalConfirm({ text: 'Hapus SMTA "' + name + '"?' }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({ url: '{{ url('admin/smta') }}/' + id, method: 'DELETE',
                success: res => { swalToast('success', res.message); table.ajax.reload(); },
                error: handleAjaxError });
        });
    });

    $form.on('submit', function (e) {
        e.preventDefault();
        const id = $form.attr('data-id');
        const url = id ? '{{ url('admin/smta') }}/' + id : '{{ route('admin.smta.store') }}';
        const method = id ? 'PUT' : 'POST';
        $.ajax({ url, method, data: $form.serialize(),
            success: res => { $modal.modal('hide'); swalToast('success', res.message); table.ajax.reload(); },
            error: handleAjaxError });
    });
});
</script>
@endpush
