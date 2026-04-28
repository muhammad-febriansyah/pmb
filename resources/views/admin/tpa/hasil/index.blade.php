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
});
</script>
@endpush
