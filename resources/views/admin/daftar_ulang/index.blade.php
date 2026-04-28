@extends('layouts.admin')

@section('title', 'Daftar Ulang')

@section('content')
    <div class="title pb-20">
        <h2 class="h3 mb-0">Daftar Ulang Camaba</h2>
        <p class="text-muted mb-0">Kelola pembayaran daftar ulang peserta yang dinyatakan LULUS.</p>
    </div>

    <div class="card-box pd-20">
        <table class="data-table table stripe hover nowrap" id="dt-daftarulang">
            <thead>
                <tr>
                    <th>#</th>
                    <th>No. Peserta</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Jenjang</th>
                    <th>Jalur</th>
                    <th>Prodi Lulus</th>
                    <th>Virtual Account</th>
                    <th>Batas Bayar</th>
                    <th>Status DU</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
@endsection

@push('scripts')
<script>
$(function () {
    makeDataTable('#dt-daftarulang', {
        ajax: '{{ route('admin.daftarulang.datatable') }}',
        columns: [
            { data: 'id', name: 'id', width: '60px' },
            { data: 'no_peserta', name: 'no_peserta' },
            { data: 'nama_lengkap', name: 'nama_lengkap' },
            { data: 'email', name: 'email' },
            { data: 'jenjang_label', name: 'jenjangStudi.singkatan', width: '80px' },
            { data: 'jalur_label', name: 'jalurPendaftaran.nama' },
            { data: 'prodi_lulus_label', name: 'seleksi.prodiLulus.nama' },
            { data: 'va_label', name: 'keuangan.va', width: '180px' },
            { data: 'batas_bayar', name: 'seleksi.batas_bayar_daftarulang', width: '110px' },
            { data: 'daftar_ulang_label', name: 'seleksi.daftar_ulang', orderable: false, width: '100px' },
            { data: 'action', name: 'action', orderable: false, searchable: false, width: '70px', className: 'text-right' },
        ],
        order: [[0, 'desc']],
    });

    $(document).on('click', '.btn-generate-va', function () {
        const id = $(this).data('id');
        swalConfirm({ text: 'Generate VA & kode unik untuk camaba ini? Batas bayar default 7 hari.', icon: 'question' }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({ url: '{{ url('admin/daftar-ulang') }}/' + id + '/generate-va', method: 'POST',
                success: res => { swalToast('success', res.message); reloadDataTable('#dt-daftarulang'); },
                error: handleAjaxError });
        });
    });

    $(document).on('click', '.btn-confirm-du', function () {
        const id = $(this).data('id');
        const status = $(this).data('status');
        const name = $(this).data('name');
        const text = status
            ? 'Tandai daftar ulang ' + name + ' sebagai TERKONFIRMASI?'
            : 'Cabut konfirmasi daftar ulang ' + name + '?';
        swalConfirm({ text, icon: 'question' }).then(r => {
            if (!r.isConfirmed) return;
            $.ajax({ url: '{{ url('admin/daftar-ulang') }}/' + id + '/konfirmasi', method: 'POST',
                data: { status },
                success: res => { swalToast('success', res.message); reloadDataTable('#dt-daftarulang'); },
                error: handleAjaxError });
        });
    });
});
</script>
@endpush
