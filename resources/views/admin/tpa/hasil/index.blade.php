@extends('layouts.admin')

@section('title', 'Hasil Tes TPA')

@push('styles')
    <style>
        .soal-item { padding: 12px 14px; border-radius: 6px; margin-bottom: 10px; border: 1px solid #dee2e6; }
        .soal-item.benar { border-left: 4px solid #28a745; background: #f6fff7; }
        .soal-item.salah { border-left: 4px solid #dc3545; background: #fff8f8; }
        .soal-item.kosong { border-left: 4px solid #ffc107; background: #fffbf0; }
        .soal-item .opsi { padding: 4px 8px; border-radius: 4px; margin-bottom: 4px; }
        .soal-item .opsi.is-answer { background: #d4edda; }
        .soal-item .opsi.is-pick { background: #d1ecf1; }
        .soal-item .opsi.is-pick.salah { background: #f8d7da; }
    </style>
@endpush

@section('content')
    <div class="title pb-20">
        <h2 class="h3 mb-0">Hasil Tes TPA</h2>
    </div>

    <div class="card-box pd-20">
        <table class="data-table table stripe hover nowrap" id="dt-attempt">
            <thead>
                <tr>
                    <th>#</th>
                    <th>No. Peserta</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Tahun</th>
                    <th>Benar</th>
                    <th>Nilai</th>
                    <th>Nilai Bobot</th>
                    <th>Mulai</th>
                    <th>Selesai</th>
                    <th>Durasi</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>

    <div class="modal fade" id="modal-attempt" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="attempt-title">Detail Hasil TPA</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body" id="attempt-body">
                    <div class="text-center text-muted py-4">Memuat...</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(function () {
    makeDataTable('#dt-attempt', {
        ajax: '{{ route('admin.tpa-hasil.datatable') }}',
        columns: [
            { data: 'id', name: 'id', width: '60px' },
            { data: 'no_peserta', name: 'mahasiswa.no_peserta' },
            { data: 'nama', name: 'mahasiswa.nama_lengkap' },
            { data: 'email', name: 'mahasiswa.email' },
            { data: 'tahun_ajaran', name: 'tahun_ajaran', width: '70px' },
            { data: 'jml_benar', name: 'jml_benar', width: '70px' },
            { data: 'nilai', name: 'nilai', width: '80px' },
            { data: 'nilai_bobot', name: 'nilai_bobot', width: '90px' },
            { data: 'tgl_mulai', name: 'tgl_mulai', width: '140px' },
            { data: 'tgl_selesai', name: 'tgl_selesai', width: '140px' },
            { data: 'durasi', name: 'durasi', orderable: false, width: '70px' },
            { data: 'status_label', name: 'selesai', orderable: false, width: '90px' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '90px', className: 'text-right' },
        ],
        order: [[8, 'desc']],
    });

    const $modal = $('#modal-attempt');

    $(document).on('click', '.btn-detail-attempt', function () {
        const id = $(this).data('id');
        $('#attempt-body').html('<div class="text-center text-muted py-4">Memuat...</div>');
        $modal.modal('show');
        $.get('{{ url('admin/tpa-hasil') }}/' + id, function (res) {
            const a = res.data.attempt;
            const m = a.mahasiswa || {};
            $('#attempt-title').text('Hasil TPA — ' + (m.nama_lengkap || '-'));

            const head = `
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div><small class="text-muted">No. Peserta</small> <strong>${m.no_peserta || '-'}</strong></div>
                        <div><small class="text-muted">Email</small> ${m.email || '-'}</div>
                    </div>
                    <div class="col-md-6 text-md-right">
                        <div>Nilai: <strong class="text-primary h5">${a.nilai}</strong> · Bobot: <strong>${a.nilai_bobot}</strong></div>
                        <div>Benar: <strong>${a.jml_benar}</strong> dari <strong>${res.data.soal_detail.length}</strong> soal</div>
                    </div>
                </div>
            `;

            const items = res.data.soal_detail.map((s, i) => {
                const cls = s.benar ? 'benar' : (s.jawaban_camaba ? 'salah' : 'kosong');
                const opsi = ['A','B','C','D','E'].map(j => {
                    const klass = [];
                    if (j === s.jawaban_benar) klass.push('is-answer');
                    if (j === s.jawaban_camaba) klass.push('is-pick', s.benar ? '' : 'salah');
                    return `<div class="opsi ${klass.join(' ')}"><strong>${j}.</strong> ${s.opsi[j] || '-'}</div>`;
                }).join('');
                return `
                    <div class="soal-item ${cls}">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div><strong>Soal ${i + 1}</strong> · bobot ${s.bobot}</div>
                            <div>
                                ${s.benar ? '<span class="badge badge-success">Benar</span>' :
                                  (s.jawaban_camaba ? '<span class="badge badge-danger">Salah</span>' : '<span class="badge badge-warning">Kosong</span>')}
                            </div>
                        </div>
                        <div class="mb-2">${s.soal}</div>
                        ${opsi}
                        <div class="mt-2 small">
                            Jawaban camaba: <strong>${s.jawaban_camaba || '-'}</strong> · Kunci: <strong>${s.jawaban_benar}</strong>
                        </div>
                    </div>
                `;
            }).join('');

            $('#attempt-body').html(head + items);
        }).fail(xhr => { $modal.modal('hide'); handleAjaxError(xhr); });
    });
});
</script>
@endpush
