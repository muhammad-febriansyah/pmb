<?php

namespace App\Http\Controllers;

use App\Models\Fakultas;
use App\Models\Informasi;
use App\Models\JenjangStudi;
use App\Models\Mahasiswa;
use App\Models\Pengumuman;
use App\Models\ProgramStudi;
use App\Models\Setting;

class HomeController extends Controller
{
    public function __invoke()
    {
        $tahunAktif = (int) Setting::getValue('tahun_ajaran_aktif', date('Y'));

        $prodis = ProgramStudi::query()
            ->with('jenjangStudi:id,nama,singkatan')
            ->orderBy('nama')
            ->get(['id', 'nama', 'singkatan', 'fakultas_id', 'jenjang_studi_id']);

        $fakultasMap = Fakultas::query()->orderBy('nama')->get(['id', 'nama'])->keyBy('id');

        $grouped = $prodis->groupBy('fakultas_id')->map(fn ($items, $fakId) => [
            'fakultas' => $fakultasMap->get($fakId),
            'prodi' => $items,
        ])->filter(fn ($g) => $g['fakultas'] !== null)->values();

        return view('home', [
            'pmb' => (object) Setting::cached(),
            'registrationOpen' => Setting::getValue('camaba_registration', 'Y') === 'Y',
            'tahunAjaran' => $tahunAktif,
            'gelombang' => (int) Setting::getValue('gelombang_aktif', 1),
            'stats' => [
                'mahasiswa' => Mahasiswa::query()->where('tahun_ajaran', $tahunAktif)->count(),
                'prodi' => ProgramStudi::query()->count(),
                'fakultas' => Fakultas::query()->count(),
                'jenjang' => JenjangStudi::query()->count(),
            ],
            'fakultasGroups' => $grouped,
            'pengumuman' => Pengumuman::query()->where('aktif', true)
                ->orderByDesc('publish_date')->limit(3)
                ->get(['id', 'judul', 'slug', 'content', 'publish_date']),
            'informasi' => Informasi::query()->where('aktif', true)
                ->orderByDesc('publish_date')->limit(6)
                ->get(['id', 'judul', 'slug', 'content', 'publish_date']),
        ]);
    }
}
