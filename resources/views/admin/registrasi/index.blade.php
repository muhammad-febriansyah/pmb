@extends('layouts.admin')

@section('title', 'Registrasi Akun')

@section('content')
    <div class="title pb-20 d-flex justify-content-between align-items-center">
        <h2 class="h3 mb-0">Registrasi Akun</h2>
    </div>

    <div class="card-box pd-20">
        <table class="data-table table stripe hover nowrap" id="dt-registrasi">
            <thead>
                <tr>
                    <th>#</th>
                    <th>No. Peserta</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Jenjang</th>
                    <th>Jalur</th>
                    <th>Tgl Register</th>
                    <th>Status Akun</th>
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
    makeDataTable('#dt-registrasi', {
        ajax: '{{ route('admin.registrasi.datatable') }}',
        columns: [
            { data: 'id', name: 'id', width: '60px' },
            { data: 'no_peserta', name: 'no_peserta' },
            { data: 'nama_lengkap', name: 'nama_lengkap' },
            { data: 'email', name: 'email' },
            { data: 'jenjang_label', name: 'jenjangStudi.singkatan' },
            { data: 'jalur_label', name: 'jalurPendaftaran.nama' },
            { data: 'created_at', name: 'created_at' },
            { data: 'status_akun', name: 'block', orderable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '90px', className: 'text-right' },
        ],
        order: [[6, 'desc']],
    });
});
</script>
@endpush
