<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SmtaRequest;
use App\Models\Smta;
use App\Models\Wilayah;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\Facades\DataTables;

class SmtaController extends Controller
{
    public function index()
    {
        return view('admin.master.smta.index', [
            'propinsiList' => Wilayah::propinsi()->orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    public function datatable()
    {
        $query = Smta::query()
            ->with(['wilayah.induk.induk'])
            ->select(['id', 'nama', 'wilayah_id', 'aktif', 'created_at']);

        return DataTables::eloquent($query)
            ->addColumn('wilayah_nama', fn (Smta $r) => $r->wilayah?->nama ?? '-')
            ->addColumn('aktif_label', fn (Smta $r) => $r->aktif
                ? '<span class="badge badge-success">Aktif</span>'
                : '<span class="badge badge-secondary">Nonaktif</span>')
            ->addColumn('action', fn (Smta $r) => view('admin.master.partials.action', [
                'row' => $r, 'permission' => 'smta', 'editClass' => 'btn-edit-smta', 'deleteClass' => 'btn-delete-smta',
            ])->render())
            ->editColumn('created_at', fn (Smta $r) => $r->created_at?->format('d M Y'))
            ->rawColumns(['action', 'aktif_label'])
            ->toJson();
    }

    public function show(Smta $smta): JsonResponse
    {
        $smta->load('wilayah');
        return response()->json(['ok' => true, 'data' => $smta]);
    }

    public function store(SmtaRequest $request): JsonResponse
    {
        Smta::create($request->validated());
        return response()->json(['ok' => true, 'message' => 'SMTA berhasil dibuat.']);
    }

    public function update(SmtaRequest $request, Smta $smta): JsonResponse
    {
        $smta->update($request->validated());
        return response()->json(['ok' => true, 'message' => 'SMTA diperbarui.']);
    }

    public function destroy(Smta $smta): JsonResponse
    {
        $smta->delete();
        return response()->json(['ok' => true, 'message' => 'SMTA dihapus.']);
    }
}
