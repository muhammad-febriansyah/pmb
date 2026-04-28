<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AgamaRequest;
use App\Models\Master\Agama;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\Facades\DataTables;

class AgamaController extends Controller
{
    public function index()
    {
        return view('admin.master.agama.index');
    }

    public function datatable()
    {
        $query = Agama::query()
            ->select(['id', 'dikti_code', 'nama', 'aktif', 'created_at']);

        return DataTables::eloquent($query)
            ->addColumn('aktif_label', fn (Agama $r) => $r->aktif
                ? '<span class="badge badge-success">Aktif</span>'
                : '<span class="badge badge-secondary">Nonaktif</span>')
            ->addColumn('action', fn (Agama $r) => view('admin.master.partials.action', [
                'row' => $r, 'permission' => 'agama', 'editClass' => 'btn-edit-agama', 'deleteClass' => 'btn-delete-agama',
            ])->render())
            ->editColumn('created_at', fn (Agama $r) => $r->created_at?->format('d M Y'))
            ->rawColumns(['action', 'aktif_label'])
            ->toJson();
    }

    public function show(Agama $agama): JsonResponse
    {
        return response()->json(['ok' => true, 'data' => $agama]);
    }

    public function store(AgamaRequest $request): JsonResponse
    {
        $row = Agama::create($request->validated());

        return response()->json(['ok' => true, 'message' => "Agama {$row->nama} dibuat."]);
    }

    public function update(AgamaRequest $request, Agama $agama): JsonResponse
    {
        $agama->update($request->validated());

        return response()->json(['ok' => true, 'message' => 'Agama diperbarui.']);
    }

    public function destroy(Agama $agama): JsonResponse
    {
        $agama->delete();

        return response()->json(['ok' => true, 'message' => 'Agama dihapus.']);
    }
}
