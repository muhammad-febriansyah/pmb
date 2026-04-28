@extends('layouts.admin')

@section('title', 'Master Program Studi')

@section('content')
    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">Master Program Studi</h2>
        @can('prodi.create')
            <button type="button" class="btn btn-primary" id="btn-add-prodi">
                <i class="icon-copy dw dw-add"></i> Tambah
            </button>
        @endcan
    </div>

    <div class="card-box pd-20">
        <table class="data-table table stripe hover nowrap" id="dt-prodi">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kode Dikti</th>
                    <th>Fakultas</th>
                    <th>Jenjang</th>
                    <th>Nama</th>
                    <th>Biaya Daftar</th>
                    <th>Biaya SPP</th>
                    <th>SKS</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>

    <div class="modal fade" id="modal-prodi" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form id="form-prodi">
                    <div class="modal-header">
                        <div>
                            <h5 class="modal-title" id="modal-prodi-title">Tambah Program Studi</h5>
                            <div class="modal-subtitle">Kelola program studi, jenjang, fakultas, dan struktur biaya</div>
                        </div>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="modal-section">
                            <div class="modal-section-title">Identitas Program Studi</div>
                            <div class="row">
                                <div class="col-md-3 form-group">
                                    <label>Kode Dikti</label>
                                    <input type="text" name="kode_dikti" class="form-control" maxlength="10">
                                    <small class="form-text text-muted">Kode sesuai Feeder/Dikti</small>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label>Urutan</label>
                                    <input type="text" name="urutan" class="form-control" maxlength="5">
                                    <small class="form-text text-muted">Urutan tampil di daftar</small>
                                </div>
                                <div class="col-md-9 form-group">
                                    <label>Nama <span class="text-danger">*</span></label>
                                    <input type="text" name="nama" class="form-control" required>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label>Singkatan</label>
                                    <input type="text" name="singkatan" class="form-control">
                                    <small class="form-text text-muted">Cth: TI, Akuntansi</small>
                                </div>
                            </div>
                        </div>
                        <div class="modal-section">
                            <div class="modal-section-title">Kaitan Akademik</div>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label>Fakultas</label>
                                    <select name="fakultas_id" class="form-control">
                                        <option value="">— Tidak Ada —</option>
                                        @foreach ($fakultasList as $f)
                                            <option value="{{ $f->id }}">{{ $f->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label>Jenjang Studi</label>
                                    <select name="jenjang_studi_id" class="form-control">
                                        <option value="">— Tidak Ada —</option>
                                        @foreach ($jenjangList as $j)
                                            <option value="{{ $j->id }}">{{ $j->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-section">
                            <div class="modal-section-title">Struktur Biaya</div>
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label>Biaya Pendaftaran</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text" style="font-size:12px">Rp</span></div>
                                        <input type="number" name="biaya_pendaftaran" class="form-control" min="0" value="0">
                                    </div>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label>Biaya Pra-Akademik</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text" style="font-size:12px">Rp</span></div>
                                        <input type="number" name="biaya_pra_akademik" class="form-control" min="0" value="0">
                                    </div>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label>Biaya SPP</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text" style="font-size:12px">Rp</span></div>
                                        <input type="number" name="biaya_spp" class="form-control" min="0" value="0">
                                    </div>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label>Biaya per SKS</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text" style="font-size:12px">Rp</span></div>
                                        <input type="number" name="biaya_sks" class="form-control" min="0" value="0">
                                    </div>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label>Biaya Seragam</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text" style="font-size:12px">Rp</span></div>
                                        <input type="number" name="biaya_seragam" class="form-control" min="0" value="0">
                                    </div>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label>Biaya Registrasi KRS</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text" style="font-size:12px">Rp</span></div>
                                        <input type="number" name="biaya_registrasi_krs" class="form-control" min="0" value="0">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-section">
                            <div class="modal-section-title">Akademik</div>
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label>Total SKS</label>
                                    <input type="number" name="jml_sks" class="form-control" min="0" max="300" value="0">
                                </div>
                                <div class="col-md-4">
                                    <div class="modal-toggle-row">
                                        <div class="custom-control custom-switch mb-0">
                                            <input type="checkbox" id="prodi-krs" name="krs_paket" value="1" class="custom-control-input">
                                            <label class="custom-control-label" for="prodi-krs"></label>
                                        </div>
                                        <div><div class="toggle-label">KRS Paket</div><div class="toggle-sub">Paket mata kuliah per semester</div></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="modal-toggle-row">
                                        <div class="custom-control custom-switch mb-0">
                                            <input type="checkbox" id="prodi-aktif" name="aktif" value="1" class="custom-control-input">
                                            <label class="custom-control-label" for="prodi-aktif"></label>
                                        </div>
                                        <div><div class="toggle-label">Aktif</div><div class="toggle-sub">Prodi tersedia untuk pendaftaran</div></div>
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
    makeDataTable('#dt-prodi', {
        ajax: '{{ route('admin.prodi.datatable') }}',
        columns: [
            { data: 'id', name: 'id', width: '60px' },
            { data: 'kode_dikti', name: 'kode_dikti' },
            { data: 'fakultas_nama', name: 'fakultas.nama' },
            { data: 'jenjang_label', name: 'jenjangStudi.singkatan', width: '80px' },
            { data: 'nama', name: 'nama' },
            { data: 'biaya_pendaftaran', name: 'biaya_pendaftaran' },
            { data: 'biaya_spp', name: 'biaya_spp' },
            { data: 'jml_sks', name: 'jml_sks', width: '70px' },
            { data: 'aktif_label', name: 'aktif', orderable: false, width: '90px' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '90px', className: 'text-right' },
        ],
        order: [[0, 'asc']],
    });

    const $modal = $('#modal-prodi');
    const $form = $('#form-prodi');

    $('#btn-add-prodi').on('click', () => {
        $form[0].reset(); $form.removeAttr('data-id');
        $form.find('[name="aktif"]').prop('checked', true);
        $('#modal-prodi-title').text('Tambah Program Studi');
        $modal.modal('show');
    });

    $(document).on('click', '.btn-edit-prodi', function () {
        const id = $(this).data('id');
        swalLoading('Memuat data');
        $.get('{{ url('admin/prodi') }}/' + id, function (res) {
            swalClose();
            const d = res.data;
            $form.attr('data-id', d.id);
            $form.find('[name="kode_dikti"]').val(d.kode_dikti || '');
            $form.find('[name="urutan"]').val(d.urutan || '');
            $form.find('[name="fakultas_id"]').val(d.fakultas_id || '');
            $form.find('[name="jenjang_studi_id"]').val(d.jenjang_studi_id || '');
            $form.find('[name="nama"]').val(d.nama);
            $form.find('[name="singkatan"]').val(d.singkatan || '');
            ['biaya_pendaftaran','biaya_pra_akademik','biaya_spp','biaya_sks','biaya_seragam','biaya_registrasi_krs','jml_sks']
                .forEach(k => $form.find('[name="' + k + '"]').val(d[k] || 0));
            $form.find('[name="krs_paket"]').prop('checked', !!d.krs_paket);
            $form.find('[name="aktif"]').prop('checked', !!d.aktif);
            $('#modal-prodi-title').text('Edit Program Studi');
            $modal.modal('show');
        }).fail(handleAjaxError);
    });

    $(document).on('click', '.btn-delete-prodi', function () {
        const id = $(this).data('id'); const name = $(this).data('name');
        swalConfirm({ text: 'Hapus prodi "' + name + '"?' }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({ url: '{{ url('admin/prodi') }}/' + id, method: 'DELETE',
                success: res => { swalToast('success', res.message); reloadDataTable('#dt-prodi'); },
                error: handleAjaxError });
        });
    });

    $form.on('submit', function (e) {
        e.preventDefault();
        const id = $form.attr('data-id');
        const url = id ? '{{ url('admin/prodi') }}/' + id : '{{ route('admin.prodi.store') }}';
        const method = id ? 'PUT' : 'POST';
        $.ajax({ url, method, data: $form.serialize(),
            success: res => { $modal.modal('hide'); swalToast('success', res.message); reloadDataTable('#dt-prodi'); },
            error: handleAjaxError });
    });
});
</script>
@endpush
