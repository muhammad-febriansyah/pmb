<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /**
     * Resource baru yang dipakai sistem PMB Laravel.
     * Tabel CMS lama (post, widget, slideshow, dll) tidak dibawa.
     */
    public const RESOURCES = [
        'dashboard',
        'user',
        'role',
        'menu',
        'mahasiswa',
        'registrasi',
        'seleksi',
        'hasilseleksi',
        'daftarulang',
        'daftarulanginfo',
        'verifikasiberkas',
        'wawancara',
        'tpa',
        'kartu',
        'document',
        'jalur',
        'prodi',
        'jurusan',
        'jenjang',
        'fakultas',
        'smta',
        'wilayah',
        'agama',
        'darah',
        'pekerjaan',
        'penghasilan',
        'pendidikan',
        'sumberdana',
        'jenistinggal',
        'transportasi',
        'statusnikah',
        'wargangara',
        'pengumuman',
        'informasi',
        'biaya',
        'statistik',
        'laporan',
        'excel',
        'setting',
    ];

    public const ACTIONS = ['view', 'create', 'update', 'delete', 'export'];

    public function run(): void
    {
        foreach (self::RESOURCES as $resource) {
            foreach (self::ACTIONS as $action) {
                Permission::firstOrCreate([
                    'name' => "{$resource}.{$action}",
                    'guard_name' => 'web',
                ]);
            }
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
