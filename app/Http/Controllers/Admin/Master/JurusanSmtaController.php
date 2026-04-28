<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\JurusanSmtaRequest;
use App\Models\JurusanSmta;
use App\Models\ProgramStudi;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class JurusanSmtaController extends Controller
{
    public function index()
    {
        return view('admin.master.jurusan_smta.index', [
            'prodiList' => ProgramStudi::where('aktif', true)->orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    public function datatable()
    {
        $query = JurusanSmta::query()
            ->withCount('programStudis as prodi_count');

        return DataTables::eloquent($query)
            ->addColumn('prodi_count', fn (JurusanSmta $r) => $r->prodi_count)
            ->addColumn('aktif_label', fn (JurusanSmta $r) => $r->aktif
                ? '<span class="badge badge-success">Aktif</span>'
                : '<span class="badge badge-secondary">Nonaktif</span>')
            ->addColumn('action', fn (JurusanSmta $r) => view('admin.master.partials.action', [
                'row' => $r, 'permission' => 'jurusan', 'editClass' => 'btn-edit-jurusan', 'deleteClass' => 'btn-delete-jurusan',
            ])->render())
            ->editColumn('created_at', fn (JurusanSmta $r) => $r->created_at?->format('d M Y'))
            ->rawColumns(['action', 'aktif_label'])
            ->toJson();
    }

    public function show(JurusanSmta $jurusan_smtum): JsonResponse
    {
        $jurusan_smtum->load('programStudis:id');

        return response()->json([
            'ok' => true,
            'data' => $jurusan_smtum,
            'prodi_ids' => $jurusan_smtum->programStudis->pluck('id'),
        ]);
    }

    public function store(JurusanSmtaRequest $request): JsonResponse
    {
        DB::transaction(function () use ($request) {
            $row = JurusanSmta::create($request->validated());
            if ($request->has('program_studi_ids')) {
                $row->programStudis()->sync($request->program_studi_ids);
            }
        });

        return response()->json(['ok' => true, 'message' => 'Jurusan SMTA dibuat.']);
    }

    public function update(JurusanSmtaRequest $request, JurusanSmta $jurusan_smtum): JsonResponse
    {
        DB::transaction(function () use ($request, $jurusan_smtum) {
            $jurusan_smtum->update($request->validated());
            $jurusan_smtum->programStudis()->sync($request->program_studi_ids ?? []);
        });

        return response()->json(['ok' => true, 'message' => 'Jurusan SMTA diperbarui.']);
    }

    public function destroy(JurusanSmta $jurusan_smtum): JsonResponse
    {
        $jurusan_smtum->delete();

        return response()->json(['ok' => true, 'message' => 'Jurusan SMTA dihapus.']);
    }
}
