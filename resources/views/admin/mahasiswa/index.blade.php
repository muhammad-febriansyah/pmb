@extends('layouts.admin')

@section('title', 'Mahasiswa')

@section('content')
    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">Mahasiswa</h2>
        @can('mahasiswa.create')
            <a href="{{ route('admin.mahasiswa.create') }}" class="btn btn-primary">
                <i class="icon-copy dw dw-add"></i> Tambah Mahasiswa
            </a>
        @endcan
    </div>

    <div class="card-box pd-20">
        <table class="data-table table stripe hover nowrap" id="dt-mahasiswa">
            <thead>
                <tr>
                    <th>#</th>
                    <th>No. Peserta</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>JK</th>
                    <th>Jenjang</th>
                    <th>Jalur</th>
                    <th>Pilihan Prodi</th>
                    <th>Tahun</th>
                    <th>Akun</th>
                    <th>Status Seleksi</th>
                    <th>Tgl Daftar</th>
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
    makeDataTable('#dt-mahasiswa', {
        ajax: '{{ route('admin.mahasiswa.datatable') }}',
        columns: [
            { data: 'id', name: 'id', width: '60px' },
            { data: 'no_peserta', name: 'no_peserta' },
            { data: 'nama_lengkap', name: 'nama_lengkap' },
            { data: 'email', name: 'email' },
            { data: 'jenkel', name: 'jenkel', width: '50px' },
            { data: 'jenjang_label', name: 'jenjangStudi.singkatan', width: '80px' },
            { data: 'jalur_label', name: 'jalurPendaftaran.nama' },
            { data: 'prodi_pilihan', name: 'prodi_pilihan', orderable: false, searchable: false },
            { data: 'tahun_ajaran', name: 'tahun_ajaran', width: '80px' },
            { data: 'konfirmasi_label', name: 'tgl_konfirmasi_akun', orderable: false, width: '100px' },
            { data: 'status_label', name: 'seleksi.status_seleksi', orderable: false, width: '130px' },
            { data: 'tgl_daftar', name: 'tgl_daftar', width: '110px' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '90px', className: 'text-right' },
        ],
        order: [[11, 'desc']],
    });
});
</script>
@endpush
