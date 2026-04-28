@extends('layouts.admin')

@section('title', $isEdit ? 'Edit Role' : 'Tambah Role')

@push('styles')
<style>
    /* ── Permission group block ── */
    .perm-group { margin-bottom: 20px; }
    .perm-group:last-child { margin-bottom: 0; }
    .perm-group-header {
        display: flex; align-items: center; justify-content: space-between;
        padding: 9px 14px;
        border: 1px solid #dee2e6; border-bottom: none;
        border-radius: 8px 8px 0 0;
        background: #f8f9fa;
    }
    .perm-group-title {
        display: flex; align-items: center; gap: 8px;
        font-size: 12px; font-weight: 700; text-transform: uppercase;
        letter-spacing: .05em; color: #343a40;
    }
    .perm-group-icon {
        width: 22px; height: 22px; border-radius: 5px;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; flex-shrink: 0;
    }
    .perm-toggle-btn {
        font-size: 11px; color: #6c757d;
        background: none; border: 1px solid #dee2e6;
        border-radius: 4px; padding: 3px 10px;
        cursor: pointer; transition: all .15s; white-space: nowrap;
    }
    .perm-toggle-btn:hover { border-color: #0d7c3f; color: #0d7c3f; background: #f0fdf4; }

    /* ── Permission matrix table ── */
    .perm-table {
        width: 100%; border-collapse: collapse;
        border: 1px solid #dee2e6; border-top: none;
        table-layout: fixed; font-size: 13px;
        border-radius: 0 0 8px 8px; overflow: hidden;
    }
    .perm-table thead th {
        background: #fafafa; padding: 7px 4px;
        border: 1px solid #e9ecef;
        font-size: 10.5px; font-weight: 700; text-transform: uppercase;
        letter-spacing: .04em; color: #adb5bd; text-align: center;
    }
    .perm-table thead th:first-child {
        text-align: left; padding-left: 14px; width: 200px; color: #6c757d;
    }
    .perm-table thead th:last-child { width: 56px; background: #f1f5f9; }
    .perm-table tbody td {
        padding: 7px 4px;
        border: 1px solid #e9ecef; text-align: center; vertical-align: middle;
    }
    .perm-table tbody td:first-child {
        text-align: left; padding-left: 14px;
        font-size: 13px; font-weight: 500; color: #495057;
    }
    .perm-table tbody td:last-child { background: #f8fafc; }
    .perm-table tbody tr:nth-child(even) td { background: #fafafa; }
    .perm-table tbody tr:nth-child(even) td:last-child { background: #f1f5f9; }
    .perm-table tbody tr:hover td { background: #f1f5f9 !important; }
    .perm-table input[type="checkbox"] {
        width: 16px; height: 16px; cursor: pointer;
        vertical-align: middle; accent-color: #0d7c3f;
    }
    .perm-na { color: #dee2e6; font-size: 18px; line-height: 1; }

    /* ── Global toolbar ── */
    .perm-toolbar {
        display: flex; align-items: center; justify-content: space-between;
        margin-bottom: 16px;
    }
    .perm-toolbar-label { font-size: 14px; font-weight: 700; color: #343a40; }
    .perm-toolbar-sub { font-size: 12px; color: #adb5bd; margin-top: 2px; }
    .btn-select-all-global {
        font-size: 12px; font-weight: 500;
        border: 1px solid #dee2e6; border-radius: 6px;
        padding: 5px 14px; background: #fff; color: #6c757d;
        cursor: pointer; transition: all .15s;
    }
    .btn-select-all-global:hover { border-color: #0d7c3f; color: #0d7c3f; background: #f0fdf4; }

    /* ── Role name section ── */
    .role-name-section {
        border-bottom: 1px solid #e9ecef;
        padding-bottom: 20px; margin-bottom: 24px;
    }
    .section-heading {
        font-size: 13px; font-weight: 700; color: #495057;
        text-transform: uppercase; letter-spacing: .05em;
        margin-bottom: 12px;
    }
</style>
@endpush

@section('content')
@php
    $menuGroups = [
        'Manajemen Akses' => [
            'icon'      => 'dw-user-11',
            'color'     => '#0d7c3f',
            'resources' => ['user', 'role', 'menu'],
        ],
        'Data Mahasiswa' => [
            'icon'      => 'dw-user-3',
            'color'     => '#16a34a',
            'resources' => ['mahasiswa', 'registrasi', 'verifikasiberkas', 'seleksi', 'hasilseleksi', 'wawancara', 'daftarulang', 'daftarulanginfo', 'kartu'],
        ],
        'Tes TPA' => [
            'icon'      => 'dw-open-book',
            'color'     => '#334155',
            'resources' => ['tpa'],
        ],
        'Data Master' => [
            'icon'      => 'dw-id-card2',
            'color'     => '#475569',
            'resources' => ['agama', 'darah', 'fakultas', 'jenjang', 'jurusan', 'jalur', 'prodi', 'smta', 'wilayah', 'jenistinggal', 'statusnikah', 'transportasi', 'wargangara', 'pekerjaan', 'penghasilan', 'pendidikan', 'sumberdana'],
        ],
        'Konten' => [
            'icon'      => 'dw-file-3',
            'color'     => '#64748b',
            'resources' => ['pengumuman', 'informasi'],
        ],
        'Laporan & Statistik' => [
            'icon'      => 'dw-analytics1',
            'color'     => '#0d7c3f',
            'resources' => ['laporan', 'statistik', 'excel', 'document', 'biaya'],
        ],
        'Sistem' => [
            'icon'      => 'dw-menu',
            'color'     => '#334155',
            'resources' => ['dashboard', 'setting'],
        ],
    ];

    $resourceLabels = [
        'user'             => 'User',
        'role'             => 'Role',
        'menu'             => 'Menu',
        'mahasiswa'        => 'Mahasiswa',
        'registrasi'       => 'Registrasi',
        'verifikasiberkas' => 'Verifikasi Berkas',
        'seleksi'          => 'Seleksi',
        'hasilseleksi'     => 'Hasil Seleksi',
        'wawancara'        => 'Wawancara',
        'daftarulang'      => 'Daftar Ulang',
        'daftarulanginfo'  => 'Info Daftar Ulang',
        'kartu'            => 'Kartu Peserta',
        'tpa'              => 'Tes TPA',
        'agama'            => 'Agama',
        'darah'            => 'Golongan Darah',
        'fakultas'         => 'Fakultas',
        'jenjang'          => 'Jenjang Studi',
        'jurusan'          => 'Jurusan SMTA',
        'jalur'            => 'Jalur Pendaftaran',
        'prodi'            => 'Program Studi',
        'smta'             => 'SMTA / Sekolah',
        'wilayah'          => 'Wilayah',
        'jenistinggal'     => 'Jenis Tinggal',
        'statusnikah'      => 'Status Nikah',
        'transportasi'     => 'Alat Transportasi',
        'wargangara'       => 'Warga Negara',
        'pekerjaan'        => 'Pekerjaan',
        'penghasilan'      => 'Penghasilan',
        'pendidikan'       => 'Jenjang Pendidikan',
        'sumberdana'       => 'Sumber Dana',
        'pengumuman'       => 'Pengumuman',
        'informasi'        => 'Informasi',
        'laporan'          => 'Laporan',
        'statistik'        => 'Statistik',
        'excel'            => 'Export Excel',
        'document'         => 'Dokumen',
        'biaya'            => 'Biaya',
        'dashboard'        => 'Dashboard',
        'setting'          => 'Pengaturan',
    ];

    $actions = ['view', 'create', 'update', 'delete', 'export'];
    $actionLabels = ['view' => 'Lihat', 'create' => 'Tambah', 'update' => 'Ubah', 'delete' => 'Hapus', 'export' => 'Export'];

    $mapped    = collect($menuGroups)->flatMap(fn ($g) => $g['resources'])->flip();
    $remaining = $groupedPermissions->keys()->reject(fn ($r) => $mapped->has($r))->values();
    if ($remaining->isNotEmpty()) {
        $menuGroups['Lainnya'] = ['icon' => 'dw-more', 'color' => '#6c757d', 'resources' => $remaining->toArray()];
    }

    $formAction = $isEdit ? route('admin.role.update', $role) : route('admin.role.store');
    $checkedIds = $isEdit ? $role->permissions->pluck('id')->toArray() : [];
@endphp

<div class="title pb-20 d-flex justify-content-between align-items-center">
    <h2 class="h3 mb-0">{{ $isEdit ? 'Edit Role' : 'Tambah Role' }}</h2>
    <a href="{{ route('admin.role.index') }}" class="btn btn-light">
        <i class="dw dw-left-arrow1 mr-1"></i> Kembali
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0 pl-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
@endif

<form action="{{ $formAction }}" method="POST" id="form-role" autocomplete="off">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="card-box pd-20">

        {{-- Role Name --}}
        <div class="role-name-section">
            <div class="section-heading">Informasi Role</div>
            <div class="row">
                <div class="col-md-5">
                    <div class="form-group mb-1">
                        <label class="font-weight-600" style="font-size:13px">
                            Nama Role <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $role?->name) }}"
                               placeholder="Cth: operator, admin-prodi" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @else
                            <small class="text-muted">Gunakan huruf kecil, tanpa spasi</small>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Permissions --}}
        <div class="perm-toolbar">
            <div>
                <div class="perm-toolbar-label">Hak Akses (Permissions)</div>
                <div class="perm-toolbar-sub">Centang menu dan aksi yang diizinkan untuk role ini</div>
            </div>
            <button type="button" class="btn-select-all-global" id="btn-global-toggle">
                Pilih Semua
            </button>
        </div>

        @foreach ($menuGroups as $groupName => $groupCfg)
            @php
                $groupSlug     = \Illuminate\Support\Str::slug($groupName);
                $groupResources = collect($groupCfg['resources'])
                    ->filter(fn ($r) => isset($groupedPermissions[$r]));
            @endphp
            @if ($groupResources->isEmpty()) @continue @endif

            <div class="perm-group" data-group="{{ $groupSlug }}">
                <div class="perm-group-header">
                    <div class="perm-group-title">
                        <span class="perm-group-icon"
                              style="background:{{ $groupCfg['color'] }}18; color:{{ $groupCfg['color'] }}">
                            <i class="dw {{ $groupCfg['icon'] }}"></i>
                        </span>
                        {{ $groupName }}
                    </div>
                    <button type="button" class="perm-toggle-btn"
                            data-group="{{ $groupSlug }}">Pilih Semua</button>
                </div>
                <table class="perm-table">
                    <thead>
                        <tr>
                            <th>Menu / Modul</th>
                            @foreach ($actions as $a)
                                <th>{{ $actionLabels[$a] }}</th>
                            @endforeach
                            <th title="Toggle semua aksi">Semua</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($groupCfg['resources'] as $resource)
                            @php $perms = $groupedPermissions[$resource] ?? null; @endphp
                            @if (!$perms) @continue @endif
                            <tr>
                                <td>{{ $resourceLabels[$resource] ?? ucfirst($resource) }}</td>
                                @foreach ($actions as $a)
                                    @php $perm = $perms->firstWhere('name', "$resource.$a"); @endphp
                                    <td>
                                        @if ($perm)
                                            <input type="checkbox"
                                                   name="permissions[]"
                                                   value="{{ $perm->id }}"
                                                   class="perm-cb perm-res-{{ $resource }} perm-grp-{{ $groupSlug }}"
                                                   {{ in_array($perm->id, $checkedIds) ? 'checked' : '' }}>
                                        @else
                                            <span class="perm-na">·</span>
                                        @endif
                                    </td>
                                @endforeach
                                <td>
                                    <input type="checkbox"
                                           class="row-toggle"
                                           data-resource="{{ $resource }}"
                                           title="Toggle semua aksi {{ $resource }}">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach

    </div>

    {{-- Footer save --}}
    <div class="d-flex justify-content-end gap-2 mt-3 pb-3">
        <a href="{{ route('admin.role.index') }}" class="btn btn-light mr-2">Batal</a>
        <button type="submit" class="btn btn-primary px-4">
            <i class="dw dw-check-1 mr-1"></i>
            {{ $isEdit ? 'Simpan Perubahan' : 'Buat Role' }}
        </button>
    </div>

</form>
@endsection

@push('scripts')
<script>
$(function () {
    /* ── Row toggle: check/uncheck all actions in a row ── */
    $(document).on('change', '.row-toggle', function () {
        const resource = $(this).data('resource');
        $('.perm-res-' + resource).prop('checked', this.checked);
    });

    /* ── When individual perm changes → sync its row toggle ── */
    $(document).on('change', '.perm-cb', function () {
        const resource = $(this).closest('tr').find('.row-toggle').data('resource');
        const $cbs     = $('.perm-res-' + resource);
        $(this).closest('tr').find('.row-toggle')
            .prop('checked', $cbs.length === $cbs.filter(':checked').length);
    });

    /* ── Group toggle button ── */
    $(document).on('click', '.perm-toggle-btn', function () {
        const slug  = $(this).data('group');
        const $cbs  = $('.perm-grp-' + slug);
        const allOn = $cbs.length === $cbs.filter(':checked').length;
        $cbs.prop('checked', !allOn);
        $('[data-group="' + slug + '"] .row-toggle').each(function () {
            const res  = $(this).data('resource');
            const $res = $('.perm-res-' + res);
            $(this).prop('checked', $res.length === $res.filter(':checked').length);
        });
        $(this).text(allOn ? 'Pilih Semua' : 'Hapus Semua');
    });

    /* ── Global toggle ── */
    $('#btn-global-toggle').on('click', function () {
        const $cbs  = $('.perm-cb');
        const allOn = $cbs.length === $cbs.filter(':checked').length;
        $cbs.prop('checked', !allOn);
        $('.row-toggle').prop('checked', !allOn);
        $(this).text(allOn ? 'Pilih Semua' : 'Hapus Semua');
    });

    /* ── Sync row toggles on page load (edit mode) ── */
    $('.row-toggle').each(function () {
        const res  = $(this).data('resource');
        const $cbs = $('.perm-res-' + res);
        $(this).prop('checked', $cbs.length > 0 && $cbs.length === $cbs.filter(':checked').length);
    });

    const $all = $('.perm-cb');
    if ($all.length > 0 && $all.length === $all.filter(':checked').length) {
        $('#btn-global-toggle').text('Hapus Semua');
    }
});
</script>
@endpush
