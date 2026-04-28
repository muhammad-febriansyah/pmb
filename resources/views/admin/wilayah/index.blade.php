@extends('layouts.admin')

@section('title', 'Master Wilayah')

@section('content')
    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">Master Wilayah</h2>
        @can('wilayah.create')
            <button type="button" class="btn btn-primary" id="btn-add-wilayah">
                <i class="icon-copy dw dw-add"></i> Tambah
            </button>
        @endcan
    </div>

    <div class="card-box pd-20 mb-30">
        <div class="row mb-20">
            <div class="col-md-4">
                <div class="form-group">
                    <label>Level</label>
                    <select id="filter-level" class="form-control">
                        <option value="">Semua Level</option>
                        <option value="1">Negara</option>
                        <option value="2">Propinsi</option>
                        <option value="3">Kabupaten/Kota</option>
                        <option value="4">Kecamatan</option>
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>Filter Propinsi</label>
                    <select id="filter-propinsi" class="form-control select2">
                        <option value="">Semua Propinsi</option>
                        @foreach($propinsiList as $p)
                            <option value="{{ $p->dikti_code }}">{{ $p->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>Filter Kab/Kota</label>
                    <select id="filter-kabkota" class="form-control select2" disabled>
                        <option value="">Pilih Propinsi Dulu</option>
                    </select>
                </div>
            </div>
        </div>

        <table class="data-table table stripe hover nowrap" id="dt-wilayah">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kode</th>
                    <th>Nama Wilayah</th>
                    <th>Level</th>
                    <th>Induk</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>

    <div class="modal fade" id="modal-wilayah" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="form-wilayah">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal-wilayah-title">Tambah Wilayah</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted small mb-3">Data administratif wilayah Indonesia (Negara → Propinsi → Kab/Kota → Kecamatan)</p>
                        <div class="modal-section">
                            <div class="modal-section-title">Tipe &amp; Hierarki</div>
                            <div class="form-group">
                                <label>Level <span class="text-danger">*</span></label>
                                <select name="level" class="form-control" required>
                                    <option value="1">Negara</option>
                                    <option value="2">Propinsi</option>
                                    <option value="3">Kab/Kota</option>
                                    <option value="4">Kecamatan</option>
                                </select>
                                <div class="field-hint">Pilih level hierarki wilayah</div>
                            </div>
                            <div class="form-group" id="group-induk" style="display:none;">
                                <label>Induk <span class="text-danger">*</span></label>
                                <select name="induk_dikti_code" class="form-control select2-modal" style="width: 100%;">
                                    <option value="">Pilih Induk</option>
                                </select>
                                <div class="field-hint">Pilih wilayah level di atasnya</div>
                            </div>
                        </div>
                        <div class="modal-section">
                            <div class="modal-section-title">Identitas Wilayah</div>
                            <div class="form-group">
                                <label>Kode Dikti</label>
                                <input type="text" name="dikti_code" class="form-control" maxlength="8">
                            </div>
                            <div class="form-group">
                                <label>Nama Wilayah <span class="text-danger">*</span></label>
                                <input type="text" name="nama" class="form-control" maxlength="100" required>
                                <div class="field-hint">Nama resmi sesuai Permendagri</div>
                            </div>
                        </div>
                        <div class="modal-section">
                            <div class="modal-section-title">Kode Referensi</div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Kode BPS</label>
                                        <input type="text" name="kode_bps" class="form-control" maxlength="7">
                                        <div class="field-hint">Kode Badan Pusat Statistik (opsional)</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Kode Dagri</label>
                                        <input type="text" name="kode_dagri" class="form-control" maxlength="7">
                                        <div class="field-hint">Kode Kementerian Dalam Negeri (opsional)</div>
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

@push('styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('src/plugins/select2/dist/css/select2.min.css') }}">
    <style>
        .select2-container { z-index: 1051 !important; }
    </style>
@endpush

@push('scripts')
<script src="{{ asset('src/plugins/select2/dist/js/select2.min.js') }}"></script>
<script>
$(function () {
    const table = makeDataTable('#dt-wilayah', {
        ajax: {
            url: '{{ route('admin.wilayah.datatable') }}',
            data: function (d) {
                d.level = $('#filter-level').val();
                const kabkota = $('#filter-kabkota').val();
                const propinsi = $('#filter-propinsi').val();
                d.induk_dikti_code = kabkota || propinsi;
            }
        },
        columns: [
            { data: 'id', name: 'id', width: '60px' },
            { data: 'dikti_code', name: 'dikti_code' },
            { data: 'nama', name: 'nama' },
            { data: 'level_label', name: 'level', width: '100px' },
            { data: 'induk_nama', name: 'induk_nama', orderable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '90px', className: 'text-right' },
        ],
        order: [[3, 'asc'], [2, 'asc']],
    });

    $('#filter-level, #filter-propinsi, #filter-kabkota').on('change', () => table.ajax.reload());

    $('#filter-propinsi').on('change', function() {
        const val = $(this).val();
        const $kab = $('#filter-kabkota');
        $kab.empty().append('<option value="">Semua Kab/Kota</option>');
        if (!val) { $kab.prop('disabled', true); return; }

        $.get('{{ route('admin.wilayah.get-sub') }}', { induk_dikti_code: val }, function(res) {
            res.data.forEach(d => $kab.append(`<option value="${d.dikti_code}">${d.nama}</option>`));
            $kab.prop('disabled', false);
        });
    });

    const $modal = $('#modal-wilayah');
    const $form = $('#form-wilayah');

    $('#btn-add-wilayah').on('click', () => {
        $form[0].reset(); $form.removeAttr('data-id');
        $('#modal-wilayah-title').text('Tambah Wilayah');
        $modal.modal('show');
    });

    $form.find('[name="level"]').on('change', function() {
        const level = parseInt($(this).val());
        const $group = $('#group-induk');
        const $select = $form.find('[name="induk_dikti_code"]');
        
        if (level === 1) {
            $group.hide(); $select.prop('required', false);
        } else {
            $group.show(); $select.prop('required', true);
            // Load potential parents based on level-1
            loadParents(level - 1);
        }
    });

    function loadParents(parentLevel, selectedVal = null) {
        const $select = $form.find('[name="induk_dikti_code"]');
        $select.empty().append('<option value="">Memuat...</option>');
        
        $.get('{{ route('admin.wilayah.datatable') }}', { level: parentLevel, length: -1 }, function(res) {
            $select.empty().append('<option value="">Pilih Induk</option>');
            res.data.forEach(d => {
                const selected = d.dikti_code === selectedVal ? 'selected' : '';
                $select.append(`<option value="${d.dikti_code}" ${selected}>${d.nama}</option>`);
            });
        });
    }

    $(document).on('click', '.btn-edit-wilayah', function () {
        const id = $(this).data('id');
        swalLoading('Memuat data');
        $.get('{{ url('admin/wilayah') }}/' + id, function (res) {
            swalClose();
            const d = res.data;
            $form.attr('data-id', d.id);
            $form.find('[name="level"]').val(d.level).trigger('change');
            $form.find('[name="dikti_code"]').val(d.dikti_code || '');
            $form.find('[name="nama"]').val(d.nama);
            $form.find('[name="kode_bps"]').val(d.kode_bps || '');
            $form.find('[name="kode_dagri"]').val(d.kode_dagri || '');
            
            if (d.level > 1) {
                loadParents(d.level - 1, d.induk_dikti_code);
            }

            $('#modal-wilayah-title').text('Edit Wilayah');
            $modal.modal('show');
        }).fail(handleAjaxError);
    });

    $(document).on('click', '.btn-delete-wilayah', function () {
        const id = $(this).data('id');
        const name = $(this).data('name');
        swalConfirm({ text: 'Hapus wilayah "' + name + '"?' }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({ url: '{{ url('admin/wilayah') }}/' + id, method: 'DELETE',
                success: res => { swalToast('success', res.message); table.ajax.reload(); },
                error: handleAjaxError });
        });
    });

    $form.on('submit', function (e) {
        e.preventDefault();
        const id = $form.attr('data-id');
        const url = id ? '{{ url('admin/wilayah') }}/' + id : '{{ route('admin.wilayah.store') }}';
        const method = id ? 'PUT' : 'POST';
        $.ajax({ url, method, data: $form.serialize(),
            success: res => { $modal.modal('hide'); swalToast('success', res.message); table.ajax.reload(); },
            error: handleAjaxError });
    });
});
</script>
@endpush
