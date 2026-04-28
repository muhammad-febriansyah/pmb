<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\Smta;
use App\Models\Wilayah;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LookupController extends Controller
{
    /**
     * Endpoint Select2: cari SMTA berdasarkan nama.
     */
    public function smta(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        $limit = min((int) $request->query('limit', 25), 50);

        $items = Smta::query()
            ->select(['id', 'nama', 'kota_kode'])
            ->when($q !== '', fn ($qb) => $qb->where('nama', 'like', "%{$q}%"))
            ->where('aktif', true)
            ->orderBy('nama')
            ->limit($limit)
            ->get()
            ->map(fn (Smta $s) => [
                'id' => $s->id,
                'text' => $s->nama.($s->kota_kode ? " ({$s->kota_kode})" : ''),
            ]);

        return response()->json(['results' => $items]);
    }

    /**
     * Endpoint Select2: cari mahasiswa by no_peserta / nama / email.
     */
    public function mahasiswa(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        $limit = min((int) $request->query('limit', 25), 50);

        $items = Mahasiswa::query()
            ->select(['id', 'no_peserta', 'nama_lengkap', 'email'])
            ->when($q !== '', fn ($qb) => $qb
                ->where(fn ($w) => $w
                    ->where('nama_lengkap', 'like', "%{$q}%")
                    ->orWhere('no_peserta', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                )
            )
            ->orderBy('nama_lengkap')
            ->limit($limit)
            ->get()
            ->map(fn (Mahasiswa $m) => [
                'id' => $m->id,
                'text' => trim(($m->no_peserta ? "[{$m->no_peserta}] " : '').$m->nama_lengkap.' — '.$m->email),
            ]);

        return response()->json(['results' => $items]);
    }

    /**
     * Endpoint Select2: cari Wilayah, opsional filter level (1=negara, 2=propinsi, 3=kab/kota, 4=kecamatan).
     */
    public function wilayah(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        $level = (int) $request->query('level', 0);
        $limit = min((int) $request->query('limit', 25), 50);

        $items = Wilayah::query()
            ->select(['id', 'nama', 'level'])
            ->when($q !== '', fn ($qb) => $qb->where('nama', 'like', "%{$q}%"))
            ->when($level > 0, fn ($qb) => $qb->where('level', $level))
            ->orderBy('nama')
            ->limit($limit)
            ->get()
            ->map(fn (Wilayah $w) => [
                'id' => $w->id,
                'text' => $w->nama.' '.['', '[Nasional]', '[Provinsi]', '[Kota]', '[Kecamatan]'][$w->level] ?? '',
            ]);

        return response()->json(['results' => $items]);
    }
}
