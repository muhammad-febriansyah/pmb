<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\StatistikService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StatistikController extends Controller
{
    public function __construct(private readonly StatistikService $service) {}

    public function index()
    {
        return view('admin.statistik.index', [
            'tahunAjaranList' => $this->service->tahunAjaranList(),
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $tahun = $request->integer('tahun_ajaran') ?: null;

        return response()->json([
            'ok' => true,
            'data' => [
                'ringkasan' => $this->service->ringkasan($tahun),
                'per_jenjang' => $this->service->perJenjang($tahun),
                'per_jalur' => $this->service->perJalur($tahun),
                'per_prodi' => $this->service->perProdi($tahun),
                'per_status' => $this->service->perStatusSeleksi($tahun),
                'trend' => $this->service->trendPendaftaran($tahun),
            ],
        ]);
    }
}
