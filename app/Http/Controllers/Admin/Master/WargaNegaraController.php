<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\WargaNegaraRequest;
use App\Models\Master\WargaNegara;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\Facades\DataTables;

class WargaNegaraController extends Controller
{
    public function index()
    {
        return view('admin.master.warga_negara.index');
    }

    public function datatable()
    {
        $query = WargaNegara::query()
            ->select(['id', 'nama', 'created_at']);

        return DataTables::eloquent($query)
            ->addColumn('action', fn (WargaNegara $r) => view('admin.master.partials.action', [
                'row' => $r, 'permission' => 'warga_negara', 'editClass' => 'btn-edit-warga-negara', 'deleteClass' => 'btn-delete-warga-negara',
            ])->render())
            ->editColumn('created_at', fn (WargaNegara $r) => $r->created_at?->format('d M Y'))
            ->rawColumns(['action'])
            ->toJson();
    }

    public function show(WargaNegara $wargaNegara): JsonResponse
    {
        return response()->json(['ok' => true, 'data' => $wargaNegara]);
    }

    public function store(WargaNegaraRequest $request): JsonResponse
    {
        $row = WargaNegara::create($request->validated());

        return response()->json(['ok' => true, 'message' => "Warga Negara {$row->nama} dibuat."]);
    }

    public function update(WargaNegaraRequest $request, WargaNegara $wargaNegara): JsonResponse
    {
        $wargaNegara->update($request->validated());

        return response()->json(['ok' => true, 'message' => 'Warga Negara diperbarui.']);
    }

    public function destroy(WargaNegara $wargaNegara): JsonResponse
    {
        $wargaNegara->delete();

        return response()->json(['ok' => true, 'message' => 'Warga Negara dihapus.']);
    }
}
