@extends('layouts.admin')

@section('title', 'Verifikasi Berkas')

@section('content')
    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">Verifikasi Berkas</h2>
    </div>

    <div class="card-box pd-20">
        <table class="data-table table stripe hover nowrap" id="dt-verifikasi">
            <thead>
                <tr>
                    <th>#</th>
                    <th>No. Peserta</th>
                    <th>Nama</th>
                    <th>Jenjang</th>
                    <th>Jalur</th>
                    <th>Status Verif</th>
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
    makeDataTable('#dt-verifikasi', {
        ajax: '{{ route('admin.verifikasiberkas.datatable') }}',
        columns: [
            { data: 'id', name: 'id', width: '60px' },
            { data: 'no_peserta', name: 'no_peserta' },
            { data: 'nama_lengkap', name: 'nama_lengkap' },
            { data: 'jenjang_label', name: 'jenjangStudi.singkatan' },
            { data: 'jalur_label', name: 'jalurPendaftaran.nama' },
            { data: 'verif_label', name: 'seleksi.verifikasi_berkas', orderable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '120px', className: 'text-right' },
        ],
        order: [[1, 'asc']],
    });
});
</script>
@endpush
