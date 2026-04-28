@extends('layouts.admin')

@section('title', 'Wawancara')

@push('styles')
    <link rel="stylesheet" href="{{ asset('src/plugins/select2/dist/css/select2.min.css') }}">
@endpush

@section('content')
    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">Wawancara Camaba</h2>
        @can('wawancara.create')
            <button type="button" class="btn btn-primary" id="btn-add-jadwal">
                <i class="dw dw-add"></i> Jadwalkan Wawancara
            </button>
        @endcan
    </div>

    <div class="card-box pd-20 mb-3">
        <div class="row">
            <div class="col-md-3 form-group">
                <label>Tahun Ajaran</label>
                <select name="filter_tahun_ajaran" class="form-control">
                    <option value="">— Semua —</option>
                    @foreach ($tahunAjaranList as $t)
                        <option value="{{ $t }}">{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 form-group">
                <label>Via</label>
                <select name="filter_via" class="form-control">
                    <option value="">— Semua —</option>
                    <option value="ONLINE">ONLINE</option>
                    <option value="OFFLINE">OFFLINE</option>
                </select>
            </div>
            <div class="col-md-3 form-group">
                <label>Status</label>
                <select name="filter_status" class="form-control">
                    <option value="">— Semua —</option>
                    <option value="belum">Terjadwal (belum dinilai)</option>
                    <option value="selesai">Selesai (sudah dinilai)</option>
                </select>
            </div>
        </div>
    </div>

    <div class="card-box pd-20">
        <table class="data-table table stripe hover nowrap" id="dt-wawancara">
            <thead>
                <tr>
                    <th>#</th>
                    <th>No. Peserta</th>
                    <th>Nama</th>
                    <th>Jenjang</th>
                    <th>Jalur</th>
                    <th>Jadwal</th>
                    <th>Via</th>
                    <th>Tgl Penilaian</th>
                    <th>Nilai</th>
                    <th>Penilai</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>

    {{-- Modal Jadwalkan --}}
    <div class="modal fade" id="modal-jadwal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="form-jadwal">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal-jadwal-title">Jadwalkan Wawancara</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group" id="grp-mahasiswa">
                            <label>Mahasiswa <span class="text-danger">*</span></label>
                            <select name="mahasiswa_id" id="sel-mahasiswa" class="form-control" required></select>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Wawancara <span class="text-danger">*</span></label>
                            <input type="date" name="jadwal_tanggal" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Via <span class="text-danger">*</span></label>
                            <select name="via" class="form-control" required>
                                <option value="">— Pilih —</option>
                                <option value="OFFLINE">Offline (datang ke kampus)</option>
                                <option value="ONLINE">Online</option>
                            </select>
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

    {{-- Modal Input Nilai --}}
    <div class="modal fade" id="modal-nilai" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="form-nilai">
                    <div class="modal-header">
                        <h5 class="modal-title">Input Nilai Wawancara</h5>
                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-light border" id="nilai-info">—</div>
                        <div class="form-group">
                            <label>Nilai (0–100) <span class="text-danger">*</span></label>
                            <input type="number" name="nilai" class="form-control" min="0" max="100" required>
                        </div>
                        <div class="form-group">
                            <label>Catatan</label>
                            <textarea name="catatan" class="form-control" rows="3" maxlength="2000"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Nilai</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('src/plugins/select2/dist/js/select2.full.min.js') }}"></script>
<script>
$(function () {
    function dtData (d) {
        d.tahun_ajaran = $('select[name="filter_tahun_ajaran"]').val();
        d.via = $('select[name="filter_via"]').val();
        d.status = $('select[name="filter_status"]').val();
    }

    const table = makeDataTable('#dt-wawancara', {
        ajax: { url: '{{ route('admin.wawancara.datatable') }}', data: dtData },
        columns: [
            { data: 'id', name: 'id', width: '60px' },
            { data: 'no_peserta', name: 'mahasiswa.no_peserta' },
            { data: 'nama', name: 'mahasiswa.nama_lengkap' },
            { data: 'jenjang', name: 'mahasiswa.jenjangStudi.singkatan', width: '70px' },
            { data: 'jalur', name: 'mahasiswa.jalurPendaftaran.nama' },
            { data: 'jadwal_tanggal', name: 'jadwal_tanggal', width: '110px' },
            { data: 'via_label', name: 'via', orderable: false, width: '90px' },
            { data: 'tanggal_penilaian', name: 'tanggal_penilaian', width: '110px' },
            { data: 'nilai', name: 'nilai', width: '70px' },
            { data: 'penilai', name: 'userPenilai.name' },
            { data: 'status_label', name: 'selesai', orderable: false, width: '100px' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '90px', className: 'text-right' },
        ],
        order: [[5, 'desc']],
    });

    $('select[name^="filter_"]').on('change', () => reloadDataTable('#dt-wawancara'));

    const $modalJadwal = $('#modal-jadwal');
    const $formJadwal = $('#form-jadwal');
    const $modalNilai = $('#modal-nilai');
    const $formNilai = $('#form-nilai');
    let activeId = null;

    function initSel2 () {
        $('#sel-mahasiswa').select2({
            dropdownParent: $modalJadwal,
            width: '100%',
            placeholder: '— Cari nama / no peserta / email —',
            allowClear: true,
            ajax: {
                url: '{{ route('admin.lookup.mahasiswa') }}',
                dataType: 'json',
                delay: 250,
                data: params => ({ q: params.term || '' }),
                processResults: data => ({ results: data.results }),
            },
        });
    }

    $('#btn-add-jadwal').on('click', function () {
        $formJadwal[0].reset();
        $formJadwal.removeAttr('data-id');
        $('#sel-mahasiswa').empty().trigger('change');
        $('#grp-mahasiswa').show();
        $('#modal-jadwal-title').text('Jadwalkan Wawancara');
        initSel2();
        $modalJadwal.modal('show');
    });

    $(document).on('click', '.btn-edit-jadwal', function () {
        const id = $(this).data('id');
        $.get('{{ url('admin/wawancara') }}/' + id, function (res) {
            const d = res.data;
            $formJadwal.attr('data-id', d.id);
            $formJadwal.find('[name="jadwal_tanggal"]').val(d.jadwal_tanggal?.substring(0, 10));
            $formJadwal.find('[name="via"]').val(d.via);
            $('#grp-mahasiswa').hide();
            $('#modal-jadwal-title').text('Edit Jadwal — ' + (d.mahasiswa?.nama_lengkap || ''));
            $modalJadwal.modal('show');
        }).fail(handleAjaxError);
    });

    $formJadwal.on('submit', function (e) {
        e.preventDefault();
        const id = $formJadwal.attr('data-id');
        const url = id ? '{{ url('admin/wawancara') }}/' + id : '{{ route('admin.wawancara.store') }}';
        const method = id ? 'PUT' : 'POST';
        $.ajax({ url, method, data: $formJadwal.serialize(),
            success: res => { $modalJadwal.modal('hide'); swalToast('success', res.message); reloadDataTable('#dt-wawancara'); },
            error: handleAjaxError });
    });

    $(document).on('click', '.btn-input-nilai', function () {
        activeId = $(this).data('id');
        $.get('{{ url('admin/wawancara') }}/' + activeId, function (res) {
            const d = res.data;
            $formNilai[0].reset();
            $formNilai.find('[name="nilai"]').val(d.nilai ?? '');
            $formNilai.find('[name="catatan"]').val(d.catatan ?? '');
            $('#nilai-info').html(`
                <strong>${d.mahasiswa?.nama_lengkap || '-'}</strong><br>
                <small>${d.mahasiswa?.no_peserta || '-'} · ${d.mahasiswa?.email || '-'}</small><br>
                <small>Jadwal: ${d.jadwal_tanggal?.substring(0, 10) || '-'} · Via: ${d.via || '-'}</small>
            `);
            $modalNilai.modal('show');
        }).fail(handleAjaxError);
    });

    $formNilai.on('submit', function (e) {
        e.preventDefault();
        $.ajax({
            url: '{{ url('admin/wawancara') }}/' + activeId + '/input-nilai',
            method: 'POST',
            data: $formNilai.serialize(),
            success: res => { $modalNilai.modal('hide'); swalToast('success', res.message); reloadDataTable('#dt-wawancara'); },
            error: handleAjaxError,
        });
    });

    $(document).on('click', '.btn-delete-jadwal', function () {
        const id = $(this).data('id');
        const name = $(this).data('name');
        swalConfirm({ text: 'Batalkan jadwal wawancara untuk "' + name + '"?', icon: 'warning' }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({ url: '{{ url('admin/wawancara') }}/' + id, method: 'DELETE',
                success: res => { swalToast('success', res.message); reloadDataTable('#dt-wawancara'); },
                error: handleAjaxError });
        });
    });
});
</script>
@endpush
