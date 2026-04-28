@extends('layouts.admin')

@section('title', 'Hasil Seleksi')

@section('content')
    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">Hasil Seleksi</h2>
    </div>

    <div class="card-box pd-20">
        <table class="data-table table stripe hover nowrap" id="dt-hasil-seleksi">
            <thead>
                <tr>
                    <th>#</th>
                    <th>No. Peserta</th>
                    <th>Nama</th>
                    <th>Jenjang</th>
                    <th>Jalur</th>
                    <th>Status Seleksi</th>
                    <th>Prodi Lulus</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>

    @include('admin.mahasiswa.partials.modals')
@endsection

@push('scripts')
@include('admin.mahasiswa.partials.scripts')
<script>
$(function () {
    makeDataTable('#dt-hasil-seleksi', {
        ajax: '{{ route('admin.hasilseleksi.datatable') }}',
        columns: [
            { data: 'id', name: 'id', width: '60px' },
            { data: 'no_peserta', name: 'no_peserta' },
            { data: 'nama_lengkap', name: 'nama_lengkap' },
            { data: 'jenjang_label', name: 'jenjangStudi.singkatan' },
            { data: 'jalur_label', name: 'jalurPendaftaran.nama' },
            { data: 'status_seleksi_label', name: 'seleksi.status_seleksi' },
            { data: 'prodi_lulus_label', name: 'seleksi.prodiLulus.nama', orderable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '120px', className: 'text-right' },
        ],
        order: [[1, 'asc']],
    });
});
</script>
@endpush
