<?php

namespace App\Http\Controllers\Camaba;

use App\Http\Controllers\Controller;
use App\Http\Requests\Camaba\BiodataRequest;
use App\Models\JurusanSmta;
use App\Models\Master\Agama;
use App\Models\Master\Darah;
use App\Models\Master\JenjangPendidikan;
use App\Models\Master\Pekerjaan;
use App\Models\Master\Penghasilan;
use App\Models\Master\StatusNikah;
use App\Models\Master\SumberDana;
use App\Models\Master\WargaNegara;
use App\Models\ProgramStudi;
use App\Services\MahasiswaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BiodataController extends Controller
{
    public function __construct(private readonly MahasiswaService $service) {}

    public function edit(Request $request)
    {
        $mhs = $request->user('mahasiswa');
        $mhs->load(['alamat', 'pendidikan', 'keuangan', 'orangtua', 'pilihanProdi']);

        return view('camaba.biodata.form', [
            'mhs' => $mhs,
            'agamaList' => Agama::orderBy('nama')->get(['id', 'nama']),
            'darahList' => Darah::orderBy('id')->get(['id', 'golongan']),
            'statusNikahList' => StatusNikah::orderBy('id')->get(['id', 'nama']),
            'wargaNegaraList' => WargaNegara::orderBy('nama')->get(['id', 'nama']),
            'jenjangPendidikanList' => JenjangPendidikan::orderBy('id')->get(['id', 'nama']),
            'pekerjaanList' => Pekerjaan::orderBy('nama')->get(['id', 'nama']),
            'penghasilanList' => Penghasilan::orderBy('id')->get(['id', 'nama']),
            'sumberDanaList' => SumberDana::orderBy('id')->get(['id', 'nama']),
            'jurusanSmtaList' => JurusanSmta::orderBy('nama')->get(['id', 'nama']),
            'prodiList' => ProgramStudi::orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    public function update(BiodataRequest $request): JsonResponse
    {
        $mhs = $request->user('mahasiswa');
        $this->service->updateWithRelations($mhs, $request->validated());

        return response()->json([
            'ok' => true,
            'message' => 'Biodata berhasil disimpan.',
            'redirect' => route('camaba.dashboard'),
        ]);
    }
}
