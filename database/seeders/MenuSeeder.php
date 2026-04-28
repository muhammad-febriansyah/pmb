<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuGroup;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $admin = MenuGroup::firstOrCreate(['slug' => 'admin'], ['title' => 'Admin Panel']);

        Menu::query()->where('group_id', $admin->id)->delete();

        $tree = [
            [
                'title' => 'Dashboard',
                'icon' => 'micon dw dw-house-1',
                'route_name' => 'admin.dashboard',
                'permission_name' => 'dashboard.view',
                'position' => 1,
            ],
            [
                'title' => 'Penmaba',
                'icon' => 'micon dw dw-school',
                'position' => 2,
                'children' => [
                    ['title' => 'Registrasi Akun', 'route_name' => 'admin.registrasi.index', 'permission_name' => 'registrasi.view', 'position' => 1],
                    ['title' => 'Mahasiswa', 'route_name' => 'admin.mahasiswa.index', 'permission_name' => 'mahasiswa.view', 'position' => 2],
                    ['title' => 'Wawancara', 'route_name' => 'admin.wawancara.index', 'permission_name' => 'wawancara.view', 'position' => 3],
                    ['title' => 'Hasil Seleksi', 'route_name' => 'admin.hasilseleksi.index', 'permission_name' => 'hasilseleksi.view', 'position' => 4],
                    ['title' => 'Verifikasi Berkas', 'route_name' => 'admin.verifikasiberkas.index', 'permission_name' => 'verifikasiberkas.view', 'position' => 5],
                    ['title' => 'Daftar Ulang', 'route_name' => 'admin.daftarulang.index', 'permission_name' => 'daftarulang.view', 'position' => 6],
                ],
            ],
            [
                'title' => 'Tes TPA',
                'icon' => 'micon dw dw-edit',
                'position' => 3,
                'children' => [
                    ['title' => 'Bank Soal', 'route_name' => 'admin.tpa-soal.index', 'permission_name' => 'tpa.view', 'position' => 1],
                    ['title' => 'Pengaturan Tes', 'route_name' => 'admin.tpa-setting.index', 'permission_name' => 'tpa.view', 'position' => 2],
                    ['title' => 'Hasil Tes', 'route_name' => 'admin.tpa-hasil.index', 'permission_name' => 'tpa.view', 'position' => 3],
                ],
            ],
            [
                'title' => 'Statistik',
                'icon' => 'micon dw dw-bar-chart',
                'route_name' => 'admin.statistik.index',
                'permission_name' => 'statistik.view',
                'position' => 4,
            ],
            [
                'title' => 'Master Data',
                'icon' => 'micon dw dw-folder',
                'position' => 5,
                'children' => [
                    ['title' => 'Jenjang Studi', 'route_name' => 'admin.jenjang.index', 'permission_name' => 'jenjang.view', 'position' => 1],
                    ['title' => 'Fakultas', 'route_name' => 'admin.fakultas.index', 'permission_name' => 'fakultas.view', 'position' => 2],
                    ['title' => 'Program Studi', 'route_name' => 'admin.prodi.index', 'permission_name' => 'prodi.view', 'position' => 3],
                    ['title' => 'Jalur Pendaftaran', 'route_name' => 'admin.jalur.index', 'permission_name' => 'jalur.view', 'position' => 4],
                    ['title' => 'SMTA', 'route_name' => 'admin.smta.index', 'permission_name' => 'smta.view', 'position' => 5],
                    ['title' => 'Jurusan SMTA', 'route_name' => 'admin.jurusan.index', 'permission_name' => 'jurusan.view', 'position' => 6],
                    ['title' => 'Wilayah', 'route_name' => 'admin.wilayah.index', 'permission_name' => 'wilayah.view', 'position' => 7],
                ],
            ],
            [
                'title' => 'Laporan',
                'icon' => 'micon dw dw-file',
                'route_name' => 'admin.laporan.index',
                'permission_name' => 'laporan.view',
                'position' => 6,
            ],
            [
                'title' => 'Pengumuman',
                'icon' => 'micon dw dw-megaphone',
                'route_name' => 'admin.pengumuman.index',
                'permission_name' => 'pengumuman.view',
                'position' => 7,
            ],
            [
                'title' => 'Setting',
                'icon' => 'micon dw dw-settings2',
                'position' => 8,
                'children' => [
                    ['title' => 'Pengaturan PMB', 'route_name' => 'admin.setting.index', 'permission_name' => 'setting.view', 'position' => 1],
                    ['title' => 'User', 'route_name' => 'admin.user.index', 'permission_name' => 'user.view', 'position' => 2],
                    ['title' => 'Role & Permission', 'route_name' => 'admin.role.index', 'permission_name' => 'role.view', 'position' => 3],
                    ['title' => 'Menu Manager', 'route_name' => 'admin.menu.index', 'permission_name' => 'menu.view', 'position' => 4],
                ],
            ],
        ];

        foreach ($tree as $node) {
            $this->createNode($admin->id, null, $node);
        }
    }

    /**
     * @param  array<string, mixed>  $node
     */
    private function createNode(int $groupId, ?int $parentId, array $node): void
    {
        $children = $node['children'] ?? [];
        unset($node['children']);

        $menu = Menu::create(array_merge($node, [
            'group_id' => $groupId,
            'parent_id' => $parentId,
            'active' => true,
        ]));

        foreach ($children as $child) {
            $this->createNode($groupId, $menu->id, $child);
        }
    }
}
