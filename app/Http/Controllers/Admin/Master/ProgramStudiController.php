<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProgramStudiRequest;
use App\Models\Fakultas;
use App\Models\JenjangStudi;
use App\Models\ProgramStudi;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\Facades\DataTables;

class ProgramStudiController extends Controller
{
    public function index()
    {
        return view('admin.master.prodi.index', [
            'fakultasList' => Fakultas::orderBy('nama')->get(['id', 'nama']),
            'jenjangList' => JenjangStudi::orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    public function datatable()
    {
        $query = ProgramStudi::query()
            ->with([
                'fakultas:id,nama',
                'jenjangStudi:id,nama,singkatan',
            ])
            ->select([
                'id', 'kode_dikti', 'fakultas_id', 'jenjang_studi_id',
                'nama', 'biaya_pendaftaran', 'biaya_spp', 'jml_sks', 'aktif',
            ]);

        return DataTables::eloquent($query)
            ->addColumn('fakultas_nama', fn (ProgramStudi $r) => $r->fakultas?->nama ?? '-')
            ->addColumn('jenjang_label', fn (ProgramStudi $r) => $r->jenjangStudi?->singkatan ?? '-')
            ->editColumn('biaya_pendaftaran', fn (ProgramStudi $r) => 'Rp '.number_format((int) $r->biaya_pendaftaran, 0, ',', '.'))
            ->editColumn('biaya_spp', fn (ProgramStudi $r) => 'Rp '.number_format((int) $r->biaya_spp, 0, ',', '.'))
            ->addColumn('aktif_label', fn (ProgramStudi $r) => $r->aktif
                ? '<span class="badge badge-success">Aktif</span>'
                : '<span class="badge badge-secondary">Nonaktif</span>')
            ->addColumn('action', fn (ProgramStudi $r) => view('admin.master.partials.action', [
                'row' => $r, 'permission' => 'prodi', 'editClass' => 'btn-edit-prodi', 'deleteClass' => 'btn-delete-prodi',
            ])->render())
            ->rawColumns(['action', 'aktif_label'])
            ->toJson();
    }

    public function show(ProgramStudi $prodi): JsonResponse
    {
        return response()->json(['ok' => true, 'data' => $prodi]);
    }

    public function store(ProgramStudiRequest $request): JsonResponse
    {
        ProgramStudi::create($request->validated());

        return response()->json(['ok' => true, 'message' => 'Program studi dibuat.']);
    }

    public function update(ProgramStudiRequest $request, ProgramStudi $prodi): JsonResponse
    {
        $prodi->update($request->validated());

        return response()->json(['ok' => true, 'message' => 'Program studi diperbarui.']);
    }

    public function destroy(ProgramStudi $prodi): JsonResponse
    {
        $prodi->delete();

        return response()->json(['ok' => true, 'message' => 'Program studi dihapus.']);
    }
}
