<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    /**
     * Mapping role ke resource yang dapat diakses.
     * 'view'   = read-only
     * 'manage' = view + create + update + delete
     * 'export' = view + export
     * '*'      = semua action (kecuali superadmin yang lewat Gate::before)
     */
    public const ROLE_MAP = [
        'superadmin' => '*',
        'admin' => [
            'manage' => [
                'user', 'role', 'menu', 'mahasiswa', 'registrasi', 'seleksi',
                'hasilseleksi', 'daftarulang', 'daftarulanginfo', 'verifikasiberkas',
                'wawancara', 'tpa', 'kartu', 'document', 'jalur', 'prodi', 'jurusan',
                'jenjang', 'fakultas', 'smta', 'wilayah', 'agama', 'darah', 'pekerjaan',
                'penghasilan', 'pendidikan', 'sumberdana', 'jenistinggal', 'transportasi',
                'statusnikah', 'wargangara', 'pengumuman', 'informasi', 'biaya',
                'statistik', 'laporan', 'excel', 'setting', 'dashboard',
            ],
        ],
        'akademik' => [
            'manage' => [
                'mahasiswa', 'registrasi', 'seleksi', 'hasilseleksi', 'daftarulang',
                'verifikasiberkas', 'wawancara', 'tpa', 'kartu', 'document', 'jalur',
                'prodi', 'jurusan', 'jenjang', 'fakultas', 'smta', 'pengumuman',
                'informasi', 'statistik', 'laporan', 'excel', 'dashboard',
            ],
        ],
        'kemahasiswaan' => [
            'manage' => ['daftarulang', 'hasilseleksi', 'registrasi', 'statistik', 'laporan'],
            'view' => ['mahasiswa', 'dashboard'],
        ],
        'keuangan' => [
            'view' => ['mahasiswa', 'registrasi', 'hasilseleksi', 'daftarulang', 'statistik', 'dashboard'],
            'export' => ['laporan', 'excel'],
        ],
        'yayasan' => [
            'view' => ['mahasiswa', 'registrasi', 'hasilseleksi', 'statistik', 'laporan', 'dashboard'],
            'export' => ['excel'],
        ],
        'rektorat' => [
            'view' => ['mahasiswa', 'registrasi', 'statistik', 'dashboard'],
        ],
        'eksekutif' => [
            'view' => ['statistik', 'laporan', 'dashboard'],
            'export' => ['excel'],
        ],
        'pewawancara' => [
            'manage' => ['wawancara'],
            'view' => ['mahasiswa', 'dashboard'],
        ],
        'sekolah' => [
            'manage' => ['registrasi'],
            'view' => ['dashboard'],
        ],
        'maba' => [
            'view' => ['dashboard'],
        ],
    ];

    public function run(): void
    {
        foreach (self::ROLE_MAP as $roleName => $config) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);

            if ($config === '*') {
                $role->syncPermissions(Permission::where('guard_name', 'web')->get());

                continue;
            }

            $permissionNames = $this->expandPermissions($config);
            $permissions = Permission::whereIn('name', $permissionNames)
                ->where('guard_name', 'web')
                ->get();

            $role->syncPermissions($permissions);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /**
     * @param  array<string, array<int, string>>  $config
     * @return array<int, string>
     */
    private function expandPermissions(array $config): array
    {
        $result = [];

        $actionMap = [
            'manage' => ['view', 'create', 'update', 'delete'],
            'view' => ['view'],
            'export' => ['view', 'export'],
        ];

        foreach ($config as $bundle => $resources) {
            $actions = $actionMap[$bundle] ?? [$bundle];
            foreach ($resources as $resource) {
                foreach ($actions as $action) {
                    $result[] = "{$resource}.{$action}";
                }
            }
        }

        return array_values(array_unique($result));
    }
}
